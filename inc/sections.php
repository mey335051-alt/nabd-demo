<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function nb_rows( $key, $cols = 2 ) {
	$rows = array();
	foreach ( preg_split( '/\R/u', (string) nb_opt( nb_type() . '_' . $key ) ) as $line ) {
		if ( '' !== trim( $line ) ) $rows[] = array_pad( array_map( 'trim', explode( '|', $line, $cols ) ), $cols, '' );
	}
	return $rows;
}
function nb_heading( $ar, $en ) { echo '<h2 class="sec">' . esc_html( nb_t( $ar, $en ) ) . '</h2>'; }

function nb_cards( $key, $ar, $en, $class = '' ) {
	$rows = nb_rows( $key );
	if ( ! $rows ) return;
	nb_heading( $ar, $en );
	echo '<div class="grid ' . esc_attr( $class ) . '">';
	foreach ( $rows as $r ) echo '<div class="box"><h3>' . esc_html( $r[0] ) . '</h3><p>' . esc_html( $r[1] ) . '</p></div>';
	echo '</div>';
}
function nb_banner() {
	$type = nb_type();
	$img = nb_opt( $type . '_image' );
	echo '<section class="banner' . ( 'blog' === $type ? ' me' : '' ) . '"><div><h1>' . esc_html( nb_opt( $type . '_title' ) ) . '</h1><p>' . esc_html( nb_opt( $type . '_text' ) ) . '</p>';
	if ( 'blog' !== $type ) {
		$url = nb_opt( $type . '_url' ) ?: get_permalink( (int) get_option( 'nabd_contact_page' ) );
		if ( $url ) echo '<a class="btn" href="' . esc_url( $url ) . '">' . esc_html( nb_opt( $type . '_button' ) ) . '</a>';
	}
	echo '</div>';
	if ( $img ) echo '<img src="' . esc_url( $img ) . '" alt="" fetchpriority="high">';
	echo '</section>';
}
function nb_posts( $args, $ar, $en ) {
	$q = new WP_Query( $args + array( 'no_found_rows' => true, 'ignore_sticky_posts' => true ) );
	if ( ! $q->have_posts() ) return;
	nb_heading( $ar, $en );
	echo '<div class="grid">';
	while ( $q->have_posts() ) { $q->the_post(); nb_card(); }
	echo '</div>';
	wp_reset_postdata();
}
function nb_home() {
	$type = nb_type();
	if ( nb_opt( 'hero' ) ) nb_banner();
	if ( 'business' === $type ) {
		nb_cards( 'services', 'خدماتنا', 'Services' );
		nb_cards( 'stats', 'بالأرقام', 'In numbers', 'stats' );
		nb_cards( 'reviews', 'آراء العملاء', 'Reviews' );
		$faq = nb_rows( 'faq' );
		if ( $faq ) {
			nb_heading( 'الأسئلة الشائعة', 'FAQ' );
			foreach ( $faq as $r ) echo '<details class="box"><summary>' . esc_html( $r[0] ) . '</summary><p>' . esc_html( $r[1] ) . '</p></details>';
		}
		nb_posts( array( 'posts_per_page' => 3 ), 'من المدونة', 'From the blog' );
	} elseif ( 'portfolio' === $type ) {
		nb_posts( array( 'post_type' => 'nabd_project', 'posts_per_page' => 9 ), 'أعمالي', 'Work' );
		nb_cards( 'skills', 'المهارات', 'Skills' );
		nb_cards( 'reviews', 'آراء العملاء', 'Reviews' );
	} elseif ( 'restaurant' === $type ) {
		$menu = nb_rows( 'menu', 3 );
		if ( $menu ) {
			nb_heading( 'قائمة الطعام', 'Menu' );
			echo '<div class="grid">';
			foreach ( $menu as $r ) echo '<div class="box"><h3>' . esc_html( $r[0] ) . '</h3><p>' . esc_html( $r[1] ) . '</p><b class="price">' . esc_html( $r[2] ) . '</b></div>';
			echo '</div>';
		}
		nb_cards( 'hours', 'أوقات العمل', 'Opening hours' );
	} elseif ( 'store' === $type ) {
		if ( class_exists( 'WooCommerce' ) ) { nb_heading( 'أحدث المنتجات', 'New products' ); echo do_shortcode( '[products limit="8" columns="4" orderby="date"]' ); }
		nb_cards( 'perks', 'لماذا نحن', 'Why us' );
	} else {
		nb_posts( array( 'posts_per_page' => 9 ), 'أحدث المقالات', 'Latest posts' );
	}
}
