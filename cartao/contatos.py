from movimento import p
for theme in ('serra','praia'):
 path=p/(theme+'-video.html')
 s=path.read_text().replace("#eae8e3","#e7edf2").replace('</style>',"""
video{opacity:.49}
main{background:#f3f8fc;border-radius:clamp(24px,8vw,36px)}
.serra{background:#516775}
main.praia:before,main.serra:before{background:linear-gradient(transparent 36%,#0d243324 45%,#0d2433ed 66%,#0d2433 96%)}
main.serra:before{background:linear-gradient(#122e4477,transparent 38%,#10293722 45%,#102937ed 66%,#102937 96%)}
nav{display:flex;flex-direction:column;bottom:16%;gap:2.5cqw;width:90%;left:5%}
.contact{order:-1;width:100%;gap:2cqw}
.contact a{display:flex;justify-content:center;flex:1;gap:1.6cqw;width:auto;height:13cqw;background:#f6fbff;color:#112f40;border-radius:10cqw;font:bold 3.65cqw Arial}
.contact svg{width:5.2cqw;stroke-width:1.9}
.support{font-size:4.5cqw;padding:1.2cqw 0}
.site{font:500 4.5cqw Arial;letter-spacing:.015em;padding:1cqw 0}
footer{justify-content:center;gap:5cqw;height:14%;padding-top:3.5cqw}
footer small{position:absolute;top:2.6cqw;color:#d6e4ef;font-size:2.25cqw;letter-spacing:.22em}
footer a{width:18cqw;height:6cqw}
@media(max-aspect-ratio: 1/2){main{max-height:205vw}}
</style>""").replace('</svg></a>','</svg>@deb.seixas</a>',1).replace('</svg></a>','</svg>(31) 98379-4444</a>',1).replace('</nav><footer>','<a class="site" href="https://deboraseixasrunning.com.br/">deboraseixasrunning.com.br</a></nav><footer><small>Patrocinadores</small>').replace('aria-label="Instagram de Débora"','aria-label="Instagram @deb.seixas"').replace('aria-label="Conversar pelo WhatsApp"','aria-label="WhatsApp (31) 98379-4444"')
 for color in ('#eed69d','#e5c58e','#efd39f'):
  s=s.replace(color,'#c5ddef')
 s=s.replace('Débora Seixas</h1>','Débora <i>Seixas</i></h1>').replace('</style>',(p/'refino.css').read_text()+'</style>')
 s=s.replace(" <b>·</b> "," ").replace("</main>", """<a class="ds" href="https://deboraseixasrunning.com.br/" aria-label="Débora Seixas">DS</a></main>""")
 s=s.replace('<span id="dias">','<svg class="timer" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="14" r="8.3"/><path d="M9.5 2h5M12 2v3.5M18 8l2-2M12 14l3-4"/></svg><span id="dias">')
 s=s.replace('La Misión Brasil <svg class="timer"', 'La Misión Brasil <span class="countdown"><svg class="timer"').replace('</span></small></header>', '</span></span></small></header>')
 s=s.replace(".textContent=n>1?'Faltam '+n+' dias':n===1?'Falta 1 dia'",".innerHTML=n>1?'Faltam <strong>'+n+'</strong> dias':n===1?'Falta <strong>1</strong> dia'")
 path.write_text(s.replace("<a ","<a target=_blank rel=noopener "))
dupla=p/'Dupla.html'
dupla.write_text(dupla.read_text().replace('#eae8e3','#e7edf2').replace('iframe{border:0','iframe{border-radius:32px;border:0'))
