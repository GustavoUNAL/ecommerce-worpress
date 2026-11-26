<?php
/**
 * Carrito en cookie. El precio siempre sale del catálogo, no del navegador.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nb_cookie_path(): string {
	$path = (string) COOKIEPATH;
	return $path !== '' ? $path : '/';
}

function nb_set_cookie( string $name, string $value, int $ttl ): void {
	setcookie(
		$name,
		$value,
		array(
			'expires'  => time() + $ttl,
			'path'     => nb_cookie_path(),
			'secure'   => is_ssl(),
			'httponly' => true,
			'samesite' => 'Lax',
		)
	);
	$_COOKIE[ $name ] = $value;
}

function nb_clear_cookie( string $name ): void {
	setcookie(
		$name,
		'',
		array(
			'expires'  => time() - DAY_IN_SECONDS,
			'path'     => nb_cookie_path(),
			'secure'   => is_ssl(),
			'httponly' => true,
			'samesite' => 'Lax',
		)
	);
	unset( $_COOKIE[ $name ] );
}

function nb_cart_get(): array {
	$raw  = isset( $_COOKIE['narino_cart'] ) ? wp_unslash( $_COOKIE['narino_cart'] ) : '';
	$data = json_decode( (string) $raw, true );
	if ( ! is_array( $data ) ) {
		return array();
	}
	$clean = array();
	foreach ( $data as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$id  = sanitize_title( (string) ( $row['id'] ?? '' ) );
		$qty = (int) ( $row['qty'] ?? 0 );
		if ( ! nb_product( $id ) || $qty < 1 ) {
			continue;
		}
		$qty = min( $qty, nb_stock( $id ) );
		if ( $qty < 1 ) {
			continue;
		}
		$clean[] = array(
			'id'  => $id,
			'qty' => $qty,
		);
	}
	return $clean;
}

function nb_cart_save( array $items ): void {
	nb_set_cookie( 'narino_cart', wp_json_encode( array_values( $items ) ), 14 * DAY_IN_SECONDS );
}

function nb_cart_clear(): void {
	nb_clear_cookie( 'narino_cart' );
}

function nb_coupon(): string {
	$code = isset( $_COOKIE['narino_coupon'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_COOKIE['narino_coupon'] ) ) ) : '';
	return $code === 'BIENVENIDA10' ? $code : '';
}

function nb_coupon_set( string $code ): void {
	$code = strtoupper( trim( $code ) );
	if ( $code === '' ) {
		nb_clear_cookie( 'narino_coupon' );
		return;
	}
	if ( $code !== 'BIENVENIDA10' ) {
		return;
	}
	nb_set_cookie( 'narino_coupon', $code, 14 * DAY_IN_SECONDS );
}

function nb_cart_lines(): array {
	$lines = array();
	foreach ( nb_cart_get() as $row ) {
		$product = nb_product( $row['id'] );
		if ( ! $product ) {
			continue;
		}
		$unit    = (int) $product['price'];
		$lines[] = array(
			'id'    => $product['id'],
			'name'  => $product['name'],
			'label' => $product['variant_label'],
			'photo' => $product['photo'],
			'qty'   => (int) $row['qty'],
			'unit'  => $unit,
			'total' => $unit * (int) $row['qty'],
		);
	}
	return $lines;
}

function nb_cart_count(): int {
	$count = 0;
	foreach ( nb_cart_lines() as $line ) {
		$count += $line['qty'];
	}
	return $count;
}

function nb_totals(): array {
	$subtotal = 0;
	foreach ( nb_cart_lines() as $line ) {
		$subtotal += $line['total'];
	}
	$coupon   = nb_coupon();
	$discount = ( $coupon === 'BIENVENIDA10' && $subtotal > 0 ) ? (int) round( $subtotal * 0.1 ) : 0;
	$shipping = 0;
	if ( $subtotal > 0 ) {
		$shipping = $subtotal >= 250000 ? 0 : 12900;
	}
	return array(
		'subtotal' => $subtotal,
		'discount' => $discount,
		'shipping' => $shipping,
		'total'    => $subtotal - $discount + $shipping,
		'coupon'   => $coupon,
	);
}

function nb_cart_add( string $id, int $qty ): string {
	$product = nb_product( $id );
	if ( ! $product ) {
		return 'No encontramos ese producto.';
	}
	$qty = max( 1, $qty );
	$available = nb_stock( $id );
	if ( $available < 1 ) {
		return $product['name'] . ' está agotado.';
	}
	$items = nb_cart_get();
	$found = false;
	foreach ( $items as &$item ) {
		if ( $item['id'] !== $id ) {
			continue;
		}
		$next = $item['qty'] + $qty;
		if ( $next > $available ) {
			return 'Solo quedan ' . $available . ' de ' . $product['variant_label'] . '.';
		}
		$item['qty'] = $next;
		$found       = true;
		break;
	}
	unset( $item );
	if ( ! $found ) {
		if ( $qty > $available ) {
			return 'Solo quedan ' . $available . ' de ' . $product['variant_label'] . '.';
		}
		$items[] = array(
			'id'  => $id,
			'qty' => $qty,
		);
	}
	nb_cart_save( $items );
	return '';
}

function nb_cart_set_qty( string $id, int $qty ): void {
	$available = nb_stock( $id );
	$qty       = max( 0, min( $available, $qty ) );
	$items     = array();
	$seen      = false;
	foreach ( nb_cart_get() as $item ) {
		if ( $item['id'] !== $id ) {
			$items[] = $item;
			continue;
		}
		$seen = true;
		if ( $qty > 0 ) {
			$items[] = array(
				'id'  => $id,
				'qty' => $qty,
			);
		}
	}
	if ( ! $seen && $qty > 0 && nb_product( $id ) ) {
		$items[] = array(
			'id'  => $id,
			'qty' => $qty,
		);
	}
	nb_cart_save( $items );
}

function nb_flash_set( array $data ): void {
	nb_set_cookie( 'narino_flash', base64_encode( wp_json_encode( $data ) ), 120 );
}

function nb_flash_take(): array {
	if ( empty( $_COOKIE['narino_flash'] ) ) {
		return array();
	}
	$raw = base64_decode( (string) wp_unslash( $_COOKIE['narino_flash'] ), true );
	nb_clear_cookie( 'narino_flash' );
	$data = json_decode( (string) $raw, true );
	return is_array( $data ) ? $data : array();
}

function nb_redirect( string $path ): void {
	wp_safe_redirect( nb_url( $path ) );
	exit;
}

function nb_handle_cart_post(): void {
	if ( ( $_SERVER['REQUEST_METHOD'] ?? '' ) !== 'POST' || empty( $_POST['nb_action'] ) ) {
		return;
	}
	$nonce = isset( $_POST['nb_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nb_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'nb_cart' ) ) {
		wp_die( 'El formulario venció. Vuelve atrás e inténtalo de nuevo.', 'Formulario vencido', array( 'response' => 403 ) );
	}

	$action = sanitize_key( wp_unslash( $_POST['nb_action'] ) );
	$id     = sanitize_title( (string) ( $_POST['product_id'] ?? '' ) );
	$back   = isset( $_POST['back'] ) ? (string) wp_unslash( $_POST['back'] ) : '';
	$back   = wp_validate_redirect( $back, nb_url( '/' ) );

	if ( $action === 'add' ) {
		$message = nb_cart_add( $id, (int) ( $_POST['qty'] ?? 1 ) );
		if ( $message !== '' ) {
			nb_flash_set( array( 'error' => $message ) );
		}
		wp_safe_redirect( add_query_arg( 'carrito', '1', $back ) );
		exit;
	}

	if ( $action === 'qty' ) {
		nb_cart_set_qty( $id, (int) ( $_POST['qty'] ?? 0 ) );
		wp_safe_redirect( add_query_arg( 'carrito', '1', $back ) );
		exit;
	}

	if ( $action === 'remove' ) {
		nb_cart_set_qty( $id, 0 );
		wp_safe_redirect( add_query_arg( 'carrito', '1', $back ) );
		exit;
	}

	if ( $action === 'clear' ) {
		nb_cart_clear();
		nb_redirect( 'carrito' );
	}

	if ( $action === 'coupon' ) {
		$code = strtoupper( sanitize_text_field( wp_unslash( $_POST['coupon'] ?? '' ) ) );
		if ( $code !== '' && $code !== 'BIENVENIDA10' ) {
			nb_flash_set( array( 'coupon_error' => 'Ese cupón no está activo.' ) );
		} else {
			nb_coupon_set( $code );
			if ( $code === 'BIENVENIDA10' ) {
				nb_flash_set( array( 'coupon_ok' => 'Cupón aplicado: 10% en los productos.' ) );
			}
		}
		$target = isset( $_POST['next'] ) && $_POST['next'] === 'pago' ? 'pago' : 'carrito';
		nb_redirect( $target );
	}

	if ( $action === 'checkout' ) {
		nb_checkout_submit();
	}
}
add_action( 'init', 'nb_handle_cart_post' );
