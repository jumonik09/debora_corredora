# Site da Débora Seixas

Para instalar no WordPress, use [debora-seixas-tema.zip](wordpress/debora-seixas-tema.zip). O pacote anterior com o sufixo com-som foi substituído por essa versão. Consulte a [lista de conferência](wordpress/INSTRUCOES.md).

## Onde editar

- A página principal está em `debora.html`. O arquivo `index.html` da raiz aponta para ela.
- Patrocínio e Política de Privacidade ficam em `patrocinio.html` e `privacidade.html`.
- Os estilos ficam em `debora.css`. A página principal usa `debora.js` e o carrossel usa `patrocinio.js`.
- O [guia de mídias](wordpress/debora-seixas/MIDIAS.md) identifica cada foto, vídeo, capa, fundo e logotipo. No código, procure o número da prova ou o nome do arquivo.
- Os arquivos da raiz são a fonte das duas versões. Na raiz, as imagens de abertura ficam em `abertura/` e os demais arquivos de mídia ficam ao lado do HTML.

## Pastas prontas para edição

- `wordpress/tema/` contém o tema completo, com modelos PHP, estilos, scripts, imagens e vídeos.
- `wordpress/debora-seixas/` contém as três páginas HTML e a pasta de recursos para uso independente.
- Veja as [instruções](wordpress/INSTRUCOES.md) e o [mapa das mídias](wordpress/tema/MIDIAS.md).

Cada versão pode ser editada diretamente. Para sincronizar as duas a partir dos arquivos da raiz, execute `python3 wordpress/gerar.py`. Esse comando substitui os modelos de página, mídias, CSS e JS gerados. Salve antes as mudanças feitas diretamente nessas cópias.
