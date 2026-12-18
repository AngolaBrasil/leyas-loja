<?php
/**
 * Cadastro Leyas: tela simples para cadastrar e editar produtos (simples ou com cor × capacidade).
 * Salva como produto normal do WooCommerce.
 *
 * @package Leyas_Complementos
 */

defined( 'ABSPATH' ) || exit;

const LEYAS_CAD_CAP  = 'edit_products';
const LEYAS_CAD_SLUG = 'leyas-cadastro';

add_action( 'admin_menu', function () {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}
	add_menu_page( 'Cadastro Leyas', 'Cadastro Leyas', LEYAS_CAD_CAP, LEYAS_CAD_SLUG, 'leyas_cad_render', 'dashicons-products', 55.4 );
} );

/* Atalho na lista de produtos do WooCommerce. */
add_filter( 'post_row_actions', function ( $actions, $post ) {
	if ( 'product' === $post->post_type && current_user_can( LEYAS_CAD_CAP ) ) {
		$actions = array( 'leyas_cad' => '<a href="' . esc_url( leyas_cad_url( array( 'id' => $post->ID ) ) ) . '">Editar no Cadastro fácil</a>' ) + $actions;
	}
	return $actions;
}, 10, 2 );

function leyas_cad_url( $args = array() ) {
	return add_query_arg( array_merge( array( 'page' => LEYAS_CAD_SLUG ), $args ), admin_url( 'admin.php' ) );
}

/** Taxonomias usadas na grade. */
function leyas_cad_tax_cor() {
	return function_exists( 'leyas_swatch_taxonomy' ) ? leyas_swatch_taxonomy() : 'pa_cor';
}
function leyas_cad_tax_cap() {
	return 'pa_capacidade';
}

/** Garante que os atributos globais Cor e Capacidade existem. */
function leyas_cad_ensure_attributes() {
	foreach ( array( 'cor' => 'Cor', 'capacidade' => 'Capacidade' ) as $slug => $label ) {
		if ( ! taxonomy_exists( 'pa_' . $slug ) && function_exists( 'wc_create_attribute' ) && ! wc_attribute_taxonomy_id_by_name( $slug ) ) {
			wc_create_attribute( array( 'name' => $label, 'slug' => $slug, 'type' => 'select', 'order_by' => 'menu_order', 'has_archives' => false ) );
			register_taxonomy( 'pa_' . $slug, array( 'product' ), array( 'hierarchical' => false, 'show_ui' => false, 'query_var' => true, 'rewrite' => false ) );
		}
	}
}

function leyas_cad_terms( $tax ) {
	if ( ! taxonomy_exists( $tax ) ) {
		return array();
	}
	$terms = get_terms( array( 'taxonomy' => $tax, 'hide_empty' => false, 'orderby' => 'meta_value_num', 'meta_key' => 'order' ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
	if ( is_wp_error( $terms ) || ! $terms ) {
		$terms = get_terms( array( 'taxonomy' => $tax, 'hide_empty' => false ) );
	}
	return is_wp_error( $terms ) ? array() : $terms;
}

/* ------------------------------------------------------------------ *
 * Scripts e estilos só nesta tela
 * ------------------------------------------------------------------ */
add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( 'toplevel_page_' . LEYAS_CAD_SLUG !== $hook ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'leyas-cadastro', LEYAS_COMP_URL . 'assets/leyas-cadastro.css', array(), LEYAS_COMP_VERSION );
	wp_enqueue_script( 'leyas-cadastro', LEYAS_COMP_URL . 'assets/leyas-cadastro.js', array( 'jquery' ), LEYAS_COMP_VERSION, true );
} );

/* ------------------------------------------------------------------ *
 * Tela
 * ------------------------------------------------------------------ */
function leyas_cad_render() {
	if ( ! current_user_can( LEYAS_CAD_CAP ) ) {
		wp_die( 'Sem permissão.' );
	}
	$view = isset( $_GET['id'] ) || isset( $_GET['novo'] ) ? 'form' : 'lista'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	echo '<div class="wrap leyas-cad">';
	leyas_cad_notice();
	if ( 'form' === $view ) {
		leyas_cad_render_form( isset( $_GET['id'] ) ? absint( $_GET['id'] ) : 0 ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	} else {
		leyas_cad_render_list();
	}
	echo '</div>';
}

function leyas_cad_notice() {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	if ( isset( $_GET['salvo'] ) ) {
		$st = sanitize_key( wp_unslash( $_GET['salvo'] ) );
		echo '<div class="lc-alert lc-alert--ok">' . ( 'publish' === $st ? 'Produto publicado. Já aparece na loja.' : 'Rascunho salvo. Ele só aparece na loja depois de publicado.' ) . '</div>';
	}
	if ( isset( $_GET['lc_msg'] ) && 'catalogo' === $_GET['lc_msg'] ) {
		echo '<div class="lc-alert lc-alert--ok">Modo catálogo ' . ( function_exists( 'leyas_modo_catalogo' ) && leyas_modo_catalogo() ? 'ligado.' : 'desligado.' ) . '</div>';
	}
	if ( isset( $_GET['erro'] ) ) {
		echo '<div class="lc-alert lc-alert--err">' . esc_html( sanitize_text_field( wp_unslash( $_GET['erro'] ) ) ) . '</div>';
	}
	// phpcs:enable
}

function leyas_cad_render_list() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$busca  = isset( $_GET['busca'] ) ? sanitize_text_field( wp_unslash( $_GET['busca'] ) ) : '';
	$args   = array( 'limit' => 200, 'status' => array( 'publish', 'draft', 'pending', 'private' ), 'orderby' => 'date', 'order' => 'DESC' );
	if ( $busca ) {
		$args['s'] = $busca;
	}
	$items  = wc_get_products( $args );
	$counts = array( 'publish' => 0, 'draft' => 0 );
	foreach ( $items as $p ) {
		$k = 'publish' === $p->get_status() ? 'publish' : 'draft';
		$counts[ $k ]++;
	}
	?>
	<div class="lc-head">
		<div>
			<h1>Cadastro de produtos</h1>
			<p class="lc-sub"><?php echo (int) $counts['publish']; ?> publicados · <?php echo (int) $counts['draft']; ?> rascunhos. Clique num produto para editar.</p>
		</div>
		<a class="lc-btn lc-btn--main" href="<?php echo esc_url( leyas_cad_url( array( 'novo' => 1 ) ) ); ?>">+ Novo produto</a>
	</div>
	<?php if ( function_exists( 'leyas_catalogo_admin_box' ) ) { leyas_catalogo_admin_box(); } ?>
	<form class="lc-search" method="get">
		<input type="hidden" name="page" value="<?php echo esc_attr( LEYAS_CAD_SLUG ); ?>">
		<input type="search" name="busca" value="<?php echo esc_attr( $busca ); ?>" placeholder="Buscar produto pelo nome ou código">
		<button class="lc-btn">Buscar</button>
		<div class="lc-filter" role="group" aria-label="Filtrar">
			<button type="button" class="is-on" data-f="all">Todos</button><button type="button" data-f="draft">Rascunhos</button><button type="button" data-f="publish">Publicados</button>
		</div>
	</form>
	<?php if ( ! $items ) : ?>
		<div class="lc-empty">Nenhum produto encontrado. <a href="<?php echo esc_url( leyas_cad_url( array( 'novo' => 1 ) ) ); ?>">Cadastre o primeiro.</a></div>
	<?php else : ?>
	<div class="lc-grid">
		<?php
		foreach ( $items as $p ) :
			$st     = 'publish' === $p->get_status() ? 'publish' : 'draft';
			$demo   = false !== strpos( $p->get_short_description() . $p->get_description(), '[DEMO' );
			$colors = array();
			if ( $p->is_type( 'variable' ) && taxonomy_exists( leyas_cad_tax_cor() ) ) {
				$colors = wc_get_product_terms( $p->get_id(), leyas_cad_tax_cor(), array( 'fields' => 'all' ) );
			}
			$GLOBALS['product'] = $p; // Para a foto provisória do tema.
			?>
			<a class="lc-card" data-st="<?php echo esc_attr( $st ); ?>" href="<?php echo esc_url( leyas_cad_url( array( 'id' => $p->get_id() ) ) ); ?>">
				<span class="lc-card__img"><?php echo $p->get_image( 'woocommerce_thumbnail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="lc-badges">
					<span class="lc-badge lc-badge--<?php echo esc_attr( $st ); ?>"><?php echo 'publish' === $st ? 'Publicado' : 'Rascunho'; ?></span>
					<?php if ( $demo ) : ?><span class="lc-badge lc-badge--demo">Dados de exemplo</span><?php endif; ?>
					<?php if ( ! $p->get_image_id() ) : ?><span class="lc-badge lc-badge--warn">Sem foto real</span><?php endif; ?>
				</span>
				<span class="lc-card__name"><?php echo esc_html( $p->get_name() ); ?></span>
				<span class="lc-card__price"><?php echo wp_kses_post( $p->get_price_html() ? $p->get_price_html() : 'Sem preço' ); ?></span>
				<?php if ( $colors ) : ?>
					<span class="lc-dots"><?php foreach ( $colors as $t ) { printf( '<i style="background:%s" title="%s"></i>', esc_attr( leyas_term_hex( $t ) ? leyas_term_hex( $t ) : '#ccc' ), esc_attr( $t->name ) ); } ?></span>
				<?php endif; ?>
				<span class="lc-card__edit">Editar →</span>
			</a>
		<?php endforeach; ?>
	</div>
	<?php endif; ?>
	<?php
	unset( $GLOBALS['product'] );
}

/** Dados do produto para o formulário (novo ou existente). */
function leyas_cad_product_data( $id ) {
	$d = array(
		'id' => 0, 'nome' => '', 'categoria' => 0, 'resumo' => '', 'detalhes' => '', 'imagem' => 0, 'imagem_url' => '', 'galeria' => array(),
		'tipo' => 'simples', 'preco' => '', 'promo' => '', 'estoque' => 'instock', 'qtd' => '', 'peso' => '', 'comp' => '', 'larg' => '', 'alt' => '',
		'sku' => '', 'status' => 'draft', 'grade' => array(), 'link' => '',
	);
	$p = $id ? wc_get_product( $id ) : null;
	if ( ! $p ) {
		return $d;
	}
	$cats = $p->get_category_ids();
	$d    = array_merge( $d, array(
		'id'         => $p->get_id(),
		'nome'       => $p->get_name(),
		'categoria'  => $cats ? (int) end( $cats ) : 0,
		'resumo'     => wp_strip_all_tags( $p->get_short_description() ),
		'detalhes'   => $p->get_description(),
		'imagem'     => (int) $p->get_image_id(),
		'imagem_url' => $p->get_image_id() ? wp_get_attachment_image_url( $p->get_image_id(), 'medium' ) : '',
		'galeria'    => array_map( 'intval', $p->get_gallery_image_ids() ),
		'tipo'       => $p->is_type( 'variable' ) ? 'cores' : 'simples',
		'preco'      => $p->get_regular_price(),
		'promo'      => $p->get_sale_price(),
		'estoque'    => $p->get_stock_status(),
		'qtd'        => $p->get_manage_stock() ? (string) $p->get_stock_quantity() : '',
		'peso'       => $p->get_weight(),
		'comp'       => $p->get_length(),
		'larg'       => $p->get_width(),
		'alt'        => $p->get_height(),
		'sku'        => $p->get_sku(),
		'status'     => $p->get_status(),
		'link'       => 'publish' === $p->get_status() ? get_permalink( $p->get_id() ) : get_preview_post_link( $p->get_id() ),
	) );
	if ( $p->is_type( 'variable' ) ) {
		foreach ( $p->get_children() as $vid ) {
			$v = wc_get_product( $vid );
			if ( ! $v ) {
				continue;
			}
			$a   = $v->get_attributes();
			$cor = isset( $a[ leyas_cad_tax_cor() ] ) ? $a[ leyas_cad_tax_cor() ] : '';
			$cap = isset( $a[ leyas_cad_tax_cap() ] ) ? $a[ leyas_cad_tax_cap() ] : '';
			if ( $cor && $cap ) {
				$d['grade'][ $cap ][ $cor ] = array( 'preco' => $v->get_regular_price(), 'estoque' => $v->get_stock_status() );
			}
		}
	}
	return $d;
}

function leyas_cad_render_form( $id ) {
	leyas_cad_ensure_attributes();
	$d    = leyas_cad_product_data( $id );
	$cats = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) );
	$cats = is_wp_error( $cats ) ? array() : $cats;
	$cores = array();
	foreach ( leyas_cad_terms( leyas_cad_tax_cor() ) as $t ) {
		$cores[] = array( 'slug' => $t->slug, 'nome' => $t->name, 'hex' => function_exists( 'leyas_term_hex' ) ? leyas_term_hex( $t ) : '' );
	}
	$caps = array();
	foreach ( leyas_cad_terms( leyas_cad_tax_cap() ) as $t ) {
		$caps[] = array( 'slug' => $t->slug, 'nome' => $t->name );
	}
	$galeria = array();
	foreach ( $d['galeria'] as $gid ) {
		$u = wp_get_attachment_image_url( $gid, 'thumbnail' );
		if ( $u ) {
			$galeria[] = array( 'id' => $gid, 'url' => $u );
		}
	}
	$cfg = array(
		'cores'   => $cores,
		'caps'    => $caps,
		'grade'   => (object) $d['grade'],
		'galeria' => $galeria,
		'moeda'   => array( 'simbolo' => html_entity_decode( get_woocommerce_currency_symbol() ), 'dec' => wc_get_price_decimal_separator(), 'mil' => wc_get_price_thousand_separator() ),
	);
	?>
	<div class="lc-head">
		<div>
			<a class="lc-back" href="<?php echo esc_url( leyas_cad_url() ); ?>">← Todos os produtos</a>
			<h1><?php echo $d['id'] ? 'Editar produto' : 'Novo produto'; ?></h1>
		</div>
		<?php if ( $d['link'] ) : ?><a class="lc-btn" href="<?php echo esc_url( $d['link'] ); ?>" target="_blank" rel="noopener">Ver na loja ↗</a><?php endif; ?>
	</div>
	<form id="lc-form" class="lc-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="leyas_cad_salvar">
		<input type="hidden" name="id" value="<?php echo (int) $d['id']; ?>">
		<?php wp_nonce_field( 'leyas_cad_salvar', 'lc_nonce' ); ?>
		<script type="application/json" id="lc-cfg"><?php echo wp_json_encode( $cfg ); ?></script>

		<div class="lc-cols">
			<div class="lc-main">
				<section class="lc-box">
					<h2><span>1</span> Foto e nome</h2>
					<div class="lc-photo">
						<button type="button" class="lc-photo__main" id="lc-foto" aria-label="Escolher foto principal">
							<?php if ( $d['imagem_url'] ) : ?><img src="<?php echo esc_url( $d['imagem_url'] ); ?>" alt=""><?php else : ?><span>Clique para escolher<br>a foto principal</span><?php endif; ?>
						</button>
						<input type="hidden" name="imagem" id="lc-imagem" value="<?php echo (int) $d['imagem']; ?>">
						<div class="lc-photo__side">
							<label class="lc-field"><span>Nome do produto*</span><input type="text" name="nome" id="lc-nome" required maxlength="160" value="<?php echo esc_attr( $d['nome'] ); ?>" placeholder="Ex.: Saco de lixo preto reforçado 100 L – pacote com 100"></label>
							<label class="lc-field"><span>Categoria</span>
								<select name="categoria" id="lc-cat"><option value="0">Escolha</option>
									<?php foreach ( $cats as $c ) : ?>
										<option value="<?php echo (int) $c->term_id; ?>" <?php selected( $d['categoria'], $c->term_id ); ?>><?php echo esc_html( ( $c->parent ? '— ' : '' ) . $c->name ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<div class="lc-gallery"><span class="lc-mini">Mais fotos (opcional)</span><div id="lc-galeria-list"></div><button type="button" class="lc-btn lc-btn--sm" id="lc-galeria-add">+ Adicionar fotos</button><input type="hidden" name="galeria" id="lc-galeria" value="<?php echo esc_attr( implode( ',', $d['galeria'] ) ); ?>"></div>
						</div>
					</div>
					<label class="lc-field"><span>Descrição curta (aparece ao lado do preço)</span><textarea name="resumo" id="lc-resumo" rows="2" maxlength="400" placeholder="Ex.: Sacos resistentes para lixo pesado. Ideal para condomínios e empresas."><?php echo esc_textarea( $d['resumo'] ); ?></textarea></label>
					<details class="lc-more"><summary>Detalhes do produto (opcional)</summary><textarea name="detalhes" rows="5" placeholder="Informações técnicas, modo de uso, composição..."><?php echo esc_textarea( $d['detalhes'] ); ?></textarea></details>
				</section>

				<section class="lc-box">
					<h2><span>2</span> Como o produto é vendido?</h2>
					<div class="lc-tipo" role="radiogroup">
						<label><input type="radio" name="tipo" value="simples" <?php checked( 'simples', $d['tipo'] ); ?>><b>Produto único</b><small>Um preço só. Ex.: detergente 5 L</small></label>
						<label><input type="radio" name="tipo" value="cores" <?php checked( 'cores', $d['tipo'] ); ?>><b>Com cores e capacidades</b><small>Cliente escolhe. Ex.: saco colorido</small></label>
					</div>

					<div class="lc-simple" data-show="simples">
						<div class="lc-row3">
							<label class="lc-field"><span>Preço (R$)*</span><input type="text" inputmode="decimal" name="preco" id="lc-preco" value="<?php echo esc_attr( wc_format_localized_price( $d['preco'] ) ); ?>" placeholder="0,00"></label>
							<label class="lc-field"><span>Preço promocional (R$)</span><input type="text" inputmode="decimal" name="promo" id="lc-promo" value="<?php echo esc_attr( wc_format_localized_price( $d['promo'] ) ); ?>" placeholder="opcional"></label>
							<label class="lc-field"><span>Estoque</span><select name="estoque"><option value="instock" <?php selected( 'instock', $d['estoque'] ); ?>>Disponível</option><option value="outofstock" <?php selected( 'outofstock', $d['estoque'] ); ?>>Esgotado</option></select></label>
						</div>
					</div>

					<div class="lc-var" data-show="cores">
						<p class="lc-help">Marque as combinações que a Leyas vende e coloque o preço. Dica: digite o preço na coluna "Preço da linha" para preencher todas as cores daquela capacidade.</p>
						<div class="lc-tablewrap"><table class="lc-table" id="lc-grade"></table></div>
						<div class="lc-add">
							<label class="lc-field lc-field--inline"><span>Nova capacidade</span><input type="text" name="nova_cap" placeholder="Ex.: 200 litros"></label>
							<label class="lc-field lc-field--inline"><span>Nova cor</span><input type="text" name="nova_cor" placeholder="Ex.: Cinza"></label>
							<label class="lc-field lc-field--inline lc-field--color"><span>Cor</span><input type="color" name="nova_cor_hex" value="#8a8f94"></label>
							<small>As novas opções aparecem na grade depois de salvar.</small>
						</div>
						<p class="lc-count" id="lc-count"></p>
					</div>
				</section>

				<section class="lc-box">
					<h2><span>3</span> Peso e medidas da embalagem <small>(usados no cálculo do frete)</small></h2>
					<div class="lc-row4">
						<label class="lc-field"><span>Peso (kg)</span><input type="text" inputmode="decimal" name="peso" value="<?php echo esc_attr( wc_format_localized_decimal( $d['peso'] ) ); ?>" placeholder="1,2"></label>
						<label class="lc-field"><span>Comprimento (cm)</span><input type="text" inputmode="decimal" name="comp" value="<?php echo esc_attr( wc_format_localized_decimal( $d['comp'] ) ); ?>"></label>
						<label class="lc-field"><span>Largura (cm)</span><input type="text" inputmode="decimal" name="larg" value="<?php echo esc_attr( wc_format_localized_decimal( $d['larg'] ) ); ?>"></label>
						<label class="lc-field"><span>Altura (cm)</span><input type="text" inputmode="decimal" name="alt" value="<?php echo esc_attr( wc_format_localized_decimal( $d['alt'] ) ); ?>"></label>
					</div>
					<label class="lc-field lc-field--sku"><span>Código (SKU) — deixe vazio para gerar automático</span><input type="text" name="sku" maxlength="60" value="<?php echo esc_attr( $d['sku'] ); ?>"></label>
				</section>
			</div>

			<aside class="lc-side">
				<div class="lc-sticky">
					<p class="lc-mini">Prévia na loja</p>
					<div class="lc-prev">
						<div class="lc-prev__img" id="lc-prev-img"><?php if ( $d['imagem_url'] ) : ?><img src="<?php echo esc_url( $d['imagem_url'] ); ?>" alt=""><?php else : ?><span>Sem foto</span><?php endif; ?></div>
						<div class="lc-prev__cat" id="lc-prev-cat"></div>
						<div class="lc-prev__name" id="lc-prev-name"></div>
						<div class="lc-prev__price" id="lc-prev-price"></div>
						<div class="lc-dots" id="lc-prev-dots"></div>
						<div class="lc-prev__btn" id="lc-prev-btn">Adicionar</div>
					</div>
					<div class="lc-status">Situação: <b><?php echo 'publish' === $d['status'] ? 'Publicado' : 'Rascunho'; ?></b></div>
					<button type="submit" name="acao" value="publish" class="lc-btn lc-btn--main lc-btn--block">Salvar e publicar</button>
					<button type="submit" name="acao" value="draft" class="lc-btn lc-btn--block">Salvar como rascunho</button>
					<p class="lc-mini lc-tip">Rascunho não aparece para os clientes.</p>
				</div>
			</aside>
		</div>
	</form>
	<?php
}

/* ------------------------------------------------------------------ *
 * Salvar
 * ------------------------------------------------------------------ */
add_action( 'admin_post_leyas_cad_salvar', 'leyas_cad_salvar' );

function leyas_cad_num( $v ) {
	$v = trim( (string) $v );
	if ( '' === $v ) {
		return '';
	}
	$v = wc_format_decimal( str_replace( array( 'R$', ' ' ), '', $v ) );
	return is_numeric( $v ) && $v >= 0 ? $v : '';
}

function leyas_cad_get_or_create_term( $name, $tax, $hex = '' ) {
	$name = sanitize_text_field( $name );
	if ( '' === $name || ! taxonomy_exists( $tax ) ) {
		return null;
	}
	$t = get_term_by( 'name', $name, $tax );
	if ( ! $t ) {
		$r = wp_insert_term( $name, $tax );
		if ( is_wp_error( $r ) ) {
			return null;
		}
		$t = get_term( $r['term_id'], $tax );
	}
	if ( $hex && sanitize_hex_color( $hex ) ) {
		update_term_meta( $t->term_id, 'leyas_hex', sanitize_hex_color( $hex ) );
	}
	return $t;
}

function leyas_cad_salvar() {
	if ( ! current_user_can( LEYAS_CAD_CAP ) ) {
		wp_die( 'Sem permissão.' );
	}
	check_admin_referer( 'leyas_cad_salvar', 'lc_nonce' );
	leyas_cad_ensure_attributes();

	$in   = wp_unslash( $_POST );
	$id   = isset( $in['id'] ) ? absint( $in['id'] ) : 0;
	$tipo = isset( $in['tipo'] ) && 'cores' === $in['tipo'] ? 'cores' : 'simples';
	$acao = isset( $in['acao'] ) && 'publish' === $in['acao'] ? 'publish' : 'draft';
	$nome = isset( $in['nome'] ) ? sanitize_text_field( $in['nome'] ) : '';
	$back = $id ? leyas_cad_url( array( 'id' => $id ) ) : leyas_cad_url( array( 'novo' => 1 ) );

	if ( '' === $nome ) {
		wp_safe_redirect( add_query_arg( 'erro', rawurlencode( 'Informe o nome do produto.' ), $back ) );
		exit;
	}
	if ( $id && ( ! wc_get_product( $id ) || ! current_user_can( 'edit_post', $id ) ) ) {
		wp_die( 'Produto não encontrado.' );
	}

	try {
		// Classe certa para o tipo escolhido (converte simples <-> variável se preciso).
		$class   = WC_Product_Factory::get_product_classname( $id, 'cores' === $tipo ? 'variable' : 'simple' );
		$product = new $class( $id );

		$product->set_name( $nome );
		$product->set_status( $acao );
		$product->set_short_description( isset( $in['resumo'] ) ? sanitize_textarea_field( $in['resumo'] ) : '' );
		if ( isset( $in['detalhes'] ) ) {
			$product->set_description( wp_kses_post( $in['detalhes'] ) );
		}
		$cat = isset( $in['categoria'] ) ? absint( $in['categoria'] ) : 0;
		if ( $cat ) {
			$product->set_category_ids( array( $cat ) );
		}
		$img = isset( $in['imagem'] ) ? absint( $in['imagem'] ) : 0;
		$product->set_image_id( $img && wp_attachment_is_image( $img ) ? $img : '' );
		$gal = array_filter( array_map( 'absint', explode( ',', isset( $in['galeria'] ) ? (string) $in['galeria'] : '' ) ), 'wp_attachment_is_image' );
		$product->set_gallery_image_ids( $gal );
		foreach ( array( 'peso' => 'set_weight', 'comp' => 'set_length', 'larg' => 'set_width', 'alt' => 'set_height' ) as $k => $setter ) {
			$product->$setter( isset( $in[ $k ] ) ? leyas_cad_num( $in[ $k ] ) : '' );
		}
		$sku = isset( $in['sku'] ) ? sanitize_text_field( $in['sku'] ) : '';
		if ( '' === $sku && ! $product->get_sku() ) {
			$sku = 'LEY-' . strtoupper( substr( preg_replace( '/[^a-z0-9]/', '', sanitize_title( $nome ) ), 0, 10 ) ) . '-' . wp_rand( 100, 999 );
		}
		if ( '' !== $sku ) {
			$product->set_sku( $sku );
		}

		if ( 'simples' === $tipo ) {
			$preco = leyas_cad_num( isset( $in['preco'] ) ? $in['preco'] : '' );
			$promo = leyas_cad_num( isset( $in['promo'] ) ? $in['promo'] : '' );
			if ( 'publish' === $acao && '' === $preco ) {
				throw new Exception( 'Para publicar, informe o preço.' );
			}
			$product->set_regular_price( $preco );
			$product->set_sale_price( '' !== $promo && '' !== $preco && $promo < $preco ? $promo : '' );
			$product->set_stock_status( isset( $in['estoque'] ) && 'outofstock' === $in['estoque'] ? 'outofstock' : 'instock' );
			$id = $product->save();
		} else {
			$id = leyas_cad_salvar_variavel( $product, $in, $acao );
		}
	} catch ( Exception $e ) {
		wp_safe_redirect( add_query_arg( 'erro', rawurlencode( $e->getMessage() ), $back ) );
		exit;
	}

	wp_safe_redirect( leyas_cad_url( array( 'id' => $id, 'salvo' => $acao ) ) );
	exit;
}

/** Salva o produto com grade cor × capacidade. Retorna o ID. */
function leyas_cad_salvar_variavel( WC_Product_Variable $product, array $in, $acao ) {
	$tax_cor = leyas_cad_tax_cor();
	$tax_cap = leyas_cad_tax_cap();

	// Novas opções digitadas no formulário.
	if ( ! empty( $in['nova_cap'] ) ) {
		leyas_cad_get_or_create_term( $in['nova_cap'], $tax_cap );
	}
	if ( ! empty( $in['nova_cor'] ) ) {
		leyas_cad_get_or_create_term( $in['nova_cor'], $tax_cor, isset( $in['nova_cor_hex'] ) ? $in['nova_cor_hex'] : '' );
	}

	// Combinações marcadas.
	$grade = isset( $in['grade'] ) && is_array( $in['grade'] ) ? $in['grade'] : array();
	$cells = array();
	foreach ( $grade as $cap => $cores ) {
		$cap = sanitize_title( $cap );
		if ( ! is_array( $cores ) || ! term_exists( $cap, $tax_cap ) ) {
			continue;
		}
		foreach ( $cores as $cor => $cell ) {
			$cor = sanitize_title( $cor );
			if ( empty( $cell['on'] ) || ! term_exists( $cor, $tax_cor ) ) {
				continue;
			}
			$cells[ $cap . '|' . $cor ] = array(
				'cap'     => $cap,
				'cor'     => $cor,
				'preco'   => leyas_cad_num( isset( $cell['preco'] ) ? $cell['preco'] : '' ),
				'estoque' => isset( $cell['esgotado'] ) ? 'outofstock' : 'instock',
			);
		}
	}
	// Mantém a grade salva quando a tela é reenviada só com as novas opções.
	if ( ! $cells && ( ! empty( $in['nova_cap'] ) || ! empty( $in['nova_cor'] ) ) && $product->get_id() ) {
		$cells = null;
	}
	if ( is_array( $cells ) && ! $cells ) {
		throw new Exception( 'Marque pelo menos uma combinação de cor e capacidade.' );
	}
	if ( is_array( $cells ) && 'publish' === $acao ) {
		foreach ( $cells as $c ) {
			if ( '' === $c['preco'] ) {
				throw new Exception( 'Para publicar, coloque o preço em todas as combinações marcadas.' );
			}
		}
	}
	if ( null === $cells ) {
		return $product->save();
	}

	// Atributos do produto (globais, usados para variações).
	$used_cap = array_unique( wp_list_pluck( $cells, 'cap' ) );
	$used_cor = array_unique( wp_list_pluck( $cells, 'cor' ) );
	$attrs    = array();
	$pos      = 0;
	foreach ( array( $tax_cor => $used_cor, $tax_cap => $used_cap ) as $tax => $slugs ) {
		$ids = array();
		foreach ( $slugs as $s ) {
			$t = get_term_by( 'slug', $s, $tax );
			if ( $t ) {
				$ids[] = (int) $t->term_id;
			}
		}
		$a = new WC_Product_Attribute();
		$a->set_id( wc_attribute_taxonomy_id_by_name( $tax ) );
		$a->set_name( $tax );
		$a->set_options( $ids );
		$a->set_position( $pos++ );
		$a->set_visible( true );
		$a->set_variation( true );
		$attrs[ $tax ] = $a;
	}
	$product->set_attributes( $attrs );
	$first = reset( $cells );
	$product->set_default_attributes( array( $tax_cor => $first['cor'], $tax_cap => $first['cap'] ) );
	$product->set_regular_price( '' );
	$product->set_sale_price( '' );
	$parent_id = $product->save();

	// Variações existentes por combinação.
	$existing = array();
	foreach ( $product->get_children() as $vid ) {
		$v = wc_get_product( $vid );
		if ( ! $v ) {
			continue;
		}
		$a = $v->get_attributes();
		$k = ( isset( $a[ $tax_cap ] ) ? $a[ $tax_cap ] : '' ) . '|' . ( isset( $a[ $tax_cor ] ) ? $a[ $tax_cor ] : '' );
		if ( isset( $existing[ $k ] ) ) {
			$v->delete( true ); // Duplicada.
			continue;
		}
		$existing[ $k ] = $v;
	}

	$parent_sku = $product->get_sku();
	foreach ( $cells as $k => $c ) {
		$v = isset( $existing[ $k ] ) ? $existing[ $k ] : new WC_Product_Variation();
		unset( $existing[ $k ] );
		$v->set_parent_id( $parent_id );
		$v->set_attributes( array( $tax_cor => $c['cor'], $tax_cap => $c['cap'] ) );
		$v->set_regular_price( $c['preco'] );
		$v->set_status( 'publish' );
		$v->set_stock_status( $c['estoque'] );
		if ( ! $v->get_sku() && $parent_sku ) {
			$cap_num = preg_replace( '/\D/', '', $c['cap'] );
			$try     = $parent_sku . '-' . ( $cap_num ? $cap_num : strtoupper( substr( $c['cap'], 0, 3 ) ) ) . '-' . strtoupper( substr( $c['cor'], 0, 3 ) );
			if ( ! wc_get_product_id_by_sku( $try ) ) {
				$v->set_sku( $try );
			}
		}
		$v->save();
	}
	// Combinações desmarcadas saem da loja.
	foreach ( $existing as $v ) {
		$v->delete( true );
	}
	WC_Product_Variable::sync( $parent_id );
	wc_delete_product_transients( $parent_id );
	return $parent_id;
}
