<?php
if ( ! defined( 'ABSPATH' ) ) exit;

function nb_extra_fields() {
	return array(
		'font' => array( 'الخط: system أو Tajawal أو Cairo (الخطان من Google)', 'text', 'system' ),
		'list' => array( 'عرض المقالات على شكل قائمة', 'checkbox', 0 ),
		'sideleft' => array( 'عكس مكان الشريط الجانبي', 'checkbox', 0 ),
		'ad_top' => array( 'إعلان أعلى الصفحة (HTML)', 'code', '' ),
		'ad_post' => array( 'إعلان داخل المقال (HTML)', 'code', '' ),
		'ad_bottom' => array( 'إعلان أسفل الصفحة (HTML)', 'code', '' ),
	);
}
function nb_ad( $k ) {
	if ( nb_opt( $k ) ) echo '<div class="ad">' . nb_opt( $k ) . '</div>'; // Sanitized on save.
}

add_action( 'wp_enqueue_scripts', function () {
	$font = nb_opt( 'font' );
	if ( in_array( $font, array( 'Tajawal', 'Cairo' ), true ) ) {
		wp_enqueue_style( 'nabd-font', 'https://fonts.googleapis.com/css2?family=' . $font . ':wght@400;700&display=swap', array(), null );
		wp_add_inline_style( 'nabd', 'body{font-family:' . $font . ',Tahoma,sans-serif}' );
	}
}, 20 );

add_filter( 'body_class', function ( $c ) {
	if ( nb_opt( 'list' ) ) $c[] = 'nb-list';
	if ( nb_opt( 'sideleft' ) ) $c[] = 'nb-flip';
	return $c;
} );

// In-article ad after the third paragraph.
add_filter( 'the_content', function ( $html ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! nb_opt( 'ad_post' ) ) return $html;
	$parts = explode( '</p>', $html );
	if ( count( $parts ) < 4 ) return $html;
	$parts[2] .= '</p><div class="ad">' . nb_opt( 'ad_post' ) . '</div>';
	return implode( '</p>', array_slice( $parts, 0, 2 ) ) . '</p>' . $parts[2] . implode( '</p>', array_slice( $parts, 3 ) );
}, 20 );

// WooCommerce.
add_action( 'after_setup_theme', function () {
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
} );

// One-click demo content, and its removal.
function nb_demo_insert( $args ) {
	$id = wp_insert_post( $args + array( 'post_status' => 'publish' ) );
	if ( $id ) add_post_meta( $id, '_nabd_demo', 1 );
	return $id;
}
add_action( 'admin_post_nb_demo', function () {
	if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Forbidden', 403 );
	check_admin_referer( 'nb_demo' );
	$old = get_posts( array( 'post_type' => array( 'post', 'nabd_project' ), 'post_status' => 'any', 'meta_key' => '_nabd_demo', 'numberposts' => -1, 'fields' => 'ids' ) );
	if ( isset( $_POST['remove'] ) ) {
		foreach ( $old as $id ) wp_delete_post( $id, true );
	} else {
		$has = array_map( 'get_post_type', $old );
		$body = '';
		for ( $i = 1; $i <= 4; $i++ ) $body .= '<!-- wp:heading --><h2>' . nb_t( "عنوان فرعي $i", "Subheading $i" ) . '</h2><!-- /wp:heading --><!-- wp:paragraph --><p>' . nb_t( 'هذا نص تجريبي لعرض شكل المقال. استبدله بمحتواك.', 'Sample text to preview the layout. Replace it with your content.' ) . '</p><!-- /wp:paragraph -->';
		if ( ! in_array( 'post', $has, true ) ) {
		require_once ABSPATH . 'wp-admin/includes/taxonomy.php';
		$cats = array();
		foreach ( array( nb_t( 'اقتصاد', 'Economy' ), nb_t( 'تقنية', 'Tech' ), nb_t( 'منوعات', 'Misc' ) ) as $name ) $cats[] = wp_create_category( $name );
		for ( $i = 1; $i <= 9; $i++ ) nb_demo_insert( array( 'post_title' => nb_t( "مقال تجريبي رقم $i", "Sample article $i" ), 'post_content' => $body, 'post_category' => array( $cats[ $i % 3 ] ) ) );
		}
		if ( 'portfolio' === nb_type() && ! in_array( 'nabd_project', $has, true ) ) for ( $i = 1; $i <= 6; $i++ ) nb_demo_insert( array( 'post_type' => 'nabd_project', 'post_title' => nb_t( "مشروع تجريبي $i", "Sample project $i" ), 'post_content' => $body ) );
		$where = (array) get_theme_mod( 'nav_menu_locations' );
		if ( empty( $where['main'] ) && ! empty( $cats ) ) {
			$menu = wp_create_nav_menu( 'Nabd ' . wp_rand( 100, 999 ) );
			if ( ! is_wp_error( $menu ) ) {
				$items = array( nb_t( 'الرئيسية', 'Home' ) => home_url( '/' ) );
				foreach ( $cats as $c ) $items[ get_cat_name( $c ) ] = get_category_link( $c );
				$contact = get_permalink( (int) get_option( 'nabd_contact_page' ) );
				if ( $contact ) $items[ nb_t( 'اتصل بنا', 'Contact' ) ] = $contact;
				foreach ( $items as $title => $url ) wp_update_nav_menu_item( $menu, 0, array( 'menu-item-title' => $title, 'menu-item-url' => $url, 'menu-item-status' => 'publish' ) );
				$where['main'] = $menu;
				set_theme_mod( 'nav_menu_locations', $where );
			}
		}
	}
	wp_safe_redirect( admin_url( 'themes.php?page=nabd-setup&done=1' ) );
	exit;
} );
