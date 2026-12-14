<?php get_header(); ?>
<div class="cols"><div>
<?php while ( have_posts() ) : the_post(); ?>
	<article <?php post_class( 'box article' ); ?>>
		<div class="meta"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( nb_t( 'الرئيسية', 'Home' ) ); ?></a> / <?php the_category( '، ' ); ?></div>
		<h1><?php the_title(); ?></h1>
		<div class="meta"><?php the_author_posts_link(); echo esc_html( ' · ' . get_the_date() . ' · ' . nb_minutes() . ' ' . nb_t( 'د قراءة', 'min read' ) ); ?></div>
		<?php the_post_thumbnail( 'large' ); the_content(); wp_link_pages(); the_tags( '<p class="meta">', ' · ', '</p>' ); ?>
		<?php $u = rawurlencode( get_permalink() ); $t = rawurlencode( wp_strip_all_tags( get_the_title() ) ); ?>
		<p><button type="button" data-zoom="1">A+</button> <button type="button" data-zoom="-1">A-</button></p>
		<div class="share">
			<a class="btn" target="_blank" rel="noopener" href="https://wa.me/?text=<?php echo esc_attr( $t . '%20' . $u ); ?>">WhatsApp</a>
			<a class="btn" target="_blank" rel="noopener" href="https://t.me/share/url?url=<?php echo esc_attr( $u ); ?>">Telegram</a>
			<a class="btn" target="_blank" rel="noopener" href="https://twitter.com/intent/tweet?url=<?php echo esc_attr( $u ); ?>&text=<?php echo esc_attr( $t ); ?>">X</a>
			<a class="btn" target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_attr( $u ); ?>">Facebook</a>
		</div>
	</article>
	<div class="box"><h3><?php the_author(); ?></h3><p><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p></div>
	<?php
	$rel = new WP_Query( array( 'category__in' => wp_get_post_categories( get_the_ID() ), 'post__not_in' => array( get_the_ID() ), 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
	if ( $rel->have_posts() ) {
		echo '<h2 class="sec">' . esc_html( nb_t( 'اقرأ أيضاً', 'Related' ) ) . '</h2><div class="grid">';
		while ( $rel->have_posts() ) { $rel->the_post(); nb_card(); }
		echo '</div>';
		wp_reset_postdata();
	}
	if ( comments_open() || get_comments_number() ) comments_template();
endwhile; ?>
</div><aside><?php dynamic_sidebar( 'side' ); ?></aside></div>
<?php get_footer(); ?>
