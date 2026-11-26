<?php

/**
 * @author  wpWax
 * @since   1.0
 * @version 1.0 
 */

use wpWax\dPlace\Helper;
?>
<?php get_header(); ?>

<div id="primary" class="content-area site-single dplace-single-blog">
	<div class="theme-container">
		<div class="row">

			<?php Helper::left_sidebar(); ?>

			<div class="<?php Helper::the_layout_class(); ?>">
				<div class="main-content">
			
					<?php
					if ( have_posts() ) {
						while ( have_posts() ) {
							the_post();
							get_template_part( 'template-parts/content', 'single' );

							if ( comments_open() || get_comments_number() ) {
								echo '<div class="comments-wrapper">';
								comments_template();
								echo '</div>';
							}
						}
					}
					?>
				</div>
			</div>

			<?php Helper::right_sidebar(); ?>

		</div>
	</div>
</div>

<?php get_footer(); ?>