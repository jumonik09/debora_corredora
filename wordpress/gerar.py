"""Recria o HTML portátil e o tema usando o site da raiz como fonte."""
from pathlib import Path
from html import unescape
import re
import shutil
import subprocess
import zipfile
from tempfile import TemporaryDirectory

WP = Path(__file__).resolve().parent
ROOT = WP.parent
SITE = WP / 'debora-seixas'
THEME = WP / 'tema'
PAGES = {'inicio': 'debora.html', 'patrocinio': 'patrocinio.html', 'privacidade': 'privacidade.html'}
ASSET = r'(src|poster|href)="([^":]+?\.(?:jpg|png|webp|mp4))"'
def page_name(slug):
    return 'politica-de-privacidade' if slug == 'privacidade' else slug

media = set()
photos = set()

def web_photo(source, target):
    # A galeria exibe fotos pequenas. Redimensionar somente as cópias de entrega.
    if not shutil.which('sips'):
        shutil.copy2(source, target)
        return
    with TemporaryDirectory() as directory:
        output = Path(directory) / source.name
        subprocess.run(['sips', '-Z', '1440', '-s', 'formatOptions', '86',
                        str(source), '--out', str(output)], check=True, stdout=subprocess.DEVNULL)
        shutil.copy2(output if output.stat().st_size < source.stat().st_size else source, target)

files = set()
guide = ['# Mídias de Débora Seixas', '',
         'Os caminhos abaixo são relativos a `assets/midia/` nas duas pastas. No projeto local use a pasta da página.',
         'Para trocar sem alterar o código, mantenha nome, extensão, proporção e orientação. Confira o texto alternativo.',
         'As dimensões da tabela são as dos originais. As cópias web da trajetória mantêm a proporção e têm até 1440 px no lado maior quando geradas com sips. Se a proporção mudar, atualize width, height e --photo-ratio.',
         'Use arquivos originais nítidos, sem ampliar uma miniatura. Os ajustes data-tone são opcionais. Confira a nova imagem antes de mantê-los.',
         'Algumas fotos são ilustrativas e foram tiradas em outra prova. O nome do marco indica onde a foto aparece.',
         '', '## Fotos da trajetória', '', '| Marco | Data | Prova | Arquivo | Original | Observação e texto alternativo |', '|---|---|---|---|---|---|']
metadata = []

def save(path, text):
    path.parent.mkdir(parents=True, exist_ok=True)
    path.write_text(text, encoding='utf-8')
    files.add(path)

def register(name):
    if '..' in Path(name).parts or Path(name).is_absolute() or not (ROOT / name).is_file():
        raise ValueError('Mídia inválida ou ausente: ' + name)
    if name.startswith('debora-apresentacao') and name.endswith('.mp4'):
        if b'soun' not in (ROOT / name).read_bytes():
            raise ValueError('Entrevista sem marcador de áudio: ' + name)
    media.add(name)
    return name

def php_string(value):
    return "'" + value.replace('\\', '\\\\').replace("'", "\\'") + "'"

def portable_asset(match):
    return f'{match[1]}="../../assets/midia/{register(match[2])}"'

def wp_asset(match):
    path = php_string('assets/midia/' + register(match[2]))
    return f'{match[1]}="<?php echo esc_url( get_theme_file_uri( {path} ) ); ?>"'

for slug, filename in PAGES.items():
    text = (ROOT / filename).read_text(encoding='utf-8')
    title = re.search('<title>(.*?)</title>', text)[1]
    description = re.search('<meta name="description" content="([^"]+)"', text)[1]
    metadata.append(f"        '{slug}' => array( 'title' => {php_string(title)}, 'description' => {php_string(description)} ),")
    if slug == 'inicio':
        entries = re.findall(r'<li class="timeline-entry[^>]*>.*?</li>', text, re.S)
        numbers = re.findall(r'timeline-number"[^>]*>([0-9]+)', text)
        if len(set(numbers)) != len(entries) or len(numbers) != len(entries):
            raise ValueError('Confira os números dos marcos da trajetória')
        if not entries:
            raise ValueError('Trajetória não encontrada')
        for entry in entries:
            num = re.search('timeline-number"[^>]*>([0-9]+)', entry)[1]
            date = re.search('<time[^>]*>(.*?)</time>', entry)[1]
            race = unescape(re.search('<h4>(.*?)</h4>', entry)[1])
            if '<img ' not in entry and 'id="wtr-arraial-2026"' in entry:
                guide.append(f'| {num} | {date} | {race} | — | — | Sem foto |')
                continue
            img = re.search('<img [^>]+>', entry)[0]
            src = re.search('src="([^"]+)"', img)[1]
            w, h = re.search('width="(\\d+)" height="(\\d+)"', img).groups()
            if f'--photo-ratio: {w} / {h}' not in entry:
                raise ValueError('Proporção incorreta em ' + src)
            photos.add(src)
            alt = unescape(re.search('alt="([^"]+)"', img)[1])
            review = re.search(r'<!-- REVISAR [0-9]+ · (.*?) -->', entry)
            note = '**Conferir** ' + review[1] + ' ' if review else ''
            if not alt.strip():
                raise ValueError('Falta descrição em ' + src)
            guide.append(f'| {num} | {date} | {race} | `{src}` | {w} × {h} | {note}{alt} |')
    notes = re.findall('<!-- (.*?) -->', text)
    guide.extend(['', '## ' + title.split(' | ')[0], ''])
    guide.extend('- ' + note.replace('Troque o src abaixo.', 'Edite o atributo src.') for note in notes if not note.startswith(('FOTO ', 'REVISAR ')))
    if slug == 'privacidade':
        guide.append('- O fundo é um degradê em .privacy-background, sem mídia externa.')
    portable = re.sub(ASSET, portable_asset, text)
    name = page_name(slug)
    for key, page in PAGES.items():
        other = page_name(key)
        portable = portable.replace(f'href="{page}"', f'href="../{other}/{other}.html"')
    portable = portable.replace('debora.css?', '../../assets/css/site.css?').replace('debora.js?', 'inicio.js?')
    if slug == 'inicio':
        portable = portable.replace('<script src="inicio.js?', '<link rel="stylesheet" href="../abertura/abertura.css">\n    <script src="../abertura/abertura.js" defer></script>\n    <script src="inicio.js?')
        preview = portable.split('<body>')[0]
        preview = re.sub(r'    <script src="inicio.js[^"]+" defer></script>', '', preview)
        preview = re.sub('<title>.*?</title>', '<title>Abertura | Débora Seixas</title>', preview)
        preview += '<body>\n' + re.search(r'<dialog class="site-opening".*?</dialog>', portable, re.S)[0]
        preview += '<main class="section" tabindex="-1" id="conteudo"><a href="../inicio/inicio.html#inicio">Ir para o início</a></main></body></html>\n'
        save(SITE / 'paginas/abertura/abertura.html', preview)
    dest = f'paginas/{name}/{name}.html'
    save(SITE / dest, portable)
    # Endereços antigos continuam válidos para favoritos e links externos.
    redirect = f'''<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>{title}</title>
    <link rel="canonical" href="{dest}">
    <script>location.replace("{dest}" + location.search + location.hash);</script>
    <noscript><meta http-equiv="refresh" content="0;url={dest}"></noscript>
</head>
<body><a href="{dest}">{title}</a></body>
</html>
'''
    save(SITE / ('index.html' if slug == 'inicio' else filename), redirect)
    body = re.search(r'<body[^>]*>(.*)</body>', text, re.S)[1]
    body = re.sub(ASSET, wp_asset, body)
    body = re.sub(r'<!-- (.*?) -->', lambda m: '<?php /* ' + m[1] + ' */ ?>', body)

    if slug == 'inicio':
        opening = re.search(r'<dialog class="site-opening".*?</dialog>', body, re.S)[0]
        save(THEME / 'paginas/abertura/abertura.php', "<?php defined( 'ABSPATH' ) || exit; ?>\n" + opening + "\n")
        body = body.replace(opening, "<?php get_template_part( 'paginas/abertura/abertura' ); ?>")
    for key, page in PAGES.items():
        body = body.replace(f'href="{page}"', f'''href="<?php echo esc_url( debora_seixas_link( '{key}' ) ); ?>"''')
    body = body.replace('id="year">2026', 'id="year"><?php echo esc_html( wp_date( \'Y\' ) ); ?>')
    body = body.replace('© 2026', "© <?php echo esc_html( wp_date( 'Y' ) ); ?>")
    save(THEME / 'paginas' / name / (name + '.php'), "<?php defined( 'ABSPATH' ) || exit; ?>\n" + body)

save(THEME / 'paginas.php', "<?php\ndefined( 'ABSPATH' ) || exit;\nfunction debora_seixas_paginas() {\n    return array(\n" +
     '\n'.join(metadata) + '\n    );\n}\n')
css = (ROOT / 'debora.css').read_text()
css = re.sub(r"""url\(['"]([^'"]+\.(?:webp|jpg|png))['"]\)""", lambda m: "url('../midia/" + register(m[1]) + "')", css)
start = css.index('.site-opening[open]')
end = css.index('/* Controle da sequência', start)
save(SITE / 'paginas/abertura/abertura.css', css[start:end])
save(SITE / 'assets/css/site.css', css[:start] + css[end:])
for name, source in [('inicio','debora'),('patrocinio','patrocinio')]:
    script = (ROOT / (source + '.js')).read_text()
    if name == 'inicio':
        start = script.index('  const siteOpening')
        end = script.index('  const menuButton', start)
        save(SITE / 'paginas/abertura/abertura.js', '(() => {\n' + script[start:end].rstrip() + '\n})();\n')
        script = script[:start] + script[end:]
    save(SITE / 'paginas' / name / (name + '.js'), script)
for filename in sorted(media):
    path = SITE / 'assets/midia' / filename
    path.parent.mkdir(parents=True, exist_ok=True)
    if filename in photos:
        web_photo(ROOT / filename, path)
    else:
        shutil.copy2(ROOT / filename, path)
    files.add(path)
save(SITE / 'MIDIAS.md', '\n'.join(guide) + '\n')
save(SITE / 'LEIA-ME.md', (WP / 'INSTRUCOES.md').read_text())
common = {path for path in files if SITE in path.parents and path.suffix != '.html'}
for source in sorted(common):
    target = THEME / source.relative_to(SITE)
    target.parent.mkdir(parents=True, exist_ok=True)
    shutil.copy2(source, target)
    files.add(target)
print(len(media), 'arquivos de mídia em cada pasta')

# Incluir apenas saídas da execução atual, sem arquivos antigos ou de sistema.
for root, label in [(THEME, 'tema'), (SITE, 'html')]:
    paths = {p for p in files if root in p.parents}
    if root == THEME:
        paths.update(root / name for name in ('index.php', 'functions.php', 'style.css'))
    for path in sorted(paths):
        if not path.stat().st_size:
            raise ValueError('Arquivo vazio: ' + str(path))
        if path.suffix == '.php' and shutil.which('php'):
            subprocess.run(['php', '-l', str(path)], check=True, stdout=subprocess.DEVNULL)
        if path.suffix == '.js' and shutil.which('node'):
            subprocess.run(['node', '--check', str(path)], check=True)
    package = WP / f'debora-seixas-{label}.zip'
    with TemporaryDirectory(dir=WP) as tmp:
        output = Path(tmp) / package.name
        with zipfile.ZipFile(output, 'w', zipfile.ZIP_DEFLATED, compresslevel=1) as archive:
            for path in sorted(paths):
                archive.write(path, 'debora-seixas/' + path.relative_to(root).as_posix())
        with zipfile.ZipFile(output) as archive:
            if archive.testzip() is not None:
                raise ValueError('Falha ao verificar ' + package.name)
        output.replace(package)
    print(package.name, round(package.stat().st_size / 1048576, 1), 'MiB')
