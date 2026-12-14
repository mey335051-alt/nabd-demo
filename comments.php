<?php if ( post_password_required() ) return; ?>
<div class="box" id="comments">
<?php if ( have_comments() ) { echo '<ol>'; wp_list_comments( array( 'style' => 'ol' ) ); echo '</ol>'; the_comments_pagination(); }
comment_form(); ?>
</div>
