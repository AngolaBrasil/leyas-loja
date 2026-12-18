<?php
/**
 * Desinstalação: remove as opções do plugin. Leads (CPT leyas_lead) e cores dos termos
 * são mantidos de propósito para não apagar dados comerciais; remova-os manualmente se desejar.
 */
defined( 'WP_UNINSTALL_PLUGIN' ) || exit;
delete_option( 'leyas_complementos' );
delete_option( 'leyas_term_order_done' );
