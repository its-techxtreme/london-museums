<?php
/**
 * @author  WpWax
 * @since   1.7.05
 * @version 1.0
 */

get_header();
$sidebar = get_theme_mod( 'sidebar', 'right' );

if ( have_posts() ) { ?>
	<section class="search-area section-padding-strict">
		<div class="container">
			<div class="row">
				<?php 'left' === $sidebar ? get_sidebar() : ''; ?>
				<div class="<?php echo is_active_sidebar( 'blog_sidebar' ) ? esc_html( 'col-lg-8' ) : esc_html( 'col-lg-8 offset-lg-2' ); ?>">
					<div class="blog-posts">
						<?php
						while ( have_posts() ) {
							the_post();
							get_template_part( 'template-parts/post' );
						};
						?>
					</div>
					<?php dlist_pagination(); ?>
				</div>
				<?php 'right' === $sidebar ? get_sidebar() : ''; ?>
			</div>
		</div>
	</section>
	<?php
} else {
	get_template_part( 'template-parts/content', 'none' );
}
get_footer();
