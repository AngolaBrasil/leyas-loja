<?php
/**
 * Página não encontrada.
 *
 * @package Leyas
 */

defined( 'ABSPATH' ) || exit;
get_header();
?>
<div class="page-hd"><h1 class="h2">Página não encontrada</h1><p>O endereço pode ter mudado. Use a busca acima ou veja todos os produtos.</p>
<?php if ( class_exists( 'WooCommerce' ) ) : ?><div class="ctas mt"><a class="btn b-or" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">Ver produtos</a></div><?php endif; ?></div>
<?php
get_footer();
