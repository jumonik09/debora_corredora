<?php defined( 'ABSPATH' ) || exit; ?>

    <a class="skip" href="#conteudo">Pular para o conteúdo</a>
    <header class="header" id="inicio">
        <a class="brand" href="<?php echo esc_url( debora_seixas_link( 'inicio' ) ); ?>" aria-label="Débora Seixas, início">DS<span>DÉBORA<br>SEIXAS</span><i></i></a>
        <a class="partnership-home" href="<?php echo esc_url( debora_seixas_link( 'inicio' ) ); ?>">Voltar ao início</a>
    </header>
    <main id="conteudo" tabindex="-1">
        <section class="partnership-hero section" aria-labelledby="partnership-title">
            <div class="partnership-copy">
                <h1 id="partnership-title">Patrocine minha jornada</h1>
                <p>Meu próximo objetivo é representar Conceição do Mato Dentro na <strong>12ª La Misión Brasil</strong>, de <strong>11 a 15 de agosto de 2027</strong>, em Passa Quatro (MG).</p>
                <p>Busco marcas para apoiar minha preparação e minha participação nessa corrida de montanha na Serra Fina.</p>
                <div class="partnership-actions">
                    <a class="button primary" href="https://wa.me/5531983794444?text=Ol%C3%A1%2C%20D%C3%A9bora%21%20Gostaria%20de%20conversar%20sobre%20patroc%C3%ADnio.">Conversar pelo WhatsApp</a>
                    <a class="button partnership-secondary" href="https://www.instagram.com/deb.seixas/">Instagram</a>
                </div>
            </div>
            <div class="partnership-visual">
                <div id="fotos-patrocinio" class="partnership-slides" role="group" aria-label="Fotos da trajetória de Débora">
                    <?php /* PATROCÍNIO · CARROSSEL 01 · abertura/praia.webp · Troque o src abaixo. */ ?>
                    <img class="partnership-photo" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/abertura/praia.webp' ) ); ?>" alt="Débora Seixas correndo na praia">
                    <?php /* PATROCÍNIO · CARROSSEL 02 · abertura/chuva.webp · Troque o src abaixo. */ ?>
                    <img class="partnership-photo" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/abertura/chuva.webp' ) ); ?>" alt="Corrida sob chuva" hidden>
                    <?php /* PATROCÍNIO · CARROSSEL 03 · traill_itabirito.webp · Troque o src abaixo. */ ?>
                    <img class="partnership-photo" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/traill_itabirito.webp' ) ); ?>" alt="Registro da corrida de trilha em Itabirito" hidden>
                    <?php /* PATROCÍNIO · CARROSSEL 04 · espinhaco_2025.webp · Troque o src abaixo. */ ?>
                    <img class="partnership-photo" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/espinhaco_2025.webp' ) ); ?>" alt="Registro da corrida no Espinhaço em 2025" hidden>
                    <?php /* PATROCÍNIO · CARROSSEL 05 · festival_mountain_2lugar.webp · Troque o src abaixo. */ ?>
                    <img class="partnership-photo" src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/festival_mountain_2lugar.webp' ) ); ?>" alt="Registro do segundo lugar no Festival Mountain" hidden>
                </div>
                <button type="button" class="slides-toggle" aria-controls="fotos-patrocinio" hidden>Pausar fotos</button>
            </div>
        </section>
        <section class="partnership-brands section" aria-labelledby="partnership-brands-title">
            <div>
                <h2 id="partnership-brands-title">Marcas que me patrocinam</h2>
                <p class="partnership-invite">Sua marca pode ser a próxima a correr comigo.</p>
            </div>
            <?php /* LOGO · mapin360-logo.png · Atualize a imagem, as dimensões e o link da marca. */ ?>
            <a class="partnership-logo" href="https://mapin360.com/"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/mapin360-logo.png' ) ); ?>" alt="MAPIN 360º" width="300" height="102"></a>
        </section>
    </main>
    <footer class="site-footer partnership-footer">
        <div class="footer-bottom">
            <small>© <span id="year"><?php echo esc_html( wp_date( 'Y' ) ); ?></span> Débora Seixas</small>
            <div class="footer-meta-links">
                <a class="footer-credit" href="https://mapin360.com/">Criado por <strong>MAPIN 360</strong></a>
                <a class="footer-privacy" href="<?php echo esc_url( debora_seixas_link( 'privacidade' ) ); ?>">Política de Privacidade</a>
            </div>
            <a class="footer-top" href="<?php echo esc_url( debora_seixas_link( 'inicio' ) ); ?>">Voltar ao início</a>
        </div>
    </footer>
