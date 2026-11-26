<?php
/**
 * @author  wpWax
 * @since   1.0
 * @version 1.0
 */

use wpWax\dPlace\Theme;
use wpWax\dPlace\Helper;

$error_404img   = Theme::$options['error_404img'];
$error_404_img  = empty( $error_404img['url'] ) ? Helper::get_img( '404.png' ) : $error_404img['url'];

?>
<?php get_header(); ?>

<div id="primary" class="content-area error-page-area">
	<div class="theme-container">
		<div class="row">
			<div class="col-lg-12">
				<div class="error-contents text-center">
					<div class="error-contents__img">

						<img src="<?php echo esc_url( $error_404_img ); ?>" alt="<?php esc_attr_e( '404', 'dplace' ); ?>">
						
					</div>

					<?php if ( Theme::$options['error_title'] ) : ?>

						<h3><?php echo esc_html( Theme::$options['error_title'] ); ?></h3>

					<?php endif; ?>
				</div>
			</div>
			<div class="widget-wrapper">
				<div class="search-widget">
					<div class="row">
						<div class="col-md-6 offset-md-3">

							<?php get_search_form(); ?>

						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php get_footer(); ?>