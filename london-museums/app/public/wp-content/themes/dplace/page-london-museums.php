<?php
/**
 * Template Name: London Museums Page
 * Custom page template for London Museums
 */

get_template_part('header', 'museums'); ?>

<div class="london-museums-page-content">
    <?php
    while (have_posts()) :
        the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <div class="entry-content">
                <?php
                the_content();
                
                wp_link_pages(array(
                    'before' => '<div class="page-links">' . esc_html__('Pages:', 'textdomain'),
                    'after'  => '</div>',
                ));
                ?>
            </div>
        </article>
        <?php
    endwhile;
    ?>
</div>

<style>
.london-museums-page-content {
    min-height: 60vh;
}

.entry-content {
    max-width: 100%;
    margin: 0;
    padding: 0;
}

/* Ensure our custom styles take precedence */
.london-museums-site {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
}

.london-museums-site * {
    box-sizing: border-box;
}

/* Header Styles */
.site-header {
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 1rem 0;
    position: sticky;
    top: 0;
    z-index: 1000;
}

.site-branding {
    text-align: center;
}

.site-logo {
    font-size: 2rem;
    font-weight: 700;
    color: #dc2626;
    text-decoration: none;
    display: inline-block;
    margin-bottom: 0.5rem;
}

.site-logo:hover {
    color: #b91c1c;
}

.site-description {
    color: #6b7280;
    font-size: 0.9rem;
    margin: 0;
    font-style: italic;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
}

@media (max-width: 768px) {
    .site-logo {
        font-size: 1.5rem;
    }
    
    .container {
        padding: 0 1rem;
    }
}
</style>

<?php get_template_part('footer', 'museums'); ?>
