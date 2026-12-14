<?php /* Template Name: صفحة التواصل */
get_header(); ?>
<div class="cols"><div class="box">
	<h1><?php the_title(); ?></h1>
	<?php while ( have_posts() ) { the_post(); the_content(); }
	if ( isset( $_GET['sent'] ) ) echo '<p class="toc" role="status">' . esc_html( '1' === $_GET['sent'] ? nb_t( 'وصلتنا رسالتك، شكراً لك.', 'Message received, thank you.' ) : nb_t( 'تعذر الإرسال. تحقق من الحقول وحاول بعد دقيقة.', 'Could not send. Check the fields and retry in a minute.' ) ) . '</p>'; ?>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<input type="hidden" name="action" value="nb_contact"><?php wp_nonce_field( 'nb_contact', 'nb_nonce' ); ?>
		<input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
		<p><input name="nb_name" required placeholder="<?php echo esc_attr( nb_t( 'الاسم', 'Name' ) ); ?>"></p>
		<p><input name="nb_email" type="email" required placeholder="<?php echo esc_attr( nb_t( 'البريد الإلكتروني', 'Email' ) ); ?>"></p>
		<p><textarea name="nb_msg" rows="6" required maxlength="3000" placeholder="<?php echo esc_attr( nb_t( 'رسالتك', 'Your message' ) ); ?>"></textarea></p>
		<button><?php echo esc_html( nb_t( 'إرسال', 'Send' ) ); ?></button>
	</form>
</div><aside><div class="box">
	<h3><?php echo esc_html( nb_t( 'معلومات التواصل', 'Contact details' ) ); ?></h3>
	<?php foreach ( array( 'email', 'phone', 'address' ) as $k ) if ( nb_opt( $k ) ) echo '<p>' . esc_html( nb_opt( $k ) ) . '</p>'; ?>
</div></aside></div>
<?php get_footer(); ?>
