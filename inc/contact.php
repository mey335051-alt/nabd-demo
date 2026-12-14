<?php
if ( ! defined( 'ABSPATH' ) ) exit;

add_action( 'init', function () {
	register_post_type( 'nabd_msg', array(
		'labels' => array( 'name' => 'رسائل التواصل', 'singular_name' => 'رسالة' ),
		'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-email', 'supports' => array( 'title', 'editor' ),
		// Admins only.
		'capabilities' => array_merge( array_fill_keys( array( 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts', 'delete_others_posts', 'delete_published_posts', 'delete_private_posts', 'edit_published_posts', 'edit_private_posts' ), 'manage_options' ), array( 'create_posts' => 'do_not_allow' ) ),
		'map_meta_cap' => true,
	) );
} );

// Create the contact page once, on activation.
add_action( 'after_switch_theme', function () {
	if ( get_option( 'nabd_contact_page' ) ) return;
	$id = wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => nb_t( 'اتصل بنا', 'Contact us' ), 'post_name' => 'contact' ) );
	if ( $id ) {
		update_post_meta( $id, '_wp_page_template', 'page-contact.php' );
		update_option( 'nabd_contact_page', $id );
	}
} );

function nb_send() {
	$back = wp_get_referer() ?: home_url( '/' );
	$done = function ( $s ) use ( $back ) { wp_safe_redirect( add_query_arg( 'sent', $s, $back ) ); exit; };
	if ( ! isset( $_POST['nb_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nb_nonce'] ) ), 'nb_contact' ) || ! empty( $_POST['website'] ) ) $done( 0 );
	// One message per minute per visitor protects the hosting mail quota.
	$key = 'nb_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : '' );
	// Site-wide cap: 20 messages per hour.
	$count = (int) get_transient( 'nb_total' );
	if ( get_transient( $key ) || $count >= 20 ) $done( 0 );
	$name = sanitize_text_field( wp_unslash( $_POST['nb_name'] ?? '' ) );
	$email = sanitize_email( wp_unslash( $_POST['nb_email'] ?? '' ) );
	$msg = sanitize_textarea_field( wp_unslash( $_POST['nb_msg'] ?? '' ) );
	if ( ! $name || ! is_email( $email ) || ! $msg || strlen( $msg ) > 10000 ) $done( 0 );
	set_transient( $key, 1, MINUTE_IN_SECONDS );
	set_transient( 'nb_total', $count + 1, HOUR_IN_SECONDS );
	$id = wp_insert_post( array( 'post_type' => 'nabd_msg', 'post_status' => 'private', 'post_title' => $name . ' <' . $email . '>', 'post_content' => $msg ) );
	wp_mail( nb_opt( 'email' ) ?: get_option( 'admin_email' ), 'رسالة جديدة من الموقع', "$name\n$email\n\n$msg", array( 'Reply-To: ' . $email ) );
	$done( $id ? 1 : 0 );
}
add_action( 'admin_post_nb_contact', 'nb_send' );
add_action( 'admin_post_nopriv_nb_contact', 'nb_send' );
