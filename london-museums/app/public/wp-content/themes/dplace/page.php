<?php

/**
 * @author  wpWax
 * @since   1.0
 * @version 1.0
 */

use wpWax\dPlace\Helper;

if ( class_exists( 'Directorist_Base' ) && ( atbdp_is_page( 'author' ) || atbdp_is_page( 'dashboard' ) ) ) {
	get_template_part( 'template-parts/directorist/directorist-pages/directorist-page' );

	return;
}

get_header();
?>

<div id="primary" class="content_area">
    <div class="theme-container">
        <div class="row">

            <?php Helper::left_sidebar(); ?>

            <div class="<?php Helper::the_layout_class(); ?>">

                <div class="main-content">

                    <?php
					if ( have_posts() ) {
						while ( have_posts() ) {
							the_post();

							get_template_part( 'template-parts/content', 'page' );

							if ( comments_open() || get_comments_number() ) {
								comments_template();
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

<?php get_footer();