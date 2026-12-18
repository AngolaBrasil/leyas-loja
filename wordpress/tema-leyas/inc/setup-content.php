<?php
/**
 * Conteúdo inicial criado ao ativar o tema (uma única vez, nada é apagado):
 * páginas Atacado, Contato e Sobre, e a página inicial estática.
 *
 * @package Leyas
 */

defined( 'ABSPATH' ) || exit;

function leyas_ensure_page( $slug, $title, $content ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return (int) $page->ID;
	}
	return (int) wp_insert_post( array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_name'    => $slug,
		'post_title'   => $title,
		'post_content' => $content,
	) );
}

function leyas_setup_content() {
	if ( get_option( 'leyas_theme_setup_done' ) ) {
		return;
	}
	leyas_ensure_page( 'atacado', 'Comprar no atacado', "<!-- wp:shortcode -->\n[leyas_orcamento_atacado tipo=\"atacado\"]\n<!-- /wp:shortcode -->" );
	leyas_ensure_page( 'contato', 'Contato', "<!-- wp:paragraph -->\n<p>Fale com a Leyas pelo WhatsApp ou pelo formulário abaixo. Respondemos em horário comercial.</p>\n<!-- /wp:paragraph -->\n\n<!-- wp:shortcode -->\n[leyas_orcamento_atacado tipo=\"contato\"]\n<!-- /wp:shortcode -->" );
	leyas_ensure_page( 'sobre', 'Sobre a Leyas', "<!-- wp:paragraph -->\n<p>[Texto institucional pendente: história, região atendida, diferenciais. Enviar pela Leyas.]</p>\n<!-- /wp:paragraph -->" );
	$home = leyas_ensure_page( 'inicio', 'Início', '' );
	if ( 'page' !== get_option( 'show_on_front' ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home );
	}
	update_option( 'leyas_theme_setup_done', LEYAS_THEME_VERSION );
}
add_action( 'after_switch_theme', 'leyas_setup_content' );
