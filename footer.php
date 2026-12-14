<?php nb_ad( 'ad_bottom' ); ?>
<button type="button" id="up" aria-label="Top" hidden>↑</button>
</main>
<footer class="foot"><div class="w">
	<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'fallback_cb' => false, 'depth' => 1 ) ); ?>
	<ul><?php foreach ( array( 'facebook' => 'Facebook', 'x' => 'X', 'youtube' => 'YouTube' ) as $k => $label ) if ( nb_opt( $k ) ) echo '<li><a href="' . esc_url( nb_opt( $k ) ) . '" rel="noopener" target="_blank">' . esc_html( $label ) . '</a></li>'; ?></ul>
	<p><?php echo esc_html( nb_opt( 'footer' ) ?: '© ' . wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p>
</div></footer>
<?php $wa = preg_replace( '/\D/', '', nb_opt( 'whatsapp' ) ); if ( $wa ) echo '<a class="btn wa" href="' . esc_url( 'https://wa.me/' . $wa ) . '" target="_blank" rel="noopener">WhatsApp</a>'; ?>
<?php wp_footer(); ?>
</body>
</html>
