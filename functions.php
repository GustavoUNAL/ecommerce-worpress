<?php
/**
 * Café Mi Nariño Bonito
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/inc/catalog.php';
require get_template_directory() . '/inc/cart.php';
require get_template_directory() . '/inc/orders.php';
require get_template_directory() . '/inc/mercadopago.php';
require get_template_directory() . '/inc/render.php';

function nb_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array() );
}
add_action( 'after_setup_theme', 'nb_setup' );

function nb_assets(): void {
	wp_enqueue_style( 'narino-bonito', get_stylesheet_uri(), array(), '1.1.1' );
	wp_enqueue_script( 'narino-bonito', get_template_directory_uri() . '/assets/theme.js', array(), '1.1.1', true );
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
}
add_action( 'wp_enqueue_scripts', 'nb_assets', 20 );

function nb_query_vars( array $vars ): array {
	$vars[] = 'nb_view';
	$vars[] = 'nb_id';
	return $vars;
}
add_filter( 'query_vars', 'nb_query_vars' );

function nb_rewrites(): void {
	$paths = array( 'tienda', 'carrito', 'pago', 'pedidos', 'origen', 'historia', 'contacto', 'preguntas', 'privacidad', 'terminos', 'envios' );
	foreach ( $paths as $path ) {
		add_rewrite_rule( '^' . $path . '/?$', 'index.php?nb_view=' . $path, 'top' );
	}
	add_rewrite_rule( '^producto/([^/]+)/?$', 'index.php?nb_view=producto&nb_id=$matches[1]', 'top' );
	add_rewrite_rule( '^pedido/([^/]+)/?$', 'index.php?nb_view=pedido&nb_id=$matches[1]', 'top' );
}
add_action( 'init', 'nb_rewrites' );

function nb_template( string $template ): string {
	if ( get_query_var( 'nb_view' ) ) {
		return get_template_directory() . '/templates/route.php';
	}
	return $template;
}
add_filter( 'template_include', 'nb_template' );

function nb_avoid_404( $handled, $query ) {
	if ( get_query_var( 'nb_view' ) ) {
		$query->is_404 = false;
		return true;
	}
	return $handled;
}
add_filter( 'pre_handle_404', 'nb_avoid_404', 10, 2 );

function nb_no_canonical( $redirect ) {
	if ( get_query_var( 'nb_view' ) ) {
		return false;
	}
	return $redirect;
}
add_filter( 'redirect_canonical', 'nb_no_canonical' );

function nb_document_title( $title ) {
	$view = nb_view();
	$map  = array(
		'home'       => 'Mi Nariño Bonito · Un café con el alma de Nariño',
		'tienda'     => 'Comprar café · Mi Nariño Bonito',
		'producto'   => 'Café · Mi Nariño Bonito',
		'carrito'    => 'Carrito · Café mi Nariño Bonito',
		'pago'       => 'Datos del pedido · Mi Nariño Bonito',
		'pedido'     => 'Pedido · Café mi Nariño Bonito',
		'pedidos'    => 'Mis pedidos · Café mi Nariño Bonito',
		'origen'     => 'Nuestro origen · Mi Nariño Bonito',
		'historia'   => 'Nuestra historia · Mi Nariño Bonito',
		'contacto'   => 'Contacto · Mi Nariño Bonito',
		'preguntas'  => 'Preguntas frecuentes · Mi Nariño Bonito',
		'privacidad' => 'Privacidad · Mi Nariño Bonito',
		'terminos'   => 'Términos · Café mi Nariño Bonito',
		'envios'     => 'Envíos y devoluciones · Mi Nariño Bonito',
	);
	if ( $view === 'producto' ) {
		$product = nb_product( (string) get_query_var( 'nb_id' ) );
		if ( $product ) {
			return $product['name'] . ' · Café mi Nariño Bonito';
		}
	}
	return $map[ $view ] ?? $title;
}
add_filter( 'pre_get_document_title', 'nb_document_title' );

function nb_view(): string {
	$view = (string) get_query_var( 'nb_view' );
	if ( $view !== '' ) {
		return $view;
	}
	if ( is_front_page() ) {
		return 'home';
	}
	return '';
}

function nb_sync_return_payment(): void {
	if ( nb_view() !== 'pedido' ) {
		return;
	}
	$payment = isset( $_GET['payment_id'] ) ? sanitize_text_field( wp_unslash( $_GET['payment_id'] ) ) : '';
	if ( $payment === '' && isset( $_GET['collection_id'] ) ) {
		$payment = sanitize_text_field( wp_unslash( $_GET['collection_id'] ) );
	}
	if ( $payment !== '' ) {
		nb_mp_sync_payment( $payment );
	}
	$order = nb_order_by_public( (string) get_query_var( 'nb_id' ) );
	if ( $order && $order['status'] === 'pagado' ) {
		nb_cart_clear();
	}
}
add_action( 'template_redirect', 'nb_sync_return_payment' );

function nb_activate(): void {
	nb_install_orders_table();
	nb_rewrites();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'nb_activate' );

function nb_maybe_install(): void {
	if ( get_option( 'narino_db_version' ) === '1' ) {
		return;
	}
	nb_install_orders_table();
	flush_rewrite_rules( false );
	update_option( 'narino_db_version', '1', false );
}
add_action( 'init', 'nb_maybe_install', 5 );
