<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script>try{if(localStorage.nbTheme)document.documentElement.dataset.theme=localStorage.nbTheme}catch(e){}</script>
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php if ( is_singular( 'post' ) ) echo '<div class="progress"></div>'; ?>
<header class="top"><div class="w bar">
	<?php if ( has_custom_logo() ) : the_custom_logo(); else : ?><a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a><?php endif; ?>
	<button type="button" id="burger" aria-expanded="false" aria-label="Menu">☰</button>
	<nav class="nav" id="menu"><?php wp_nav_menu( array( 'theme_location' => 'main', 'container' => false, 'fallback_cb' => false ) ); ?></nav>
	<form class="find" role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>"><input type="search" name="s" autocomplete="off" placeholder="<?php echo esc_attr( nb_t( 'ابحث...', 'Search...' ) ); ?>"><div id="results"></div></form>
	<?php if ( class_exists( 'WooCommerce' ) ) echo '<a href="' . esc_url( wc_get_cart_url() ) . '">' . esc_html( nb_t( 'السلة', 'Cart' ) ) . '</a>'; ?>
	<button type="button" id="mode" aria-label="<?php echo esc_attr( nb_t( 'الوضع الليلي', 'Dark mode' ) ); ?>">◐</button>
</div></header>
<main class="w">
<?php nb_ad( 'ad_top' ); ?>
