<?php
/**
 * Funções auxiliares do tema.
 *
 * @package Leyas
 */

defined( 'ABSPATH' ) || exit;

/** Ícones de interface (navegação). Nada de ilustrações decorativas. */
function leyas_icon( $name, $size = 20 ) {
	$paths = array(
		'search' => 'M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14zM20 20l-4-4',
		'cart'   => 'M3 4h2l2.4 11h10.8L21 7H6.2M9 19.5h.01M17 19.5h.01',
		'user'   => 'M12 4a4 4 0 1 0 0 8 4 4 0 0 0 0-8zM4 21c1-4 4.5-6 8-6s7 2 8 6',
		'menu'   => 'M4 6h16M4 12h16M4 18h16',
		'chev'   => 'M9 6l6 6-6 6',
		'home'   => 'M3 11l9-7 9 7v10h-6v-6H9v6H3z',
	);
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	return sprintf(
		'<svg class="ic" width="%1$d" height="%1$d" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="%2$s"/></svg>',
		(int) $size,
		esc_attr( $paths[ $name ] )
	);
}

/** Opção do Personalizador com valor padrão. */
function leyas_mod( $key ) {
	$defaults = leyas_mod_defaults();
	return get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/** Número do WhatsApp: Personalizador do tema, ou a configuração do plugin Leyas Complementos. */
function leyas_whatsapp_number() {
	$n = preg_replace( '/\D/', '', (string) get_theme_mod( 'leyas_whatsapp', '' ) );
	if ( ! $n && function_exists( 'leyas_opt' ) ) {
		$n = preg_replace( '/\D/', '', (string) leyas_opt( 'whatsapp' ) );
	}
	return $n;
}

function leyas_whatsapp_url( $text ) {
	$n = leyas_whatsapp_number();
	return $n ? 'https://wa.me/' . rawurlencode( $n ) . '?text=' . rawurlencode( $text ) : '';
}

/** URL de imagem do tema. */
function leyas_img( $file ) {
	return get_template_directory_uri() . '/assets/img/' . ltrim( $file, '/' );
}

/** Foto provisória por categoria (usada até a Leyas cadastrar fotos reais). */
function leyas_fallback_image_for_slugs( array $slugs ) {
	$map = array(
		'sacos-coloridos'   => 'cat-coloridos.jpg',
		'sacos-pretos'      => 'p-saco-preto.jpg',
		'sacos-reforcados'  => 'p-saco-preto.jpg',
		'sacos-de-lixo'     => 'cat-sacos-lixo.jpg',
		'detergentes'       => 'p-detergente.jpg',
		'desinfetantes'     => 'p-detergente.jpg',
		'esponjas'          => 'p-esponja.jpg',
		'limpeza'           => 'cat-limpeza.jpg',
		'papel-higienico'   => 'p-papel.jpg',
		'papel-toalha'      => 'p-papel.jpg',
		'higiene'           => 'p-papel.jpg',
		'embalagens'        => 'cat-embalagens.jpg',
		'sacolas-plasticas' => 'cat-embalagens.jpg',
		'bobinas'           => 'cat-embalagens.jpg',
		'descartaveis'      => 'cat-descartaveis.jpg',
		'copos'             => 'cat-descartaveis.jpg',
		'pratos'            => 'cat-descartaveis.jpg',
	);
	foreach ( $slugs as $s ) {
		if ( isset( $map[ $s ] ) ) {
			return leyas_img( $map[ $s ] );
		}
	}
	return '';
}

/** Hex de um termo de cor: plugin Leyas Complementos, ou tabela padrão pelo nome. */
function leyas_color_hex( $term ) {
	if ( function_exists( 'leyas_term_hex' ) ) {
		$hex = leyas_term_hex( $term );
		if ( $hex ) {
			return $hex;
		}
	}
	$std = array( 'azul' => '#1E5BD8', 'vermelho' => '#D62828', 'amarelo' => '#F5C518', 'verde' => '#2E9E44', 'laranja' => '#F58B24', 'branco' => '#FFFFFF', 'preto' => '#141414', 'cinza' => '#8A8F94', 'marrom' => '#7A4B26', 'roxo' => '#6B3FA0' );
	return isset( $std[ $term->slug ] ) ? $std[ $term->slug ] : '';
}

/** Menu em links simples (<a>), sem <ul>/<li>, para as barras horizontais e o rodapé. */
class Leyas_Flat_Walker extends Walker_Nav_Menu {
	public function start_lvl( &$output, $depth = 0, $args = null ) {}
	public function end_lvl( &$output, $depth = 0, $args = null ) {}
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item    = $data_object;
		$classes = implode( ' ', array_map( 'sanitize_html_class', (array) $item->classes ) );
		$output .= sprintf(
			'<a href="%s" class="%s"%s>%s</a>',
			esc_url( $item->url ),
			esc_attr( $classes ),
			$item->target ? ' target="' . esc_attr( $item->target ) . '" rel="noopener"' : '',
			esc_html( $item->title )
		);
	}
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {}
}

/** Ordena categorias: ordem manual do painel (arrastar em Produtos > Categorias) e, empatando, a ordem padrão da Leyas. */
function leyas_sort_categories( array $terms ) {
	$pref = array( 'sacos-de-lixo', 'sacos-coloridos', 'embalagens', 'limpeza', 'descartaveis', 'higiene' );
	usort( $terms, function ( $a, $b ) use ( $pref ) {
		$oa = (int) get_term_meta( $a->term_id, 'order', true );
		$ob = (int) get_term_meta( $b->term_id, 'order', true );
		if ( $oa !== $ob ) {
			return $oa - $ob;
		}
		$pa = array_search( $a->slug, $pref, true );
		$pb = array_search( $b->slug, $pref, true );
		$pa = false === $pa ? 99 : $pa;
		$pb = false === $pb ? 99 : $pb;
		return $pa === $pb ? strcmp( $a->name, $b->name ) : $pa - $pb;
	} );
	return $terms;
}

/** Departamentos padrão (enquanto não houver menu "Departamentos"): categorias principais de produto. */
function leyas_default_departments() {
	$terms = get_terms( array(
		'taxonomy'   => 'product_cat',
		'parent'     => 0,
		'hide_empty' => false,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
		'number'     => 8,
	) );
	if ( is_wp_error( $terms ) ) {
		return;
	}
	foreach ( leyas_sort_categories( $terms ) as $t ) {
		printf( '<a href="%s">%s</a>', esc_url( get_term_link( $t ) ), esc_html( $t->name ) );
		if ( 'sacos-de-lixo' === $t->slug ) {
			$col = get_term_by( 'slug', 'sacos-coloridos', 'product_cat' );
			if ( $col ) {
				printf( '<a href="%s">%s</a>', esc_url( get_term_link( $col ) ), esc_html( $col->name ) );
			}
		}
	}
}
