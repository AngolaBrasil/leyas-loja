<?php
/**
 * Rodapé.
 *
 * @package Leyas
 */

defined( 'ABSPATH' ) || exit;
$wc = class_exists( 'WooCommerce' );
?>
</main>
<footer class="ft"><div class="wrap">
	<div class="cols">
		<div>
			<span class="flogo"><img src="<?php echo esc_url( leyas_img( 'leyas-logo.png' ) ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="54" height="72" loading="lazy"></span>
			<p class="ft-about"><?php echo esc_html( leyas_mod( 'leyas_about' ) ); ?></p>
		</div>
		<div><h4>Institucional</h4>
			<?php
			if ( has_nav_menu( 'rodape-inst' ) ) {
				wp_nav_menu( array( 'theme_location' => 'rodape-inst', 'container' => false, 'items_wrap' => '%3$s', 'depth' => 1, 'walker' => new Leyas_Flat_Walker() ) );
			} else {
				foreach ( array( 'sobre', 'contato', 'atacado' ) as $slug ) {
					$p = get_page_by_path( $slug );
					if ( $p ) {
						printf( '<a href="%s">%s</a>', esc_url( get_permalink( $p ) ), esc_html( get_the_title( $p ) ) );
					}
				}
			}
			?>
		</div>
		<div><h4>Minha conta</h4>
			<?php if ( $wc ) : ?>
				<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>">Minha conta</a>
				<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>">Meus pedidos</a>
				<a href="<?php echo esc_url( wc_get_cart_url() ); ?>">Carrinho</a>
			<?php endif; ?>
		</div>
		<div><h4>Políticas</h4>
			<?php
			if ( has_nav_menu( 'rodape-pol' ) ) {
				wp_nav_menu( array( 'theme_location' => 'rodape-pol', 'container' => false, 'items_wrap' => '%3$s', 'depth' => 1, 'walker' => new Leyas_Flat_Walker() ) );
			} else {
				if ( get_privacy_policy_url() ) {
					printf( '<a href="%s">Política de privacidade</a>', esc_url( get_privacy_policy_url() ) );
				}
				$refund = get_page_by_path( 'refund_returns' );
				if ( $refund && 'publish' === $refund->post_status ) {
					printf( '<a href="%s">%s</a>', esc_url( get_permalink( $refund ) ), esc_html( get_the_title( $refund ) ) );
				}
				if ( $wc && wc_get_page_id( 'terms' ) > 0 ) {
					printf( '<a href="%s">Termos e condições</a>', esc_url( get_permalink( wc_get_page_id( 'terms' ) ) ) );
				}
			}
			?>
		</div>
		<div><?php if ( ! ( function_exists( 'leyas_modo_catalogo' ) && leyas_modo_catalogo() ) ) : ?><h4>Pagamento</h4>
			<div class="pay"><?php foreach ( array_filter( array_map( 'trim', explode( ',', leyas_mod( 'leyas_pay' ) ) ) ) as $pay ) { echo '<span>' . esc_html( $pay ) . '</span>'; } ?></div>
			<?php endif; ?><h4 class="mt">Segurança</h4><div class="pay"><span>Site com SSL</span><span>LGPD</span></div>
		</div>
	</div>
	<div class="legal"><span><?php echo esc_html( leyas_mod( 'leyas_legal' ) ); ?></span><span>Desenvolvido por CONEKTAH | Potencial Bullets</span></div>
</div></footer>
<?php if ( $wc ) : ?>
<nav class="mnav" aria-label="Navegação rápida">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo leyas_icon( 'home' ); // phpcs:ignore ?>Início</a>
	<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php echo leyas_icon( 'menu' ); // phpcs:ignore ?>Produtos</a>
	<a href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php echo leyas_icon( 'cart' ); // phpcs:ignore ?>Carrinho</a>
	<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php echo leyas_icon( 'user' ); // phpcs:ignore ?>Conta</a>
</nav>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
