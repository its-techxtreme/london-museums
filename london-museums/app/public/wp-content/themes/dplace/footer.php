<?php
/**
 * @author  wpWax
 * @since   1.0
 * @version 1.0
 */

use wpWax\dPlace\Theme;
use wpWax\dPlace\Helper;

$column_class = Helper::get_footer_sidebar_column();

?>
</div><!-- .site-content -->
<footer class="site-footer">
	<div class="footer-top-area">
		<div class="theme-container">

			<?php if ( Theme::$options['footer_area'] && ( '' !== $column_class ) ) : ?>

				<div class="row">
					<?php
					foreach ( range(1, 4) as $i ) {
						if ( is_active_sidebar( 'footer-' . $i ) ) {
							echo "<div class='" . esc_attr( $column_class ) . "'>";
							dynamic_sidebar( 'footer-' . $i );
							echo "</div>";
						}
					}
					?>
				</div>

			<?php endif; ?>

		</div>
	</div>
	<div class="footer-bottom-area">
		<div class="theme-container">
			<div class="row align-items-center">
				<div class="col-lg-6">

					<?php if ( Theme::$options['copyright_area'] ) : ?>

						<div class="copyright-text">

							<?php echo do_shortcode( Theme::$options['copyright_text'] ); ?>

						</div>

					<?php endif; ?>

				</div>
				<div class="col-lg-6">

					<?php if ( Theme::$options['social_area'] ) : ?>

						<div class="footer-social-links">
							<ul class="list-unstyled">

								<?php if ( Theme::$options['contact_facebook'] ) : ?>
									<li>
										<a href="<?php echo esc_url( Theme::$options['contact_facebook'] ); ?>" target="_blank">
											<?php echo Helper::get_svg_icon( 'facebook-square' ); ?> 
										</a>
									</li>
								<?php endif; ?>

								<?php if ( Theme::$options['contact_twitter'] ) : ?>
									<li>
										<a href="<?php echo esc_url( Theme::$options['contact_twitter'] ); ?>" target="_blank">
											<?php echo Helper::get_svg_icon( 'twitter' ); ?> 
										</a>
									</li>
								<?php endif; ?>

								<?php if ( Theme::$options['contact_instagram'] ) : ?>
									<li>
										<a href="<?php echo esc_url( Theme::$options['contact_instagram'] ); ?>" target="_blank">
											<?php echo Helper::get_svg_icon( 'instagram' ); ?> 
										</a>
									</li>
								<?php endif; ?>
								<?php if ( Theme::$options['contact_linkedin'] ) : ?>
									<li>
										<a href="<?php echo esc_url( Theme::$options['contact_linkedin'] ); ?>" target="_blank">
											<?php echo Helper::get_svg_icon( 'linkedin-in' ); ?> 
										</a>
									</li>
								<?php endif; ?>

								<?php if ( Theme::$options['contact_youtube'] ) : ?>
									<li>
										<a href="<?php echo esc_url( Theme::$options['contact_youtube'] ); ?>" target="_blank">
											<?php echo Helper::get_svg_icon( 'youtube' ); ?> 
										</a>
									</li>
								<?php endif; ?>

								<?php if ( Theme::$options['contact_pinterest'] ) : ?>
									<li>
										<a href="<?php echo esc_url( Theme::$options['contact_pinterest'] ); ?>" target="_blank">
											<?php echo Helper::get_svg_icon( 'pinterest' ); ?> 
										</a>
									</li>
								<?php endif; ?>

							</ul>
						</div>

					<?php endif; ?>

				</div>

			</div>
		</div>
	</div>

</footer>
</div><!-- .page -->

<?php wp_footer(); ?>

</body>

</html>