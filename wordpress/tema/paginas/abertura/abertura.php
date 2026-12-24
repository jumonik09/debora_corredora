<?php defined( 'ABSPATH' ) || exit; ?>
<dialog class="site-opening" aria-label="Abertura do site">
        <div class="site-opening-composition">
            <div class="site-opening-photos" aria-hidden="true">
                <?php /* ABERTURA 01 · abertura/trilha.webp · Troque o src abaixo. */ ?>
                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/abertura/trilha.webp' ) ); ?>" alt="">
                <?php /* ABERTURA 02 · abertura/praia.webp · Troque o src abaixo. */ ?>
                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/abertura/praia.webp' ) ); ?>" alt="">
                <?php /* ABERTURA 03 · abertura/chegada.webp · Troque o src abaixo. */ ?>
                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/abertura/chegada.webp' ) ); ?>" alt="">
                <?php /* ABERTURA 04 · abertura/chuva.webp · Troque o src abaixo. */ ?>
                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/abertura/chuva.webp' ) ); ?>" alt="">
                <?php /* ABERTURA 05 · abertura/festival.webp · Troque o src abaixo. */ ?>
                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/abertura/festival.webp' ) ); ?>" alt="">
                <?php /* ABERTURA 06 · abertura/podio.webp · Troque o src abaixo. */ ?>
                <img src="<?php echo esc_url( get_theme_file_uri( 'assets/midia/abertura/podio.webp' ) ); ?>" alt="">
            </div>
            <p class="site-opening-name">Débora Seixas</p>
        </div>
        <button class="site-opening-skip" type="button" autofocus>Pular abertura</button>
    </dialog>
