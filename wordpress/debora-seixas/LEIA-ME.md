# Site da Débora Seixas

## Arquivos

- `index.html` contém a página inicial, a trajetória e a galeria.
- `patrocinio.html` contém o slideshow, os canais de contato e a marca patrocinadora.
- `privacidade.html` contém a Política de Privacidade.
- `assets/css/site.css` reúne os estilos e os ajustes para celular, tablet e desktop.
- `assets/js/inicio.js` controla o menu, a abertura e as interações da página inicial.
- `assets/js/patrocinio.js` controla o slideshow.
- `assets/midia/` contém os arquivos de imagem e vídeo usados pelas páginas.

## Onde editar as mídias

- **Fotos de abertura**. Procure o comentário “Fotos da abertura” em `index.html`. Os arquivos ficam em `assets/midia/abertura/`.
- **Foto de fundo da capa e do convite de patrocínio**. Em `assets/css/site.css`, procure as imagens `29_08_26.webp` e `corrida_cro.webp`.
- **Vídeo de apresentação**. Procure “Vídeo de apresentação” em `index.html`. A versão incluída é `debora_video-web.mp4`. Para usar o vídeo original, coloque-o em `assets/midia/` e atualize o atributo `src` de `<source>`. O atributo `poster` define a capa.
- **Fotos das provas**. Procure o nome da corrida em `index.html` e atualize o `src` e o texto `alt` da imagem correspondente.
- **Vídeos da galeria**. Procure “Vídeos da galeria” em `index.html`. Atualize o `src` do vídeo, o `poster` e o link “Abrir o vídeo”.
- **Fotos de Patrocínio**. Procure “Fotos do slideshow” em `patrocinio.html`. Use imagens horizontais de proporção 3:2 e preserve `hidden` nas fotos depois da primeira. O intervalo fica em `assets/js/patrocinio.js`.
- **Logo da patrocinadora**. Procure “Logo e link da marca patrocinadora” em `patrocinio.html`. A mesma marca também aparece em `index.html`.
- **E-mail**. Quando o endereço estiver disponível, substitua o botão desativado em `patrocinio.html` por um link `mailto:`.

## Usar na Hostinger com WordPress

Este pacote contém páginas HTML completas. Abra `index.html` localmente para conferir o site. Para disponibilizá-lo junto ao WordPress, envie os três arquivos HTML e a pasta `assets` para uma subpasta do site na Hostinger, por exemplo `public_html/debora/`. Mantenha os arquivos na mesma estrutura e aponte os links do menu do WordPress para as páginas dessa subpasta. Colar um documento HTML completo em um bloco do editor do WordPress exige adaptação do conteúdo e carregamento separado do CSS e do JavaScript.
