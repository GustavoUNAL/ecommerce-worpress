<?php
/**
 * Maquetación de la tienda.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function nb_icon( string $name ): string {
	$icons = array(
		'menu'   => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
		'search' => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><circle cx="11" cy="11" r="6" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M16 16l4 4" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
		'user'   => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><circle cx="12" cy="8" r="3.2" fill="none" stroke="currentColor" stroke-width="1.8"/><path d="M5 19c1.4-3 3.8-4.5 7-4.5S17.6 16 19 19" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
		'cart'   => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M6 7h15l-1.6 8.2a2 2 0 0 1-2 1.6H9.2a2 2 0 0 1-2-1.5L5 4H3" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><circle cx="9" cy="20" r="1.2" fill="currentColor"/><circle cx="17" cy="20" r="1.2" fill="currentColor"/></svg>',
		'close'  => '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
		'minus'  => '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M6 12h12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
		'plus'   => '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M12 6v12M6 12h12" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>',
		'wa'     => '<svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path fill="currentColor" d="M12 3.2A8.7 8.7 0 0 0 4.7 16.3L3.6 20.4l4.2-1.1A8.8 8.8 0 1 0 12 3.2zm4.9 12.4c-.2.6-1.2 1.1-1.7 1.2-.4.1-.9.2-2.6-.6-2.2-.9-3.6-3.2-3.7-3.3-.1-.2-1-1.3-1-2.5s.6-1.8.9-2 .6-.3.8-.3h.6c.2 0 .4 0 .6.5.2.6.8 2 .8 2.1.1.1.1.3 0 .4-.1.2-.2.3-.3.5l-.3.3c-.1.1-.2.2-.1.4.2.3.7 1.2 1.6 1.9 1.1.9 2 1.1 2.3 1.3.2.1.4.1.5-.1l.7-.8c.2-.2.3-.2.5-.1l2 .9c.2.1.4.2.4.3.1.2 0 .7-.2 1.1z"/></svg>',
	);
	return $icons[ $name ] ?? '';
}

function nb_logo(): void {
	echo '<span>Café</span><strong>mi Nariño</strong><em>Bonito</em>';
}

function nb_nav( bool $active_class = true ): void {
	$view  = nb_view();
	$items = array(
		'home'     => array( 'Inicio', nb_url( '/' ) ),
		'tienda'   => array( 'Comprar café', nb_url( 'tienda' ) ),
		'origen'   => array( 'Nuestro origen', nb_url( 'origen' ) ),
		'historia' => array( 'Nuestra historia', nb_url( 'historia' ) ),
		'contacto' => array( 'Contacto', nb_url( 'contacto' ) ),
	);
	foreach ( $items as $key => $item ) {
		$class = ( $active_class && $view === $key ) ? ' class="nav__link is-active"' : '';
		if ( ! $active_class ) {
			$class = '';
		} elseif ( $view !== $key ) {
			$class = ' class="nav__link"';
		}
		echo '<a href="' . esc_url( $item[1] ) . '"' . $class . '>' . esc_html( $item[0] ) . '</a>';
	}
}

function nb_header(): void {
	$store  = nb_store();
	$count  = nb_cart_count();
	$open   = isset( $_GET['carrito'] ) && $_GET['carrito'] === '1';
	$flash  = $GLOBALS['nb_flash'] ?? array();
	$search = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
	?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" href="<?php echo esc_url( get_template_directory_uri() . '/assets/narino-favicon.svg' ); ?>">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'narino-store' ); ?>>
<?php wp_body_open(); ?>
<div class="shell">
	<a class="skip" href="#contenido">Ir al contenido</a>
	<div class="topbar">
		<p class="announce"><?php echo esc_html( $store['announcement'] ); ?></p>
		<header class="header">
			<div class="container header__row">
				<button type="button" class="icon-btn menu-toggle" aria-label="Abrir menú" data-open="menu"><?php echo nb_icon( 'menu' ); ?></button>
				<a class="logo" href="<?php echo esc_url( nb_url( '/' ) ); ?>" aria-label="Mi Nariño Bonito, inicio"><?php nb_logo(); ?></a>
				<nav class="nav" aria-label="Principal"><?php nb_nav(); ?></nav>
				<div class="search-slot">
					<button type="button" class="icon-btn" aria-label="Buscar" data-open="search"><?php echo nb_icon( 'search' ); ?></button>
					<form class="search search--pop" data-panel="search" action="<?php echo esc_url( nb_url( 'tienda' ) ); ?>" hidden style="display:none !important">
						<label class="sr-only" for="buscar">Buscar</label>
						<input id="buscar" name="q" value="<?php echo esc_attr( $search ); ?>" placeholder="Buscar café">
						<button class="btn" type="submit">Buscar</button>
					</form>
				</div>
				<div class="header__tools">
					<a class="icon-btn" href="<?php echo esc_url( nb_url( 'pedidos' ) ); ?>" aria-label="Mis pedidos"><?php echo nb_icon( 'user' ); ?></a>
					<button type="button" class="icon-btn cart-btn" aria-label="Abrir carrito" data-open="cart">
						<?php echo nb_icon( 'cart' ); ?>
						<?php if ( $count > 0 ) : ?><span class="count"><?php echo (int) $count; ?></span><?php endif; ?>
					</button>
				</div>
			</div>
		</header>
	</div>
	<main id="contenido">
	<?php
	if ( ! empty( $flash['error'] ) ) {
		echo '<div class="container"><p class="banner" role="alert">' . esc_html( $flash['error'] ) . '</p></div>';
	}
}

function nb_footer(): void {
	$store = nb_store();
	$lines = nb_cart_lines();
	$open  = isset( $_GET['carrito'] ) && $_GET['carrito'] === '1';
	$year  = (int) gmdate( 'Y' );
	?>
	</main>
	<footer class="footer">
		<div class="container footer__grid">
			<div>
				<p class="logo logo--footer"><?php nb_logo(); ?></p>
				<p class="muted"><?php echo esc_html( $store['slogan'] . '. ' . $store['about'] ); ?></p>
			</div>
			<div>
				<p class="footer__title">Navegación</p>
				<?php nb_nav( false ); ?>
			</div>
			<div>
				<p class="footer__title">Café</p>
				<?php foreach ( nb_shop_categories() as $id => $cat ) : ?>
					<a href="<?php echo esc_url( nb_url( 'tienda?linea=' . $id ) ); ?>"><?php echo esc_html( $cat['label'] ); ?></a>
				<?php endforeach; ?>
			</div>
			<div>
				<p class="footer__title">Contacto</p>
				<p><?php echo esc_html( $store['address'] ); ?></p>
				<a href="<?php echo esc_url( nb_whatsapp( 'Hola, quiero saber de Mi Nariño Bonito' ) ); ?>" target="_blank" rel="noopener">WhatsApp <?php echo esc_html( $store['phone_display'] ); ?></a>
				<p class="footer__title">Casa</p>
				<a href="<?php echo esc_url( nb_url( 'preguntas' ) ); ?>">Preguntas frecuentes</a>
				<a href="<?php echo esc_url( nb_url( 'privacidad' ) ); ?>">Privacidad</a>
				<a href="<?php echo esc_url( nb_url( 'terminos' ) ); ?>">Términos</a>
				<a href="<?php echo esc_url( nb_url( 'envios' ) ); ?>">Envíos y devoluciones</a>
			</div>
		</div>
		<div class="container footer__base">
			<p>© <?php echo (int) $year; ?> <?php echo esc_html( $store['brand'] ); ?> · Nariño, Colombia</p>
			<p>Precios en pesos colombianos. El pago se hace con Mercado Pago.</p>
		</div>
	</footer>

	<div class="sheet" data-panel="menu" hidden style="display:none !important">
		<button type="button" class="sheet__backdrop" aria-label="Cerrar menú" data-close></button>
		<div class="sheet__panel" role="dialog" aria-modal="true" aria-label="Menú">
			<button type="button" class="icon-btn" aria-label="Cerrar" data-close><?php echo nb_icon( 'close' ); ?></button>
			<form class="search" action="<?php echo esc_url( nb_url( 'tienda' ) ); ?>">
				<label class="sr-only" for="buscar-movil">Buscar</label>
				<input id="buscar-movil" name="q" placeholder="Buscar">
				<button class="btn" type="submit">Buscar</button>
			</form>
			<?php nb_nav( false ); ?>
			<?php foreach ( nb_shop_categories() as $id => $cat ) : ?>
				<a href="<?php echo esc_url( nb_url( 'tienda?linea=' . $id ) ); ?>"><?php echo esc_html( $cat['label'] ); ?></a>
			<?php endforeach; ?>
			<a href="<?php echo esc_url( nb_url( 'pedidos' ) ); ?>">Mis pedidos</a>
		</div>
	</div>

	<div class="sheet sheet--right<?php echo $open ? ' is-open' : ''; ?>" data-panel="cart" <?php echo $open ? '' : 'hidden'; ?> style="display:<?php echo $open ? 'grid' : 'none'; ?> !important">
		<button type="button" class="sheet__backdrop" aria-label="Cerrar carrito" data-close></button>
		<aside class="drawer" role="dialog" aria-modal="true" aria-label="Carrito">
			<header class="drawer__head">
				<h2>Carrito</h2>
				<button type="button" class="icon-btn" aria-label="Cerrar carrito" data-close><?php echo nb_icon( 'close' ); ?></button>
			</header>
			<?php if ( ! $lines ) : ?>
				<div class="drawer__empty">
					<p>El carrito está vacío.</p>
					<a class="btn" href="<?php echo esc_url( nb_url( 'tienda' ) ); ?>">Ver la tienda</a>
				</div>
			<?php else : ?>
				<ul class="drawer__list">
					<?php foreach ( $lines as $line ) : ?>
						<li>
							<a class="thumb" href="<?php echo esc_url( nb_url( 'producto/' . $line['id'] ) ); ?>"><img src="<?php echo esc_url( nb_img( $line['photo'] ) ); ?>" alt=""></a>
							<div>
								<a href="<?php echo esc_url( nb_url( 'producto/' . $line['id'] ) ); ?>"><?php echo esc_html( $line['name'] ); ?></a>
								<p class="muted"><?php echo esc_html( $line['label'] ); ?></p>
								<?php nb_qty_form( $line ); ?>
								<?php nb_remove_form( $line['id'] ); ?>
							</div>
							<strong><?php echo esc_html( nb_money( $line['total'] ) ); ?></strong>
						</li>
					<?php endforeach; ?>
				</ul>
				<footer class="drawer__foot">
					<p><span>Subtotal</span><strong><?php echo esc_html( nb_money( nb_totals()['subtotal'] ) ); ?></strong></p>
					<p class="muted drawer__note">El pago se abre en Mercado Pago. El café se aparta cuando el pago queda aprobado.</p>
					<div class="drawer__actions">
						<a class="btn btn--ghost" href="<?php echo esc_url( nb_url( 'carrito' ) ); ?>">Ver carrito</a>
						<a class="btn" href="<?php echo esc_url( nb_url( 'pago' ) ); ?>">Continuar pedido</a>
					</div>
				</footer>
			<?php endif; ?>
		</aside>
	</div>

	<a class="whatsapp" href="<?php echo esc_url( nb_whatsapp( 'Hola, quiero pedir café mi Nariño Bonito' ) ); ?>" target="_blank" rel="noopener">
		<?php echo nb_icon( 'wa' ); ?>
		<span class="sr-only">Escribir por WhatsApp</span>
	</a>
</div>
<script>
(function () {
  function shownAs(node) {
    if (node.classList.contains('sheet')) return 'grid';
    if (node.classList.contains('search')) return 'flex';
    return 'block';
  }
  function setOpen(node, open) {
    node.classList.toggle('is-open', !!open);
    node.hidden = !open;
    node.style.setProperty('display', open ? shownAs(node) : 'none', 'important');
  }
  function closeAll() {
    document.querySelectorAll('[data-panel]').forEach(function (node) {
      setOpen(node, false);
    });
    document.body.style.overflow = '';
  }
  window.nbClosePanels = closeAll;
  document.addEventListener('click', function (event) {
    if (event.target.closest('[data-close]')) {
      event.preventDefault();
      closeAll();
      return;
    }
    var opener = event.target.closest('[data-open]');
    if (!opener) return;
    var node = document.querySelector('[data-panel="' + opener.getAttribute('data-open') + '"]');
    if (!node) return;
    event.preventDefault();
    var willOpen = !node.classList.contains('is-open');
    closeAll();
    if (!willOpen) return;
    setOpen(node, true);
    document.body.style.overflow = node.classList.contains('sheet') ? 'hidden' : '';
    if (opener.getAttribute('data-open') === 'search') {
      var input = node.querySelector('input');
      if (input) input.focus();
    }
  });
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') closeAll();
  });
  closeAll();
  if (new URLSearchParams(window.location.search).get('carrito') === '1') {
    var cart = document.querySelector('[data-panel="cart"]');
    if (cart) {
      setOpen(cart, true);
      document.body.style.overflow = 'hidden';
    }
  }
})();
</script>
<?php wp_footer(); ?>
</body>
</html>
	<?php
}

function nb_post_form( string $action ): void {
	echo '<form method="post">';
	wp_nonce_field( 'nb_cart', 'nb_nonce' );
	echo '<input type="hidden" name="nb_action" value="' . esc_attr( $action ) . '">';
	echo '<input type="hidden" name="back" value="' . esc_url( remove_query_arg( 'carrito' ) ) . '">';
}

function nb_qty_form( array $line ): void {
	nb_post_form( 'qty' );
	echo '<input type="hidden" name="product_id" value="' . esc_attr( $line['id'] ) . '">';
	echo '<div class="qty">';
	echo '<button type="submit" name="qty" value="' . (int) ( $line['qty'] - 1 ) . '" aria-label="Reducir cantidad">' . nb_icon( 'minus' ) . '</button>';
	echo '<span>' . (int) $line['qty'] . '</span>';
	echo '<button type="submit" name="qty" value="' . (int) ( $line['qty'] + 1 ) . '" aria-label="Aumentar cantidad">' . nb_icon( 'plus' ) . '</button>';
	echo '</div></form>';
}

function nb_remove_form( string $id ): void {
	nb_post_form( 'remove' );
	echo '<input type="hidden" name="product_id" value="' . esc_attr( $id ) . '">';
	echo '<button type="submit" class="text-btn">Quitar</button></form>';
}

function nb_add_button( string $id, string $label = 'Comprar', int $qty = 1 ): void {
	if ( nb_stock( $id ) < 1 ) {
		echo '<span class="btn btn--ghost">Agotado</span>';
		return;
	}
	nb_post_form( 'add' );
	echo '<input type="hidden" name="product_id" value="' . esc_attr( $id ) . '">';
	echo '<input type="hidden" name="qty" value="' . (int) $qty . '">';
	echo '<button type="submit" class="btn">' . esc_html( $label ) . '</button></form>';
}

function nb_product_card( array $product ): void {
	$sold = nb_stock( $product['id'] ) < 1;
	?>
	<article class="card <?php echo $sold ? 'is-out' : ''; ?>">
		<div class="card__media">
			<a href="<?php echo esc_url( nb_url( 'producto/' . $product['id'] ) ); ?>">
				<img src="<?php echo esc_url( nb_img( $product['photo'] ) ); ?>" alt="">
				<div class="card__badges">
					<?php if ( $sold ) : ?>
						<span class="badge badge--out">Agotado</span>
					<?php else : ?>
						<span class="badge"><?php echo esc_html( $product['badge'] ); ?></span>
					<?php endif; ?>
				</div>
			</a>
		</div>
		<div class="card__body">
			<a class="card__name" href="<?php echo esc_url( nb_url( 'producto/' . $product['id'] ) ); ?>"><?php echo esc_html( $product['name'] ); ?></a>
			<p class="card__meta"><?php echo esc_html( $product['variety'] ); ?></p>
			<p class="card__meta"><?php echo esc_html( $product['size'] ); ?></p>
			<p class="price"><strong><?php echo esc_html( nb_money( (int) $product['price'] ) ); ?></strong></p>
			<div class="card__actions">
				<?php nb_add_button( $product['id'] ); ?>
				<a class="text-btn" href="<?php echo esc_url( nb_url( 'producto/' . $product['id'] ) ); ?>">Ver detalle</a>
			</div>
		</div>
	</article>
	<?php
}

function nb_summary( bool $checkout = false ): void {
	$totals    = nb_totals();
	$flash     = $GLOBALS['nb_flash'] ?? array();
	$remaining = max( 0, 250000 - $totals['subtotal'] );
	$progress  = $totals['subtotal'] > 0 ? min( 100, (int) round( ( $totals['subtotal'] / 250000 ) * 100 ) ) : 0;
	?>
	<aside class="summary">
		<h2>Resumen</h2>
		<?php if ( $totals['subtotal'] > 0 ) : ?>
			<div class="ship-meter">
				<div class="ship-meter__bar" style="--progress: <?php echo (int) $progress; ?>%"></div>
				<p><?php echo $remaining === 0 ? 'Este pedido tiene envío gratis.' : 'Te faltan ' . esc_html( nb_money( $remaining ) ) . ' para el envío gratis.'; ?></p>
			</div>
		<?php endif; ?>
		<ul class="summary__lines">
			<?php foreach ( nb_cart_lines() as $line ) : ?>
				<li><span><?php echo (int) $line['qty']; ?> × <?php echo esc_html( $line['name'] ); ?></span><strong><?php echo esc_html( nb_money( $line['total'] ) ); ?></strong></li>
			<?php endforeach; ?>
		</ul>
		<form class="coupon" method="post">
			<?php wp_nonce_field( 'nb_cart', 'nb_nonce' ); ?>
			<input type="hidden" name="nb_action" value="coupon">
			<input type="hidden" name="next" value="<?php echo $checkout ? 'pago' : 'carrito'; ?>">
			<label for="cupon">Cupón</label>
			<div>
				<input id="cupon" name="coupon" value="<?php echo esc_attr( $totals['coupon'] ); ?>" placeholder="BIENVENIDA10">
				<button class="btn btn--ghost" type="submit">Aplicar</button>
			</div>
			<?php if ( ! empty( $flash['coupon_error'] ) ) : ?><p class="field-error" role="alert"><?php echo esc_html( $flash['coupon_error'] ); ?></p><?php endif; ?>
			<?php if ( ! empty( $flash['coupon_ok'] ) ) : ?><p class="note" role="status"><?php echo esc_html( $flash['coupon_ok'] ); ?></p><?php endif; ?>
		</form>
		<dl class="totals">
			<div><dt>Subtotal</dt><dd><?php echo esc_html( nb_money( $totals['subtotal'] ) ); ?></dd></div>
			<div><dt>Descuento</dt><dd><?php echo $totals['discount'] ? '−' . esc_html( nb_money( $totals['discount'] ) ) : esc_html( nb_money( 0 ) ); ?></dd></div>
			<div><dt>Envío</dt><dd><?php echo $totals['shipping'] === 0 ? 'Gratis' : esc_html( nb_money( $totals['shipping'] ) ); ?></dd></div>
			<div class="totals__grand"><dt>Total</dt><dd><?php echo esc_html( nb_money( $totals['total'] ) ); ?></dd></div>
		</dl>
		<?php if ( ! $checkout ) : ?>
			<a class="btn btn--full" href="<?php echo esc_url( nb_url( 'pago' ) ); ?>"><?php echo nb_mp_sandbox() ? 'Continuar compra de prueba' : 'Pagar con Mercado Pago'; ?></a>
		<?php endif; ?>
	</aside>
	<?php
}

function nb_page_home(): void {
	$hero  = nb_product( 'bourbon-rosado' );
	$store = nb_store();
	$price = (int) $hero['price'];
	?>
	<section class="hero">
		<div class="container hero__grid">
			<div class="hero__copy">
				<p class="eyebrow">Mi Nariño Bonito</p>
				<h1>Una tierra bonita. Un café con historia.</h1>
				<p class="lead">Desde las montañas de Nariño, llevamos hasta tu taza el sabor de una tierra trabajada con dedicación.</p>
				<p>El café de la casa es Bourbon Rosado, de la <?php echo esc_html( $store['finca'] ); ?>, a una altura aproximada de <?php echo esc_html( $store['altitude'] ); ?> Viene tostado y molido, en bolsa de 250 g. En el empaque se lee aroma intenso, sabor equilibrado y pureza del 100%, sin aditivos ni conservantes.</p>
				<p class="price price--lg"><strong><?php echo esc_html( nb_money( $price ) ); ?></strong><span> Bourbon Rosado · 250 g</span></p>
				<div class="hero__actions">
					<?php nb_add_button( 'bourbon-rosado', 'Comprar esta bolsa' ); ?>
					<a class="btn btn--ghost" href="<?php echo esc_url( nb_url( 'origen' ) ); ?>">Conocer nuestro origen</a>
				</div>
			</div>
			<div class="hero__media">
				<img src="<?php echo esc_url( nb_img( $hero['photo'] ) ); ?>" alt="Empaque de Café Bourbon Rosado: montañas, finca, cerezas y un Toyota Land Cruiser FJ40" width="1024" height="682">
			</div>
		</div>
	</section>
	<section class="section section--tight">
		<div class="container">
			<div class="home-facts">
				<article><span>Variedad</span><strong>Bourbon Rosado</strong></article>
				<article><span>Origen</span><strong>Buesaco, Nariño</strong></article>
				<article><span>Presentación</span><strong>Tostado y molido · 250 g</strong></article>
				<article><span>Precio</span><strong><?php echo esc_html( nb_money( $price ) ); ?></strong></article>
			</div>
			<p class="muted">La bolsa cuenta el territorio: las montañas, la casa de la finca, el camino de la vereda y las cerezas. El café se prepara en la cafetera que ya tienes en casa.</p>
		</div>
	</section>
	<section class="section" id="destacados">
		<div class="container">
			<div class="section__head section__head--left">
				<p class="eyebrow"><?php echo esc_html( $store['slogan'] ); ?></p>
				<h2>Los cafés de la casa</h2>
				<p class="lead">Cuatro variedades, cada una con su empaque. Todas tostadas y molidas, en bolsa de 250 g, a <?php echo esc_html( nb_money( $price ) ); ?>.</p>
			</div>
			<div class="grid">
				<?php foreach ( nb_products() as $product ) { nb_product_card( $product ); } ?>
			</div>
		</div>
	</section>
	<section class="section" id="origen">
		<div class="container story">
			<div class="hero__media">
				<img src="<?php echo esc_url( nb_img( 'caturra-narino.jpg' ) ); ?>" alt="Empaque de Café Caturra, con las montañas y la finca de Nariño" width="768" height="1024">
			</div>
			<div>
				<p class="eyebrow">Origen</p>
				<h2>De nuestras montañas nace una historia.</h2>
				<p>En las montañas de Nariño, el café forma parte de la vida de las familias que cultivan y trabajan la tierra. Mi Nariño Bonito nace para compartir esa riqueza, reconocer el trabajo campesino y acercar a más personas al sabor de nuestro territorio.</p>
				<p>El Bourbon Rosado nombra la finca. Caturra, Castillo y Típica son las otras tres bolsas de la línea, cada una con su ilustración y el mismo cuidado de tostar y moler.</p>
				<p class="muted"><?php echo esc_html( $store['finca'] . '. ' . $store['altitude'] ); ?></p>
				<a class="btn" href="<?php echo esc_url( nb_url( 'historia' ) ); ?>">Conoce nuestra historia</a>
			</div>
		</div>
	</section>
	<section class="section">
		<div class="container">
			<div class="section__head">
				<p class="eyebrow">Lo que nos importa</p>
				<h2>Cerca de la tierra y de la taza</h2>
			</div>
			<div class="variety-grid">
				<a class="variety-card" href="<?php echo esc_url( nb_url( 'historia' ) ); ?>"><span>Cercanía</span><strong>Personas</strong><p>Detrás de cada taza hay personas, familias e historias que merecen ser conocidas.</p></a>
				<a class="variety-card" href="<?php echo esc_url( nb_url( 'origen' ) ); ?>"><span>Pureza</span><strong>Café auténtico</strong><p>Queremos compartir un café auténtico, respetando su origen y lo que la bolsa sí cuenta de él.</p></a>
				<a class="variety-card" href="<?php echo esc_url( nb_url( 'tienda' ) ); ?>"><span>Trabajo campesino</span><strong>La cosecha</strong><p>Reconocemos la dedicación de quienes cultivan, cosechan y hacen posible que el café llegue a nuestra mesa.</p></a>
			</div>
		</div>
	</section>
	<section class="section" id="preparacion">
		<div class="container">
			<div class="section__head section__head--left">
				<p class="eyebrow">En casa</p>
				<h2>Cómo disfrutarlo</h2>
			</div>
			<div class="guide-grid">
				<a href="<?php echo esc_url( nb_url( 'preguntas#preparacion' ) ); ?>"><h3>Preparación</h3><p>La bolsa viene tostada y molida. Se prepara en la cafetera que ya usas en casa, sin un paso extra de moler.</p></a>
				<a href="<?php echo esc_url( nb_url( 'preguntas#conservacion' ) ); ?>"><h3>Conservación</h3><p>Cierra la bolsa después de servirte y déjala en un lugar fresco y seco, lejos del sol y de olores fuertes.</p></a>
				<a href="<?php echo esc_url( nb_url( 'producto/bourbon-rosado' ) ); ?>"><h3>El café</h3><p>El Bourbon Rosado de Buesaco trae en la bolsa aroma intenso, sabor equilibrado y pureza del 100%, sin aditivos ni conservantes. Caturra, Castillo y Típica se tuestan y muelen igual, cada una en su empaque.</p></a>
				<a href="<?php echo esc_url( nb_url( 'preguntas#en-casa' ) ); ?>"><h3>En casa</h3><p>Una taza en la mañana, o para compartir después de comer. No pide otra receta que la que ya conoces.</p></a>
			</div>
		</div>
	</section>
	<section class="band" id="comunidad">
		<div class="container band__inner">
			<div>
				<p class="eyebrow">Comunidad</p>
				<h2>Una historia que también puedes compartir.</h2>
				<p>Recibe novedades, historias de nuestra tierra y noticias de nuestras próximas cosechas.</p>
			</div>
			<form class="news" data-news>
				<label class="sr-only" for="home-news">Correo electrónico</label>
				<input id="home-news" type="email" placeholder="Correo electrónico" required>
				<button class="btn" type="submit">Suscribirme</button>
				<p class="note" data-news-note></p>
			</form>
		</div>
	</section>
	<?php
}

function nb_page_tienda(): void {
	$linea = isset( $_GET['linea'] ) ? sanitize_key( wp_unslash( $_GET['linea'] ) ) : '';
	$query = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';
	$order = isset( $_GET['orden'] ) ? sanitize_key( wp_unslash( $_GET['orden'] ) ) : 'destacados';
	$cats  = nb_shop_categories();
	$list  = nb_catalog_filtered( $linea, $query, $order );
	$title = $query !== '' ? 'Resultados para “' . $query . '”' : ( $cats[ $linea ]['label'] ?? 'Comprar café' );
	$text  = $linea !== '' && isset( $cats[ $linea ] ) ? $cats[ $linea ]['text'] : 'Cuatro variedades, tostadas y molidas, en bolsa de 250 g.';
	?>
	<div class="container page">
		<header class="page__head">
			<p class="eyebrow">Comprar café</p>
			<h1><?php echo esc_html( $title ); ?></h1>
			<p class="muted"><?php echo esc_html( $text ); ?> <?php echo count( $list ); ?> <?php echo count( $list ) === 1 ? 'producto' : 'productos'; ?>.</p>
		</header>
		<div class="toolbar">
			<div class="chips" aria-label="Categorías">
				<a class="<?php echo $linea === '' ? 'is-on' : ''; ?>" href="<?php echo esc_url( nb_url( 'tienda' ) ); ?>">Todo</a>
				<?php foreach ( $cats as $id => $cat ) : ?>
					<a class="<?php echo $linea === $id ? 'is-on' : ''; ?>" href="<?php echo esc_url( nb_url( 'tienda?linea=' . $id ) ); ?>"><?php echo esc_html( $cat['label'] ); ?></a>
				<?php endforeach; ?>
			</div>
			<form class="sort" method="get" action="<?php echo esc_url( nb_url( 'tienda' ) ); ?>">
				<?php if ( $linea !== '' ) : ?><input type="hidden" name="linea" value="<?php echo esc_attr( $linea ); ?>"><?php endif; ?>
				<?php if ( $query !== '' ) : ?><input type="hidden" name="q" value="<?php echo esc_attr( $query ); ?>"><?php endif; ?>
				<label><span class="sr-only">Ordenar</span>
					<select name="orden" onchange="this.form.submit()">
						<option value="destacados" <?php selected( $order, 'destacados' ); ?>>Destacados</option>
						<option value="precio-asc" <?php selected( $order, 'precio-asc' ); ?>>Precio: menor a mayor</option>
						<option value="precio-desc" <?php selected( $order, 'precio-desc' ); ?>>Precio: mayor a menor</option>
						<option value="nombre" <?php selected( $order, 'nombre' ); ?>>Nombre</option>
					</select>
				</label>
			</form>
		</div>
		<?php if ( ! $list ) : ?>
			<div class="empty">
				<h2>No hay café con esa búsqueda</h2>
				<p>Prueba con Bourbon, Caturra, Castillo o Típica.</p>
				<a class="btn" href="<?php echo esc_url( nb_url( 'tienda' ) ); ?>">Ver todo el café</a>
			</div>
		<?php else : ?>
			<div class="grid"><?php foreach ( $list as $product ) { nb_product_card( $product ); } ?></div>
		<?php endif; ?>
	</div>
	<?php
}

function nb_page_producto(): void {
	$product = nb_product( sanitize_title( (string) get_query_var( 'nb_id' ) ) );
	if ( ! $product ) {
		echo '<div class="container page"><h1>No encontramos ese producto</h1><a class="btn" href="' . esc_url( nb_url( 'tienda' ) ) . '">Volver a la tienda</a></div>';
		return;
	}
	$available = nb_stock( $product['id'] );
	?>
	<div class="container page">
		<p class="crumbs"><a href="<?php echo esc_url( nb_url( 'tienda' ) ); ?>">Tienda</a><span>/</span><span><?php echo esc_html( $product['name'] ); ?></span></p>
		<div class="pdp">
			<div class="pdp__media"><img src="<?php echo esc_url( nb_img( $product['photo'] ) ); ?>" alt="<?php echo esc_attr( $product['name'] ); ?>"></div>
			<div class="pdp__info">
				<p class="eyebrow"><?php echo esc_html( $product['origin'] ); ?></p>
				<h1><?php echo esc_html( $product['name'] ); ?></h1>
				<div class="card__badges card__badges--inline">
					<?php if ( $available === 0 ) : ?><span class="badge badge--out">Agotado</span><?php else : ?><span class="badge"><?php echo esc_html( $product['badge'] ); ?></span><?php endif; ?>
				</div>
				<p class="price price--lg"><strong><?php echo esc_html( nb_money( (int) $product['price'] ) ); ?></strong></p>
				<p class="lead"><?php echo esc_html( $product['profile'] ); ?></p>
				<p><?php echo esc_html( $product['description'] ); ?></p>
				<?php if ( $available > 0 && $available <= 5 ) : ?><p class="note">Quedan <?php echo (int) $available; ?> unidades de esta presentación.</p><?php endif; ?>
				<div class="buy-row"><?php nb_add_button( $product['id'], $available === 0 ? 'Agotado' : 'Añadir al carrito' ); ?></div>
				<ul class="specs">
					<li><span>Variedad</span><strong><?php echo esc_html( $product['variety'] ); ?></strong></li>
					<li><span>Origen</span><strong><?php echo esc_html( $product['origin'] ); ?></strong></li>
					<li><span>Presentación</span><strong><?php echo esc_html( $product['variant_label'] ); ?></strong></li>
				</ul>
			</div>
		</div>
	</div>
	<?php
}

function nb_mp_test_panel(): void {
	if ( ! nb_mp_sandbox() ) {
		return;
	}
	?>
	<div class="sandbox">
		<p class="eyebrow">Compra de prueba</p>
		<p>Puedes cerrar el pedido aquí, sin Mercado Pago. Queda aprobado en la tienda y no se mueve dinero.</p>
		<?php if ( nb_mp_token() !== '' ) : ?>
			<p>Si prefieres la pasarela, abre Mercado Pago de prueba. Como nombre del titular escribe <strong>APRO</strong>.</p>
			<ul>
				<li>Mastercard <strong>5254 1336 7440 3564</strong> · CVV 123 · vence 11/30</li>
				<li>Visa <strong>4509 9535 6623 3704</strong> · CVV 123 · vence 11/30</li>
				<li>American Express <strong>3711 8030 3257 522</strong> · CVV 1234 · vence 11/30</li>
			</ul>
		<?php endif; ?>
	</div>
	<?php
}

function nb_page_carrito(): void {
	$lines = nb_cart_lines();
	if ( ! $lines ) {
		echo '<div class="container page empty"><p class="eyebrow">Carrito</p><h1>El carrito está vacío</h1><p>Elige Bourbon Rosado, Caturra, Castillo o Típica. Cada bolsa es de 250 g.</p><a class="btn" href="' . esc_url( nb_url( 'tienda' ) ) . '">Ir a la tienda</a></div>';
		return;
	}
	?>
	<div class="container page">
		<header class="page__head">
			<p class="eyebrow">Paso 1</p>
			<h1>Tu pedido</h1>
			<p class="muted">Revisa la cantidad. En el siguiente paso completas la compra de prueba, sin cobro.</p>
		</header>
		<?php nb_mp_test_panel(); ?>
		<div class="split">
			<div class="cart-list">
				<?php foreach ( $lines as $line ) : ?>
					<article class="cart-row">
						<a class="thumb" href="<?php echo esc_url( nb_url( 'producto/' . $line['id'] ) ); ?>"><img src="<?php echo esc_url( nb_img( $line['photo'] ) ); ?>" alt=""></a>
						<div>
							<h2><a href="<?php echo esc_url( nb_url( 'producto/' . $line['id'] ) ); ?>"><?php echo esc_html( $line['name'] ); ?></a></h2>
							<p class="muted"><?php echo esc_html( $line['label'] ); ?></p>
							<p><?php echo esc_html( nb_money( $line['unit'] ) ); ?></p>
							<?php nb_qty_form( $line ); ?>
							<?php nb_remove_form( $line['id'] ); ?>
						</div>
						<strong class="cart-row__total"><?php echo esc_html( nb_money( $line['total'] ) ); ?></strong>
					</article>
				<?php endforeach; ?>
				<form method="post"><?php wp_nonce_field( 'nb_cart', 'nb_nonce' ); ?><input type="hidden" name="nb_action" value="clear"><button type="submit" class="text-btn">Vaciar carrito</button></form>
			</div>
			<?php nb_summary( false ); ?>
		</div>
	</div>
	<?php
}

function nb_field( string $id, string $label, string $name, string $value, string $error, string $type = 'text' ): void {
	echo '<label class="field" for="' . esc_attr( $id ) . '"><span>' . esc_html( $label ) . '</span>';
	echo '<input id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" type="' . esc_attr( $type ) . '" value="' . esc_attr( $value ) . '">';
	if ( $error !== '' ) {
		echo '<p class="field-error" role="alert">' . esc_html( $error ) . '</p>';
	}
	echo '</label>';
}

function nb_page_pago(): void {
	if ( ! nb_cart_lines() ) {
		echo '<div class="container page empty"><h1>No hay café en el pedido</h1><a class="btn" href="' . esc_url( nb_url( 'tienda' ) ) . '">Comprar café</a></div>';
		return;
	}
	$flash = $GLOBALS['nb_flash'] ?? array();
	$form  = is_array( $flash['form'] ?? null ) ? $flash['form'] : array();
	$err   = is_array( $flash['errors'] ?? null ) ? $flash['errors'] : array();
	$demo = nb_mp_sandbox() && $form === array();
	$get  = function ( string $key, string $fallback = '' ) use ( $form, $demo ) {
		if ( array_key_exists( $key, $form ) ) {
			return (string) $form[ $key ];
		}
		if ( $demo || $key === 'department' ) {
			return $fallback;
		}
		return '';
	};
	?>
	<div class="container page">
		<header class="page__head">
			<p class="eyebrow">Datos</p>
			<h1>Quién recibe el café</h1>
			<p class="muted"><?php echo nb_mp_sandbox() ? 'Los datos de abajo son de ejemplo. Completar compra de prueba aprueba el pedido y no cobra.' : 'Al continuar se abre Mercado Pago para cobrar de verdad.'; ?></p>
		</header>
		<div class="split">
			<form class="checkout" method="post">
				<?php wp_nonce_field( 'nb_cart', 'nb_nonce' ); ?>
				<input type="hidden" name="nb_action" value="checkout">
				<?php nb_mp_test_panel(); ?>
				<?php if ( ! empty( $flash['form_error'] ) ) : ?><p class="banner" role="alert"><?php echo esc_html( $flash['form_error'] ); ?></p><?php endif; ?>
				<fieldset>
					<legend>Quién compra</legend>
					<?php nb_field( 'nombre', 'Nombre completo', 'name', $get( 'name', 'Cliente de prueba' ), $err['name'] ?? '' ); ?>
					<div class="fields">
						<?php nb_field( 'correo', 'Correo', 'email', $get( 'email', 'prueba@example.com' ), $err['email'] ?? '', 'email' ); ?>
						<?php nb_field( 'celular', 'Celular', 'phone', $get( 'phone', '3129875623' ), $err['phone'] ?? '', 'tel' ); ?>
					</div>
				</fieldset>
				<fieldset>
					<legend>A dónde llega</legend>
					<?php nb_field( 'direccion', 'Dirección', 'address', $get( 'address', 'Calle 21 #22-33' ), $err['address'] ?? '' ); ?>
					<div class="fields">
						<?php nb_field( 'ciudad', 'Ciudad', 'city', $get( 'city', 'Pasto' ), $err['city'] ?? '' ); ?>
						<label class="field" for="departamento"><span>Departamento</span>
							<select id="departamento" name="department">
								<?php foreach ( nb_departments() as $department ) : ?>
									<option value="<?php echo esc_attr( $department ); ?>" <?php selected( $get( 'department', 'Nariño' ), $department ); ?>><?php echo esc_html( $department ); ?></option>
								<?php endforeach; ?>
							</select>
							<?php if ( ! empty( $err['department'] ) ) : ?><p class="field-error" role="alert"><?php echo esc_html( $err['department'] ); ?></p><?php endif; ?>
						</label>
					</div>
					<label class="field" for="notas"><span>Notas</span><textarea id="notas" name="notes" rows="3"><?php echo esc_textarea( $get( 'notes' ) ); ?></textarea></label>
				</fieldset>
				<label class="check">
					<input type="checkbox" name="accept_terms" value="1" <?php checked( $demo || ! empty( $form['terms'] ) ); ?>>
					<span>Acepto los <a href="<?php echo esc_url( nb_url( 'terminos' ) ); ?>">términos</a> y la entrega en la dirección escrita.</span>
				</label>
				<?php if ( ! empty( $err['accept_terms'] ) ) : ?><p class="field-error" role="alert"><?php echo esc_html( $err['accept_terms'] ); ?></p><?php endif; ?>
				<div class="pay-actions">
					<?php if ( nb_mp_sandbox() ) : ?>
						<button class="btn btn--full" type="submit" name="pay_with" value="prueba">Completar compra de prueba · <?php echo esc_html( nb_money( nb_totals()['total'] ) ); ?></button>
						<p class="muted">Aprueba el pedido en esta tienda. No abre Mercado Pago y no cobra.</p>
					<?php endif; ?>
					<?php if ( ! nb_mp_sandbox() || nb_mp_token() !== '' ) : ?>
						<button class="btn <?php echo nb_mp_sandbox() ? 'btn--ghost btn--full' : 'btn--full'; ?>" type="submit" name="pay_with" value="mercadopago"><?php echo nb_mp_sandbox() ? 'Abrir Mercado Pago de prueba · ' : 'Pagar '; ?><?php echo esc_html( nb_money( nb_totals()['total'] ) ); ?></button>
					<?php endif; ?>
				</div>
			</form>
			<?php nb_summary( true ); ?>
		</div>
	</div>
	<?php
}

function nb_page_pedido(): void {
	$order = nb_order_by_public( (string) get_query_var( 'nb_id' ) );
	if ( ! $order ) {
		echo '<div class="container page"><h1>No encontramos ese pedido</h1><a class="btn" href="' . esc_url( nb_url( 'pedidos' ) ) . '">Buscar un pedido</a></div>';
		return;
	}
	$items = json_decode( (string) $order['items_json'], true );
	$label = array(
		'pagado'      => 'Pago aprobado',
		'pendiente'   => 'Pago pendiente',
		'rechazado'   => 'Pago rechazado',
		'cancelado'   => 'Pago cancelado',
		'reembolsado' => 'Pago reembolsado',
	);
	?>
	<div class="container page prose">
		<p class="eyebrow"><?php echo esc_html( $order['public_id'] ); ?></p>
		<h1><?php echo esc_html( $label[ $order['status'] ] ?? 'Pedido recibido' ); ?></h1>
		<?php if ( $order['status'] === 'pagado' && ( $order['mp_status'] ?? '' ) === 'prueba' ) : ?>
			<p>Compra de prueba aprobada por <?php echo esc_html( nb_money( (int) $order['total'] ) ); ?>. No se movió dinero. El café queda apartado para <?php echo esc_html( $order['customer_name'] ); ?>, en <?php echo esc_html( $order['address'] ); ?>, <?php echo esc_html( $order['city'] ); ?>.</p>
		<?php elseif ( $order['status'] === 'pagado' ) : ?>
			<p>Mercado Pago aprobó <?php echo esc_html( nb_money( (int) $order['total'] ) ); ?>. El café queda apartado para <?php echo esc_html( $order['customer_name'] ); ?>, en <?php echo esc_html( $order['address'] ); ?>, <?php echo esc_html( $order['city'] ); ?>.</p>
		<?php elseif ( $order['status'] === 'rechazado' ) : ?>
			<p>Mercado Pago no aprobó el pago. No se apartó el café.</p>
			<?php if ( ! empty( $order['mp_init_point'] ) ) : ?><a class="btn" href="<?php echo esc_url( $order['mp_init_point'] ); ?>">Intentar el pago otra vez</a><?php endif; ?>
		<?php else : ?>
			<p>El pedido está en <?php echo esc_html( nb_money( (int) $order['total'] ) ); ?>. Si acabas de pagar, Mercado Pago puede tardar un momento en confirmarlo.</p>
			<?php if ( ! empty( $order['mp_init_point'] ) && $order['status'] !== 'pagado' ) : ?><a class="btn" href="<?php echo esc_url( $order['mp_init_point'] ); ?>">Ir a Mercado Pago</a><?php endif; ?>
		<?php endif; ?>
		<?php if ( is_array( $items ) ) : ?>
			<ul>
				<?php foreach ( $items as $item ) : ?>
					<li><?php echo (int) ( $item['qty'] ?? 0 ); ?> × <?php echo esc_html( (string) ( $item['name'] ?? '' ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<p class="muted">Envío <?php echo (int) $order['shipping'] === 0 ? 'gratis' : esc_html( nb_money( (int) $order['shipping'] ) ); ?>. Total <?php echo esc_html( nb_money( (int) $order['total'] ) ); ?>.</p>
	</div>
	<?php
}

function nb_page_pedidos(): void {
	$email  = isset( $_GET['email'] ) ? sanitize_email( wp_unslash( $_GET['email'] ) ) : '';
	$orders = $email !== '' ? nb_orders_by_email( $email ) : array();
	?>
	<div class="container page prose">
		<p class="eyebrow">Mis pedidos</p>
		<h1>Busca un pedido</h1>
		<p>Escribe el correo con el que pagaste. No hace falta una cuenta.</p>
		<form class="checkout" method="get" action="<?php echo esc_url( nb_url( 'pedidos' ) ); ?>">
			<label class="field" for="pedido-correo"><span>Correo</span><input id="pedido-correo" type="email" name="email" value="<?php echo esc_attr( $email ); ?>" required></label>
			<button class="btn" type="submit">Ver pedidos</button>
		</form>
		<?php if ( $email !== '' && ! $orders ) : ?><p>No hay pedidos con ese correo.</p><?php endif; ?>
		<?php foreach ( $orders as $order ) : ?>
			<p><a href="<?php echo esc_url( nb_url( 'pedido/' . $order['public_id'] ) ); ?>"><?php echo esc_html( $order['public_id'] ); ?></a> · <?php echo esc_html( $order['status'] ); ?> · <?php echo esc_html( nb_money( (int) $order['total'] ) ); ?></p>
		<?php endforeach; ?>
	</div>
	<?php
}

function nb_page_origen(): void {
	$store = nb_store();
	?>
	<div class="container page prose">
		<p class="eyebrow">Buesaco, Nariño</p>
		<h1>De nuestras montañas nace una historia.</h1>
		<p>El café sale de la <?php echo esc_html( $store['finca'] ); ?>, a una altura aproximada de <?php echo esc_html( $store['altitude'] ); ?> En esa tierra el cultivo forma parte de la vida de las familias que siembran, cuidan y cosechan.</p>
		<p>La variedad es Bourbon Rosado. En la finca se selecciona el grano y se tuesta de forma artesanal, con el conocimiento de quienes trabajan el lote. Mi Nariño Bonito existe para acercar esa taza y dejar escrito el nombre del lugar.</p>
		<p>Lo que la bolsa del Bourbon Rosado cuenta: aroma intenso, sabor equilibrado y pureza del 100%, libre de aditivos y conservantes. Caturra, Castillo y Típica tienen su propio empaque y la misma presentación, tostadas y molidas, de 250 g.</p>
		<div class="hero__actions">
			<a class="btn" href="<?php echo esc_url( nb_url( 'historia' ) ); ?>">Conoce nuestra historia</a>
			<a class="btn btn--ghost" href="<?php echo esc_url( nb_url( 'tienda' ) ); ?>">Comprar café</a>
		</div>
	</div>
	<?php
}

function nb_page_historia(): void {
	?>
	<div class="container page prose">
		<p class="eyebrow">Un café con el alma de Nariño</p>
		<h1>La montaña, en una bolsa de 250 g</h1>
		<p>Mi Nariño Bonito nace para que el café de La Arboleda llegue a la mesa con el nombre de su tierra. El café que nombra la finca es el Bourbon Rosado. Con él viajan Caturra, Castillo y Típica, cada una en su bolsa.</p>
		<p>El empaque reúne lo que queremos que se vea antes de abrir la bolsa: las montañas de Nariño, la casa de la finca, el camino de la vereda, las ramas y las cerezas.</p>
		<p>Las cuatro llegan tostadas y molidas, en bolsa de 250 g. El Bourbon Rosado es el que trae escrita la finca, la altura y la pureza del empaque. Las otras tres comparten el paisaje y el mismo precio.</p>
		<div class="hero__actions">
			<a class="btn" href="<?php echo esc_url( nb_url( 'producto/bourbon-rosado' ) ); ?>">Ver la bolsa</a>
			<a class="btn btn--ghost" href="<?php echo esc_url( nb_url( 'contacto' ) ); ?>">Contacto</a>
		</div>
	</div>
	<?php
}

function nb_page_contacto(): void {
	$store = nb_store();
	?>
	<div class="container page prose">
		<p class="eyebrow">Hablemos</p>
		<h1>Contacto</h1>
		<p>La casa está en <?php echo esc_html( $store['address'] ); ?>. Para pedir el Bourbon Rosado o preguntar por un pedido, escribe al <?php echo esc_html( $store['phone_display'] ); ?>.</p>
		<p class="muted">El mensaje se abre en WhatsApp. No llega a un correo.</p>
		<form class="checkout" data-contact data-wa="<?php echo esc_url( 'https://wa.me/' . $store['phone_wa'] . '?text=' ); ?>">
			<label class="field" for="contacto-nombre"><span>Nombre</span><input id="contacto-nombre" name="nombre"></label>
			<label class="field" for="contacto-mensaje"><span>Mensaje</span><textarea id="contacto-mensaje" name="mensaje" rows="4">Hola, quiero pedir Bourbon Rosado de 250 g.</textarea></label>
			<button class="btn" type="submit">Abrir WhatsApp</button>
		</form>
	</div>
	<?php
}

function nb_page_preguntas(): void {
	$store = nb_store();
	?>
	<div class="container page prose">
		<p class="eyebrow">Ayuda</p>
		<h1>Preguntas frecuentes</h1>
		<details class="faq" id="preparacion" open>
			<summary>¿Cuál es el café?</summary>
			<p>Hay cuatro bolsas de 250 g, tostadas y molidas, a $ 35.000: <a href="<?php echo esc_url( nb_url( 'producto/bourbon-rosado' ) ); ?>">Bourbon Rosado</a>, <a href="<?php echo esc_url( nb_url( 'producto/caturra' ) ); ?>">Caturra</a>, <a href="<?php echo esc_url( nb_url( 'producto/castillo' ) ); ?>">Castillo</a> y <a href="<?php echo esc_url( nb_url( 'producto/tipica' ) ); ?>">Típica</a>. El Bourbon Rosado es el de la Finca San Sebastián, en la vereda La Arboleda, Buesaco.</p>
		</details>
		<details class="faq" id="sabor">
			<summary>¿Qué se puede afirmar del sabor?</summary>
			<p>Del Bourbon Rosado, lo que está escrito en su bolsa: aroma intenso, sabor equilibrado y pureza del 100%, sin aditivos ni conservantes. De Caturra, Castillo y Típica decimos la variedad, el origen nariñense y que van tostadas y molidas.</p>
		</details>
		<details class="faq" id="pago">
			<summary>¿El pedido ya cobra la tarjeta?</summary>
			<p>En modo prueba el botón Completar compra de prueba aprueba el pedido en la tienda y no cobra. Mercado Pago solo se abre si la tienda ya tiene el token de prueba. Revisa los <a href="<?php echo esc_url( nb_url( 'terminos' ) ); ?>">términos</a>.</p>
		</details>
		<details class="faq" id="envio">
			<summary>¿Cuánto cuesta el envío?</summary>
			<p>El envío cuesta <?php echo esc_html( nb_money( 12900 ) ); ?>. Si el café suma <?php echo esc_html( nb_money( 250000 ) ); ?> o más, antes del cupón, el envío queda en cero. El detalle está en <a href="<?php echo esc_url( nb_url( 'envios' ) ); ?>">envíos y devoluciones</a>.</p>
		</details>
		<details class="faq" id="conservacion">
			<summary>¿Cómo se guarda la bolsa?</summary>
			<p>Ciérrala después de servirte y déjala en un lugar fresco y seco, lejos del sol y de olores fuertes. Ya viene tostada y molida: se prepara en la cafetera de la casa.</p>
		</details>
		<details class="faq" id="en-casa">
			<summary>¿Dónde están?</summary>
			<p>El café es de <?php echo esc_html( $store['finca'] ); ?>, a una altura aproximada de <?php echo esc_html( $store['altitude'] ); ?> La casa está en <?php echo esc_html( $store['address'] ); ?>. <a href="<?php echo esc_url( nb_url( 'contacto' ) ); ?>">Escríbenos</a> o por WhatsApp al <?php echo esc_html( $store['phone_display'] ); ?>.</p>
		</details>
	</div>
	<?php
}

function nb_page_privacidad(): void {
	?>
	<div class="container page prose">
		<p class="eyebrow">Datos</p>
		<h1>Privacidad</h1>
		<p>El pedido (nombre, celular, correo, dirección y productos) se guarda en esta tienda de WordPress para prepararlo y entregarlo. El pago lo procesa Mercado Pago: el número de la tarjeta no pasa por esta página.</p>
		<p>Si escribes por WhatsApp, la conversación queda en WhatsApp, con el número de la bolsa.</p>
	</div>
	<?php
}

function nb_page_terminos(): void {
	$store = nb_store();
	?>
	<div class="container page prose">
		<p class="eyebrow">Compra</p>
		<h1>Términos de esta tienda</h1>
		<p>Café mi Nariño Bonito muestra el precio del café en pesos colombianos. El envío cuesta <?php echo esc_html( nb_money( 12900 ) ); ?> y queda en cero desde <?php echo esc_html( nb_money( 250000 ) ); ?> en café, antes del cupón.</p>
		<p>El cobro se hace en Mercado Pago. Confirmar el pedido abre esa pasarela. El café se aparta cuando el pago queda aprobado.</p>
		<p>El cupón BIENVENIDA10 descuenta 10% del valor del café. No aplica sobre el envío.</p>
		<p>Para un cambio o una pregunta del pedido, escribe al <?php echo esc_html( $store['phone_display'] ); ?>, en <?php echo esc_html( $store['address'] ); ?>.</p>
	</div>
	<?php
}

function nb_page_envios(): void {
	$store = nb_store();
	?>
	<div class="container page prose">
		<p class="eyebrow">Pedido</p>
		<h1>Envíos y devoluciones</h1>
		<p>El envío cuesta <?php echo esc_html( nb_money( 12900 ) ); ?>. Si el café suma <?php echo esc_html( nb_money( 250000 ) ); ?> o más, antes del cupón, el envío queda en cero. El carrito usa esa misma regla.</p>
		<p>La dirección queda en el pedido. El pago del envío entra en el total de Mercado Pago.</p>
		<p>Si el café llega mal o quieres cambiar el pedido, escribe al <?php echo esc_html( $store['phone_display'] ); ?>, en <?php echo esc_html( $store['address'] ); ?>.</p>
		<a class="btn" href="<?php echo esc_url( nb_whatsapp( 'Hola, tengo una pregunta sobre un envío o un cambio.' ) ); ?>" target="_blank" rel="noopener">Escribir por WhatsApp</a>
	</div>
	<?php
}

function nb_render( string $view ): void {
	$GLOBALS['nb_flash'] = nb_flash_take();
	$pages = array(
		'home'       => 'nb_page_home',
		'tienda'     => 'nb_page_tienda',
		'producto'   => 'nb_page_producto',
		'carrito'    => 'nb_page_carrito',
		'pago'       => 'nb_page_pago',
		'pedido'     => 'nb_page_pedido',
		'pedidos'    => 'nb_page_pedidos',
		'origen'     => 'nb_page_origen',
		'historia'   => 'nb_page_historia',
		'contacto'   => 'nb_page_contacto',
		'preguntas'  => 'nb_page_preguntas',
		'privacidad' => 'nb_page_privacidad',
		'terminos'   => 'nb_page_terminos',
		'envios'     => 'nb_page_envios',
	);
	nb_header();
	if ( isset( $pages[ $view ] ) ) {
		call_user_func( $pages[ $view ] );
	} else {
		echo '<div class="container page"><h1>No encontramos esa página</h1><a class="btn" href="' . esc_url( nb_url( '/' ) ) . '">Volver al inicio</a></div>';
	}
	nb_footer();
}
