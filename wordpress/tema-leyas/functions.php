<?php
/**
 * Tema Leyas Distribuidora – funções principais.
 *
 * @package Leyas
 */

defined( 'ABSPATH' ) || exit;

define( 'LEYAS_THEME_VERSION', '1.0.3' );

require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/setup-content.php';
if ( class_exists( 'WooCommerce' ) ) {
	require_once get_template_directory() . '/inc/woocommerce.php';
}

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'leyas', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo', array( 'height' => 128, 'width' => 96, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'woocommerce', array(
		'thumbnail_image_width' => 400,
		'single_image_width'    => 800,
		'product_grid'          => array( 'default_columns' => 4, 'default_rows' => 4, 'min_columns' => 2, 'max_columns' => 5 ),
	) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	register_nav_menus( array(
		'departamentos' => __( 'Departamentos (barra abaixo da busca)', 'leyas' ),
		'rodape-inst'   => __( 'Rodapé: Institucional', 'leyas' ),
		'rodape-pol'    => __( 'Rodapé: Políticas', 'leyas' ),
	) );
} );

add_action( 'wp_enqueue_scripts', function () {
	// Fontes Google (Montserrat títulos, Inter textos). Para hospedar localmente, troque esta URL por um arquivo em assets/fonts.
	wp_enqueue_style( 'leyas-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap', array(), null );
	wp_enqueue_style( 'leyas', get_template_directory_uri() . '/assets/css/leyas.css', array(), LEYAS_THEME_VERSION );
	wp_enqueue_script( 'leyas', get_template_directory_uri() . '/assets/js/leyas.js', array(), LEYAS_THEME_VERSION, array( 'strategy' => 'defer', 'in_footer' => true ) );
} );

add_filter( 'wp_resource_hints', function ( $urls, $relation ) {
	if ( 'preconnect' === $relation ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}, 10, 2 );

/* Favicon padrão = logo da Leyas, enquanto não houver "Ícone do site" definido. */
add_action( 'wp_head', function () {
	if ( ! has_site_icon() ) {
		echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/img/leyas-logo.png' ) . '">' . "\n";
	}
} );

/*
 * A página inicial usa sempre o modelo do tema (front-page.php), mesmo que a página
 * escolhida como inicial tenha sido montada antes com Elementor ou outro construtor.
 */
add_filter( 'template_include', function ( $template ) {
	if ( is_front_page() && ! is_home() && ! isset( $_GET['elementor-preview'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$front = locate_template( 'front-page.php' );
		if ( $front ) {
			return $front;
		}
	}
	return $template;
}, 9999 );

/*
 * Os estilos globais do Elementor (kit) mudam fontes e cores de títulos em todo o site.
 * Nas páginas do tema eles ficam desligados; páginas montadas no Elementor continuam iguais.
 */
add_filter( 'body_class', function ( $classes ) {
	if ( in_array( 'elementor-page', $classes, true ) && ! is_front_page() ) {
		return $classes;
	}
	return array_values( array_filter( $classes, function ( $c ) {
		return 0 !== strpos( $c, 'elementor-kit-' );
	} ) );
}, 99 );
