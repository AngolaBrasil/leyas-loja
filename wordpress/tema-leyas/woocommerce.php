<?php
/**
 * Moldura das páginas do WooCommerce (loja, categoria, produto, busca).
 *
 * @package Leyas
 */

defined( 'ABSPATH' ) || exit;
get_header();
woocommerce_breadcrumb();
if ( is_product_taxonomy() || is_shop() ) {
	echo '<div class="shop-hd">';
	echo '<h1 class="h2">' . esc_html( woocommerce_page_title( false ) ) . '</h1>';
	do_action( 'woocommerce_archive_description' );
	echo '</div>';
	add_filter( 'woocommerce_show_page_title', '__return_false' );
}
echo '<div class="wc-area">';
woocommerce_content();
echo '</div>';
get_footer();
