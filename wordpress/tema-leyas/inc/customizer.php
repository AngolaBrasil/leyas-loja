<?php
/**
 * Aparência > Personalizar > "Loja Leyas": textos e fotos editáveis sem código.
 *
 * @package Leyas
 */

defined( 'ABSPATH' ) || exit;

function leyas_mod_defaults() {
	return array(
		'leyas_top_1'        => 'Entregas conforme cobertura logística',
		'leyas_top_2'        => 'Compra 100% segura',
		'leyas_top_3'        => 'Pix, cartão e boleto',
		'leyas_hero_eyebrow' => 'Distribuidora de limpeza e descartáveis',
		'leyas_hero_title'   => 'Soluções em limpeza para sua',
		'leyas_hero_em'      => 'casa e empresa',
		'leyas_hero_text'    => 'Sacos de lixo, embalagens, descartáveis e produtos de limpeza com qualidade e excelente custo-benefício.',
		'leyas_hero_image'   => '',
		'leyas_hero_cta'     => 'Comprar agora',
		'leyas_hero_cta_url' => '',
		'leyas_about'        => 'Sacos de lixo, embalagens, descartáveis e produtos de limpeza para casa e empresa.',
		'leyas_legal'        => 'Leyas Distribuidora · CNPJ [pendente] · Endereço [pendente]',
		'leyas_pay'          => 'Pix, Cartão de crédito, Boleto',
		'leyas_whatsapp'     => '',
	);
}

add_action( 'customize_register', function ( WP_Customize_Manager $c ) {
	$c->add_section( 'leyas', array( 'title' => 'Loja Leyas', 'priority' => 25 ) );
	$fields = array(
		'leyas_whatsapp'     => array( 'WhatsApp (só números, com DDI e DDD. Ex.: 5511999999999)', 'text' ),
		'leyas_top_1'        => array( 'Barra do topo: frase 1', 'text' ),
		'leyas_top_2'        => array( 'Barra do topo: frase 2', 'text' ),
		'leyas_top_3'        => array( 'Barra do topo: frase 3', 'text' ),
		'leyas_hero_eyebrow' => array( 'Banner: etiqueta', 'text' ),
		'leyas_hero_title'   => array( 'Banner: título', 'text' ),
		'leyas_hero_em'      => array( 'Banner: final do título em verde', 'text' ),
		'leyas_hero_text'    => array( 'Banner: texto', 'textarea' ),
		'leyas_hero_cta'     => array( 'Banner: texto do botão', 'text' ),
		'leyas_hero_cta_url' => array( 'Banner: link do botão (vazio = loja)', 'url' ),
		'leyas_about'        => array( 'Rodapé: sobre a Leyas', 'textarea' ),
		'leyas_legal'        => array( 'Rodapé: CNPJ e endereço', 'text' ),
		'leyas_pay'          => array( 'Rodapé: formas de pagamento (separe por vírgula)', 'text' ),
	);
	$defaults = leyas_mod_defaults();
	foreach ( $fields as $id => $f ) {
		$c->add_setting( $id, array(
			'default'           => $defaults[ $id ],
			'sanitize_callback' => 'url' === $f[1] ? 'esc_url_raw' : ( 'textarea' === $f[1] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
		) );
		$c->add_control( $id, array( 'label' => $f[0], 'section' => 'leyas', 'type' => $f[1] ) );
	}
	$c->add_setting( 'leyas_hero_image', array( 'default' => '', 'sanitize_callback' => 'absint' ) );
	$c->add_control( new WP_Customize_Media_Control( $c, 'leyas_hero_image', array(
		'label'     => 'Banner: foto (recomendado 1600 x 900, foto real)',
		'section'   => 'leyas',
		'mime_type' => 'image',
	) ) );
} );
