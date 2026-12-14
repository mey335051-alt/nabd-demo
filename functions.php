<?php
if ( ! defined( 'ABSPATH' ) ) exit;
require get_template_directory() . '/inc/options.php';
require get_template_directory() . '/inc/types.php';
require get_template_directory() . '/inc/sections.php';
require get_template_directory() . '/inc/extras.php';
require get_template_directory() . '/inc/contact.php';

function nb_t( $ar, $en ) { return is_rtl() ? $ar : $en; }

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	register_nav_menus( array( 'main' => 'Main', 'footer' => 'Footer' ) );
	add_image_size( 'nb-card', 640, 400, true );
} );

add_action( 'widgets_init', function () {
	register_sidebar( array( 'name' => 'Sidebar', 'id' => 'side', 'before_widget' => '<div class="box %2$s">', 'after_widget' => '</div>', 'before_title' => '<h3>', 'after_title' => '</h3>' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$v = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'nabd', get_stylesheet_uri(), array(), $v );
	wp_add_inline_style( 'nabd', ':root{--main:' . sanitize_hex_color( nb_opt( 'main' ) ) . ';--accent:' . sanitize_hex_color( nb_opt( 'accent' ) ) . '}' );
	wp_enqueue_script( 'nabd', get_template_directory_uri() . '/assets/main.js', array(), $v, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_localize_script( 'nabd', 'NB', array( 'api' => esc_url_raw( rest_url( 'wp/v2/search' ) ) ) );
	if ( is_singular() && comments_open() ) wp_enqueue_script( 'comment-reply' );
} );

// Speed: no emoji script.
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

function nb_minutes() {
	$words = count( preg_split( '/\s+/u', wp_strip_all_tags( get_the_content() ), -1, PREG_SPLIT_NO_EMPTY ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

function nb_card() { ?>
	<article <?php post_class( 'card' ); ?>>
		<a href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'nb-card' ); ?></a>
		<div class="in"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
		<div class="meta"><?php echo esc_html( get_the_date() . ' · ' . nb_minutes() . ' ' . nb_t( 'د قراءة', 'min read' ) ); ?></div></div>
	</article>
<?php }

// Table of contents from H2 headings.
add_filter( 'the_content', function ( $html ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! nb_opt( 'toc' ) ) return $html;
	$items = '';
	$i = 0;
	$html = preg_replace_callback( '/<h2([^>]*)>(.*?)<\/h2>/is', function ( $m ) use ( &$items, &$i ) {
		if ( strpos( $m[1], 'id=' ) !== false ) return $m[0];
		$id = 'h-' . ( ++$i );
		$items .= '<li><a href="#' . $id . '">' . esc_html( wp_strip_all_tags( $m[2] ) ) . '</a></li>';
		return '<h2 id="' . $id . '"' . $m[1] . '>' . $m[2] . '</h2>';
	}, $html );
	return $i > 2 ? '<nav class="toc"><b>' . nb_t( 'محتويات المقال', 'Contents' ) . '</b><ol>' . $items . '</ol></nav>' . $html : $html;
} );

// Article schema, skipped when an SEO plugin is active.
add_action( 'wp_head', function () {
	if ( ! is_singular( 'post' ) || defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) ) return;
	$data = array( '@context' => 'https://schema.org', '@type' => 'NewsArticle', 'headline' => wp_strip_all_tags( get_the_title() ), 'datePublished' => get_the_date( 'c' ), 'dateModified' => get_the_modified_date( 'c' ), 'author' => array( '@type' => 'Person', 'name' => get_the_author_meta( 'display_name', get_post_field( 'post_author' ) ) ) );
	if ( has_post_thumbnail() ) $data['image'] = get_the_post_thumbnail_url( null, 'full' );
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_HEX_TAG ) . '</script>';
} );
