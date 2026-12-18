<?php
/**
 * Plugin Name:       Leyas Complementos
 * Description:       Recursos complementares da loja Leyas Distribuidora: tela "Cadastro Leyas" para cadastrar produtos de forma simples, seletor visual de cor e capacidade para produtos variáveis, formulário de orçamento no atacado/contato, cadastro de novidades e botão flutuante de WhatsApp.
 * Version:           1.4.0
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            CONEKTAH | Potencial Bullets
 * Text Domain:       leyas-complementos
 * WC requires at least: 8.0
 * License:           GPL-2.0-or-later
 */

defined( 'ABSPATH' ) || exit;

define( 'LEYAS_COMP_VERSION', '1.4.0' );
define( 'LEYAS_COMP_URL', plugin_dir_url( __FILE__ ) );
define( 'LEYAS_COMP_OPT', 'leyas_complementos' );

require_once __DIR__ . '/includes/acesso.php';
require_once __DIR__ . '/includes/catalogo.php';

/* Marcação "[DEMO ...]" dos produtos de exemplo: aparece só no painel (selo "Dados de exemplo"), nunca para o cliente. */
function leyas_sem_marcacao_demo( $txt ) {
	return ( is_admin() && ! wp_doing_ajax() ) ? $txt : trim( preg_replace( '/\s*\[DEMO[^\]]*\]/u', '', (string) $txt ) );
}
add_filter( 'woocommerce_short_description', 'leyas_sem_marcacao_demo', 5 );
add_filter( 'the_content', 'leyas_sem_marcacao_demo', 5 );
add_filter( 'get_the_excerpt', 'leyas_sem_marcacao_demo', 5 );
if ( is_admin() ) {
	require_once __DIR__ . '/includes/cadastro.php';
}

/* Compatibilidade declarada com HPOS (o plugin não lê/escreve tabelas de pedidos). */
add_action( 'before_woocommerce_init', function () {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
} );

function leyas_opt( $key, $default = '' ) {
	$o = get_option( LEYAS_COMP_OPT, array() );
	return isset( $o[ $key ] ) && '' !== $o[ $key ] ? $o[ $key ] : $default;
}

/* ------------------------------------------------------------------ *
 * 1. Configurações (Configurações > Leyas)
 * ------------------------------------------------------------------ */
add_action( 'admin_menu', function () {
	add_options_page( 'Leyas Complementos', 'Leyas', 'manage_options', 'leyas-complementos', 'leyas_render_settings' );
} );

add_action( 'admin_init', function () {
	register_setting( 'leyas_complementos', LEYAS_COMP_OPT, array(
		'type'              => 'array',
		'sanitize_callback' => 'leyas_sanitize_settings',
		'default'           => array(),
	) );
} );

function leyas_sanitize_settings( $in ) {
	$in = is_array( $in ) ? $in : array();
	return array(
		'whatsapp'      => preg_replace( '/\D+/', '', isset( $in['whatsapp'] ) ? (string) $in['whatsapp'] : '' ),
		'email_leads'   => sanitize_email( isset( $in['email_leads'] ) ? $in['email_leads'] : '' ),
		'swatch_attr'   => sanitize_key( isset( $in['swatch_attr'] ) ? $in['swatch_attr'] : 'pa_cor' ),
		'whatsapp_btn'  => empty( $in['whatsapp_btn'] ) ? '0' : '1',
		'privacy_url'   => esc_url_raw( isset( $in['privacy_url'] ) ? $in['privacy_url'] : '' ),
		'storefront_url' => esc_url_raw( isset( $in['storefront_url'] ) ? $in['storefront_url'] : '' ),
	);
}

function leyas_render_settings() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$o = wp_parse_args( get_option( LEYAS_COMP_OPT, array() ), array( 'whatsapp' => '', 'email_leads' => '', 'swatch_attr' => 'pa_cor', 'whatsapp_btn' => '1', 'privacy_url' => '', 'storefront_url' => '' ) );
	?>
	<div class="wrap">
		<h1>Leyas Complementos</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'leyas_complementos' ); ?>
			<table class="form-table" role="presentation">
				<tr><th><label for="leyas_wa">WhatsApp comercial (DDI+DDD+número)</label></th>
					<td><input id="leyas_wa" class="regular-text" name="<?php echo esc_attr( LEYAS_COMP_OPT ); ?>[whatsapp]" value="<?php echo esc_attr( $o['whatsapp'] ); ?>" placeholder="5511999998888"></td></tr>
				<tr><th><label for="leyas_mail">E-mail que recebe orçamentos</label></th>
					<td><input id="leyas_mail" type="email" class="regular-text" name="<?php echo esc_attr( LEYAS_COMP_OPT ); ?>[email_leads]" value="<?php echo esc_attr( $o['email_leads'] ); ?>" placeholder="<?php echo esc_attr( get_option( 'admin_email' ) ); ?>"></td></tr>
				<tr><th><label for="leyas_attr">Atributo com seletor visual</label></th>
					<td><input id="leyas_attr" class="regular-text" name="<?php echo esc_attr( LEYAS_COMP_OPT ); ?>[swatch_attr]" value="<?php echo esc_attr( $o['swatch_attr'] ); ?>"><p class="description">Padrão: pa_cor. A cor de cada termo vem do campo "Cor (hex)" em Produtos &gt; Atributos &gt; Cor.</p></td></tr>
				<tr><th>Botão flutuante de WhatsApp</th>
					<td><label><input type="checkbox" name="<?php echo esc_attr( LEYAS_COMP_OPT ); ?>[whatsapp_btn]" value="1" <?php checked( '1', $o['whatsapp_btn'] ); ?>> Exibir</label></td></tr>
				<tr><th><label for="leyas_priv">URL da política de privacidade</label></th>
					<td><input id="leyas_priv" type="url" class="regular-text" name="<?php echo esc_attr( LEYAS_COMP_OPT ); ?>[privacy_url]" value="<?php echo esc_attr( $o['privacy_url'] ); ?>"></td></tr>
				<tr><th><label for="leyas_front">URL da vitrine (Next.js)</label></th>
					<td><input id="leyas_front" type="url" class="regular-text" name="<?php echo esc_attr( LEYAS_COMP_OPT ); ?>[storefront_url]" value="<?php echo esc_attr( $o['storefront_url'] ); ?>" placeholder="https://www.leyas.com.br"><p class="description">Usada para permitir redirecionamentos de volta à vitrine. Defina também <code>LEYAS_LEAD_SECRET</code> no wp-config.php (mesmo valor da vitrine).</p></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

/* ------------------------------------------------------------------ *
 * 2. Cor (hex) nos termos do atributo de cor + swatches no produto
 * ------------------------------------------------------------------ */
function leyas_swatch_taxonomy() {
	return leyas_opt( 'swatch_attr', 'pa_cor' );
}

add_action( 'init', function () {
	$tax = leyas_swatch_taxonomy();
	add_action( "{$tax}_add_form_fields", 'leyas_term_color_field_add' );
	add_action( "{$tax}_edit_form_fields", 'leyas_term_color_field_edit' );
	add_action( "created_{$tax}", 'leyas_save_term_color' );
	add_action( "edited_{$tax}", 'leyas_save_term_color' );
}, 20 );

function leyas_term_color_field_add() {
	wp_nonce_field( 'leyas_term_color', 'leyas_term_color_nonce' );
	echo '<div class="form-field"><label for="leyas_hex">Cor (hex)</label><input type="color" id="leyas_hex" name="leyas_hex" value="#cccccc"><p>Usada no seletor visual da página de produto.</p></div>';
}

function leyas_term_color_field_edit( $term ) {
	$hex = get_term_meta( $term->term_id, 'leyas_hex', true );
	wp_nonce_field( 'leyas_term_color', 'leyas_term_color_nonce' );
	echo '<tr class="form-field"><th><label for="leyas_hex">Cor (hex)</label></th><td><input type="color" id="leyas_hex" name="leyas_hex" value="' . esc_attr( $hex ? $hex : '#cccccc' ) . '"></td></tr>';
}

function leyas_save_term_color( $term_id ) {
	if ( ! isset( $_POST['leyas_term_color_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['leyas_term_color_nonce'] ) ), 'leyas_term_color' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_product_terms' ) ) {
		return;
	}
	$hex = isset( $_POST['leyas_hex'] ) ? sanitize_hex_color( wp_unslash( $_POST['leyas_hex'] ) ) : '';
	if ( $hex ) {
		update_term_meta( $term_id, 'leyas_hex', $hex );
	}
}

/** Lê hex da term meta; na falta, aceita "#RRGGBB" escrito na descrição do termo (vindo de leyas-atributos.json). */
function leyas_term_hex( $term ) {
	$hex = get_term_meta( $term->term_id, 'leyas_hex', true );
	if ( ! $hex && preg_match( '/#[0-9a-fA-F]{6}\b/', (string) $term->description, $m ) ) {
		$hex = $m[0];
	}
	if ( ! sanitize_hex_color( $hex ) ) {
		// Cores padrão pelo nome do termo, para funcionar logo após importar o CSV.
		$std = array( 'azul' => '#1E5BD8', 'vermelho' => '#D62828', 'amarelo' => '#F5C518', 'verde' => '#2E9E44', 'laranja' => '#F58B24', 'branco' => '#FFFFFF', 'preto' => '#141414', 'cinza' => '#8A8F94', 'marrom' => '#7A4B26', 'roxo' => '#6B3FA0' );
		$hex = isset( $std[ $term->slug ] ) ? $std[ $term->slug ] : '';
	}
	return $hex;
}

add_action( 'wp_enqueue_scripts', function () {
	wp_register_style( 'leyas-complementos', LEYAS_COMP_URL . 'assets/leyas-complementos.css', array(), LEYAS_COMP_VERSION );
	wp_enqueue_style( 'leyas-complementos' );

	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return;
	}
	$product = wc_get_product( get_queried_object_id() );
	if ( ! $product || ! $product->is_type( 'variable' ) ) {
		return;
	}
	$color_tax = leyas_swatch_taxonomy();
	$attrs     = array();
	foreach ( $product->get_variation_attributes() as $name => $options ) {
		$map = array();
		if ( taxonomy_exists( $name ) ) {
			foreach ( wc_get_product_terms( $product->get_id(), $name, array( 'fields' => 'all' ) ) as $t ) {
				$map[ $t->slug ] = array( 'name' => $t->name, 'hex' => $name === $color_tax ? leyas_term_hex( $t ) : '' );
			}
		}
		$attrs[] = array(
			'attribute' => 'attribute_' . sanitize_title( $name ),
			'type'      => $name === $color_tax ? 'color' : 'text',
			'label'     => wc_attribute_label( $name, $product ),
			'terms'     => $map,
		);
	}
	if ( ! $attrs ) {
		return;
	}
	wp_enqueue_script( 'leyas-swatches', LEYAS_COMP_URL . 'assets/leyas-swatches.js', array( 'jquery', 'wc-add-to-cart-variation' ), LEYAS_COMP_VERSION, true );
	wp_localize_script( 'leyas-swatches', 'LeyasSwatches', array(
		'attributes' => $attrs,
		'i18n'       => array( 'unavailable' => 'indisponível' ),
	) );
} );

/**
 * Ordem natural das opções: capacidades em ordem numérica (30, 60, 100 litros)
 * e cores na ordem da coleta seletiva. Vale para termos novos (ex.: importação do CSV)
 * e é aplicada uma vez aos termos existentes quando o plugin é atualizado.
 */
function leyas_term_natural_order( $term ) {
	$cores = array( 'azul', 'vermelho', 'amarelo', 'verde', 'laranja', 'branco', 'preto', 'cinza', 'marrom', 'roxo' );
	$i     = array_search( $term->slug, $cores, true );
	if ( false !== $i ) {
		return $i + 1;
	}
	if ( preg_match( '/^(\d+(?:[.,]\d+)?)/', $term->name, $m ) ) {
		return (int) round( (float) str_replace( ',', '.', $m[1] ) * 10 );
	}
	return null;
}

function leyas_apply_term_order( $term_id, $taxonomy, $force = false ) {
	if ( 0 !== strpos( $taxonomy, 'pa_' ) || ( ! $force && '' !== get_term_meta( $term_id, 'order', true ) ) ) {
		return;
	}
	$term = get_term( $term_id, $taxonomy );
	if ( $term && ! is_wp_error( $term ) ) {
		$o = leyas_term_natural_order( $term );
		if ( null !== $o ) {
			update_term_meta( $term_id, 'order', $o );
		}
	}
}
add_action( 'created_term', function ( $term_id, $tt_id, $taxonomy ) {
	leyas_apply_term_order( $term_id, $taxonomy );
}, 10, 3 );

add_action( 'admin_init', function () {
	if ( get_option( 'leyas_term_order_done' ) === LEYAS_COMP_VERSION || ! function_exists( 'wc_get_attribute_taxonomy_names' ) ) {
		return;
	}
	foreach ( wc_get_attribute_taxonomy_names() as $tax ) {
		$terms = get_terms( array( 'taxonomy' => $tax, 'hide_empty' => false ) );
		if ( is_wp_error( $terms ) || ! $terms ) {
			continue;
		}
		// Só reordena se a ordem nunca foi definida à mão (todos os termos com o mesmo valor).
		$orders = array_unique( array_map( function ( $t ) { return (string) get_term_meta( $t->term_id, 'order', true ); }, $terms ) );
		$force  = count( $orders ) <= 1;
		foreach ( $terms as $t ) {
			leyas_apply_term_order( $t->term_id, $tax, $force );
		}
	}
	update_option( 'leyas_term_order_done', LEYAS_COMP_VERSION );
} );

/* ------------------------------------------------------------------ *
 * 3. Leads: orçamento atacado / contato / novidades (CPT privado)
 * ------------------------------------------------------------------ */
add_action( 'init', function () {
	register_post_type( 'leyas_lead', array(
		'labels'          => array( 'name' => 'Leads Leyas', 'singular_name' => 'Lead' ),
		'public'          => false,
		'show_ui'         => true,
		'show_in_menu'    => true,
		'menu_icon'       => 'dashicons-email-alt',
		'supports'        => array( 'title', 'editor' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

function leyas_privacy_link() {
	$url = leyas_opt( 'privacy_url', function_exists( 'get_privacy_policy_url' ) ? get_privacy_policy_url() : '' );
	return $url ? ' <a href="' . esc_url( $url ) . '" target="_blank" rel="noopener">política de privacidade</a>' : ' política de privacidade';
}

function leyas_form_notice( $form ) {
	if ( isset( $_GET['leyas_ok'] ) && sanitize_key( wp_unslash( $_GET['leyas_ok'] ) ) === $form ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return '<div class="leyas-notice leyas-notice--ok" role="status">Recebemos sua mensagem. Retornaremos em breve.</div>';
	}
	if ( isset( $_GET['leyas_err'] ) && sanitize_key( wp_unslash( $_GET['leyas_err'] ) ) === $form ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return '<div class="leyas-notice leyas-notice--err" role="alert">Não foi possível enviar. Verifique os campos obrigatórios e o consentimento.</div>';
	}
	return '';
}

add_shortcode( 'leyas_orcamento_atacado', function ( $atts ) {
	$a    = shortcode_atts( array( 'tipo' => 'atacado' ), $atts, 'leyas_orcamento_atacado' );
	$tipo = 'contato' === $a['tipo'] ? 'contato' : 'atacado';
	ob_start();
	echo leyas_form_notice( $tipo ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	?>
	<form class="leyas-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="leyas_lead">
		<input type="hidden" name="leyas_tipo" value="<?php echo esc_attr( $tipo ); ?>">
		<?php wp_nonce_field( 'leyas_lead', 'leyas_nonce' ); ?>
		<p class="leyas-hp" aria-hidden="true"><label>Não preencha<input type="text" name="leyas_site" tabindex="-1" autocomplete="off"></label></p>
		<div class="leyas-form__grid">
			<p><label>Nome*<input type="text" name="leyas_nome" required maxlength="120"></label></p>
			<?php if ( 'atacado' === $tipo ) : ?>
			<p><label>Empresa<input type="text" name="leyas_empresa" maxlength="160"></label></p>
			<p><label>CPF ou CNPJ<input type="text" name="leyas_doc" maxlength="20" inputmode="numeric"></label></p>
			<p><label>Segmento<select name="leyas_segmento"><option value="">Selecione</option><?php foreach ( array( 'Condomínio', 'Restaurante', 'Hospital/Clínica', 'Escola', 'Supermercado', 'Empresa de limpeza', 'Revendedor', 'Outro' ) as $s ) { echo '<option>' . esc_html( $s ) . '</option>'; } ?></select></label></p>
			<?php endif; ?>
			<p><label>E-mail*<input type="email" name="leyas_email" required maxlength="160"></label></p>
			<p><label>WhatsApp*<input type="tel" name="leyas_tel" required maxlength="20"></label></p>
		</div>
		<p><label><?php echo 'atacado' === $tipo ? 'Produtos e quantidades*' : 'Mensagem*'; ?><textarea name="leyas_msg" rows="5" required maxlength="3000"><?php echo isset( $_GET['produto'] ) ? esc_textarea( 'Produto: ' . sanitize_text_field( wp_unslash( $_GET['produto'] ) ) . "\nQuantidade: " ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?></textarea></label></p>
		<p class="leyas-consent"><label><input type="checkbox" name="leyas_consent" value="1" required> Autorizo o uso dos meus dados para retorno deste contato, conforme a<?php echo leyas_privacy_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>.</label></p>
		<p><button type="submit" class="leyas-btn"><?php echo 'atacado' === $tipo ? 'Solicitar orçamento' : 'Enviar mensagem'; ?></button></p>
	</form>
	<?php
	return ob_get_clean();
} );

add_shortcode( 'leyas_newsletter', function () {
	ob_start();
	echo leyas_form_notice( 'newsletter' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	?>
	<form class="leyas-form leyas-form--inline" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="leyas_lead">
		<input type="hidden" name="leyas_tipo" value="newsletter">
		<?php wp_nonce_field( 'leyas_lead', 'leyas_nonce' ); ?>
		<p class="leyas-hp" aria-hidden="true"><label>Não preencha<input type="text" name="leyas_site" tabindex="-1" autocomplete="off"></label></p>
		<label class="screen-reader-text" for="leyas_nl_email">E-mail</label>
		<input id="leyas_nl_email" type="email" name="leyas_email" required placeholder="Seu melhor e-mail" maxlength="160">
		<button type="submit" class="leyas-btn">Cadastrar</button>
		<label class="leyas-consent"><input type="checkbox" name="leyas_consent" value="1" required> Aceito receber ofertas por e-mail (<?php echo leyas_privacy_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>).</label>
	</form>
	<?php
	return ob_get_clean();
} );

add_action( 'admin_post_nopriv_leyas_lead', 'leyas_handle_lead' );
add_action( 'admin_post_leyas_lead', 'leyas_handle_lead' );

function leyas_handle_lead() {
	$tipo = isset( $_POST['leyas_tipo'] ) ? sanitize_key( wp_unslash( $_POST['leyas_tipo'] ) ) : '';
	$tipo = in_array( $tipo, array( 'atacado', 'contato', 'newsletter' ), true ) ? $tipo : 'contato';
	$back = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	$back = remove_query_arg( array( 'leyas_ok', 'leyas_err' ), $back );

	$nonce_ok = isset( $_POST['leyas_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['leyas_nonce'] ) ), 'leyas_lead' );
	$honeypot = ! empty( $_POST['leyas_site'] );
	$email    = isset( $_POST['leyas_email'] ) ? sanitize_email( wp_unslash( $_POST['leyas_email'] ) ) : '';
	$consent  = ! empty( $_POST['leyas_consent'] );

	if ( $honeypot ) { // Bot: finge sucesso e descarta.
		wp_safe_redirect( add_query_arg( 'leyas_ok', $tipo, $back ) );
		exit;
	}
	// Limite simples: 5 envios por IP a cada 10 minutos.
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'leyas_rl_' . md5( $ip );
	$hit = (int) get_transient( $key );

	if ( ! $nonce_ok || ! is_email( $email ) || ! $consent || $hit >= 5 ) {
		wp_safe_redirect( add_query_arg( 'leyas_err', $tipo, $back ) );
		exit;
	}
	set_transient( $key, $hit + 1, 10 * MINUTE_IN_SECONDS );

	$fields = array(
		'Nome'     => 'leyas_nome',
		'Empresa'  => 'leyas_empresa',
		'CPF/CNPJ' => 'leyas_doc',
		'Segmento' => 'leyas_segmento',
		'E-mail'   => 'leyas_email',
		'WhatsApp' => 'leyas_tel',
	);
	$lines = array();
	foreach ( $fields as $label => $name ) {
		if ( ! empty( $_POST[ $name ] ) ) {
			$lines[] = $label . ': ' . sanitize_text_field( wp_unslash( $_POST[ $name ] ) );
		}
	}
	$msg = isset( $_POST['leyas_msg'] ) ? sanitize_textarea_field( wp_unslash( $_POST['leyas_msg'] ) ) : '';
	if ( $msg ) {
		$lines[] = "Mensagem:\n" . $msg;
	}
	$lines[] = 'Consentimento LGPD: sim (' . current_time( 'mysql' ) . ')';
	$body    = implode( "\n", $lines );

	$titles = array( 'atacado' => 'Orçamento atacado', 'contato' => 'Contato', 'newsletter' => 'Novidades' );
	wp_insert_post( array(
		'post_type'    => 'leyas_lead',
		'post_status'  => 'private',
		'post_title'   => $titles[ $tipo ] . ' - ' . $email,
		'post_content' => $body,
	) );

	if ( 'newsletter' !== $tipo ) {
		$to = leyas_opt( 'email_leads', get_option( 'admin_email' ) );
		wp_mail( $to, '[Leyas] ' . $titles[ $tipo ] . ' - ' . $email, $body, array( 'Reply-To: ' . $email ) );
	}
	wp_safe_redirect( add_query_arg( 'leyas_ok', $tipo, $back ) );
	exit;
}

/* ------------------------------------------------------------------ *
 * 4. Botão flutuante de WhatsApp
 * ------------------------------------------------------------------ */
add_action( 'wp_footer', function () {
	$num = leyas_opt( 'whatsapp' );
	if ( ! $num || '1' !== leyas_opt( 'whatsapp_btn', '1' ) ) {
		return;
	}
	$text = 'Olá! Vim pelo site da Leyas e gostaria de atendimento.';
	if ( function_exists( 'is_product' ) && is_product() ) {
		$text = 'Olá! Tenho interesse no produto: ' . wp_strip_all_tags( get_the_title() ) . ' - ' . get_permalink();
	}
	printf(
		'<a class="leyas-wa" href="%s" target="_blank" rel="noopener" aria-label="Falar no WhatsApp"><svg viewBox="0 0 32 32" width="28" height="28" aria-hidden="true"><path fill="#fff" d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3zm0 23.6c-2 0-4-.6-5.7-1.6l-.4-.2-3.9 1 1-3.8-.3-.4A10.6 10.6 0 1 1 16 26.6zm5.8-7.9c-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7 0a8.7 8.7 0 0 1-4.3-3.8c-.3-.6.3-.5 1-1.7.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4s-1.2 1.1-1.2 2.8 1.2 3.2 1.4 3.4 2.4 3.6 5.8 5c2.1.9 3 1 4 .8.7-.1 1.9-.8 2.2-1.5s.3-1.4.2-1.5-.3-.2-.6-.4z"/></svg></a>',
		esc_url( 'https://wa.me/' . rawurlencode( $num ) . '?text=' . rawurlencode( $text ) )
	);
} );

/* ------------------------------------------------------------------ *
 * 5. Ponte com a vitrine headless (Next.js)
 * ------------------------------------------------------------------ */

/**
 * Recebe o carrinho da vitrine: /?leyas_checkout=<base64url de [[produto_id, variacao_id, qtd], ...]>
 * Recria o carrinho do WooCommerce (preços SEMPRE do WooCommerce) e redireciona para o checkout nativo.
 */
add_action( 'template_redirect', function () {
	if ( ! isset( $_GET['leyas_checkout'] ) || ! function_exists( 'WC' ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	$raw  = sanitize_text_field( wp_unslash( $_GET['leyas_checkout'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$json = base64_decode( strtr( $raw, '-_', '+/' ), true );
	$list = $json ? json_decode( $json, true ) : null;
	if ( ! is_array( $list ) || empty( $list ) || count( $list ) > 50 ) {
		wp_safe_redirect( wc_get_cart_url() );
		exit;
	}
	if ( null === WC()->cart ) {
		wc_load_cart();
	}
	WC()->cart->empty_cart();
	foreach ( $list as $row ) {
		if ( ! is_array( $row ) || count( $row ) < 3 ) {
			continue;
		}
		$product_id   = absint( $row[0] );
		$variation_id = absint( $row[1] );
		$qty          = min( 999, max( 1, absint( $row[2] ) ) );
		$attrs        = array();
		if ( $variation_id ) {
			$variation = wc_get_product( $variation_id );
			if ( ! $variation || ! $variation->is_type( 'variation' ) || (int) $variation->get_parent_id() !== $product_id ) {
				continue;
			}
			foreach ( $variation->get_variation_attributes() as $key => $value ) {
				$attrs[ $key ] = $value;
			}
		}
		WC()->cart->add_to_cart( $product_id, $qty, $variation_id, $attrs );
	}
	wp_safe_redirect( WC()->cart->is_empty() ? wc_get_cart_url() : wc_get_checkout_url() );
	exit;
} );

/** Permite o redirecionamento de volta para a vitrine (ex.: "Continuar comprando"), se configurada. */
add_filter( 'allowed_redirect_hosts', function ( $hosts ) {
	$front = wp_parse_url( (string) leyas_opt( 'storefront_url' ), PHP_URL_HOST );
	if ( $front ) {
		$hosts[] = $front;
	}
	return $hosts;
} );

/**
 * Orçamentos/contatos enviados pela vitrine: POST /wp-json/leyas/v1/lead
 * Autenticação por segredo compartilhado (cabeçalho X-Leyas-Secret = constante LEYAS_LEAD_SECRET no wp-config.php).
 */
add_action( 'rest_api_init', function () {
	register_rest_route( 'leyas/v1', '/lead', array(
		'methods'             => 'POST',
		'permission_callback' => function ( WP_REST_Request $req ) {
			if ( ! defined( 'LEYAS_LEAD_SECRET' ) || strlen( LEYAS_LEAD_SECRET ) < 24 ) {
				return new WP_Error( 'leyas_not_configured', 'LEYAS_LEAD_SECRET ausente no wp-config.php', array( 'status' => 500 ) );
			}
			return hash_equals( LEYAS_LEAD_SECRET, (string) $req->get_header( 'x_leyas_secret' ) );
		},
		'callback'            => function ( WP_REST_Request $req ) {
			$p     = (array) $req->get_json_params();
			$email = sanitize_email( isset( $p['email'] ) ? $p['email'] : '' );
			if ( ! is_email( $email ) || empty( $p['consent'] ) ) {
				return new WP_Error( 'leyas_invalid', 'Dados inválidos', array( 'status' => 400 ) );
			}
			$tipo   = ( isset( $p['tipo'] ) && 'contato' === $p['tipo'] ) ? 'contato' : 'atacado';
			$labels = array( 'nome' => 'Nome', 'empresa' => 'Empresa', 'doc' => 'CPF/CNPJ', 'segmento' => 'Segmento', 'email' => 'E-mail', 'tel' => 'WhatsApp' );
			$lines  = array();
			foreach ( $labels as $k => $label ) {
				if ( ! empty( $p[ $k ] ) ) {
					$lines[] = $label . ': ' . sanitize_text_field( $p[ $k ] );
				}
			}
			if ( ! empty( $p['mensagem'] ) ) {
				$lines[] = "Mensagem:\n" . sanitize_textarea_field( $p['mensagem'] );
			}
			$lines[] = 'Origem: vitrine headless · Consentimento LGPD: sim (' . current_time( 'mysql' ) . ')';
			$body    = implode( "\n", $lines );
			$title   = ( 'atacado' === $tipo ? 'Orçamento atacado' : 'Contato' ) . ' - ' . $email;
			wp_insert_post( array( 'post_type' => 'leyas_lead', 'post_status' => 'private', 'post_title' => $title, 'post_content' => $body ) );
			wp_mail( leyas_opt( 'email_leads', get_option( 'admin_email' ) ), '[Leyas] ' . $title, $body, array( 'Reply-To: ' . $email ) );
			return array( 'ok' => true );
		},
	) );
} );
