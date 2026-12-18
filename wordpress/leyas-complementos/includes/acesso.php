<?php
/**
 * Acesso fácil ao Cadastro Leyas.
 *
 * - Endereço curto: /cadastro (ou /painel) leva ao login e cai direto no Cadastro Leyas.
 * - Quem não é administrador (ex.: Gerente de Loja) entra direto no Cadastro
 *   e vê um menu enxuto: Cadastro, Pedidos, Leads e Perfil.
 *
 * @package Leyas_Complementos
 */

defined( 'ABSPATH' ) || exit;

/** Endereço da tela de cadastro no painel. */
function leyas_acesso_cadastro_url() {
	return admin_url( 'admin.php?page=leyas-cadastro' );
}

/** Usuário que deve ver o painel simplificado (cadastra produtos, mas não administra o site). */
function leyas_acesso_simplificado( $user = null ) {
	$user = $user ? $user : wp_get_current_user();
	if ( ! $user || ! $user->exists() ) {
		return false;
	}
	$simples = user_can( $user, 'edit_products' ) && ! user_can( $user, 'manage_options' );
	return (bool) apply_filters( 'leyas_acesso_simplificado', $simples, $user );
}

/* 1. Endereço curto /cadastro e /painel. */
add_action( 'init', function () {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		return;
	}
	$path = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
	$base = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	$rel  = trim( substr( (string) $path, strlen( rtrim( $base, '/' ) ) ), '/' );
	$atalhos = apply_filters( 'leyas_acesso_atalhos', array( 'cadastro', 'painel' ) );
	if ( '' === $rel || ! in_array( strtolower( $rel ), $atalhos, true ) ) {
		return;
	}
	$destino = leyas_acesso_cadastro_url();
	if ( ! is_user_logged_in() ) {
		$destino = wp_login_url( $destino );
	}
	nocache_headers();
	wp_safe_redirect( $destino, 302 );
	exit;
}, 1 );

/* 2. Depois do login, quem usa o painel simplificado cai no Cadastro. */
add_filter( 'login_redirect', function ( $redirect_to, $requested, $user ) {
	if ( $user instanceof WP_User && leyas_acesso_simplificado( $user ) ) {
		if ( empty( $requested ) || false !== strpos( $requested, 'wp-admin/index.php' ) || untrailingslashit( $requested ) === untrailingslashit( admin_url() ) ) {
			return leyas_acesso_cadastro_url();
		}
	}
	return $redirect_to;
}, 99, 3 );

/* WooCommerce manda o Gerente de Loja para "Minha conta" no login pela loja: corrige. */
add_filter( 'woocommerce_login_redirect', function ( $redirect, $user ) {
	return ( $user instanceof WP_User && leyas_acesso_simplificado( $user ) ) ? leyas_acesso_cadastro_url() : $redirect;
}, 99, 2 );

/* Painel inicial do WordPress vira o Cadastro para o perfil simplificado. */
add_action( 'load-index.php', function () {
	if ( leyas_acesso_simplificado() ) {
		wp_safe_redirect( leyas_acesso_cadastro_url() );
		exit;
	}
} );

/* 3. Menu enxuto. */
add_action( 'admin_menu', function () {
	if ( ! leyas_acesso_simplificado() ) {
		return;
	}
	global $menu;
	$manter = apply_filters( 'leyas_acesso_menu', array(
		'leyas-cadastro',
		'woocommerce',
		'edit.php?post_type=leyas_lead',
		'profile.php',
	) );
	foreach ( (array) $menu as $item ) {
		if ( empty( $item[2] ) ) {
			continue;
		}
		if ( ! in_array( $item[2], $manter, true ) && 0 !== strpos( $item[2], 'separator' ) ) {
			remove_menu_page( $item[2] );
		}
	}
	/* Dentro de WooCommerce, só Pedidos e Clientes. */
	global $submenu;
	if ( isset( $submenu['woocommerce'] ) ) {
		foreach ( $submenu['woocommerce'] as $sub ) {
			$slug = $sub[2];
			if ( false === strpos( $slug, 'shop_order' ) && 'wc-orders' !== $slug && false === strpos( $slug, 'customers' ) ) {
				remove_submenu_page( 'woocommerce', $slug );
			}
		}
	}
}, 9999 );

/* Barra do topo: atalho "Cadastro Leyas" para todos que cadastram produtos. */
add_action( 'admin_bar_menu', function ( $bar ) {
	if ( ! current_user_can( 'edit_products' ) ) {
		return;
	}
	$bar->add_node( array(
		'id'    => 'leyas-cadastro',
		'title' => '<span class="ab-icon dashicons dashicons-products" style="top:2px"></span>Cadastro Leyas',
		'href'  => leyas_acesso_cadastro_url(),
	) );
}, 35 );

add_action( 'admin_bar_menu', function ( $bar ) {
	if ( leyas_acesso_simplificado() ) {
		foreach ( array( 'wp-logo', 'comments', 'new-content', 'updates', 'customize', 'search', 'command-palette' ) as $id ) {
			$bar->remove_node( $id );
		}
	}
}, 9999 );

/* Cadastro Leyas fica no topo do menu para o perfil simplificado. */
add_filter( 'custom_menu_order', function ( $on ) {
	return leyas_acesso_simplificado() ? true : $on;
} );
add_filter( 'menu_order', function ( $order ) {
	if ( ! leyas_acesso_simplificado() || ! is_array( $order ) ) {
		return $order;
	}
	$topo = array( 'leyas-cadastro', 'woocommerce', 'edit.php?post_type=leyas_lead' );
	return array_values( array_unique( array_merge( array_intersect( $topo, $order ), $order ) ) );
}, 99 );

/* Esconde avisos de outros plugins na tela de cadastro para o perfil simplificado. */
add_action( 'in_admin_header', function () {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && false !== strpos( (string) $screen->id, 'leyas-cadastro' ) && leyas_acesso_simplificado() ) {
		remove_all_actions( 'admin_notices' );
		remove_all_actions( 'all_admin_notices' );
	}
}, 1000 );
