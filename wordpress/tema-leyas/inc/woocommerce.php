<?php
/**
 * Integração com o WooCommerce.
 *
 * @package Leyas
 */

defined( 'ABSPATH' ) || exit;

/* ---------- Carrinho no cabeçalho (atualiza sozinho via fragments) ---------- */
function leyas_cart_count_html() {
	$n = WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
	printf( '<span class="badge leyas-cart-count" aria-label="%1$s"%2$s>%3$d</span>', esc_attr( sprintf( _n( '%d item no carrinho', '%d itens no carrinho', $n, 'leyas' ), $n ) ), $n ? '' : ' hidden', (int) $n );
}
function leyas_cart_total_html() {
	echo '<span class="leyas-cart-total">' . ( WC()->cart ? wp_kses_post( WC()->cart->get_cart_subtotal() ) : '' ) . '</span>';
}
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	ob_start();
	leyas_cart_count_html();
	$fragments['span.leyas-cart-count'] = ob_get_clean();
	ob_start();
	leyas_cart_total_html();
	$fragments['span.leyas-cart-total'] = ob_get_clean();
	return $fragments;
} );

/* ---------- Grade de produtos ---------- */
add_filter( 'loop_shop_columns', function () { return 4; } );
add_filter( 'loop_shop_per_page', function () { return 16; } );
add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
} );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
/* O conteúdo da página "Loja" não aparece no topo da loja (evita restos de construtores de página). */
remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );

/* Preço de produto variável: "a partir de R$ X" em vez de faixa. */
add_filter( 'woocommerce_variable_price_html', function ( $html, $product ) {
	$min = $product->get_variation_price( 'min', true );
	$max = $product->get_variation_price( 'max', true );
	if ( '' === $min || $min === $max ) {
		return $html;
	}
	return '<span class="from">a partir de</span> ' . wc_price( $min );
}, 10, 2 );

/* Foto provisória por categoria enquanto o produto não tiver foto real. */
add_filter( 'woocommerce_placeholder_img_src', function ( $src ) {
	global $product;
	if ( $product instanceof WC_Product ) {
		$id    = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
		$slugs = wp_get_post_terms( $id, 'product_cat', array( 'fields' => 'slugs' ) );
		if ( ! is_wp_error( $slugs ) ) {
			// Subcategorias primeiro (mais específicas).
			usort( $slugs, function ( $a, $b ) { return strlen( $b ) - strlen( $a ); } );
			$fb = leyas_fallback_image_for_slugs( $slugs );
			if ( $fb ) {
				return $fb;
			}
		}
	}
	return $src;
} );

/* Bolinhas de cor de um produto variável (para o card). */
function leyas_product_color_terms( WC_Product $product ) {
	$tax = function_exists( 'leyas_swatch_taxonomy' ) ? leyas_swatch_taxonomy() : 'pa_cor';
	if ( ! $product->is_type( 'variable' ) || ! taxonomy_exists( $tax ) ) {
		return array();
	}
	$terms = wc_get_product_terms( $product->get_id(), $tax, array( 'fields' => 'all' ) );
	return is_wp_error( $terms ) ? array() : $terms;
}

/* Texto do botão no card. */
add_filter( 'woocommerce_product_add_to_cart_text', function ( $text, $product ) {
	if ( $product->is_type( 'variable' ) ) {
		return leyas_product_color_terms( $product ) ? 'Escolher cor' : 'Ver opções';
	}
	if ( $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) {
		return 'Adicionar';
	}
	return $text;
}, 10, 2 );

/* ---------- Página de produto ---------- */
remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
add_action( 'woocommerce_single_product_summary', 'leyas_single_extra', 35 );
function leyas_single_extra() {
	global $product;
	echo '<ul class="pd-trust"><li>Pix, cartão e boleto</li><li>Correios PAC e SEDEX, transportadoras e retirada</li><li>Compra segura</li></ul>';

	echo '<div class="box frete-box"><b>Calcular frete e prazo</b>';
	if ( shortcode_exists( 'virtuaria_correios_calculadora' ) ) {
		echo do_shortcode( '[virtuaria_correios_calculadora]' );
	} else {
		echo '<p class="small">Informe o CEP no carrinho para ver todas as opções de entrega com preço e prazo.</p>';
	}
	echo '</div>';

	$atacado = get_page_by_path( 'atacado' );
	$wa      = leyas_whatsapp_url( 'Olá! Tenho interesse no produto: ' . $product->get_name() . ' - ' . get_permalink( $product->get_id() ) );
	if ( $atacado || $wa ) {
		echo '<div class="pd-b2b"><span>Compra para empresa ou em grande volume?</span><div class="ctas">';
		if ( $atacado ) {
			printf( '<a class="btn b-ol" href="%s">Orçamento no atacado</a>', esc_url( add_query_arg( 'produto', rawurlencode( $product->get_name() ), get_permalink( $atacado ) ) ) );
		}
		if ( $wa ) {
			printf( '<a class="btn b-wa" href="%s" target="_blank" rel="noopener">WhatsApp</a>', esc_url( $wa ) );
		}
		echo '</div></div>';
	}
	if ( $product->get_sku() ) {
		// .product_meta .sku: o WooCommerce troca o código ao escolher a variação.
		echo '<p class="small product_meta sku-line">Código: <span class="sku">' . esc_html( $product->get_sku() ) . '</span></p>';
	}
}

/* Rótulo de estoque mais claro. */
add_filter( 'woocommerce_get_availability_text', function ( $text, $product ) {
	if ( $product->is_in_stock() && '' === $text ) {
		return '';
	}
	return $text;
}, 10, 2 );

/* Breadcrumb no padrão do tema. */
add_filter( 'woocommerce_breadcrumb_defaults', function ( $d ) {
	$d['delimiter']   = ' <span aria-hidden="true">›</span> ';
	$d['wrap_before'] = '<nav class="crumb" aria-label="Você está em">';
	$d['wrap_after']  = '</nav>';
	$d['home']        = 'Início';
	return $d;
} );

/* Mantém só o CSS geral do WooCommerce; a grade e o layout responsivo vêm do tema. */
add_filter( 'woocommerce_enqueue_styles', function ( $styles ) {
	unset( $styles['woocommerce-layout'], $styles['woocommerce-smallscreen'] );
	return $styles;
} );
