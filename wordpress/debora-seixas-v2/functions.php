<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'html5', array( 'script', 'style', 'gallery', 'caption' ) );
} );

// Apenas páginas públicas de primeiro nível podem assumir os modelos do portfólio.
function debora_seixas_destino( $slug ) {
    $page = get_page_by_path( $slug );
    if ( ! $page || 'publish' !== $page->post_status || '' !== $page->post_password ) {
        return 0;
    }
    if ( 'page' === get_option( 'show_on_front' ) &&
        in_array( (int) $page->ID, array( (int) get_option( 'page_on_front' ), (int) get_option( 'page_for_posts' ) ), true ) ) {
        return 0;
    }
    return (int) $page->ID;
}

function debora_seixas_link( $slug ) {
    if ( 'inicio' === $slug ) {
        return home_url( '/' );
    }
    $id = debora_seixas_destino( $slug );
    return $id ? get_permalink( $id ) : add_query_arg( 'debora_pagina', $slug, home_url( '/' ) );
}

function debora_seixas_pagina() {
    $pages = array( 'patrocinio', 'privacidade' );
    if ( is_front_page() && ! is_paged() && ! is_feed() ) {
        if ( is_page() && post_password_required() ) {
            return '';
        }
        // Registrar o parâmetro na consulta principal impede o reconhecimento da capa estática.
        $slug = isset( $_GET['debora_pagina'] ) && is_string( $_GET['debora_pagina'] )
            ? wp_unslash( $_GET['debora_pagina'] ) : '';
        return in_array( $slug, $pages, true ) ? $slug : 'inicio';
    }
    if ( is_page() ) {
        $page = get_queried_object();
        if ( $page instanceof WP_Post && in_array( $page->post_name, $pages, true ) &&
            debora_seixas_destino( $page->post_name ) === (int) $page->ID ) {
            return $page->post_name;
        }
    }
    return '';
}

// Cada tela tem seu endereço canônico, inclusive quando a capa é uma página fixa.
add_action( 'wp', function () {
    $slug = debora_seixas_pagina();
    if ( ! $slug ) {
        return;
    }
    remove_action( 'wp_head', 'rel_canonical' );
    add_action( 'wp_head', function () use ( $slug ) {
        echo '<link rel="canonical" href="' . esc_url( debora_seixas_link( $slug ) ) . '">' . "\n";
    } );
} );

// Os troféus do portfólio são caracteres locais, inclusive sem conexão externa.
add_action( 'wp', function () {
    if ( debora_seixas_pagina() ) {
        remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    }
} );

add_filter( 'pre_get_document_title', function ( $title ) {
    $data = debora_seixas_paginas();
    return $data[ debora_seixas_pagina() ]['title'] ?? $title;
} );

add_action( 'wp_head', function () {
    $data = debora_seixas_paginas();
    $slug = debora_seixas_pagina();
    if ( $slug ) {
        echo '<meta name="description" content="' . esc_attr( $data[ $slug ]['description'] ) . '">' . "\n";
    }
}, 1 );

add_action( 'wp_enqueue_scripts', function () {
    $slug = debora_seixas_pagina();
    if ( ! $slug ) {
        return;
    }
    if ( 'inicio' === $slug ) {
        add_action( 'wp_head', function () {
            echo '<link rel="preload" as="image" href="' . esc_url( 'https://deboraseixasrunning.com.br/wp-content/uploads/2026/12/primeira_foto_site-scaled.png' ) . '">' . "\n";
        }, 2 );
    }
    $fonts = 'https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap';
    wp_enqueue_style( 'debora-fonts', $fonts, array(), null );
    $common = 'assets/css/comum.css';
    wp_enqueue_style( 'debora-comum', get_theme_file_uri( $common ), array(), filemtime( get_theme_file_path( $common ) ) );
    $css = 'assets/css/' . $slug . '.css';
    wp_enqueue_style( 'debora-site', get_theme_file_uri( $css ), array( 'debora-comum' ), filemtime( get_theme_file_path( $css ) ) );
    if ( 'privacidade' !== $slug ) {
        $js = 'assets/js/' . $slug . '.js';
        wp_enqueue_script( 'debora-site', get_theme_file_uri( $js ), array(), filemtime( get_theme_file_path( $js ) ), true );
    }
} );

require_once __DIR__ . '/paginas.php';
