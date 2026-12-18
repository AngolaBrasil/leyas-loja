<?php
/**
 * Página inicial da loja.
 *
 * @package Leyas
 */

defined( 'ABSPATH' ) || exit;
get_header();
$wc       = class_exists( 'WooCommerce' );
$shop     = $wc ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$atacado  = get_page_by_path( 'atacado' );
$atac_url = $atacado ? get_permalink( $atacado ) : '';
$hero_id  = (int) leyas_mod( 'leyas_hero_image' );
$catalogo = function_exists( 'leyas_modo_catalogo' ) && leyas_modo_catalogo();
$cta_url  = leyas_mod( 'leyas_hero_cta_url' ) ? leyas_mod( 'leyas_hero_cta_url' ) : $shop;
$wa_b2b   = leyas_whatsapp_url( 'Olá! Quero comprar no atacado.' );
?>
<section class="hero">
	<?php
	if ( $hero_id ) {
		echo wp_get_attachment_image( $hero_id, 'full', false, array( 'fetchpriority' => 'high', 'loading' => 'eager', 'sizes' => '100vw' ) );
	} else {
		printf( '<img src="%s" alt="Rolos de sacos de lixo pretos e coloridos" width="820" height="480" fetchpriority="high">', esc_url( leyas_img( 'hero.jpg' ) ) );
	}
	?>
	<div class="txt">
		<span class="eyebrow"><?php echo esc_html( leyas_mod( 'leyas_hero_eyebrow' ) ); ?></span>
		<h1><?php echo esc_html( leyas_mod( 'leyas_hero_title' ) ); ?> <em><?php echo esc_html( leyas_mod( 'leyas_hero_em' ) ); ?></em></h1>
		<p><?php echo esc_html( leyas_mod( 'leyas_hero_text' ) ); ?></p>
		<div class="ctas">
			<a class="btn b-or" href="<?php echo esc_url( $cta_url ); ?>"><?php echo esc_html( ( $catalogo && 'Comprar agora' === leyas_mod( 'leyas_hero_cta' ) ) ? 'Ver produtos' : leyas_mod( 'leyas_hero_cta' ) ); ?> <?php echo leyas_icon( 'chev', 18 ); // phpcs:ignore ?></a>
			<?php if ( $atac_url ) : ?><a class="btn b-gh" href="<?php echo esc_url( $atac_url ); ?>">Comprar no atacado</a><?php endif; ?>
		</div>
		<?php if ( $catalogo ) : ?>
			<div class="trust"><span>Orçamento rápido</span><span>Atendimento no WhatsApp</span><span>Varejo e atacado</span></div>
		<?php else : ?>
			<div class="trust"><span>Pix na hora</span><span>Cartão parcelado</span><span>PAC, SEDEX e transportadoras</span></div>
		<?php endif; ?>
	</div>
</section>

<div class="benef">
	<?php if ( $catalogo ) : ?>
	<div><b>Peça seu orçamento</b>Escolha os produtos e as quantidades</div>
	<div><b>Resposta rápida</b>Preço, frete e prazo para o seu pedido</div>
	<div><b>Entrega ou retirada</b>Combinada no orçamento</div>
	<?php else : ?>
	<div><b>Pagamento via Pix</b>Rápido, prático e seguro</div>
	<div><b>Cartão de crédito</b>Parcelamento conforme o pagamento</div>
	<div><b>Diversas opções de frete</b>Correios, transportadoras e retirada</div>
	<?php endif; ?>
	<div><b>Atendimento especializado</b>Fale com a gente no WhatsApp</div>
	<div><b>Compre no atacado</b>Condições para empresas</div>
</div>

<?php
if ( $wc ) :
	$cats = get_terms( array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
		'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
	) );
	$cats = is_wp_error( $cats ) ? array() : array_values( array_filter( $cats, function ( $c ) { return 0 === (int) $c->parent || 'sacos-coloridos' === $c->slug; } ) );
	$cats = array_slice( leyas_sort_categories( $cats ), 0, 6 );
	if ( $cats ) :
		?>
<section class="sec">
	<div class="shd"><div><span class="kicker">Departamentos</span><h2>Compre por categoria</h2></div><a href="<?php echo esc_url( $shop ); ?>">Ver todos os produtos <?php echo leyas_icon( 'chev', 16 ); // phpcs:ignore ?></a></div>
	<div class="cats">
		<?php foreach ( $cats as $c ) : ?>
			<?php
			$thumb = (int) get_term_meta( $c->term_id, 'thumbnail_id', true );
			$src   = $thumb ? wp_get_attachment_image_url( $thumb, 'woocommerce_thumbnail' ) : leyas_fallback_image_for_slugs( array( $c->slug ) );
			?>
			<a class="cat" href="<?php echo esc_url( get_term_link( $c ) ); ?>">
				<div class="img"><?php if ( $src ) : ?><img src="<?php echo esc_url( $src ); ?>" alt="" loading="lazy"><?php endif; ?></div>
				<div class="lb"><?php echo esc_html( $c->name ); ?><?php echo leyas_icon( 'chev', 16 ); // phpcs:ignore ?></div>
			</a>
		<?php endforeach; ?>
	</div>
</section>
		<?php
	endif;
	$ids = wc_get_products( array( 'featured' => true, 'limit' => 5, 'status' => 'publish', 'return' => 'ids', 'visibility' => 'catalog' ) );
	if ( ! $ids ) {
		$ids = wc_get_products( array( 'limit' => 5, 'status' => 'publish', 'return' => 'ids', 'orderby' => 'popularity', 'visibility' => 'catalog' ) );
	}
	if ( $ids ) :
		?>
<section class="sec">
	<div class="shd"><div><span class="kicker">Os favoritos dos clientes</span><h2>Destaques da loja</h2></div><a href="<?php echo esc_url( $shop ); ?>">Ver todos <?php echo leyas_icon( 'chev', 16 ); // phpcs:ignore ?></a></div>
	<?php echo do_shortcode( '[products ids="' . esc_attr( implode( ',', $ids ) ) . '" columns="5" orderby="post__in"]' ); ?>
</section>
		<?php
	endif;
	$col = get_term_by( 'slug', 'sacos-coloridos', 'product_cat' );
	if ( $col ) :
		$cores = array( array( '#1E5BD8', 'Azul', 'Papel e papelão' ), array( '#D62828', 'Vermelho', 'Plástico' ), array( '#F5C518', 'Amarelo', 'Metal' ), array( '#2E9E44', 'Verde', 'Vidro' ), array( '#F58B24', 'Laranja', 'Resíduos perigosos' ), array( '#FFFFFF', 'Branco', 'Serviços de saúde*' ), array( '#141414', 'Preto', 'Rejeito comum' ) );
		?>
<section class="sec coleta">
	<div class="im"><img src="<?php echo esc_url( leyas_img( 'cat-coloridos.jpg' ) ); ?>" alt="Sacos de lixo coloridos para coleta seletiva" loading="lazy"></div>
	<div class="tx">
		<span class="kicker">Um produto, várias cores</span><h2>Sacos coloridos para coleta seletiva</h2>
		<p>Escolha a cor e a capacidade na mesma página. Cada cor ajuda a separar um tipo de resíduo em empresas, condomínios e escolas.</p>
		<div class="legend">
			<?php foreach ( $cores as $c ) : ?>
				<div><i style="background:<?php echo esc_attr( $c[0] ); ?>"></i><span><b><?php echo esc_html( $c[1] ); ?></b> <small><?php echo esc_html( $c[2] ); ?></small></span></div>
			<?php endforeach; ?>
		</div>
		<a class="btn b-gr" href="<?php echo esc_url( get_term_link( $col ) ); ?>">Escolher cores <?php echo leyas_icon( 'chev', 18 ); // phpcs:ignore ?></a>
		<p class="small">*Confira a norma aplicável ao seu estabelecimento.</p>
	</div>
</section>
	<?php endif; ?>
<?php endif; ?>

<section class="sec seg">
	<div>
		<span class="kicker kicker-l">Atacado e B2B</span>
		<h2>Fornecedor para o seu negócio</h2>
		<p>Compra com CNPJ, volumes grandes, entrega programada e atendimento dedicado para quem compra todo mês.</p>
		<div class="chips-s"><?php foreach ( array( 'Condomínios', 'Restaurantes', 'Clínicas e hospitais', 'Escolas', 'Supermercados', 'Empresas de limpeza', 'Revendedores' ) as $s ) { echo '<span>' . esc_html( $s ) . '</span>'; } ?></div>
	</div>
	<div class="ctas">
		<?php if ( $atac_url ) : ?><a class="btn b-or" href="<?php echo esc_url( $atac_url ); ?>">Solicitar orçamento</a><?php endif; ?>
		<?php if ( $wa_b2b ) : ?><a class="btn b-wa" href="<?php echo esc_url( $wa_b2b ); ?>" target="_blank" rel="noopener">WhatsApp empresarial</a><?php endif; ?>
	</div>
</section>

<?php if ( ! $catalogo ) : ?>
<section class="sec">
	<div class="shd"><div><span class="kicker">Entrega</span><h2>Escolha como receber</h2></div></div>
	<div class="ship">
		<div><b>Correios PAC</b><small>Econômico, para todo o Brasil</small></div>
		<div><b>Correios SEDEX</b><small>Expresso, quando você tem pressa</small></div>
		<div><b>Transportadoras</b><small>Ideal para volumes grandes e fardos</small></div>
		<div><b>Entrega regional</b><small>Frota própria na região da Leyas</small></div>
		<div><b>Retirada no local</b><small>Sem custo de frete</small></div>
	</div>
	<p class="small mt">Preço e prazo de cada opção aparecem ao informar o CEP no produto ou no carrinho.</p>
</section>
<?php endif; ?>

<?php if ( shortcode_exists( 'leyas_newsletter' ) ) : ?>
<section class="sec news">
	<div><h2 class="h3">Receba ofertas e novidades</h2><p class="small">Promoções para casa e empresa, sem excesso de e-mails.</p></div>
	<div class="news-f"><?php echo do_shortcode( '[leyas_newsletter]' ); ?></div>
</section>
<?php endif; ?>
<?php
get_footer();
