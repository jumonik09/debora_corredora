<?php defined( 'ABSPATH' ) || exit; ?>

    <?php get_template_part( 'paginas/abertura/abertura' ); ?>
    <a class="skip" href="#conteudo">Pular para o conteúdo</a>
    <header class="header"><a class="brand" href="#inicio" aria-label="Débora Seixas, início">DS<span>DÉBORA<br>SEIXAS</span><i></i></a><button class="menu-toggle" aria-expanded="false" aria-controls="navigation">Menu <span aria-hidden="true">☰</span></button>
        <nav id="navigation" aria-label="Navegação principal">
            <a href="#sobre">Sobre mim</a>
            <a href="#trajetoria">Minha trajetória</a>
            <a class="nav-cta" href="<?php echo esc_url( debora_seixas_link( 'patrocinio' ) ); ?>">Patrocínio</a>
        </nav>
    </header>
    <main id="conteudo" tabindex="-1">
        <section class="hero" id="inicio">
            <?php /* CAPA · 29_08_26.webp · fundo em .hero-finish::before no CSS. */ ?>
            <div class="hero-finish" aria-hidden="true"></div>
            <div class="hero-copy">
                <p class="eyebrow"><span class="live-dot"></span> DÉBORA SEIXAS · ATLETA</p>
                <h1>
                    <span class="hero-title-line">CADA PASSO.</span>
                    <span class="hero-title-line">UM NOVO</span>
                    <span class="hero-title-line hero-title-accent">PROPÓSITO.</span>
                </h1>
                <div class="hero-actions">
                    <a class="button primary" href="#trajetoria">Conheça minha trajetória</a>
                </div>
            </div>
        </section>
        <div class="ticker" aria-hidden="true">
            <div>CORAGEM PARA COMEÇAR <span>✳</span> DISCIPLINA PARA CONTINUAR <span>✳</span> VONTADE DE IR ALÉM <span>✳</span> CORAGEM PARA COMEÇAR <span>✳</span> DISCIPLINA PARA CONTINUAR <span>✳</span></div>
        </div>
        <section id="sobre" class="section about reveal">
            <div>
                <div>
                    <h2 class="about-title">Vou muito além<br>da linha de <em>chegada.</em></h2>
                </div>
                <div class="about-copy">
                    <p class="intro">Sou Débora Seixas.</p>

                    <p class="about-story">Represento Conceição do Mato Dentro desde os 11 anos, quando jogava handebol. Comecei a correr em janeiro de 2020 e disputei minha primeira prova em outubro de 2022. Em 2024, criei a equipe de corrida CMD Runners em Conceição do Mato Dentro (MG).</p>

                    <p class="about-story">Hoje represento a cidade em corridas de asfalto e de trilha.</p>

                    <p class="about-story">Entre o asfalto e as trilhas, encontrei na corrida um jeito de conhecer novos lugares e ir além dos meus próprios limites.</p>

                    <a class="button about-trajectory" href="#trajetoria">Explore minha trajetória</a>
                </div>
            </div>
            <div class="about-visual">
                <?php /* A entrevista tem áudio próprio. O segundo vídeo da galeria mostra a corrida à beira do lago e usa outro arquivo. */ ?>
                <?php /* VÍDEO · Vídeo de apresentação de Débora Seixas · debora-apresentacao-web.mp4 · Capa debora-apresentacao-capa.jpg · Troque source, poster e o link. */ ?>
                <video class="about-video" width="540" height="960" playsinline loop controls preload="none" poster="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-apresentacao-capa.jpg' ) ); ?>" aria-label="Vídeo de apresentação de Débora Seixas">
                    <source src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-apresentacao-web.mp4' ) ); ?>" type="video/mp4">
                    <a href="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-apresentacao-web.mp4' ) ); ?>">Abrir o vídeo</a>
                </video>
                <button class="button about-trajectory about-video-play" type="button" hidden>
                    Ativar som do vídeo
                </button>
            </div>
        </section>
        <?php /* Ajustes de luz da trajetória. Escolha o filtro no atributo data-tone de cada imagem. */ ?>
        <svg width="0" height="0" aria-hidden="true" style="position:absolute" xmlns="http://www.w3.org/2000/svg">
        <filter id="tone-lift-strong" color-interpolation-filters="sRGB">
            <feComponentTransfer>
                <feFuncR type="table" tableValues="0 .23 .42 .59 .72 .82 .90 .96 1"/>
                <feFuncG type="table" tableValues="0 .23 .42 .59 .72 .82 .90 .96 1"/>
                <feFuncB type="table" tableValues="0 .23 .42 .59 .72 .82 .90 .96 1"/>
            </feComponentTransfer>
        </filter>
        <filter id="tone-lift" color-interpolation-filters="sRGB">
            <feComponentTransfer>
                <feFuncR type="table" tableValues="0 .16 .31 .45 .58 .70 .81 .91 1"/>
                <feFuncG type="table" tableValues="0 .16 .31 .45 .58 .70 .81 .91 1"/>
                <feFuncB type="table" tableValues="0 .16 .31 .45 .58 .70 .81 .91 1"/>
            </feComponentTransfer>
        </filter>
        <filter id="tone-soft-lift" color-interpolation-filters="sRGB">
            <feComponentTransfer>
                <feFuncR type="table" tableValues="0 .14 .28 .41 .54 .66 .78 .89 1"/>
                <feFuncG type="table" tableValues="0 .14 .28 .41 .54 .66 .78 .89 1"/>
                <feFuncB type="table" tableValues="0 .14 .28 .41 .54 .66 .78 .89 1"/>
            </feComponentTransfer>
        </filter>
        <filter id="tone-depth" color-interpolation-filters="sRGB">
            <feComponentTransfer>
                <feFuncR type="table" tableValues="0 .11 .22 .34 .46 .59 .72 .85 1"/>
                <feFuncG type="table" tableValues="0 .11 .22 .34 .46 .59 .72 .85 1"/>
                <feFuncB type="table" tableValues="0 .11 .22 .34 .46 .59 .72 .85 1"/>
            </feComponentTransfer>
        </filter>
    </svg>
        <section id="trajetoria" class="section journey">
            <div class="section-heading">
                <div>
                    <h2 class="trajectory-title">Minha história em <em>quilômetros.</em></h2>
                    <div class="journey-years" role="navigation" aria-label="Provas por ano">
                        <a href="#trilha-2026">2026</a>
                        <a href="#trilha-2025">2025</a>
                        <a href="#trilha-2024">2024</a>
                        <a href="#trilha-2023">2023</a>
                        <a href="#trilha-2022">2022</a>
                    </div>
                </div>
            </div>
            <div class="race-timeline">
                <div class="timeline-year">
                    <h3 id="trilha-2026">2026</h3>
                    <ol start="43" reversed role="list">
                        <li class="timeline-entry">
                            <span class="timeline-number" aria-hidden="true">43</span>
                            <?php /* FOTO 43 · 27ª Volta Internacional da Pampulha · pampulha-2026.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2336 / 3504">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/pampulha-2026.jpg' ) ); ?>" alt="Débora Seixas correndo na 27ª Volta Internacional da Pampulha" width="2336" height="3504" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2026-12-06">06/12/2026</time>
                                <h4>27ª Volta Internacional da Pampulha</h4>
                                <p>Belo Horizonte, MG</p>
                            </div>
                        </li>
                        <li class="timeline-entry">
                            <span class="timeline-number" aria-hidden="true">42</span>
                            <?php /* FOTO 42 · Super Brou Espinhaço Trail 2026 · espinhaco-chegada-2026.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2398 / 3600">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/espinhaco-chegada-2026.jpg' ) ); ?>" alt="Débora Seixas sorrindo e cumprimentando a equipe na chegada da Super Brou Espinhaço Trail 2026" width="2398" height="3600" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2026-10-17">17/10/2026</time>
                                <h4>Super Brou Espinhaço Trail 2026</h4>
                                <p>Conceição do Mato Dentro, MG · 24 km</p>
                                <p class="timeline-result"><span aria-hidden="true">🏆</span> 5º lugar geral feminino</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">41</span>
                            <?php /* FOTO 41 · 30º Encontro Delas · encontro-delas-2026.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2784 / 4176">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/encontro-delas-2026.jpg' ) ); ?>" alt="Débora Seixas com o troféu de primeiro lugar no 30º Encontro Delas" width="2784" height="4176" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2026-10-11">11/10/2026</time>
                                <h4>30º Encontro Delas</h4>
                                <p>Belo Horizonte, MG · 5 km</p>
                                <p class="timeline-result timeline-result--gold"><span aria-hidden="true">🏆</span> 1º lugar na categoria de 35 a 44 anos</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">40</span>
                            <?php /* FOTO 40 · Kmon Ride Mato Dentro Outdoor Festival - Trail · kmon-mato-dentro-2026.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 4000 / 6000">
                                <img data-tone="soft-lift" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/kmon-mato-dentro-2026.jpg' ) ); ?>" alt="Débora Seixas de braços erguidos no Kmon Ride Mato Dentro Outdoor Festival" width="4000" height="6000" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2026-09-26">26/09/2026</time>
                                <h4>Kmon Ride Mato Dentro Outdoor Festival - Trail</h4>
                                <p>Conceição do Mato Dentro, MG · 15 km</p>
                                <p class="timeline-result"><span aria-hidden="true">🏆</span> 2º lugar geral</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">39</span>
                            <?php /* FOTO 39 · Ultra Brou Arraial d’Ajuda 2026 · arraial-praia-2026.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 3000 / 2000">
                                <img data-tone="depth" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/arraial-praia-2026.jpg' ) ); ?>" alt="Débora Seixas correndo na praia de Arraial d’Ajuda, com o mar ao fundo" width="3000" height="2000" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2026-09-11">11/09/2026</time>
                                <h4>Ultra Brou Arraial d’Ajuda 2026</h4>
                                <p>Porto Seguro, BA · 21 km</p><p class="timeline-result"><span aria-hidden="true">🏆</span> 3º lugar geral</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">38</span>
                            <?php /* FOTO 38 · Desafio Brou Macacos 2026 · macacos-trilha-2026.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2667 / 4000">
                                <img data-tone="soft-lift" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/macacos-trilha-2026.jpg' ) ); ?>" alt="Débora Seixas correndo em uma trilha entre as árvores em Macacos" width="2667" height="4000" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2026-08-29">29/08/2026</time>
                                <h4>Desafio Brou Macacos 2026</h4>
                                <p>Nova Lima, MG · 19 km</p>
                                <p class="timeline-result"><span aria-hidden="true">🏆</span> 5º lugar geral</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">37</span>
                            <?php /* FOTO 37 · Brou Trail Run Mariana 2026 · 08_2026(2).jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2700 / 1800">
                                <img data-tone="lift" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/08_2026(2).jpg' ) ); ?>" alt="Débora Seixas correndo na trilha sob chuva durante a Brou Trail Run Mariana 2026" width="2700" height="1800" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2026-08-15">15/08/2026</time>
                                <h4>Brou Trail Run Mariana 2026</h4>
                                <p>Mariana, MG · 20 km</p>
                                <p class="timeline-result"><span aria-hidden="true">🏆</span> 5º lugar geral</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">36</span>
                            <?php /* FOTO 36 · XTERRA Mina de Águas Claras 2026 · debora-galeria-35.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 3000 / 2000">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-galeria-35.jpg' ) ); ?>" alt="Débora Seixas saltando sobre as pedras" width="3000" height="2000" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2026-07-25">25/07/2026</time>
                                <h4>XTERRA Mina de Águas Claras 2026</h4>
                                <p>Nova Lima, MG · 21 km</p>
                                <p class="timeline-result"><span aria-hidden="true">🏆</span> 5º lugar geral</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">35</span>
                            <?php /* FOTO 35 · Desafio Brou Casa Branca 2026 · casa-branca-2026.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2656 / 3984">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/casa-branca-2026.jpg' ) ); ?>" alt="Débora Seixas correndo na trilha de Casa Branca em foto preto e branco" width="2656" height="3984" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2026-07-18">18/07/2026</time>
                                <h4>Desafio Brou Casa Branca 2026</h4>
                                <p>Brumadinho, MG · 19 km</p>
                                <p class="timeline-result"><span aria-hidden="true">🏆</span> 4º lugar geral</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium" id="wtr-arraial-2026" style="scroll-margin-top:120px;grid-template-columns:36px minmax(0,1fr)">
                            <span class="timeline-number" aria-hidden="true">34</span>
                            <div class="timeline-copy">
                                <time datetime="2026-05-23">23/05/2026</time>
                                <h4>WTR Arraial do Cabo 2026</h4>
                                <p>Arraial do Cabo, RJ · 30 km · <span style="white-space:nowrap">3 h 13 min 31 s</span></p>
                                <p class="timeline-result timeline-result--gold"><span aria-hidden="true">🏆</span> 1º lugar na categoria de 30 a 39 anos</p>
                                <p style="display:flex;width:fit-content;max-width:100%;margin-top:8px" class="timeline-result"><span aria-hidden="true">🏆</span> 6º lugar geral feminino</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">33</span>
                            <?php /* FOTO 33 · Maratona Oficial de Belo Horizonte · debora-galeria-33.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2000 / 3000">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-galeria-33.jpg' ) ); ?>" alt="Débora Seixas correndo entre outros atletas" width="2000" height="3000" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2026-05-17">17/05/2026</time>
                                <h4>Maratona Oficial de Belo Horizonte</h4>
                                <p>42 km · Belo Horizonte, MG</p>
                                <p class="timeline-result" style="display:flex;width:fit-content;max-width:100%;margin-top:8px"><span aria-hidden="true">🏆</span> 23º lugar geral</p>
                                <p class="timeline-result" style="display:flex;width:fit-content;max-width:100%;margin-top:8px"><span aria-hidden="true">🏆</span> 8º lugar na categoria de 35 a 39 anos</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">32</span>
                            <?php /* FOTO 32 · Circuito de Corridas de Santana do Riacho · lapinha-2026.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 1600 / 2400">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/lapinha-2026.jpg' ) ); ?>" alt="Débora Seixas sorrindo durante a corrida em Lapinha da Serra" width="1600" height="2400" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2026-04-26">26/04/2026</time>
                                <h4>Circuito de Corridas de Santana do Riacho</h4>
                                <p>Santana do Riacho, MG</p>
                                <p class="timeline-result timeline-result--gold"><span aria-hidden="true">🏆</span> 1º lugar</p>
                            </div>
                        </li>
                        <li class="timeline-entry">
                            <span class="timeline-number" aria-hidden="true">31</span>
                            <?php /* FOTO 31 · Corrida Supermercados BH 2026 · supermercados-bh-2026.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2656 / 3984">
                                <img data-tone="soft-lift" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/supermercados-bh-2026.jpg' ) ); ?>" alt="Débora Seixas correndo na Corrida Supermercados BH" width="2656" height="3984" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2026-03-29">29/03/2026</time>
                                <h4>Corrida Supermercados BH 2026</h4>
                                <p>Belo Horizonte, MG</p>
                            </div>
                        </li>
                    </ol>
                </div>
                <div class="timeline-year">
                    <h3 id="trilha-2025">2025</h3>
                    <ol start="30" reversed role="list">
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">30</span>
                            <?php /* FOTO 30 · 100ª Corrida Internacional de São Silvestre · sao-silvestre-100.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2000 / 3000">
                                <img data-tone="soft-lift" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/sao-silvestre-100.jpg' ) ); ?>" alt="Débora Seixas de braços abertos na 100ª São Silvestre" width="2000" height="3000" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-12-31">31/12/2025</time>
                                <h4>100ª Corrida Internacional de São Silvestre</h4>
                                <p>São Paulo, SP · 15 km</p>
                                <div class="timeline-results">
                                    <p class="timeline-result">359º lugar geral de 44.862</p>
                                    <p class="timeline-result">68º lugar na categoria de 3.131</p>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">29</span>
                            <?php /* FOTO 29 · Treme Terra Trail Run · debora-galeria-29.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 4000 / 6000">
                                <img data-tone="soft-lift" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-galeria-29.jpg' ) ); ?>" alt="Débora Seixas de braços abertos à beira da lagoa" width="4000" height="6000" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-11-29">29/11/2025</time>
                                <h4>Treme Terra Trail Run</h4>
                                <p>Contagem, MG · 22 km</p>
                                <p class="timeline-result"><span aria-hidden="true">🏆</span> 3º lugar geral</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">28</span>
                            <?php /* FOTO 28 · Super Brou Espinhaço Trail Run 2025 · espinhaco_2025.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 4528 / 3016">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/espinhaco_2025.jpg' ) ); ?>" alt="Foto da Super Brou Espinhaço Trail Run 2025" width="4528" height="3016" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-11-15">15/11/2025</time>
                                <h4>Super Brou Espinhaço Trail Run 2025</h4>
                                <p>Conceição do Mato Dentro, MG</p>
                                <p class="timeline-result"><span aria-hidden="true">🏆</span> 03º lugar</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">27</span>
                            <?php /* FOTO 27 · XTreme Espinhaço (Milho Verde) · debora-galeria-27.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 3200 / 4800">
                                <img data-tone="lift" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-galeria-27.jpg' ) ); ?>" alt="Débora Seixas correndo entre as rochas" width="3200" height="4800" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-11-08">08/11/2025</time>
                                <h4>XTreme Espinhaço (Milho Verde)</h4>
                                <p>Milho Verde, MG · 14 km</p>
                                <p class="timeline-result"><span aria-hidden="true">🏆</span> 2º lugar geral</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">26</span>
                            <?php /* FOTO 26 · 1ª Corrida da Roça · debora-galeria-26.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 1933 / 2900">
                                <img data-tone="soft-lift" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-galeria-26.jpg' ) ); ?>" alt="Débora Seixas com o número 572" width="1933" height="2900" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-10-26">26/10/2025</time>
                                <h4>1ª Corrida da Roça</h4>
                                <p>Conceição do Mato Dentro, MG · 5 km</p>
                                <p class="timeline-result timeline-result--gold"><span aria-hidden="true">🏆</span> 1º lugar geral</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">25</span>
                            <?php /* FOTO 25 · Trail + Kids Desafio Brou Itabirito 2025 · brou-itabirito-2025.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2496 / 3744">
                                <img data-tone="lift" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/brou-itabirito-2025.jpg' ) ); ?>" alt="Débora Seixas correndo com o número 203 no Desafio Brou Itabirito 2025" width="2496" height="3744" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-10-25">25/10/2025</time>
                                <h4>Trail + Kids Desafio Brou Itabirito 2025</h4>
                                <p>Itabirito, MG · 20 km</p>
                                <div class="timeline-results">
                                    <p class="timeline-result"><span aria-hidden="true">🏆</span> 3º lugar na categoria</p>
                                    <p class="timeline-result"><span aria-hidden="true">🏆</span> 4º lugar no geral feminino</p>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">24</span>
                            <?php /* FOTO 24 · Corrida do Cruzeiro · debora-galeria-24.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2496 / 3744">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-galeria-24.jpg' ) ); ?>" alt="Débora Seixas correndo sob as árvores" width="2496" height="3744" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-10-19">19/10/2025</time>
                                <h4>Corrida do Cruzeiro</h4>
                                <div class="timeline-results">
                                    <p class="timeline-result">14º lugar na categoria</p>
                                    <p class="timeline-result">22º lugar geral</p>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">23</span>
                            <?php /* REVISAR 23 · Foto de praia usada em Monte Carmelo. Confirmar se deve continuar ilustrativa. */ ?>
                            <?php /* FOTO 23 · Desafio Brou (Monte Carmelo) · arraial-beira-mar.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2000 / 3000">
                                <img data-tone="depth" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/arraial-beira-mar.jpg' ) ); ?>" alt="Débora Seixas correndo sozinha na areia à beira-mar" width="2000" height="3000" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-09-27">27/09/2025</time>
                                <h4>Desafio Brou (Monte Carmelo)</h4>
                                <p>Monte Carmelo, MG · 15 km</p>
                                <div class="timeline-results">
                                    <p class="timeline-result timeline-result--gold"><span aria-hidden="true">🏆</span> 1º lugar na categoria</p>
                                    <p class="timeline-result"><span aria-hidden="true">🏆</span> 2º lugar geral</p>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">22</span>
                            <?php /* FOTO 22 · Festival Mountain Bike & Trail Run Nova Lima 2025 · festival_mountain_2lugar.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 3840 / 2560">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/festival_mountain_2lugar.jpg' ) ); ?>" alt="Foto do Festival Mountain Bike &amp; Trail Run Nova Lima 2025" width="3840" height="2560" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-09-21">21/09/2025</time>
                                <h4>Festival Mountain Bike &amp; Trail Run Nova Lima 2025</h4>
                                <p>Nova Lima, MG · 12 km</p>
                                <p class="timeline-result"><span aria-hidden="true">🏆</span> 2º lugar geral</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">21</span>
                            <?php /* FOTO 21 · Bop Games Run 2025 - Etapa Belo Horizonte · bop-games-2025.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2656 / 3984">
                                <img data-tone="lift-strong" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/bop-games-2025.jpg' ) ); ?>" alt="Débora Seixas sorrindo com o troféu de 3º lugar geral no Bop Games Run 2025" width="2656" height="3984" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-09-14">14/09/2025</time>
                                <h4>Bop Games Run 2025 - Etapa Belo Horizonte</h4>
                                <p>Belo Horizonte, MG · 10 km</p>
                                <p class="timeline-result"><span aria-hidden="true">🏆</span> 3º lugar geral</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">20</span>
                            <?php /* FOTO 20 · Mato Dentro Outdoor Festival · debora-galeria-20.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 4000 / 6000">
                                <img data-tone="soft-lift" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-galeria-20.jpg' ) ); ?>" alt="Débora Seixas atravessando uma ponte" width="4000" height="6000" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-08-30">30/08/2025</time>
                                <h4>Mato Dentro Outdoor Festival</h4>
                                <p>Conceição do Mato Dentro, MG · 15 km</p>
                                <p class="timeline-result"><span aria-hidden="true">🏆</span> 4º lugar no geral feminino</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">19</span>
                            <?php /* FOTO 19 · 1ª CMD Run · debora-galeria-19.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 1367 / 2048">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-galeria-19.jpg' ) ); ?>" alt="Débora Seixas sorrindo ao olhar o relógio" width="1367" height="2048" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-08-24">24/08/2025</time>
                                <h4>1ª CMD Run</h4>
                                <p>7 km</p>
                                <div class="timeline-results">
                                    <p class="timeline-result timeline-result--gold"><span aria-hidden="true">🏆</span> 1º lugar geral entre moradores</p>
                                    <p class="timeline-result"><span aria-hidden="true">🏆</span> 4º lugar geral</p>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">18</span>
                            <?php /* FOTO 18 · Desafio da Ponte Rio–Niterói 2025 · debora-galeria-18.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 1984 / 2976">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-galeria-18.jpg' ) ); ?>" alt="Débora Seixas correndo pela avenida" width="1984" height="2976" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-08-03">03/08/2025</time>
                                <h4>Desafio da Ponte Rio–Niterói 2025</h4>
                                <p>Rio de Janeiro, RJ · 21 km</p>
                                <div class="timeline-results">
                                    <p class="timeline-result">49º lugar na categoria</p>
                                    <p class="timeline-result">1196º lugar geral</p>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">17</span>
                            <?php /* REVISAR 17 · Arquivo de Brumadinho usado em Mariana. Confirmar se deve continuar ilustrativa. */ ?>
                            <?php /* FOTO 17 · DESAFIO BROU TRAIL RUN - Mariana, 2025 · trail_brumadinho_1.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2400 / 1604">
                                <img data-tone="soft-lift" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/trail_brumadinho_1.jpg' ) ); ?>" alt="Corredora durante a prova" width="2400" height="1604" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-08-02">02/08/2025</time>
                                <h4>DESAFIO BROU TRAIL RUN - Mariana, 2025</h4>
                                <p>Mariana, MG · 7 km</p>
                                <div class="timeline-results">
                                    <p class="timeline-result"><span aria-hidden="true">🏆</span> 2º lugar na categoria</p>
                                    <p class="timeline-result"><span aria-hidden="true">🏆</span> 4º lugar geral</p>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">16</span>
                            <?php /* FOTO 16 · TRAIL RUN Brumadinho · debora-galeria-16.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 3840 / 2560">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-galeria-16.jpg' ) ); ?>" alt="Débora Seixas atravessando um riacho" width="3840" height="2560" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-07-19">19/07/2025</time>
                                <h4>TRAIL RUN Brumadinho</h4>
                                <p>Brumadinho, MG · 15 km</p>
                                <p class="timeline-result"><span aria-hidden="true">🏆</span> 3º lugar geral</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">15</span>
                            <?php /* REVISAR 15 · Foto de praia usada em Diamantina. Confirmar se deve continuar ilustrativa. */ ?>
                            <?php /* FOTO 15 · XTreme Espinhaço (Diamantina) · debora-galeria-15.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2000 / 3000">
                                <img data-tone="depth" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-galeria-15.jpg' ) ); ?>" alt="Débora Seixas correndo na praia" width="2000" height="3000" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-07-12">12/07/2025</time>
                                <h4>XTreme Espinhaço (Diamantina)</h4>
                                <p>Diamantina, MG · 14 km</p>
                                <p class="timeline-result"><span aria-hidden="true">🏆</span> 2º lugar no geral feminino</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">14</span>
                            <?php /* FOTO 14 · Desafio Brou (Nova Lima) 2025 · trail_kids.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2656 / 3984">
                                <img data-tone="lift" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/trail_kids.jpg' ) ); ?>" alt="Foto do Desafio Brou Nova Lima 2025" width="2656" height="3984" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-06-07">07/06/2025</time>
                                <h4>Desafio Brou (Nova Lima) 2025</h4>
                                <p>Nova Lima, MG · Percurso longo (19 km)</p>
                                <div class="timeline-results">
                                    <p class="timeline-result"><span aria-hidden="true">🏆</span> 4º lugar geral</p>
                                    <p class="timeline-result"><span aria-hidden="true">🏆</span> 5º lugar na categoria</p>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">13</span>
                            <?php /* FOTO 13 · 16ª MEIA MARATONA INTERNACIONAL DE BH - 2025 · meia_maratonainternacional.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2456 / 3696">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/meia_maratonainternacional.jpg' ) ); ?>" alt="Foto da 16ª Meia Maratona Internacional de BH" width="2456" height="3696" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-06-01">01/06/2025</time>
                                <h4>16ª MEIA MARATONA INTERNACIONAL DE BH - 2025</h4>
                                <p>Belo Horizonte, MG · 21 km</p>
                                <div class="timeline-results">
                                    <p class="timeline-result">30º lugar na categoria</p>
                                    <p class="timeline-result">195º lugar geral</p>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">12</span>
                            <?php /* FOTO 12 · Corrida Rocca · debora-corrida-rosa.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2994 / 4500">
                                <img data-tone="lift" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-corrida-rosa.jpg' ) ); ?>" alt="Débora Seixas correndo de camiseta rosa com árvores ao fundo" width="2994" height="4500" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-05-25">25/05/2025</time>
                                <h4>Corrida Rocca</h4>
                                <p>5 km</p>
                                <div class="timeline-results">
                                    <p class="timeline-result timeline-result--gold"><span aria-hidden="true">🏆</span> 1º lugar na faixa etária</p>
                                    <p class="timeline-result"><span aria-hidden="true">🏆</span> 7º lugar no geral feminino</p>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">11</span>
                            <?php /* FOTO 11 · IRON RUNNER BRASIL 2025 · debora-galeria-11.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2656 / 3984">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-galeria-11.jpg' ) ); ?>" alt="Débora Seixas correndo no asfalto" width="2656" height="3984" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-05-18">18/05/2025</time>
                                <h4>IRON RUNNER BRASIL 2025</h4>
                                <p>Mariana, MG · 24 km</p>
                                <div class="timeline-results">
                                    <p class="timeline-result"><span aria-hidden="true">🏆</span> 3º lugar na categoria</p>
                                    <p class="timeline-result"><span aria-hidden="true">🏆</span> 10º lugar no geral feminino</p>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">10</span>
                            <?php /* FOTO 10 · Brumadinho Trail Run · debora-galeria-10.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 3840 / 2560">
                                <img data-tone="lift" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-galeria-10.jpg' ) ); ?>" alt="Débora Seixas sorrindo com os braços abertos" width="3840" height="2560" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-04-13">13/04/2025</time>
                                <h4>Brumadinho Trail Run</h4>
                                <p>Brumadinho, MG · 14 km</p>
                                <p class="timeline-result"><span aria-hidden="true">🏆</span> 5º lugar no geral feminino</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">09</span>
                            <?php /* FOTO 09 · SMILE RUN · smile_run.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 3448 / 4592">
                                <img data-tone="soft-lift" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/smile_run.jpg' ) ); ?>" alt="Foto da Smile Run" width="3448" height="4592" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-04-06">06/04/2025</time>
                                <h4>SMILE RUN</h4>
                                <p>Belo Horizonte, MG · 5 km</p>
                                <div class="timeline-results">
                                    <p class="timeline-result"><span aria-hidden="true">🏆</span> 2º lugar entre os profissionais do CRO</p>
                                    <p class="timeline-result"><span aria-hidden="true">🏆</span> 3º lugar no geral feminino</p>
                                </div>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">08</span>
                            <?php /* FOTO 08 · Bota Pra Correr Olympikus · debora-galeria-08.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 1367 / 2048">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-galeria-08.jpg' ) ); ?>" alt="Débora Seixas com os braços erguidos" width="1367" height="2048" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-03-22">22/03/2025</time>
                                <h4>Bota Pra Correr Olympikus</h4>
                                <p>21 km</p>
                                <p class="timeline-result"><span aria-hidden="true">🏆</span> 4º lugar geral</p>
                            </div>
                        </li>
                        <li class="timeline-entry timeline-entry--podium">
                            <span class="timeline-number" aria-hidden="true">07</span>
                            <?php /* FOTO 07 · Cambotas Trail Fest · debora-galeria-07.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 3000 / 2000">
                                <img data-tone="depth" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-galeria-07.jpg' ) ); ?>" alt="Débora Seixas correndo na serra" width="3000" height="2000" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2025-02-15">15/02/2025</time>
                                <h4>Cambotas Trail Fest</h4>
                                <p>Barão de Cocais, MG · 17 km</p>
                                <div class="timeline-results">
                                    <p class="timeline-result"><span aria-hidden="true">🏆</span> 9º lugar no geral feminino</p>
                                    <p class="timeline-result"><span aria-hidden="true">🏆</span> 4º lugar na categoria de 31 a 40 anos</p>
                                </div>
                            </div>
                        </li>
                    </ol>
                </div>
                <div class="timeline-year">
                    <h3 id="trilha-2024">2024</h3>
                    <ol start="6" reversed role="list">
                        <li class="timeline-entry">
                            <span class="timeline-number" aria-hidden="true">06</span>
                            <?php /* FOTO 06 · MINAS RACE TRAIL RUN · debora-galeria-06.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 4000 / 2667">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-galeria-06.jpg' ) ); ?>" alt="Débora Seixas correndo entre as árvores" width="4000" height="2667" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2024-12-15">15/12/2024</time>
                                <h4>MINAS RACE TRAIL RUN</h4>
                                <p>Lagoa Santa, MG</p>
                            </div>
                        </li>
                        <li class="timeline-entry">
                            <span class="timeline-number" aria-hidden="true">05</span>
                            <?php /* FOTO 05 · Trail Desafio Brou Mariana 2024 · trailrun_2024.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 3000 / 2000">
                                <img data-tone="lift" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/trailrun_2024.jpg' ) ); ?>" alt="Foto do Trail Desafio Brou Mariana 2024" width="3000" height="2000" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2024-08-03">03/08/2024</time>
                                <h4>Trail Desafio Brou Mariana 2024</h4>
                                <p>Mariana, MG</p>
                            </div>
                        </li>
                    </ol>
                </div>
                <div class="timeline-year">
                    <h3 id="trilha-2023">2023</h3>
                    <ol start="4" reversed role="list">
                        <li class="timeline-entry">
                            <span class="timeline-number" aria-hidden="true">04</span>
                            <?php /* FOTO 04 · 98ª Corrida Internacional de São Silvestre · sao_silvestre.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2000 / 3000">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/sao_silvestre.jpg' ) ); ?>" alt="Foto da 98ª Corrida Internacional de São Silvestre" width="2000" height="3000" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2023-12-31">31/12/2023</time>
                                <h4>98ª Corrida Internacional de São Silvestre</h4>
                                <p>São Paulo, SP</p>
                            </div>
                        </li>
                        <li class="timeline-entry">
                            <span class="timeline-number" aria-hidden="true">03</span>
                            <?php /* FOTO 03 · Super Brou Espinhaço 2023 - TRAIL RUN · trail_run.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2667 / 4000">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/trail_run.jpg' ) ); ?>" alt="Foto da Super Brou Espinhaço 2023" width="2667" height="4000" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2023-11-04">04/11/2023</time>
                                <h4>Super Brou Espinhaço 2023 - TRAIL RUN</h4>
                                <p>Conceição do Mato Dentro, MG</p>
                            </div>
                        </li>
                        <li class="timeline-entry">
                            <span class="timeline-number" aria-hidden="true">02</span>
                            <?php /* FOTO 02 · FRAME RUN 2023 · debora-galeria-02.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 1600 / 2400">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-galeria-02.jpg' ) ); ?>" alt="Débora Seixas sorrindo durante a corrida" width="1600" height="2400" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2023-09-03">03/09/2023</time>
                                <h4>FRAME RUN 2023</h4>
                                <p>Belo Horizonte, MG</p>
                            </div>
                        </li>
                    </ol>
                </div>
                <div class="timeline-year">
                    <h3 id="trilha-2022">2022</h3>
                    <ol start="1" reversed role="list">
                        <li class="timeline-entry">
                            <span class="timeline-number" aria-hidden="true">01</span>
                            <?php /* FOTO 01 · I CORRIDA DA ODONTO · debora-passada-rosa.jpg · Atualize src, alt, width, height e a proporção no style. */ ?>
                            <div class="race-photo" style="--photo-ratio: 2669 / 4000">
                                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora-passada-rosa.jpg' ) ); ?>" alt="Débora Seixas sorrindo enquanto corre de camiseta rosa em uma rua arborizada" width="2669" height="4000" loading="lazy" decoding="async">
                            </div>
                            <div class="timeline-copy">
                                <time datetime="2022-10-12">12/10/2022</time>
                                <h4>I CORRIDA DA ODONTO</h4>
                                <p>Belo Horizonte, MG</p>
                            </div>
                        </li>
                    </ol>
                </div>
            </div>
        </section>
        <section id="agenda" class="next-race section reveal">
            <div>
                <h2 class="next-race-title">Meu próximo desafio<br>já tem <em>lugar aqui.</em></h2>
                <p>De <strong>11 a 15 de agosto de 2027</strong>, Passa Quatro (MG) recebe a 12ª edição da La Misión Brasil. É nas montanhas da Serra Fina que vou encarar meu próximo desafio.</p>
                <p class="next-race-sponsor">Busco marcas que queiram apoiar minha preparação e fazer parte dessa jornada, dos treinos à linha de chegada.<br>
                    <strong>Vamos conversar sobre patrocínio?</strong></p>
                <a class="button primary" href="https://wa.me/5531983794444" aria-label="Apoie meu próximo desafio pelo WhatsApp">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20.5 11.8a8.5 8.5 0 0 1-12.4 7.6L4 20.5l1.1-4A8.5 8.5 0 1 1 20.5 11.8Z"/>
                        <path d="M9.7 8.2 8.9 8a1.2 1.2 0 0 0-1.1 1.3c.2 3 3.5 6.3 6.5 6.8l.5-.1c1.5-.3 1.7-1 1.7-1l.2-.8-2.3-1.1-.9 1a6.7 6.7 0 0 1-2.9-2.8l.8-.9-1-2Z"/>
                    </svg>
                    Apoie meu próximo desafio
                </a>
            </div>
            <div class="race-ticket">
                <div class="ticket-top">
                    <span>PRÓXIMA PROVA</span>
                    <button class="brand ticket-brand" type="button" aria-label="Ampliar o cartão da La Misión Brasil" aria-pressed="false">DS<span>DÉBORA<br>SEIXAS</span></button>
                </div>
                <h3>La Misión Brasil</h3>
                <div class="ticket-info">
                    <div><span>LOCAL</span><strong>Passa Quatro, MG</strong></div>
                    <div><span>EDIÇÃO</span><strong>12ª</strong></div>
                    <div><span>DATA</span><strong>11 a 15 de agosto de 2027</strong></div>
                </div>
                <div class="ticket-bottom"><span class="barcode" aria-hidden="true"></span><a class="text-link" href="https://www.lamisionbrasil.com.br/a-prova/">Sobre a prova</a></div>
            </div>
        </section>
        <section id="galeria" class="section gallery reveal">
            <div class="journey-feature">
                <div class="journey-feature-copy">
                    <p class="eyebrow">04 / FORA DO CRONÔMETRO</p>
                    <h2 class="gallery-title">O que move <em>minha jornada.</em></h2>
                    <p>Meus treinos, minhas provas e os momentos que quero guardar na memória.</p>
                </div>
                <div class="journey-reel">
                    <div class="journey-video-gallery" id="journey-video-gallery" role="region" aria-label="Vídeos da minha trajetória" tabindex="0">
                        <?php /* VÍDEO · Débora Seixas correndo · debora_corredora2-web.mp4 · Capa debora_corredora2-capa.webp · Troque source, poster e o link. */ ?>
                        <video class="journey-video" width="540" height="960" controls muted loop playsinline preload="none" poster="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora_corredora2-capa.webp' ) ); ?>" aria-label="Débora Seixas correndo">
                            <source src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora_corredora2-web.mp4' ) ); ?>" type="video/mp4">
                            <a href="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora_corredora2-web.mp4' ) ); ?>">Abrir o vídeo</a>
                        </video>
                        <?php /* VÍDEO · O que move minha jornada, por Débora Seixas · debora_video-web.mp4 · Capa debora_video-capa.webp · Troque source, poster e o link. */ ?>
                        <video class="journey-video" width="540" height="960" controls muted loop playsinline preload="none" poster="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora_video-capa.webp' ) ); ?>" aria-label="O que move minha jornada, por Débora Seixas">
                            <source src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora_video-web.mp4' ) ); ?>" type="video/mp4">
                            <a href="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora_video-web.mp4' ) ); ?>">Abrir o vídeo</a>
                        </video>
                        <?php /* VÍDEO · Mais um momento da trajetória de Débora Seixas · debora_4-web.mp4 · Capa debora_4-capa.webp · Troque source, poster e o link. */ ?>
                        <video class="journey-video" width="540" height="960" controls muted loop playsinline preload="none" poster="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora_4-capa.webp' ) ); ?>" aria-label="Mais um momento da trajetória de Débora Seixas">
                            <source src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora_4-web.mp4' ) ); ?>" type="video/mp4">
                            <a href="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora_4-web.mp4' ) ); ?>">Abrir o vídeo</a>
                        </video>
                        <?php /* VÍDEO · Débora Seixas em movimento · debora_corredora3-web.mp4 · Capa debora_corredora3-capa.webp · Troque source, poster e o link. */ ?>
                        <video class="journey-video" width="540" height="960" controls muted loop playsinline preload="none" poster="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora_corredora3-capa.webp' ) ); ?>" aria-label="Débora Seixas em movimento">
                            <source src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora_corredora3-web.mp4' ) ); ?>" type="video/mp4">
                            <a href="<?php echo esc_url( get_theme_file_uri( 'assets/midia/debora_corredora3-web.mp4' ) ); ?>">Abrir o vídeo</a>
                        </video>
                    </div>
                    <div class="journey-reel-controls" hidden>
                        <button type="button" aria-controls="journey-video-gallery" aria-label="Vídeo anterior">←</button>
                        <button type="button" aria-controls="journey-video-gallery" aria-label="Próximo vídeo">→</button>
                    </div>
                </div>
            </div>
        </section>
        <?php /* FUNDO DO CONVITE · corrida_cro.webp · .sponsorship::before no CSS. */ ?>
        <section id="patrocinio" class="sponsorship section reveal">
            <div class="sponsor-top">
                <p class="eyebrow">JUNTOS, MAIS LONGE</p><a class="brand sponsor-brand" href="#inicio" aria-label="Débora Seixas, início">DS<span>DÉBORA<br>SEIXAS</span></a></div>
            <h2>Na minha jornada,<br>conto com quem<br><em>acredita.</em></h2>
            <div class="sponsor-bottom">
                <p><strong>Sua marca pode correr comigo.</strong> Apoie minha preparação e acompanhe minhas próximas provas, do asfalto às trilhas.</p><a class="button light" id="contact-open" href="<?php echo esc_url( debora_seixas_link( 'patrocinio' ) ); ?>">Converse comigo sobre patrocínio</a></div>
            <?php /* LOGO · mapin360-logo.png · Atualize a imagem, as dimensões e o link da marca. */ ?>
            <div class="partner-spaces"><span><strong class="partner-title">Patrocinadores</strong><br>Obrigada a quem corre comigo.</span><a class="partner-brand" href="https://mapin360.com/"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/mapin360-logo.png' ) ); ?>" alt="MAPIN 360º" width="300" height="102" loading="lazy"></a></div>
        </section>
    </main>
    <footer class="site-footer">
        <div class="footer-main">
            <div class="footer-identity">
                <a class="brand" href="#inicio" aria-label="Débora Seixas, início">DS<span>DÉBORA<br>SEIXAS</span></a>
                <p class="footer-motto">A cada chegada, levo comigo a vontade de correr mais longe.</p>
            </div>
            <address class="footer-links">
                <a href="https://www.instagram.com/deb.seixas/">
                    <span class="footer-contact-label"><svg class="footer-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor" stroke="none"/></svg> Instagram</span>
                    <span class="footer-contact-detail">@deb.seixas</span>
                </a>
                <a href="https://wa.me/5531983794444">
                    <span class="footer-contact-label"><svg class="footer-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 11.8a8.5 8.5 0 0 1-12.4 7.6L4 20.5l1.1-4A8.5 8.5 0 1 1 20.5 11.8Z"/><path d="M9.7 8.2 8.9 8a1.2 1.2 0 0 0-1.1 1.3c.2 3 3.5 6 6.3 6.5.8.1 1.5-.3 1.7-1l.2-.8-2.3-1.1-.9 1a6.7 6.7 0 0 1-2.9-2.8l.8-.9-1-2Z"/></svg> WhatsApp</span>
                    <span class="footer-contact-detail">(31) 98379-4444</span>
                </a>
            </address>
        </div>
        <div class="footer-bottom">
            <small>© <span id="year"><?php echo esc_html( wp_date( 'Y' ) ); ?></span> Débora Seixas</small>
            <div class="footer-meta-links">
                <a class="footer-credit" href="https://mapin360.com/">Criado por <strong>MAPIN 360</strong></a>
                <a class="footer-privacy" href="<?php echo esc_url( debora_seixas_link( 'privacidade' ) ); ?>">Política de Privacidade</a>
            </div>
            <a class="footer-top" href="#inicio">Voltar ao início <span aria-hidden="true">↑</span></a>
        </div>
    </footer>
    <?php /* FUNDO DO CONTATO · 11_10_26.webp · #contact-dialog no CSS. */ ?>
    <dialog id="contact-dialog" aria-labelledby="contact-title"><button class="close-dialog" aria-label="Fechar">×</button>
        <p class="eyebrow">VAMOS JUNTOS</p>
        <h2 id="contact-title">Vamos conversar<br>sobre patrocínio?</h2>
        <p>Quero conhecer sua proposta de patrocínio.</p>
        <a class="button primary" href="https://wa.me/5531983794444" aria-label="Vamos conversar? WhatsApp (31) 98379-4444">Vamos conversar?</a>
        <p>WhatsApp · (31) 98379-4444</p>
    </dialog>
