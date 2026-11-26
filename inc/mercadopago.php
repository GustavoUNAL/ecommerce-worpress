<?php
/**
 * Mercado Pago Checkout Pro. El Access Token no sale al navegador.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nb_mp_token(): string {
	return trim( (string) get_option( 'narino_mp_access_token', '' ) );
}

function nb_mp_sandbox(): bool {
	return (string) get_option( 'narino_mp_sandbox', '1' ) === '1';
}

function nb_mp_token_is_test( string $token ): bool {
	return str_starts_with( $token, 'TEST-' );
}

function nb_mp_items( array $lines, array $totals ): array {
	$items    = array();
	$subtotal = (int) $totals['subtotal'];
	$discount = (int) $totals['discount'];
	$target   = max( 0, $subtotal - $discount );
	$left     = $target;
	$last     = count( $lines ) - 1;

	foreach ( $lines as $index => $line ) {
		if ( $subtotal < 1 ) {
			$line_total = 0;
		} elseif ( $index === $last ) {
			$line_total = $left;
		} else {
			$line_total = (int) round( $target * ( $line['total'] / $subtotal ) );
			$left      -= $line_total;
		}
		$qty = (int) $line['qty'];
		if ( $qty > 1 && $line_total % $qty !== 0 ) {
			$items[] = array(
				'id'          => $line['id'],
				'title'       => $qty . ' × ' . $line['name'],
				'quantity'    => 1,
				'unit_price'  => $line_total,
				'currency_id' => 'COP',
			);
			continue;
		}
		$items[] = array(
			'id'          => $line['id'],
			'title'       => $line['name'] . ' · 250 g',
			'quantity'    => $qty,
			'unit_price'  => $qty > 0 ? (int) ( $line_total / $qty ) : 0,
			'currency_id' => 'COP',
		);
	}

	if ( (int) $totals['shipping'] > 0 ) {
		$items[] = array(
			'id'          => 'envio',
			'title'       => 'Envío',
			'quantity'    => 1,
			'unit_price'  => (int) $totals['shipping'],
			'currency_id' => 'COP',
		);
	}

	return $items;
}

function nb_mp_create_preference( array $order, array $lines, array $totals ): array {
	$token = nb_mp_token();
	if ( $token === '' ) {
		return array(
			'ok'      => false,
			'message' => 'Falta el Access Token de prueba de Mercado Pago. En WordPress → Café Nariño pega el que empieza por TEST-.',
		);
	}
	if ( nb_mp_sandbox() && ! nb_mp_token_is_test( $token ) ) {
		return array(
			'ok'      => false,
			'message' => 'El carrito está en modo prueba. El token tiene que ser el de prueba, el que empieza por TEST-.',
		);
	}

	$return = nb_url( 'pedido/' . $order['public_id'] );
	$body   = array(
		'items'                => nb_mp_items( $lines, $totals ),
		'payer'                => array(
			'name'    => $order['customer_name'],
			'email'   => $order['email'],
			'phone'   => array(
				'number' => preg_replace( '/\D+/', '', (string) $order['phone'] ),
			),
			'address' => array(
				'street_name' => $order['address'],
			),
		),
		'back_urls'            => array(
			'success' => $return,
			'failure' => $return,
			'pending' => $return,
		),
		'auto_return'          => 'approved',
		'external_reference'   => $order['public_id'],
		'statement_descriptor' => 'NARINO',
		'metadata'             => array(
			'order'   => $order['public_id'],
			'city'    => $order['city'],
			'address' => $order['address'],
		),
	);
	if ( is_ssl() ) {
		$body['notification_url'] = rest_url( 'narino/v1/mercadopago' );
	} else {
		unset( $body['auto_return'] );
	}

	$response = wp_remote_post(
		'https://api.mercadopago.com/checkout/preferences',
		array(
			'timeout' => 20,
			'headers' => array(
				'Authorization' => 'Bearer ' . $token,
				'Content-Type'  => 'application/json',
			),
			'body'    => wp_json_encode( $body ),
		)
	);

	if ( is_wp_error( $response ) ) {
		return array(
			'ok'      => false,
			'message' => 'No se pudo hablar con Mercado Pago.',
		);
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	$data = json_decode( (string) wp_remote_retrieve_body( $response ), true );
	if ( $code < 200 || $code >= 300 || ! is_array( $data ) ) {
		$message = 'Mercado Pago rechazó el pedido.';
		if ( is_array( $data ) && ! empty( $data['message'] ) ) {
			$message = 'Mercado Pago: ' . sanitize_text_field( (string) $data['message'] );
		}
		return array(
			'ok'      => false,
			'message' => $message,
		);
	}

	if ( nb_mp_sandbox() ) {
		$url = (string) ( $data['sandbox_init_point'] ?? '' );
		if ( $url === '' || ! wp_http_validate_url( $url ) ) {
			return array(
				'ok'      => false,
				'message' => 'Mercado Pago no abrió el checkout de prueba. Revisa que el token sea el de credenciales de prueba.',
			);
		}
	} else {
		$url = (string) ( $data['init_point'] ?? '' );
		if ( $url === '' || ! wp_http_validate_url( $url ) ) {
			return array(
				'ok'      => false,
				'message' => 'Mercado Pago no devolvió el enlace de pago.',
			);
		}
	}

	nb_order_set_preference( (int) $order['id'], (string) ( $data['id'] ?? '' ), $url );
	return array(
		'ok'  => true,
		'url' => $url,
	);
}

function nb_mp_payment_id_from_request( WP_REST_Request $request ): string {
	$data = $request->get_json_params();
	if ( is_array( $data ) && isset( $data['data']['id'] ) ) {
		return preg_replace( '/\D+/', '', (string) $data['data']['id'] );
	}
	$id = $request->get_param( 'data.id' );
	if ( ! $id ) {
		$id = $request->get_param( 'id' );
	}
	return preg_replace( '/\D+/', '', (string) $id );
}

function nb_mp_sync_payment( string $payment_id ): void {
	$payment_id = preg_replace( '/\D+/', '', $payment_id );
	$token      = nb_mp_token();
	if ( $payment_id === '' || $token === '' ) {
		return;
	}

	$response = wp_remote_get(
		'https://api.mercadopago.com/v1/payments/' . rawurlencode( $payment_id ),
		array(
			'timeout' => 20,
			'headers' => array(
				'Authorization' => 'Bearer ' . $token,
			),
		)
	);
	if ( is_wp_error( $response ) ) {
		return;
	}
	if ( (int) wp_remote_retrieve_response_code( $response ) !== 200 ) {
		return;
	}
	$data = json_decode( (string) wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $data ) ) {
		return;
	}

	$order = nb_order_by_public( (string) ( $data['external_reference'] ?? '' ) );
	if ( ! $order ) {
		return;
	}
	$amount = (int) round( (float) ( $data['transaction_amount'] ?? 0 ) );
	if ( $amount !== (int) $order['total'] ) {
		return;
	}
	if ( isset( $data['currency_id'] ) && $data['currency_id'] !== 'COP' ) {
		return;
	}

	$map = array(
		'approved'   => 'pagado',
		'pending'    => 'pendiente',
		'in_process' => 'pendiente',
		'rejected'   => 'rechazado',
		'cancelled'  => 'cancelado',
		'refunded'   => 'reembolsado',
	);
	$mp_status = (string) ( $data['status'] ?? '' );
	nb_order_apply_payment( $order, $map[ $mp_status ] ?? 'pendiente', $payment_id, $mp_status );
}

function nb_mp_webhook( WP_REST_Request $request ) {
	$payment_id = nb_mp_payment_id_from_request( $request );
	if ( $payment_id !== '' ) {
		nb_mp_sync_payment( $payment_id );
	}
	return new WP_REST_Response( array( 'ok' => true ), 200 );
}

function nb_mp_register_routes(): void {
	register_rest_route(
		'narino/v1',
		'/mercadopago',
		array(
			'methods'             => array( 'GET', 'POST' ),
			'callback'            => 'nb_mp_webhook',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'nb_mp_register_routes' );

function nb_mp_settings_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( isset( $_POST['narino_mp_save'] ) && check_admin_referer( 'narino_mp_save' ) ) {
		$token = sanitize_text_field( wp_unslash( $_POST['narino_mp_access_token'] ?? '' ) );
		if ( $token !== '' ) {
			update_option( 'narino_mp_access_token', $token, false );
		}
		update_option( 'narino_mp_sandbox', empty( $_POST['narino_mp_sandbox'] ) ? '0' : '1', false );
		echo '<div class="updated"><p>Guardado.</p></div>';
	}

	$has_token = nb_mp_token() !== '';
	$sandbox   = nb_mp_sandbox();
	echo '<div class="wrap"><h1>Café Nariño · Mercado Pago</h1>';
	echo '<p>El carrito abre Mercado Pago en modo prueba. En <a href="https://www.mercadopago.com.co/developers/panel/app" target="_blank" rel="noopener">Tus integraciones</a> entra a la aplicación, elige credenciales de prueba y copia el Access Token que empieza por <code>TEST-</code>.</p>';
	echo '<form method="post">';
	wp_nonce_field( 'narino_mp_save' );
	echo '<table class="form-table"><tr><th><label for="narino_mp_access_token">Access Token de prueba</label></th><td>';
	echo '<input name="narino_mp_access_token" id="narino_mp_access_token" class="regular-text" type="password" value="" autocomplete="off" placeholder="' . esc_attr( $has_token ? 'Ya hay un token. Déjalo vacío para conservarlo.' : 'TEST-…' ) . '">';
	echo '</td></tr><tr><th>Modo</th><td><label><input type="checkbox" name="narino_mp_sandbox" value="1" ' . checked( $sandbox, true, false ) . '> Checkout de prueba. No cobra dinero real.</label></td></tr></table>';
	submit_button( 'Guardar', 'primary', 'narino_mp_save' );
	echo '</form>';
	echo '<p>Aviso de pago: <code>' . esc_html( rest_url( 'narino/v1/mercadopago' ) ) . '</code></p>';

	echo '<h2>Pedidos</h2><table class="widefat striped"><thead><tr><th>Pedido</th><th>Cliente</th><th>Total</th><th>Estado</th><th>Pago</th><th>Fecha</th></tr></thead><tbody>';
	$rows = nb_orders_recent();
	if ( ! $rows ) {
		echo '<tr><td colspan="6">Todavía no hay pedidos.</td></tr>';
	}
	foreach ( $rows as $row ) {
		echo '<tr><td>' . esc_html( $row['public_id'] ) . '</td><td>' . esc_html( $row['customer_name'] ) . '<br>' . esc_html( $row['email'] ) . '</td><td>' . esc_html( nb_money( (int) $row['total'] ) ) . '</td><td>' . esc_html( $row['status'] ) . '</td><td>' . esc_html( (string) $row['mp_status'] ) . '</td><td>' . esc_html( $row['created_at'] ) . '</td></tr>';
	}
	echo '</tbody></table></div>';
}

function nb_mp_admin_menu(): void {
	add_menu_page(
		'Café Nariño',
		'Café Nariño',
		'manage_options',
		'narino-bonito',
		'nb_mp_settings_page',
		'dashicons-coffee',
		58
	);
}
add_action( 'admin_menu', 'nb_mp_admin_menu' );
