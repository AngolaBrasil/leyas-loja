<?php
/**
 * Modo catálogo: a loja mostra os produtos, mas sem carrinho nem checkout.
 * O cliente pede orçamento pelo formulário (página Atacado) ou WhatsApp.
 * Liga/desliga em "Cadastro Leyas" (topo da lista). Nada é apagado.
 *
 * @package Leyas_Complementos
 */

defined( 'ABSPATH' ) || exit;

/** Loja em modo catálogo? */
function leyas_modo_catalogo() {
	return 'yes' === get_option( 'leyas_modo_catalogo', 'no' );
}

/** Mostrar preço no modo catálogo? (padrão: esconder) */
function leyas_catalogo_mostra_preco() {
	return 'yes' === get_option( 'leyas_catalogo_preco', 'no' );
}

/** Link "Pedir orçamento" de um produto (formulário da página Atacado, ou WhatsApp, ou contato). */
function leyas_catalogo_link_orcamento( $product = null ) {
	$nome = $product ? $product->get_name() : '';
	$pag  = get_page_by_path( 'atacado' );
	if ( ! $pag ) {
		$pag = get_page_by_path( 'contato' );
	}
	if ( $pag ) {
		$url = get_permalink( $pag );
		return $nome ? add_query_arg( 'produto', rawurlencode( $nome ), $url ) : $url;
	}
	if ( function_exists( 'leyas_whatsapp_url' ) ) {
		$wa = leyas_whatsapp_url( 'Olá! Quero um orçamento' . ( $nome ? ' de: ' . $nome : '' ) );
		if ( $wa ) {
			return $wa;
		}
	}
	return home_url( '/' );
}

/** Link de WhatsApp para o produto, se houver número configurado. */
function leyas_catalogo_link_whatsapp( $product ) {
	if ( ! function_exists( 'leyas_whatsapp_url' ) ) {
		$n = preg_replace( '/\D/', '', (string) leyas_opt( 'whatsapp' ) );
		return $n ? 'https://wa.me/' . $n . '?text=' . rawurlencode( 'Olá! Quero um orçamento de: ' . $product->get_name() ) : '';
	}
	return leyas_whatsapp_url( 'Olá! Quero um orçamento de: ' . $product->get_name() . ' - ' . get_permalink( $product->get_id() ) );
}

/* ---------- Liga/desliga (admin) ---------- */
add_action( 'admin_post_leyas_modo_catalogo', function () {
	if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'leyas_modo_catalogo' ) ) {
		wp_die( 'Sem permissão.' );
	}
	update_option( 'leyas_modo_catalogo', ! empty( $_POST['ligar'] ) ? 'yes' : 'no' );
	update_option( 'leyas_catalogo_preco', ! empty( $_POST['preco'] ) ? 'yes' : 'no' );
	if ( function_exists( 'wc_delete_product_transients' ) ) {
		wc_delete_product_transients();
	}
	do_action( 'litespeed_purge_all' );
	wp_safe_redirect( add_query_arg( 'lc_msg', 'catalogo', admin_url( 'admin.php?page=leyas-cadastro' ) ) );
	exit;
} );

/** Caixa no topo do Cadastro Leyas. */
function leyas_catalogo_admin_box() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	$on = leyas_modo_catalogo();
	?>
	<form class="lc-catalogo <?php echo $on ? 'is-on' : ''; ?>" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="leyas_modo_catalogo">
		<?php wp_nonce_field( 'leyas_modo_catalogo' ); ?>
		<div>
			<b>Modo catálogo: <?php echo $on ? 'LIGADO' : 'desligado'; ?></b>
			<span><?php echo $on ? 'A loja mostra os produtos e o cliente pede orçamento. Carrinho e pagamento ficam desligados.' : 'A loja vende normalmente com carrinho e pagamento.'; ?></span>
		</div>
		<label><input type="checkbox" name="preco" value="1" <?php checked( leyas_catalogo_mostra_preco() ); ?>> Mostrar preços no catálogo</label>
		<?php if ( $on ) : ?>
			<button class="button" name="ligar" value="1">Salvar</button>
			<button class="button button-link-delete" name="desligar" value="1" onclick="return confirm('Desligar o modo catálogo? A loja volta a vender com carrinho. Confira antes se pagamento e frete estão configurados.');">Desligar (vender online)</button>
		<?php else : ?>
			<button class="button button-primary" name="ligar" value="1">Ligar modo catálogo</button>
		<?php endif; ?>
	</form>
	<?php
}

if ( ! leyas_modo_catalogo() ) {
	return;
}

/* ---------- Comportamento da loja no modo catálogo ---------- */
$leyas_cat_front = function () {
	return ! is_admin() || wp_doing_ajax();
};

add_filter( 'woocommerce_is_purchasable', function ( $p ) use ( $leyas_cat_front ) {
	return $leyas_cat_front() ? false : $p;
}, 99 );
add_filter( 'woocommerce_variation_is_purchasable', function ( $p ) use ( $leyas_cat_front ) {
	return $leyas_cat_front() ? false : $p;
}, 99 );

/* Preço escondido (só na loja; no painel continua aparecendo). */
add_filter( 'woocommerce_get_price_html', function ( $html, $product ) use ( $leyas_cat_front ) {
	if ( $leyas_cat_front() && ! leyas_catalogo_mostra_preco() ) {
		return '<span class="leyas-sob-consulta">Preço sob consulta</span>';
	}
	return $html;
}, 99, 2 );
add_filter( 'woocommerce_structured_data_product_offer', function ( $offer ) {
	return leyas_catalogo_mostra_preco() ? $offer : array();
} );

/* Botão do card vira "Pedir orçamento". */
add_filter( 'woocommerce_loop_add_to_cart_link', function ( $html, $product ) {
	return sprintf( '<a class="button leyas-btn-orcamento" href="%s">Pedir orçamento</a>', esc_url( get_permalink( $product->get_id() ) ) );
}, 99, 2 );

/* Página do produto: troca o "comprar" por orçamento, mostrando cores e capacidades. */
add_action( 'wp', function () {
	if ( ! is_product() ) {
		return;
	}
	remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_add_to_cart', 30 );
	add_action( 'woocommerce_single_product_summary', 'leyas_catalogo_bloco_produto', 30 );
} );

function leyas_catalogo_bloco_produto() {
	global $product;
	if ( ! $product ) {
		return;
	}
	echo '<div class="leyas-orc">';
	if ( $product->is_type( 'variable' ) ) {
		foreach ( $product->get_variation_attributes() as $attr => $values ) {
			$label = wc_attribute_label( $attr, $product );
			$names = array();
			if ( taxonomy_exists( $attr ) ) {
				foreach ( wc_get_product_terms( $product->get_id(), $attr, array( 'fields' => 'all' ) ) as $t ) {
					if ( in_array( $t->slug, $values, true ) ) {
						$hex     = function_exists( 'leyas_term_hex' ) ? leyas_term_hex( $t ) : '';
						$names[] = ( $hex ? '<i style="background:' . esc_attr( $hex ) . '"></i>' : '' ) . esc_html( $t->name );
					}
				}
			} else {
				$names = array_map( 'esc_html', $values );
			}
			if ( $names ) {
				printf( '<p class="leyas-orc-op"><b>%s:</b> <span>%s</span></p>', esc_html( $label ), implode( '</span> <span>', $names ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}
	}
	echo '<p class="leyas-orc-txt">Peça um orçamento com as quantidades. A Leyas responde com preço, frete e prazo.</p><div class="leyas-orc-ctas">';
	printf( '<a class="btn b-gr leyas-btn-orcamento" href="%s">Pedir orçamento</a>', esc_url( leyas_catalogo_link_orcamento( $product ) ) );
	$wa = leyas_catalogo_link_whatsapp( $product );
	if ( $wa ) {
		printf( '<a class="btn b-wa" href="%s" target="_blank" rel="noopener">Orçamento no WhatsApp</a>', esc_url( $wa ) );
	}
	echo '</div></div>';
}

/* Carrinho e checkout levam para o orçamento. */
add_action( 'template_redirect', function () {
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() ) && ! is_wc_endpoint_url( 'order-received' ) && ! is_wc_endpoint_url( 'order-pay' ) ) {
		wp_safe_redirect( leyas_catalogo_link_orcamento() );
		exit;
	}
} );
add_filter( 'woocommerce_add_to_cart_validation', '__return_false', 99 );

add_filter( 'body_class', function ( $c ) {
	$c[] = 'leyas-catalogo';
	return $c;
} );

add_action( 'wp_head', function () {
	echo '<style id="leyas-catalogo">.leyas-catalogo .cartbtn,.leyas-catalogo .mnav a[href*="carrinho"],.leyas-catalogo .mnav a[href*="cart"],.leyas-catalogo .pd-trust,.leyas-catalogo .frete-box,.leyas-catalogo .pd-b2b{display:none!important}'
		. '.leyas-sob-consulta{font-size:.95rem;font-weight:600;color:#40545e}'
		. '.leyas-orc{margin:18px 0;padding:18px;border:1px solid #dfe7ea;border-radius:12px;background:#f7fafb}'
		. '.leyas-orc-op{margin:0 0 10px}.leyas-orc-op span{display:inline-flex;align-items:center;gap:6px;margin:0 6px 6px 0;padding:4px 10px;border:1px solid #cfdade;border-radius:999px;background:#fff;font-size:.9rem}'
		. '.leyas-orc-op i{width:12px;height:12px;border-radius:50%;border:1px solid rgba(0,0,0,.2);display:inline-block}'
		. '.leyas-orc-txt{margin:6px 0 12px;color:#40545e}.leyas-orc-ctas{display:flex;flex-wrap:wrap;gap:10px}'
		. '</style>';
} );
