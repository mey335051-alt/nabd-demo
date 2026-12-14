<?php get_header(); ?>
<h1 class="sec"><?php
if ( is_search() ) echo esc_html( nb_t( 'نتائج البحث: ', 'Search: ' ) . get_search_query( false ) );
elseif ( is_archive() ) echo wp_kses_post( get_the_archive_title() );
elseif ( is_404() ) echo esc_html( nb_t( 'الصفحة غير موجودة', 'Page not found' ) );
else echo esc_html( nb_t( 'المقالات', 'Articles' ) );
?></h1>
<?php if ( have_posts() ) : ?>
	<div class="grid"><?php while ( have_posts() ) { the_post(); nb_card(); } ?></div>
	<?php the_posts_pagination(); ?>
<?php else : ?><p class="box"><?php echo esc_html( nb_t( 'لا توجد نتائج. جرّب البحث بكلمة أخرى.', 'Nothing found. Try another search.' ) ); ?></p>
<?php endif; get_footer(); ?>
