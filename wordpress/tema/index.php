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
    $debora_modelo = 'privacidade' === $debora_slug ? 'politica-de-privacidade' : $debora_slug;
    get_template_part( 'paginas/' . $debora_modelo . '/' . $debora_modelo );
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
