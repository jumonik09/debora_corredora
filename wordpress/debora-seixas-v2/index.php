<?php
defined( 'ABSPATH' ) || exit;
$debora_slug = debora_seixas_pagina();
$debora_classes = array(
    'inicio' => '',
    'patrocinio' => 'partnership-page',
    'privacidade' => 'partnership-page privacy-background',
);
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class( $debora_classes[ $debora_slug ] ?? '' ); ?>>
<?php
wp_body_open();
if ( $debora_slug ) {
    // Os arquivos HTML locais são os mesmos usados na prévia da Versão 2.
    $html = file_get_contents( __DIR__ . '/' . $debora_slug . '.html' );
    if ( preg_match( '~<body[^>]*>(.*?)</body>~is', $html, $partes ) ) {
        $corpo = preg_replace_callback(
            '~(src|poster|href)="(assets/midia/[^"]+)"~',
            static function ( $item ) {
                return $item[1] . '="' . esc_url( get_theme_file_uri( $item[2] ) ) . '"';
            },
            $partes[1]
        );
        foreach ( array( 'inicio', 'patrocinio', 'privacidade' ) as $pagina ) {
            $corpo = str_replace( 'href="' . $pagina . '.html"', 'href="' . esc_url( debora_seixas_link( $pagina ) ) . '"', $corpo );
        }
        echo $corpo;
    }
} else {
    ?>
    <main>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Voltar ao início</a>
        <?php if ( have_posts() ) : ?>
            <?php while ( have_posts() ) : the_post(); ?>
                <article <?php post_class(); ?>>
                    <h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
                    <?php the_content(); ?>
                </article>
            <?php endwhile; ?>
            <?php the_posts_pagination(); ?>
        <?php else : ?>
            <h1>Página não encontrada</h1>
        <?php endif; ?>
    </main>
    <?php
}
wp_footer();
?>
</body>
</html>
