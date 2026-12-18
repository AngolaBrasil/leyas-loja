<?php
/**
 * Card de produto na grade (sobrescreve o template do WooCommerce).
 *
 * @package Leyas
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;
if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}
$link   = get_permalink( $product->get_id() );
$cats   = wc_get_product_terms( $product->get_id(), 'product_cat', array( 'fields' => 'all' ) );
$cat    = $cats ? end( $cats ) : null;
$colors = leyas_product_color_terms( $product );
?>
<li <?php wc_product_class( 'card', $product ); ?>>
	<?php $leyas_sem_preco = function_exists( 'leyas_modo_catalogo' ) && leyas_modo_catalogo() && ! leyas_catalogo_mostra_preco(); ?>
	<?php if ( $product->is_on_sale() && ! $leyas_sem_preco ) : ?>
		<span class="tag o">Oferta</span>
	<?php elseif ( $product->is_featured() ) : ?>
		<span class="tag">Mais vendido</span>
	<?php endif; ?>
	<a href="<?php echo esc_url( $link ); ?>" class="ph" tabindex="-1" aria-hidden="true"><?php echo $product->get_image( 'woocommerce_thumbnail', array( 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
	<?php if ( $cat ) : ?><span class="cat-l"><?php echo esc_html( $cat->name ); ?></span><?php endif; ?>
	<h3 class="woocommerce-loop-product__title"><a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $product->get_name() ); ?></a></h3>
	<div class="price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
	<?php if ( $colors ) : ?>
		<div class="dots" aria-label="<?php echo esc_attr( count( $colors ) . ' cores disponíveis' ); ?>">
			<?php foreach ( array_slice( $colors, 0, 7 ) as $t ) : ?>
				<i title="<?php echo esc_attr( $t->name ); ?>" style="background:<?php echo esc_attr( leyas_color_hex( $t ) ? leyas_color_hex( $t ) : '#ccc' ); ?>"></i>
			<?php endforeach; ?>
			<?php if ( count( $colors ) > 7 ) : ?><em>+<?php echo (int) ( count( $colors ) - 7 ); ?></em><?php endif; ?>
		</div>
	<?php endif; ?>
	<?php woocommerce_template_loop_add_to_cart(); ?>
</li>
