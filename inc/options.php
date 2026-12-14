<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// General settings plus the fields of every site type (stored as type_key).
function nb_fields() {
	$f = array(
		'type' => array( 'نوع الموقع', 'hidden', 'news' ),
		'main' => array( 'اللون الرئيسي', 'color', '#4f35d2' ),
		'accent' => array( 'اللون المميز', 'color', '#ffb400' ),
		'ticker' => array( 'الأخبار العاجلة (للموقع الإخباري)', 'checkbox', 1 ),
		'hero' => array( 'الواجهة الرئيسية', 'checkbox', 1 ),
		'toc' => array( 'فهرس المحتويات', 'checkbox', 1 ),
		'cats' => array( 'معرّفات أقسام الأخبار (3,5,8)', 'text', '' ),
		'email' => array( 'بريد استقبال الرسائل', 'email', '' ),
		'phone' => array( 'الهاتف', 'text', '' ),
		'whatsapp' => array( 'رقم واتساب مع رمز الدولة', 'text', '' ),
		'address' => array( 'العنوان', 'text', '' ),
		'facebook' => array( 'رابط فيسبوك', 'url', '' ),
		'x' => array( 'رابط X', 'url', '' ),
		'youtube' => array( 'رابط يوتيوب', 'url', '' ),
		'footer' => array( 'نص التذييل', 'text', '' ),
	);
	$f += nb_extra_fields();
	foreach ( nb_types() as $type => $t ) foreach ( $t[2] as $k => $field ) $f[ $type . '_' . $k ] = $field;
	return $f;
}
function nb_opt( $k ) {
	$o = (array) get_option( 'nabd', array() );
	if ( isset( $o[ $k ] ) ) return $o[ $k ];
	if ( 'type' === $k ) return 'news';
	return nb_fields()[ $k ][2] ?? '';
}
// Keys that were not submitted keep their saved value, so switching types loses nothing.
function nb_sanitize( $in ) {
	$out = (array) get_option( 'nabd', array() );
	foreach ( nb_fields() as $k => $f ) {
		if ( ! isset( $in[ $k ] ) ) continue;
		$v = $in[ $k ];
		if ( 'checkbox' === $f[1] ) $out[ $k ] = $v ? 1 : 0;
		elseif ( 'color' === $f[1] ) $out[ $k ] = sanitize_hex_color( $v ) ?: $f[2];
		elseif ( 'email' === $f[1] ) $out[ $k ] = sanitize_email( $v );
		elseif ( 'url' === $f[1] || 'image' === $f[1] ) $out[ $k ] = esc_url_raw( $v );
		elseif ( 'code' === $f[1] ) $out[ $k ] = current_user_can( 'unfiltered_html' ) ? $v : wp_kses_post( $v );
		elseif ( 'textarea' === $f[1] ) $out[ $k ] = sanitize_textarea_field( $v );
		else $out[ $k ] = sanitize_text_field( $v );
	}
	return $out;
}
function nb_input( $k, $f ) {
	$v = nb_opt( $k );
	$id = 'nb-' . esc_attr( $k );
	$name = 'nabd[' . esc_attr( $k ) . ']';
	echo '<tr><th><label for="' . $id . '">' . esc_html( $f[0] ) . '</label></th><td>';
	if ( 'textarea' === $f[1] || 'code' === $f[1] ) echo '<textarea id="' . $id . '" name="' . $name . '" rows="5" class="large-text">' . esc_textarea( $v ) . '</textarea>';
	elseif ( 'checkbox' === $f[1] ) echo '<input type="hidden" name="' . $name . '" value="0"><input type="checkbox" id="' . $id . '" name="' . $name . '" value="1" ' . checked( $v, 1, false ) . '>';
	else {
		echo '<input id="' . $id . '" name="' . $name . '" type="' . esc_attr( 'image' === $f[1] ? 'url' : $f[1] ) . '" value="' . esc_attr( $v ) . '" class="' . ( 'color' === $f[1] ? '' : 'regular-text' ) . '">';
		if ( 'image' === $f[1] ) echo ' <button type="button" class="button nb-pick" data-for="' . $id . '">اختر صورة</button>';
	}
	echo '</td></tr>';
}
add_action( 'admin_init', function () { register_setting( 'nabd', 'nabd', array( 'sanitize_callback' => 'nb_sanitize' ) ); } );
add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( 'appearance_page_nabd' !== $hook ) return;
	wp_enqueue_media();
	wp_add_inline_script( 'media-editor', "document.addEventListener('click',function(e){var b=e.target.closest('.nb-pick');if(!b)return;var m=wp.media({multiple:false});m.on('select',function(){document.getElementById(b.dataset.for).value=m.state().get('selection').first().toJSON().url});m.open()})" );
} );
add_action( 'admin_menu', function () {
	add_theme_page( 'إعدادات نبض', 'إعدادات نبض', 'edit_theme_options', 'nabd', function () {
		$type = nb_type();
		$all = nb_fields(); ?>
		<div class="wrap"><h1>إعدادات نبض: <?php echo esc_html( nb_types()[ $type ][0] ); ?></h1>
		<p><a href="<?php echo esc_url( admin_url( 'themes.php?page=nabd-setup' ) ); ?>">تغيير نوع الموقع</a></p>
		<form method="post" action="options.php"><?php settings_fields( 'nabd' ); ?>
		<?php if ( nb_types()[ $type ][2] ) { echo '<h2>محتوى الصفحة الرئيسية</h2><table class="form-table">'; foreach ( nb_types()[ $type ][2] as $k => $f ) nb_input( $type . '_' . $k, $f ); echo '</table>'; } ?>
		<h2>إعدادات عامة</h2><table class="form-table">
		<?php foreach ( $all as $k => $f ) { if ( 'hidden' === $f[1] ) continue; foreach ( array_keys( nb_types() ) as $t ) if ( 0 === strpos( $k, $t . '_' ) ) continue 2; nb_input( $k, $f ); } ?>
		</table><?php submit_button(); ?></form></div>
	<?php } );
} );
