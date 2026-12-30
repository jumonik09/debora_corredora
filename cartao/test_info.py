from pathlib import Path as P
import re,html
p=P(__file__).parent
src=P('/tmp/ds-info-live.html').read_text()
css=re.search('<style data-wp-block-html="css">(.*?)</style>',src,re.S)[1]
if 'body.page-id-120' not in css:css+='\n'+(p/'info.css').read_text()
(p/'Info-Serra.css').write_text(css)
page=(p/'Codigos-Serra.html').read_text()
page=re.sub('(<textarea readonly aria-label="CSS">).*?</textarea>',lambda m:m[1]+html.escape(css)+'</textarea>',page,flags=re.S)
(p/'Codigos-Serra.html').write_text(page)
(p/'Copiar-Info.html').write_text(page.split('<button>')[0]+'<button>Copiar CSS completo</button>'+page.split('Copiar CSS</button>')[1].split('<button>')[0]+'<script>'+page.split('<script>')[-1])
src=re.sub('<script(?! data-wp-block-html).*?</script>|<link [^>]*>','',src,flags=re.S)
src=re.sub('<style data-wp-block-html="css">.*?</style>',lambda m:'<style>'+css+'</style>',src,flags=re.S)
src=src.replace('src="https://deboraseixasrunning.com.br/wp-content/uploads/2026/12/debora_video-web.mp4"','')
P('/tmp/ds-info-check.html').write_text(src)
P('/tmp/ds-sizes.html').write_text('<style>body{margin:0;display:flex;gap:10px}iframe{border:0;flex:none;transform-origin:top left}</style>'+''.join(f'<iframe src="ds-info-check.html" width="{w}" height="{h}" style="transform:scale({k});margin-right:{w*(k-1)}px"></iframe>' for w,h,k in [(1280,800,.53),(320,568,.8),(390,844,.6)]))
