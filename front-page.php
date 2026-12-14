<?php
if ( 'page' === get_option( 'show_on_front' ) ) { require get_template_directory() . '/page.php'; return; }
if ( is_paged() ) { require get_template_directory() . '/index.php'; return; }
get_header();
if ( 'news' !== nb_type() ) { nb_home(); get_footer(); return; }
$latest = new WP_Query( array( 'posts_per_page' => 8, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
if ( nb_opt( 'ticker' ) && $latest->have_posts() ) {
	echo '<div class="ticker"><b>' . esc_html( nb_t( 'عاجل', 'Breaking' ) ) . '</b><div>';
	foreach ( $latest->posts as $p ) echo '<a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a>';
	echo '</div></div>';
}
if ( nb_opt( 'hero' ) ) {
	echo '<section class="hero">';
	$n = 0;
	while ( $n < 5 && $latest->have_posts() ) {
		$latest->the_post();
		echo '<article><a href="' . esc_url( get_permalink() ) . '">';
		the_post_thumbnail( 'large', 0 === $n ? array( 'fetchpriority' => 'high', 'loading' => 'eager' ) : array() );
		echo '<h2>' . esc_html( wp_strip_all_tags( get_the_title() ) ) . '</h2></a></article>';
		$n++;
	}
	echo '</section>';
}
echo '<h2 class="sec">' . esc_html( nb_t( 'أحدث الأخبار', 'Latest' ) ) . '</h2><div class="grid">';
$latest->rewind_posts();
while ( $latest->have_posts() ) { $latest->the_post(); nb_card(); }
echo '</div>';
foreach ( array_filter( array_map( 'absint', explode( ',', nb_opt( 'cats' ) ) ) ) as $cat ) {
	$q = new WP_Query( array( 'cat' => $cat, 'posts_per_page' => 4, 'no_found_rows' => true ) );
	if ( ! $q->have_posts() ) continue;
	echo '<h2 class="sec"><a href="' . esc_url( get_category_link( $cat ) ) . '">' . esc_html( get_cat_name( $cat ) ) . '</a></h2><div class="grid">';
	while ( $q->have_posts() ) { $q->the_post(); nb_card(); }
	echo '</div>';
}
wp_reset_postdata();
get_footer();
