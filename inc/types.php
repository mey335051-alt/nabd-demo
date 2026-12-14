<?php
if ( ! defined( 'ABSPATH' ) ) exit;

// Site types: label, main colour, fields (label, input type, default).
function nb_types() {
	$hero = function ( $title, $text ) {
		return array(
			'title' => array( 'العنوان الرئيسي', 'text', $title ),
			'text' => array( 'النص التعريفي', 'textarea', $text ),
			'button' => array( 'نص الزر', 'text', nb_t( 'تواصل معنا', 'Contact us' ) ),
			'url' => array( 'رابط الزر (فارغ = صفحة التواصل)', 'url', '' ),
			'image' => array( 'صورة الواجهة', 'image', '' ),
		);
	};
	$list = function ( $label, $def = '' ) { return array( $label, 'textarea', $def ); };
	return array(
		'news' => array( nb_t( 'موقع إخباري ومجلة', 'News and magazine' ), '#c4122f', array() ),
		'business' => array( nb_t( 'شركة أو خدمات', 'Business' ), '#1c4ed8', $hero( nb_t( 'حلول تساعد عملك على النمو', 'Grow your business' ), nb_t( 'اكتب هنا ما تقدمه شركتك.', 'Describe what you offer.' ) ) + array(
			'services' => $list( 'الخدمات: سطر لكل خدمة (العنوان | الوصف)', nb_t( "الخدمة الأولى | وصف مختصر\nالخدمة الثانية | وصف مختصر", "First service | Short text\nSecond service | Short text" ) ),
			'stats' => $list( 'الأرقام: (الرقم | التسمية)' ),
			'reviews' => $list( 'آراء العملاء: (الاسم | الرأي)' ),
			'faq' => $list( 'الأسئلة الشائعة: (السؤال | الجواب)' ),
		) ),
		'portfolio' => array( nb_t( 'معرض أعمال', 'Portfolio' ), '#1f5c4d', $hero( nb_t( 'أعمال تتحدث عن نفسها', 'Selected work' ), nb_t( 'عرّف بنفسك وبتخصصك.', 'Introduce yourself.' ) ) + array(
			'skills' => $list( 'المهارات: (المهارة | وصف)' ),
			'reviews' => $list( 'آراء العملاء: (الاسم | الرأي)' ),
		) ),
		'restaurant' => array( nb_t( 'مطعم أو مقهى', 'Restaurant or cafe' ), '#9a3412', $hero( nb_t( 'طعم يستحق الزيارة', 'Worth the visit' ), nb_t( 'عرّف بمطعمك.', 'About your place.' ) ) + array(
			'menu' => $list( 'القائمة: (الطبق | المكونات | السعر)', nb_t( "طبق اليوم | المكونات | 10$", "Dish of the day | Ingredients | $10" ) ),
			'hours' => $list( 'أوقات العمل: (اليوم | الساعات)' ),
		) ),
		'store' => array( nb_t( 'متجر إلكتروني (مع WooCommerce)', 'Store (with WooCommerce)' ), '#0f766e', $hero( nb_t( 'تسوق بثقة', 'Shop with confidence' ), nb_t( 'عرّف بمتجرك.', 'About your store.' ) ) + array(
			'perks' => $list( 'المزايا: (العنوان | الوصف)', nb_t( "دعم سريع | نرد على استفساراتك\nدفع مرن | حسب طرق الدفع المتاحة", "Fast support | We answer quickly\nFlexible payment | Available methods" ) ),
		) ),
		'blog' => array( nb_t( 'مدونة شخصية', 'Personal blog' ), '#6d28d9', array(
			'title' => array( 'عنوان الترحيب', 'text', nb_t( 'أهلاً بكم في مدونتي', 'Welcome to my blog' ) ),
			'text' => array( 'نبذة عنك', 'textarea', '' ),
			'image' => array( 'صورتك', 'image', '' ),
		) ),
	);
}
function nb_type() {
	$t = nb_opt( 'type' );
	return isset( nb_types()[ $t ] ) ? $t : 'news';
}

add_action( 'init', function () {
	register_post_type( 'nabd_project', array(
		'labels' => array( 'name' => 'المشاريع', 'singular_name' => 'مشروع', 'add_new_item' => 'أضف مشروعاً' ),
		'public' => true, 'has_archive' => true, 'show_in_rest' => true, 'show_in_menu' => 'portfolio' === nb_type(),
		'menu_icon' => 'dashicons-portfolio', 'rewrite' => array( 'slug' => 'projects' ), 'supports' => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
	) );
} );

// Setup wizard: opens once after activation.
add_action( 'after_switch_theme', function () {
	flush_rewrite_rules();
	if ( ! get_option( 'nabd' ) ) update_option( 'nabd_redirect', 1 );
} );
add_action( 'admin_init', function () {
	if ( ! get_option( 'nabd_redirect' ) || wp_doing_ajax() || is_network_admin() || ! current_user_can( 'edit_theme_options' ) ) return;
	delete_option( 'nabd_redirect' );
	wp_safe_redirect( admin_url( 'themes.php?page=nabd-setup' ) );
	exit;
} );
add_action( 'admin_menu', function () {
	add_theme_page( 'معالج نبض', 'معالج نبض', 'edit_theme_options', 'nabd-setup', function () { ?>
		<div class="wrap"><h1><?php echo esc_html( nb_t( 'ما نوع موقعك؟', 'What kind of site is this?' ) ); ?></h1>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="nb_setup"><?php wp_nonce_field( 'nb_setup' ); ?>
			<?php foreach ( nb_types() as $k => $t ) : ?>
				<p><label style="display:block;max-width:420px;background:#fff;padding:16px;border-inline-start:6px solid <?php echo esc_attr( $t[1] ); ?>">
				<input type="radio" name="type" value="<?php echo esc_attr( $k ); ?>" <?php checked( nb_type(), $k ); ?>> <b><?php echo esc_html( $t[0] ); ?></b></label></p>
			<?php endforeach; ?>
			<p><label><input type="checkbox" name="front" value="1" checked> <?php echo esc_html( nb_t( 'استخدم تصميم القالب للصفحة الرئيسية', 'Use the theme design as the home page' ) ); ?></label></p>
			<?php submit_button( nb_t( 'تطبيق ومتابعة', 'Apply and continue' ) ); ?>
		</form>
		<hr><h2><?php echo esc_html( nb_t( 'محتوى تجريبي', 'Demo content' ) ); ?></h2>
		<?php if ( isset( $_GET['done'] ) ) echo '<div class="notice notice-success"><p>OK</p></div>'; ?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="nb_demo"><?php wp_nonce_field( 'nb_demo' ); ?>
			<button class="button button-primary" name="import" value="1"><?php echo esc_html( nb_t( 'استيراد بنقرة واحدة', 'One-click import' ) ); ?></button>
			<button class="button" name="remove" value="1"><?php echo esc_html( nb_t( 'حذف المحتوى التجريبي', 'Remove demo' ) ); ?></button>
		</form></div>
	<?php } );
} );
add_action( 'admin_post_nb_setup', function () {
	if ( ! current_user_can( 'edit_theme_options' ) ) wp_die( 'Forbidden', 403 );
	check_admin_referer( 'nb_setup' );
	$type = sanitize_key( $_POST['type'] ?? '' );
	if ( isset( nb_types()[ $type ] ) ) update_option( 'nabd', array_merge( (array) get_option( 'nabd', array() ), array( 'type' => $type, 'main' => nb_types()[ $type ][1] ) ) );
	if ( ! empty( $_POST['front'] ) ) update_option( 'show_on_front', 'posts' );
	flush_rewrite_rules();
	wp_safe_redirect( admin_url( 'themes.php?page=nabd' ) );
	exit;
} );
