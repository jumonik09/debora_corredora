from pathlib import Path
import base64,re
p=Path(__file__).resolve().parent
s=(p/'Elegante.html').read_text()
contacts=s[s.index('<div class="contact">'):s.index('<script>')]
js=s[s.index('<script>'):].replace('faltam ','Faltam ').replace('falta 1','Falta 1')
template="""<!doctype html><html lang="pt-BR"><meta charset=utf-8><meta name=viewport content="width=device-width,initial-scale=1"><title>Débora Seixas · La Misión</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#eae8e3;display:grid;place-items:center;min-height:100svh;font:14px Arial;color:white}
main{position:relative;isolation:isolate;overflow:hidden;width:min(100vw,400px,56.25svh);aspect-ratio:9/16;container-type:inline-size;background:#183040}
video,main:before{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:-2}
main:before{content:'';background:linear-gradient(transparent 43%,#091a2633 56%,#091a26ee 86%,#091a26);z-index:-1}
header{position:absolute;left:7%;bottom:30%;width:86%}
h1{font:normal 12cqw/1 Georgia;letter-spacing:-.065em;margin:0 0 3cqw}
small{font:600 2.6cqw Arial;letter-spacing:.15em;text-transform:uppercase}
small b{padding:0 1cqw;color:#eed69d}
a{color:inherit;text-decoration:none}
nav,footer,.contact{display:flex;align-items:center}
nav{position:absolute;bottom:14%;left:7%;width:86%;justify-content:space-between}
.support{font:italic 4.7cqw Georgia;white-space:nowrap;border-bottom:1px solid #e5c58e;padding:2cqw 0}
.support span{color:#efd39f;font:4cqw Arial;margin-left:2cqw}
.contact a{display:grid;place-items:center;width:11.5cqw;height:12cqw}
svg{width:6cqw;fill:none;stroke:currentColor;stroke-width:1.6}
footer{position:absolute;bottom:0;left:7%;width:86%;height:12%;border-top:1px solid #ffffff36;gap:5cqw}
footer a{width:19cqw;height:6.3cqw;overflow:hidden;position:relative;display:grid;place-items:center;filter:brightness(0) invert(1);opacity:.77}
footer img{width:100%}footer a:last-child img{position:absolute;width:158%}
a:hover{opacity:.72}
.praia header{top:7%;bottom:auto;text-align:center;color:#102d42}
.praia small b{color:inherit}
.praia:before{background:linear-gradient(#e3f1ff70,transparent 28%,transparent 58%,#102838e8 85%,#102838)}
.serra video{object-position:49% center}
.serra header{bottom:auto;top:8%;text-shadow:0 1px 12px #102b4190}
.serra h1{font-size:16cqw;line-height:.87;width:55%;margin-bottom:5cqw}
.serra:before{background:linear-gradient(#0b253faa,transparent 55%,transparent 65%,#091a26ed 86%,#091a26)}
@media(max-width:500px){main{width:100vw;height:100svh;min-height:150vw}}
</style><main class="THEME"><video autoplay muted playsinline loop poster="POSTER" src="CLIP"></video>
<header><h1>Débora Seixas</h1><small>La Misión Brasil <b>·</b> <span id="dias">11 ago 2027</span></small></header>
<nav><a class="support" href="https://deboraseixasrunning.com.br/patrocinio/">Corra comigo</a>"""+contacts.replace('</div><footer','</div></nav><footer')+js.replace('</script>',"""
const v=document.querySelector('video')
v.defaultPlaybackRate=v.playbackRate=.65
</script>""")
assert '</nav>' in template
for theme,file in [('praia','debora_corredora3'),('serra','debora_video')]:
 def encode(ext,mime):return 'data:'+mime+';base64,'+base64.b64encode((p.parent/(file+ext)).read_bytes()).decode()
 page=template.replace('THEME',theme).replace('POSTER',encode('-capa.jpg','image/jpeg')).replace('CLIP',encode('-web.mp4','video/mp4')).replace('Corra comigo','Seja meu patrocinador')
 (p/(theme+'-video.html')).write_text(page)
(p/'Dupla.html').write_text('''<!doctype html><html lang=pt-BR><meta charset=utf-8><meta name=viewport content="width=device-width,initial-scale=1"><title>Débora · Praia e Serra</title><style>body{margin:0;display:flex;flex-wrap:wrap;justify-content:center;align-items:center;min-height:100svh;gap:25px;background:#eae8e3}iframe{border:0;width:min(100vw,370px,56.25svh);aspect-ratio:9/16;display:block}</style><iframe title="Praia" src="praia-video.html"></iframe><iframe title="Serra" src="serra-video.html"></iframe></html>''')
