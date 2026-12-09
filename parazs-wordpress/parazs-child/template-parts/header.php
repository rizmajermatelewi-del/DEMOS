<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<header class="pz-header">
	<div class="pz-header__in">
		<a class="pz-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Parázs Kávépörkölő, főoldal">
			<svg class="pz-logo__mark" viewBox="0 0 32 32" aria-hidden="true"><ellipse cx="16" cy="16" rx="10" ry="13" transform="rotate(28 16 16)"/><path d="M11 5c5 6 5 16 10 22" /></svg>
			<span class="pz-logo__name">Parázs</span>
			<span class="pz-logo__sub">kávépörkölő · Ócsa</span>
		</a>
		<button class="pz-burger" type="button" aria-expanded="false" aria-controls="pz-nav"><span></span><span class="screen-reader-text">Menü</span></button>
		<nav class="pz-nav" id="pz-nav" aria-label="Fő menü">
			<?php
			wp_nav_menu( [
				'theme_location' => 'menu-1',
				'container'      => false,
				'menu_class'     => 'pz-nav__list',
				'fallback_cb'    => false,
				'depth'          => 1,
			] );
			?>
			<?php if ( function_exists( 'wc_get_cart_url' ) ) : ?>
				<a class="pz-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>">Kosár <span class="pz-cart__count"><?php echo (int) parazs_cart_count(); ?></span></a>
			<?php endif; ?>
		</nav>
	</div>
</header>
<div id="pz-main" tabindex="-1"></div>
