# Débora Seixas — Versão 2

Esta pasta é um tema clássico independente. A Versão 1 permanece nos arquivos originais. A prévia local abre em inicio.html. O painel de cópia fica um nível acima, em codigos-v2.html.

## Teste no WordPress sem ZIP

1. Em uma instalação de testes, copie a pasta inteira debora-seixas-v2 para wp-content/themes/. Mantenha style.css e index.php diretamente dentro de debora-seixas-v2.
2. No painel, abra Aparência → Temas. Escolha Débora Seixas — Versão 2 e use a prévia ao vivo. Ativar o tema muda a aparência do site inteiro. Para comparar, mantenha o tema anterior instalado.
3. Confira a abertura, menu, atalhos de ano, cartão do prêmio, vídeos, patrocínio, WhatsApp e privacidade. Confira também as fotos indicadas em FOTOS.md.
4. Se já houver páginas públicas de primeiro nível com os slugs patrocinio e privacidade, o tema usa esses endereços e exibe os modelos locais. Sem elas, os links usam ?debora_pagina=patrocinio e ?debora_pagina=privacidade na página inicial.

## Onde alterar

- inicio.html contém a trajetória. patrocinio.html e privacidade.html contêm as páginas de apoio. Use esses arquivos para alterar o conteúdo. O WordPress lê o corpo de cada arquivo pelo index.php. O editor de blocos não controla esses modelos.
- Em assets/css/, carregue comum.css antes do CSS da página. Use inicio.css para a página inicial, patrocinio.css para Patrocínio e privacidade.css para Privacidade. Procure “Versão 2 — trajetória e prêmio” para ajustar a seção. O style.css da raiz identifica o tema.
- assets/js/inicio.js controla a abertura, o menu, os vídeos e os destaques. assets/js/patrocinio.js controla o carrossel. Privacidade dispensa script próprio.
- assets/midia contém as imagens e os vídeos. Consulte FOTOS.md. Mantenha aspas duplas e caminhos relativos iniciados por assets/midia/ no HTML para que o tema resolva os endereços.
- paginas.php guarda os títulos e as descrições do WordPress. Ao editar esses dados, sincronize o cabeçalho dos HTMLs da prévia. functions.php carrega fontes, CSS e scripts. index.php monta o documento e adapta os links.
- O painel de cópia é um retrato da entrega. Para edições futuras, use os arquivos da pasta do tema. O gerador antigo wordpress/gerar.py pertence à Versão 1.
