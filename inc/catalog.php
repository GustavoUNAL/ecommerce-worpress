<?php
/**
 * Catálogo fijo de Café Mi Nariño Bonito. Los precios los confirma el servidor.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nb_store(): array {
	return array(
		'name'          => 'Mi Nariño Bonito',
		'brand'         => 'Café mi Nariño Bonito',
		'slogan'        => 'Un café con el alma de Nariño',
		'announcement'  => 'Del corazón de Nariño a tu mesa.',
		'phone_display' => '312 987 56239',
		'phone_wa'      => '5731298756239',
		'address'       => 'Pasto, Calle 21 #22-33',
		'finca'         => 'Finca San Sebastián, vereda La Arboleda, Buesaco, Nariño',
		'altitude'      => '1.630 m s. n. m.',
		'about'         => 'Café de origen de Nariño. Cuatro variedades, tostadas y molidas, en bolsa de 250 g.',
	);
}

function nb_money( int $value ): string {
	return '$ ' . number_format( $value, 0, ',', '.' );
}

function nb_url( string $path = '' ): string {
	$path = ltrim( $path, '/' );
	return $path === '' ? home_url( '/' ) : home_url( '/' . $path );
}

function nb_img( string $file ): string {
	return get_template_directory_uri() . '/assets/images/' . rawurlencode( $file );
}

function nb_whatsapp( string $text ): string {
	$store = nb_store();
	return 'https://wa.me/' . $store['phone_wa'] . '?text=' . rawurlencode( $text );
}

function nb_products(): array {
	return array(
		array(
			'id'            => 'bourbon-rosado',
			'name'          => 'Café Bourbon Rosado',
			'short'         => 'Bourbon Rosado',
			'badge'         => 'Tostado y molido',
			'photo'         => 'bourbon-rosado.jpg',
			'size'          => '250 g',
			'origin'        => 'Buesaco, Nariño',
			'variety'       => 'Bourbon Rosado',
			'price'         => 35000,
			'stock'         => 28,
			'linea'         => 'molido',
			'featured'      => 1,
			'variant_label' => 'Tostado y molido · 250 g',
			'profile'       => 'Café de origen, tostado y molido. Aroma intenso y sabor equilibrado, sin aditivos ni conservantes.',
			'description'   => 'Sale de la Finca San Sebastián, en la vereda La Arboleda, Buesaco, a una altura aproximada de 1.630 m s. n. m. Granos seleccionados y tostados de forma artesanal por manos campesinas de Nariño. La bolsa trae 250 g, con pureza del 100%.',
		),
		array(
			'id'            => 'caturra',
			'name'          => 'Café Caturra',
			'short'         => 'Caturra',
			'badge'         => 'Tostado y molido',
			'photo'         => 'caturra-narino.jpg',
			'size'          => '250 g',
			'origin'        => 'Nariño, Colombia',
			'variety'       => 'Caturra',
			'price'         => 35000,
			'stock'         => 24,
			'linea'         => 'molido',
			'featured'      => 2,
			'variant_label' => 'Tostado y molido · 250 g',
			'profile'       => 'Variedad de las montañas de Nariño, tostada y molida, en su propia bolsa de 250 g.',
			'description'   => 'Caturra es la segunda bolsa de la casa. Sale tostada y molida, lista para la cafetera de todos los días. El empaque lleva las montañas, la finca y las cerezas, con el nombre de la variedad al frente.',
		),
		array(
			'id'            => 'castillo',
			'name'          => 'Café Castillo',
			'short'         => 'Castillo',
			'badge'         => 'Tostado y molido',
			'photo'         => 'castillo-narino.jpg',
			'size'          => '250 g',
			'origin'        => 'Nariño, Colombia',
			'variety'       => 'Castillo',
			'price'         => 35000,
			'stock'         => 22,
			'linea'         => 'molido',
			'featured'      => 3,
			'variant_label' => 'Tostado y molido · 250 g',
			'profile'       => 'Variedad de la región, tostada y molida, con empaque en terracota y crema.',
			'description'   => 'Castillo acompaña al Bourbon Rosado en la misma presentación: 250 g, tostado y molido. Su bolsa es más cálida, del color de la tierra y de la teja de la finca.',
		),
		array(
			'id'            => 'tipica',
			'name'          => 'Café Típica',
			'short'         => 'Típica',
			'badge'         => 'Tostado y molido',
			'photo'         => 'tipica-narino.jpg',
			'size'          => '250 g',
			'origin'        => 'Nariño, Colombia',
			'variety'       => 'Típica',
			'price'         => 35000,
			'stock'         => 20,
			'linea'         => 'molido',
			'featured'      => 4,
			'variant_label' => 'Tostado y molido · 250 g',
			'profile'       => 'Variedad tradicional de Nariño, tostada y molida, en bolsa dorada de 250 g.',
			'description'   => 'Típica es la variedad más tradicional de la línea. Viene tostada y molida, en una bolsa del color de la cosecha. El paisaje es el mismo: montañas, finca y camino de la vereda.',
		),
	);
}

function nb_product( string $id ): ?array {
	foreach ( nb_products() as $product ) {
		if ( $product['id'] === $id ) {
			return $product;
		}
	}
	return null;
}

function nb_shop_categories(): array {
	return array(
		'molido'         => array(
			'label' => 'Café molido',
			'text'  => 'Bourbon Rosado, Caturra, Castillo y Típica, tostados y molidos, en bolsa de 250 g.',
			'kind'  => 'linea',
		),
		'bourbon-rosado' => array(
			'label' => 'Bourbon Rosado',
			'text'  => 'La bolsa de la finca: aroma intenso, sabor equilibrado y pureza del 100%.',
			'kind'  => 'id',
		),
		'caturra'        => array(
			'label' => 'Caturra',
			'text'  => 'La segunda bolsa de la casa, tostada y molida, de 250 g.',
			'kind'  => 'id',
		),
		'castillo'       => array(
			'label' => 'Castillo',
			'text'  => 'Variedad de la región, tostada y molida, en bolsa de 250 g.',
			'kind'  => 'id',
		),
		'tipica'         => array(
			'label' => 'Típica',
			'text'  => 'La variedad tradicional de la línea, tostada y molida, de 250 g.',
			'kind'  => 'id',
		),
	);
}

function nb_departments(): array {
	return array(
		'Nariño', 'Putumayo', 'Cauca', 'Valle del Cauca', 'Cundinamarca', 'Antioquia',
		'Risaralda', 'Quindío', 'Caldas', 'Tolima', 'Huila', 'Boyacá', 'Santander',
		'Atlántico', 'Bolívar', 'Magdalena', 'Otro',
	);
}

function nb_stock_map(): array {
	$base = array();
	foreach ( nb_products() as $product ) {
		$base[ $product['id'] ] = (int) $product['stock'];
	}
	$saved = get_option( 'narino_stock', array() );
	if ( ! is_array( $saved ) ) {
		return $base;
	}
	foreach ( $base as $id => $qty ) {
		if ( isset( $saved[ $id ] ) && is_numeric( $saved[ $id ] ) ) {
			$base[ $id ] = max( 0, (int) $saved[ $id ] );
		}
	}
	return $base;
}

function nb_stock( string $id ): int {
	$map = nb_stock_map();
	return $map[ $id ] ?? 0;
}

function nb_catalog_filtered( string $linea, string $query, string $order ): array {
	$list  = array();
	$needle = mb_strtolower( $query );
	$cats   = nb_shop_categories();
	$cat    = $cats[ $linea ] ?? null;
	foreach ( nb_products() as $product ) {
		if ( $linea !== '' ) {
			$kind = $cat['kind'] ?? 'linea';
			if ( $kind === 'id' && $product['id'] !== $linea ) {
				continue;
			}
			if ( $kind === 'linea' && $product['linea'] !== $linea ) {
				continue;
			}
		}
		if ( $needle !== '' ) {
			$blob = mb_strtolower( $product['name'] . ' ' . $product['profile'] . ' ' . $product['origin'] . ' ' . $product['variety'] );
			if ( mb_strpos( $blob, $needle ) === false ) {
				continue;
			}
		}
		$list[] = $product;
	}
	usort(
		$list,
		function ( $a, $b ) use ( $order ) {
			if ( $order === 'precio-asc' ) {
				return $a['price'] <=> $b['price'];
			}
			if ( $order === 'precio-desc' ) {
				return $b['price'] <=> $a['price'];
			}
			if ( $order === 'nombre' ) {
				return strcoll( $a['name'], $b['name'] );
			}
			return $a['featured'] <=> $b['featured'];
		}
	);
	return $list;
}
