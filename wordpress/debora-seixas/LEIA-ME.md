# Publicação de Débora Seixas

## Instalar o tema 1.1.0

1. Faça uma cópia de segurança do site, inclusive do banco de dados. Anote o tema atual e teste primeiro em uma cópia. A ativação muda o site inteiro.
2. No painel, abra Aparência → Temas → Adicionar tema → Enviar tema. Escolha **debora-seixas-tema.zip** sem descompactar. Instale e ative. O ZIP HTML serve para visualização independente.
3. Se o limite de envio for menor que o ZIP, extraia o pacote pelo gerenciador da hospedagem em `wp-content/themes/`. Confirme que existe `wp-content/themes/debora-seixas/style.css` sem pasta duplicada. Guarde uma cópia da versão anterior fora da pasta pública antes de substituir arquivos.
4. A página inicial já vem pronta. Para URLs próprias, crie duas páginas públicas sem senha e sem página mãe, com os slugs `patrocinio` e `privacidade`. Use páginas diferentes para a capa e o blog. Páginas existentes com esses slugs passam a exibir os modelos do tema. Sem essas páginas, os links usam `?debora_pagina=patrocinio` e `?debora_pagina=privacidade`. Nesse caso, o cache deve distinguir os parâmetros.
5. Limpe o cache e confira em uma janela privada no celular e no computador. Se precisar voltar, reative o tema anterior e restaure sua cópia se houve substituição.

## Conferência antes de divulgar

- Confira a abertura, o botão de pular, o menu, os anos da trajetória e os marcos **15, 17 e 23** em MIDIAS.md. As fotos desses marcos podem ser ilustrativas. Confirme também os créditos e as autorizações de uso.
- Confira o Instagram @deb.seixas, o WhatsApp (31) 98379-4444, o link da MAPIN 360 e a prova La Misión Brasil de 11 a 15 de agosto de 2027. O contato abre o WhatsApp. O site não envia formulário por e-mail.
- Confira se a hospedagem é a Hostinger e se os serviços e plugins ativos correspondem ao texto de privacidade. Revise links permanentes, título e descrição se usar um plugin de SEO.
- Role até “Vou muito além da linha de chegada”. A entrevista usa debora-apresentacao-web.mp4 e debora-apresentacao-capa.jpg. Se o navegador exigir interação, use Ativar som do vídeo. Os quatro vídeos da galeria começam sem som. A repetição ocorre enquanto estiverem visíveis. Teste também as setas e a pausa manual.
- Confira as páginas Patrocínio e Privacidade, o carrossel e o retorno ao início. Verifique a navegação sem estar conectado ao painel.

## Onde editar

As mídias já estão no tema em `assets/midia/`. Não é necessário enviá-las à Biblioteca de mídia. O conteúdo dos modelos é mantido em arquivos e não aparece no editor de blocos. Consulte MIDIAS.md para os nomes, proporções e descrições. No início, procure FOTO e o número do marco. Para uma nova foto, revise src, alt, width, height, --photo-ratio e o ajuste opcional data-tone. Os filtros de luz vêm do CSS.

| Área | Arquivo no tema |
|---|---|
| Abertura e seis fotos | paginas/abertura/abertura.php |
| Trajetória, vídeos, agenda e patrocinadores | paginas/inicio/inicio.php |
| Contatos e carrossel | paginas/patrocinio/patrocinio.php |
| Privacidade | paginas/politica-de-privacidade/politica-de-privacidade.php |
| Fundos, cores e layout | assets/css/site.css |
| Títulos e descrições | paginas.php |

Para manter o projeto local sincronizado, edite debora.html, patrocinio.html, privacidade.html, debora.js, patrocinio.js e debora.css na raiz. Edite as funções específicas do WordPress diretamente em wordpress/tema/functions.php. Atualize este guia em wordpress/INSTRUCOES.md. Rode `python3 wordpress/gerar.py` na raiz para recriar os modelos, as cópias de mídia e os dois ZIPs. Faça backup antes de gerar novamente, pois alterações feitas só nos modelos gerados serão substituídas. No macOS, sips produz as cópias menores da trajetória. Sem ele o gerador usa as fotos originais. Confira o tamanho do ZIP antes do envio.
