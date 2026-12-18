<?php
/**
 * Páginas (inclui Carrinho, Finalizar compra e Minha conta do WooCommerce).
 *
 * @package Leyas
 */

defined( 'ABSPATH' ) || exit;
get_header();
$is_wc_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );
while ( have_posts() ) :
	the_post();
	if ( $is_wc_page ) :
		?>
		<h1 class="h2 wc-title"><?php the_title(); ?></h1>
		<div class="wc-area"><?php the_content(); ?></div>
	<?php else : ?>
		<div class="page-hd"><h1 class="h2"><?php the_title(); ?></h1></div>
		<article class="sec prose entry"><?php the_content(); ?></article>
		<?php
	endif;
endwhile;
get_footer();
