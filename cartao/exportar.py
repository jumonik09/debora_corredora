from pathlib import Path
import html,re,zipfile
p=Path(__file__).resolve().parent
home=(p.parent/'wordpress/PREVIA-HOME-TEXTOS.html').read_text()
with zipfile.ZipFile(p/'Cartoes-WordPress.zip','w',zipfile.ZIP_DEFLATED) as z:
 for name,clip in [('Serra','debora_video'),('Praia','debora_corredora3')]:
  s=(p/(name.lower()+'-video.html')).read_text()
  css,body,js=re.search('<style>(.*?)</style>(.*?)<script>(.*?)</script>',s,re.S).groups()
  url='https://deboraseixasrunning.com.br/wp-content/uploads/2026/12/'+clip+'-web.mp4'
  assert url in home
  body=re.sub('src="data:video/[^"]+"','src="'+url+'"',body)
  key='ds-cartao-'+name.lower()
  body='<div id="'+key+'">'+body+'</div>'
  def scope(m):
   selectors=m[1].strip()
   if selectors.startswith('@'):return m[0]
   return '\n'+','.join('#'+key+('' if a.strip()=='body' else ' '+a.strip()) for a in selectors.split(','))+'{'
  css=re.sub('([^{}]+)\\{',scope,css)
  css+='\n#'+key+' :is(h1,header,nav,footer,main){padding:0;border:none}\n#'+key+' footer{padding-top:3cqw}\n#'+key+' main{margin:0}\n#'+key+' img{max-width:none}'
  js="""(()=>{
function iniciar(){
const root=document.getElementById('"""+key+"""')
if(!root||root.dataset.iniciado)return
root.dataset.iniciado='1'
"""+js.replace("document.getElementById('dias')","root.querySelector('#dias')").replace('document.querySelector','root.querySelector')+"""
}
if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',iniciar)
else iniciar()
})();"""
  page=f'''<!doctype html><html lang="pt-BR"><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Cartão {name}</title><style>body{{max-width:760px;margin:auto;padding:4vw;background:#edf3f7;color:#10293b;font:16px system-ui}}textarea{{display:block;width:100%;height:100px;border:0;border-radius:10px;margin:12px 0 24px}}button{{background:#10293b;color:white;border:none;padding:12px 22px;border-radius:25px;cursor:pointer}}</style><h1>Cartão · {name}</h1><p>Na página do cartão, cole cada código na aba correspondente. Use apenas uma versão por página.</p>'''
  for label,code in [('HTML',body),('CSS',css),('JavaScript',js)]:
   page+=f'<button>Copiar {label}</button><textarea readonly aria-label="{label}">{html.escape(code)}</textarea>'
   z.writestr(name+'/'+label+'.txt',code)
  page+="""<script>document.querySelectorAll('button').forEach(b=>b.onclick=async()=>{const t=b.nextElementSibling;t.select();try{await navigator.clipboard.writeText(t.value);b.textContent=t.ariaLabel+' copiado'}catch{b.textContent=document.execCommand('copy')?'Copiado':'Use ⌘ C ou Ctrl C'}})</script></html>"""
  assert len(re.findall('<textarea ',page))==3 and 'autoplay muted playsinline loop' in body
  (p/('Codigos-'+name+'.html')).write_text(page)
  z.writestr(name+'/Copiar.html',page)
  z.writestr(name+'/Preview.html','<!doctype html><meta charset=utf-8><style>'+css+'</style>'+body+'<script>'+js+'</script>')
