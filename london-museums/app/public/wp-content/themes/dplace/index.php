<?php
/**
 * @author  wpWax
 * @since   1.0
 * @version 1.0
 */

use wpWax\dPlace\Helper;

$class = Helper::has_sidebar() ? 'col-md-6 col-12' : 'col-lg-4 col-md-6 col-12';

get_header();
?>

<div id="primary" class="content-area site-index dplace-blog-area">
	<div class="theme-container">
		<div class="row">

			<?php Helper::left_sidebar(); ?>

			<div class="<?php Helper::the_layout_class(); ?>">

				<div id="main-content" class="main-content">

					<?php if ( have_posts() ) : ?>

						<div class="row blog-isotope">
							<?php
							while ( have_posts() ) {
								the_post();

								echo "<div class ='" . esc_attr( $class ) . "'>";
								get_template_part( 'template-parts/content', 'blog' );
								echo '</div>';
							}
							?>
						</div>
					<?php else : ?>

						<?php get_template_part( 'template-parts/content-none' ); ?>

					<?php endif; ?>
				</div>

				<?php get_template_part( 'template-parts/blog-pagination' ); ?>

			</div>

			<?php Helper::right_sidebar(); ?>

		</div>
	</div>
</div>

<?php get_footer(); ?>