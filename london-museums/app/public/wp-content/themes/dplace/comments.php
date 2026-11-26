<?php

/**
 * @author  wpWax
 * @since   1.0
 * @version 1.0
 */

use wpWax\dPlace\Helper;

if ( post_password_required() ) {
	return;
}

if ( ! have_comments() && ! comments_open() ) {
	return;
}

$ph_author_name     = esc_attr_x( 'Name*', 'placeholder', 'dplace' );
$ph_author_email    = esc_attr_x( 'Email*', 'placeholder', 'dplace' );
$ph_comment_text    = esc_attr_x( 'Your Text*', 'placeholder', 'dplace' );
$comments_number    = get_comments_number();
$comments_text      = sprintf( _n( '%s Comment', '%s Comments', $comments_number, 'dplace' ), number_format_i18n( $comments_number ) );
$btn_value          = esc_attr_x( 'Post Comments', 'submit button', 'dplace' );
$email_notice       = esc_html__( 'Your email address will not be published. Required fields are marked *', 'dplace' );
$comment_args       = array( 'callback' => "wpWax\dplace\Helper::comments_callback" );

$comment_form_fields = array(
	'author'        => "
		<div class='col-md-6'>
			<input type='text' name='author' placeholder='$ph_author_name' class='form-control m-bottom-30' required>
		</div>
	",
	'email'         => "
		<div class='col-md-6'>
			<input type='email' name='email' placeholder='$ph_author_email' class='form-control m-bottom-30' required>            
		</div>
	",
	'url'           => '',
	'cookies'       => '',
);

$comment_form_args = array(
	'submit_button'         => '<input type="submit" name="%1$s" id="%2$s" class="btn btn-primary dplace-btn %3$s" value="' . $btn_value . '">',
	'submit_field'          => '
		<div class="col-md-12">
			<p class="form-submit m-bottom-0 m-top-10">%1$s %2$s</p>
		</div>
	',
	'title_reply_before'    => '<h3 class="m-bottom-10">',  /* Before reply area title */
	'title_reply_after'     => '</h3>',                     /* After reply area title */
	'class_form'            => 'comment_form_wrapper row',  /* By this class Wrapping the comment reply form */
	'comment_notes_before'  => '
		<div class="col-md-12">
			<p class="comment-notes m-bottom-30">
				<span id="email-notes">' . $email_notice . '</span>
			</p>
		</div>
	',

	'comment_field'         => "
		<div class='col-md-12'>
			<textarea name='comment' placeholder='$ph_comment_text' class='form-control m-bottom-20' rows='3'></textarea>
		</div>
	",
	'fields'                => apply_filters( 'comment_form_default_fields', $comment_form_fields ),
);

?>
<div class="dplace-comments-area" id="comments">

    <?php if ( have_comments() ) : ?>

		<div class="dplace-comment-title">

			<h3><?php echo esc_html( $comments_text ); ?></h3>

		</div>
		<div class="dplace-comment-lists">
			<ul class="media-list list-unstyled">

				<?php wp_list_comments( $comment_args ); ?>

			</ul>
		</div>
		<div class="comment-pagination">
			<nav class="navigation navigation d-flex justify-content-center" role="navigation">
				<div class="nav-links">
					<?php
					paginate_comments_links( array(
						'prev_text' => Helper::get_svg_icon( 'long-arrow-alt-left-solid' ),
						'next_text' => Helper::get_svg_icon( 'long-arrow-alt-right-solid' ),
					));
					?>
				</div>
			</nav>
		</div>

    <?php endif; ?>

</div>

<?php if ( comments_open() ) : ?>
	<?php comment_form( $comment_form_args ); ?>
<?php else : ?>

	<div class="no-comments">

		<?php esc_html_e( 'Comments are closed', 'dplace' ); ?>

	</div>

<?php endif; ?>