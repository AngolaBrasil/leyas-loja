<?php
/**
 * Cabeçalho: barra de confiança, logo, busca de produtos, conta, carrinho e departamentos.
 *
 * @package Leyas
 */

defined( 'ABSPATH' ) || exit;
$wc        = class_exists( 'WooCommerce' );
$account   = $wc ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
$wa        = leyas_whatsapp_url( 'Olá! Vim pelo site da Leyas.' );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sr skip" href="#conteudo"><?php esc_html_e( 'Pular para o conteúdo', 'leyas' ); ?></a>
<div class="top"><div class="wrap">
	<?php
	$leyas_cat_top = function_exists( 'leyas_modo_catalogo' ) && leyas_modo_catalogo();
	$leyas_troca   = array( 'Compra 100% segura' => 'Orçamento sem compromisso', 'Pix, cartão e boleto' => 'Varejo e atacado' );
	foreach ( array( 'leyas_top_1', 'leyas_top_2', 'leyas_top_3' ) as $k ) :
		$frase = (string) leyas_mod( $k );
		if ( $leyas_cat_top && isset( $leyas_troca[ $frase ] ) ) {
			$frase = $leyas_troca[ $frase ];
		}
		?>
		<?php if ( $frase ) : ?><span><b>✓</b><?php echo esc_html( $frase ); ?></span><?php endif; ?>
	<?php endforeach; ?>
	<?php if ( $wa ) : ?><a href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"><b>WhatsApp</b>Fale com a gente</a><?php endif; ?>
</div></div>
<header class="hd">
	<div class="wrap hmain">
		<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> – início">
			<?php
			$logo_id = get_theme_mod( 'custom_logo' );
			if ( $logo_id ) {
				echo wp_get_attachment_image( $logo_id, 'medium', false, array( 'alt' => get_bloginfo( 'name' ) ) );
			} else {
				printf( '<img src="%s" alt="%s" width="48" height="64">', esc_url( leyas_img( 'leyas-logo.png' ) ), esc_attr( get_bloginfo( 'name' ) ) );
			}
			?>
		</a>
		<form class="search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php echo leyas_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<label class="sr" for="busca"><?php esc_html_e( 'Buscar produtos', 'leyas' ); ?></label>
			<input id="busca" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="Busque por sacos de lixo, detergente, copos...">
			<?php if ( $wc ) : ?><input type="hidden" name="post_type" value="product"><?php endif; ?>
			<button type="submit">Buscar</button>
		</form>
		<div class="acts">
			<a class="act acc-l" href="<?php echo esc_url( $account ); ?>"><?php echo leyas_icon( 'user', 24 ); // phpcs:ignore ?><span><b>Minha conta</b>Pedidos e dados</span></a>
			<?php if ( $wc ) : ?>
				<a class="act cartbtn" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					<?php echo leyas_icon( 'cart', 24 ); // phpcs:ignore ?>
					<?php leyas_cart_count_html(); ?>
					<span class="lbl"><b>Carrinho</b><span class="sub"><?php leyas_cart_total_html(); ?></span></span>
				</a>
			<?php endif; ?>
		</div>
	</div>
	<nav class="dep" aria-label="Departamentos"><div class="wrap">
		<?php if ( $wc ) : ?>
			<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php echo leyas_icon( 'menu' ); // phpcs:ignore ?>Todos os produtos</a>
		<?php endif; ?>
		<?php
		if ( has_nav_menu( 'departamentos' ) ) {
			wp_nav_menu( array( 'theme_location' => 'departamentos', 'container' => false, 'items_wrap' => '%3$s', 'depth' => 1, 'fallback_cb' => false, 'walker' => new Leyas_Flat_Walker() ) );
		} elseif ( $wc ) {
			leyas_default_departments();
		}
		$atacado = get_page_by_path( 'atacado' );
		if ( $atacado ) {
			printf( '<a class="of" href="%s">Comprar no atacado</a>', esc_url( get_permalink( $atacado ) ) );
		}
		?>
	</div></nav>
</header>
<main id="conteudo" class="wrap">
