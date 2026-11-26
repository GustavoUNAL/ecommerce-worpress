<?php
/**
 * Pedidos de la tienda. El cobro lo confirma Mercado Pago.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nb_orders_table(): string {
	global $wpdb;
	return $wpdb->prefix . 'narino_orders';
}

function nb_install_orders_table(): void {
	global $wpdb;
	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	$table   = nb_orders_table();
	$charset = $wpdb->get_charset_collate();
	$sql     = "CREATE TABLE $table (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		public_id varchar(32) NOT NULL,
		status varchar(20) NOT NULL DEFAULT 'pendiente',
		customer_name varchar(190) NOT NULL,
		email varchar(190) NOT NULL,
		phone varchar(40) NOT NULL,
		address text NOT NULL,
		city varchar(120) NOT NULL,
		department varchar(80) NOT NULL,
		notes text NULL,
		items_json longtext NOT NULL,
		subtotal int(11) NOT NULL DEFAULT 0,
		discount int(11) NOT NULL DEFAULT 0,
		shipping int(11) NOT NULL DEFAULT 0,
		total int(11) NOT NULL DEFAULT 0,
		coupon varchar(40) NULL,
		mp_preference_id varchar(80) NULL,
		mp_init_point text NULL,
		mp_payment_id varchar(40) NULL,
		mp_status varchar(40) NULL,
		stock_applied tinyint(1) NOT NULL DEFAULT 0,
		created_at datetime NOT NULL,
		PRIMARY KEY  (id),
		UNIQUE KEY public_id (public_id)
	) $charset;";
	dbDelta( $sql );
}

function nb_new_public_id(): string {
	$alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
	$tail     = '';
	for ( $i = 0; $i < 4; $i++ ) {
		$tail .= $alphabet[ random_int( 0, strlen( $alphabet ) - 1 ) ];
	}
	return 'NB-' . gmdate( 'Ymd' ) . '-' . $tail;
}

function nb_order_insert( array $customer, array $lines, array $totals ): int {
	global $wpdb;
	$public = nb_new_public_id();
	$wpdb->insert(
		nb_orders_table(),
		array(
			'public_id'     => $public,
			'status'        => 'pendiente',
			'customer_name' => $customer['name'],
			'email'         => $customer['email'],
			'phone'         => $customer['phone'],
			'address'       => $customer['address'],
			'city'          => $customer['city'],
			'department'    => $customer['department'],
			'notes'         => $customer['notes'],
			'items_json'    => wp_json_encode( $lines ),
			'subtotal'      => $totals['subtotal'],
			'discount'      => $totals['discount'],
			'shipping'      => $totals['shipping'],
			'total'         => $totals['total'],
			'coupon'        => $totals['coupon'],
			'created_at'    => current_time( 'mysql' ),
		),
		array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%d', '%d', '%s', '%s' )
	);
	return (int) $wpdb->insert_id;
}

function nb_order_by_id( int $id ): ?array {
	global $wpdb;
	$row = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . nb_orders_table() . ' WHERE id = %d', $id ), ARRAY_A );
	return is_array( $row ) ? $row : null;
}

function nb_order_by_public( string $public_id ): ?array {
	global $wpdb;
	$public_id = strtoupper( sanitize_text_field( $public_id ) );
	$row       = $wpdb->get_row( $wpdb->prepare( 'SELECT * FROM ' . nb_orders_table() . ' WHERE public_id = %s', $public_id ), ARRAY_A );
	return is_array( $row ) ? $row : null;
}

function nb_orders_by_email( string $email ): array {
	global $wpdb;
	$email = sanitize_email( $email );
	if ( $email === '' ) {
		return array();
	}
	$rows = $wpdb->get_results(
		$wpdb->prepare( 'SELECT * FROM ' . nb_orders_table() . ' WHERE email = %s ORDER BY id DESC LIMIT 20', $email ),
		ARRAY_A
	);
	return is_array( $rows ) ? $rows : array();
}

function nb_orders_recent( int $limit = 40 ): array {
	global $wpdb;
	$limit = max( 1, min( 100, $limit ) );
	$rows  = $wpdb->get_results( $wpdb->prepare( 'SELECT * FROM ' . nb_orders_table() . ' ORDER BY id DESC LIMIT %d', $limit ), ARRAY_A );
	return is_array( $rows ) ? $rows : array();
}

function nb_order_set_preference( int $id, string $preference_id, string $init_point ): void {
	global $wpdb;
	$wpdb->update(
		nb_orders_table(),
		array(
			'mp_preference_id' => $preference_id,
			'mp_init_point'    => $init_point,
		),
		array( 'id' => $id ),
		array( '%s', '%s' ),
		array( '%d' )
	);
}

function nb_order_apply_payment( array $order, string $status, string $payment_id, string $mp_status ): void {
	global $wpdb;
	$wpdb->update(
		nb_orders_table(),
		array(
			'status'        => $status,
			'mp_payment_id' => $payment_id,
			'mp_status'     => $mp_status,
		),
		array( 'id' => (int) $order['id'] ),
		array( '%s', '%s', '%s' ),
		array( '%d' )
	);

	if ( $status !== 'pagado' || (int) $order['stock_applied'] === 1 ) {
		return;
	}

	$items = json_decode( (string) $order['items_json'], true );
	if ( ! is_array( $items ) ) {
		return;
	}
	$stock = nb_stock_map();
	foreach ( $items as $item ) {
		$pid = sanitize_title( (string) ( $item['id'] ?? '' ) );
		$qty = (int) ( $item['qty'] ?? 0 );
		if ( $pid === '' || $qty < 1 || ! isset( $stock[ $pid ] ) ) {
			continue;
		}
		$stock[ $pid ] = max( 0, $stock[ $pid ] - $qty );
	}
	update_option( 'narino_stock', $stock, false );
	$wpdb->update(
		nb_orders_table(),
		array( 'stock_applied' => 1 ),
		array( 'id' => (int) $order['id'] ),
		array( '%d' ),
		array( '%d' )
	);
}

function nb_checkout_customer_from_post(): array {
	return array(
		'name'       => sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ),
		'email'      => sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ),
		'phone'      => sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ),
		'address'    => sanitize_text_field( wp_unslash( $_POST['address'] ?? '' ) ),
		'city'       => sanitize_text_field( wp_unslash( $_POST['city'] ?? '' ) ),
		'department' => sanitize_text_field( wp_unslash( $_POST['department'] ?? '' ) ),
		'notes'      => sanitize_textarea_field( wp_unslash( $_POST['notes'] ?? '' ) ),
		'terms'      => ! empty( $_POST['accept_terms'] ),
	);
}

function nb_checkout_errors( array $customer ): array {
	$errors = array();
	$phone  = preg_replace( '/\D+/', '', $customer['phone'] );
	if ( mb_strlen( $customer['name'] ) < 3 ) {
		$errors['name'] = 'Escribe el nombre de quien recibe.';
	}
	if ( ! is_email( $customer['email'] ) ) {
		$errors['email'] = 'Escribe un correo válido.';
	}
	if ( strlen( (string) $phone ) < 10 || strlen( (string) $phone ) > 13 ) {
		$errors['phone'] = 'Escribe un celular de 10 dígitos.';
	}
	if ( mb_strlen( $customer['address'] ) < 5 ) {
		$errors['address'] = 'Escribe la dirección de envío.';
	}
	if ( mb_strlen( $customer['city'] ) < 2 ) {
		$errors['city'] = 'Escribe la ciudad.';
	}
	if ( ! in_array( $customer['department'], nb_departments(), true ) ) {
		$errors['department'] = 'Elige el departamento.';
	}
	if ( ! $customer['terms'] ) {
		$errors['accept_terms'] = 'Acepta los términos para dejar el pedido.';
	}
	return $errors;
}

function nb_checkout_submit(): void {
	$lines  = nb_cart_lines();
	$totals = nb_totals();
	if ( ! $lines || $totals['total'] < 1 ) {
		nb_flash_set( array( 'form_error' => 'El carrito está vacío.' ) );
		nb_redirect( 'carrito' );
	}
	foreach ( $lines as $line ) {
		if ( $line['qty'] > nb_stock( $line['id'] ) ) {
			nb_flash_set( array( 'form_error' => 'Ya no hay suficientes unidades de ' . $line['name'] . '.' ) );
			nb_redirect( 'carrito' );
		}
	}

	$customer = nb_checkout_customer_from_post();
	$errors   = nb_checkout_errors( $customer );
	if ( $errors ) {
		nb_flash_set(
			array(
				'errors' => $errors,
				'form'   => $customer,
			)
		);
		nb_redirect( 'pago' );
	}

	$pay = sanitize_key( (string) wp_unslash( $_POST['pay_with'] ?? 'mercadopago' ) );
	if ( $pay === 'prueba' ) {
		if ( ! nb_mp_sandbox() ) {
			nb_flash_set(
				array(
					'form_error' => 'La compra de prueba está apagada. El pago sigue por Mercado Pago.',
					'form'       => $customer,
				)
			);
			nb_redirect( 'pago' );
		}
		$order_id = nb_order_insert( $customer, $lines, $totals );
		$order    = nb_order_by_id( $order_id );
		if ( ! $order ) {
			nb_flash_set( array( 'form_error' => 'No se pudo guardar el pedido.', 'form' => $customer ) );
			nb_redirect( 'pago' );
		}
		nb_order_apply_payment( $order, 'pagado', 'prueba-' . $order['public_id'], 'prueba' );
		nb_cart_clear();
		nb_redirect( 'pedido/' . $order['public_id'] );
	}

	if ( nb_mp_token() === '' ) {
		nb_flash_set(
			array(
				'form_error' => 'Mercado Pago todavía no está conectado. Usa Completar compra de prueba: el pedido queda aprobado y no se cobra.',
				'form'       => $customer,
			)
		);
		nb_redirect( 'pago' );
	}

	$order_id = nb_order_insert( $customer, $lines, $totals );
	$order    = nb_order_by_id( $order_id );
	if ( ! $order ) {
		nb_flash_set( array( 'form_error' => 'No se pudo guardar el pedido.', 'form' => $customer ) );
		nb_redirect( 'pago' );
	}

	$result = nb_mp_create_preference( $order, $lines, $totals );
	if ( empty( $result['ok'] ) ) {
		nb_flash_set(
			array(
				'form_error' => $result['message'] ?? 'Mercado Pago no abrió el pago.',
				'form'       => $customer,
			)
		);
		nb_redirect( 'pago' );
	}

	wp_redirect( $result['url'] );
	exit;
}
