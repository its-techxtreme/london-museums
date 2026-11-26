<?php
/**
 * Custom Page Template - London Museums Directory
 * Provides consistent design for all pages
 */

get_header('custom'); ?>

<div class="london-museums-page">
    <div class="page-hero">
        <div class="container">
            <div class="page-hero-content">
                <h1 class="page-title"><?php the_title(); ?></h1>
                <?php if (get_the_excerpt()): ?>
                    <p class="page-subtitle"><?php echo get_the_excerpt(); ?></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="page-content">
        <div class="container">
            <div class="content-wrapper">
                <div class="main-content">
                    <?php
                    while (have_posts()) :
                        the_post();
                        ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class('page-article'); ?>>
                            <div class="entry-content">
                                <?php
                                the_content();
                                
                                wp_link_pages(array(
                                    'before' => '<div class="page-links">' . esc_html__('Pages:', 'dlist'),
                                    'after'  => '</div>',
                                ));
                                ?>
                            </div>
                        </article>
                        <?php
                    endwhile;
                    ?>
                </div>
                
                <div class="sidebar">
                    <div class="sidebar-widget">
                        <h3>Quick Links</h3>
                        <ul class="quick-links">
                            <li><a href="<?php echo home_url('/all-museums'); ?>">All Museums</a></li>
                            <li><a href="<?php echo home_url('/art-museums'); ?>">Art Museums</a></li>
                            <li><a href="<?php echo home_url('/science-museums'); ?>">Science Museums</a></li>
                            <li><a href="<?php echo home_url('/history-museums'); ?>">History Museums</a></li>
                            <li><a href="<?php echo home_url('/free-museums'); ?>">Free Museums</a></li>
                        </ul>
                    </div>
                    
                    <div class="sidebar-widget">
                        <h3>Popular Museums</h3>
                        <ul class="popular-museums">
                            <li><a href="<?php echo home_url('/directory/british-museum'); ?>">British Museum</a></li>
                            <li><a href="<?php echo home_url('/directory/natural-history-museum'); ?>">Natural History Museum</a></li>
                            <li><a href="<?php echo home_url('/directory/tate-modern'); ?>">Tate Modern</a></li>
                            <li><a href="<?php echo home_url('/directory/national-gallery'); ?>">National Gallery</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Page Template Styles */
.london-museums-page {
    background: #ffffff;
    min-height: 100vh;
}

.page-hero {
    background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
    color: white;
    padding: 80px 0 60px;
    margin-top: 0;
}

.page-hero-content {
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
}

.page-title {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 20px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.page-subtitle {
    font-size: 1.2rem;
    opacity: 0.9;
    margin-bottom: 0;
}

.page-content {
    padding: 60px 0;
}

.content-wrapper {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 60px;
    align-items: start;
}

.main-content {
    background: #ffffff;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    padding: 40px;
}

.page-article h2 {
    color: #1e3a8a;
    font-size: 2rem;
    margin-top: 40px;
    margin-bottom: 20px;
    border-bottom: 3px solid #3b82f6;
    padding-bottom: 10px;
}

.page-article h3 {
    color: #374151;
    font-size: 1.5rem;
    margin-top: 30px;
    margin-bottom: 15px;
}

.page-article p {
    color: #4b5563;
    line-height: 1.8;
    margin-bottom: 20px;
}

.page-article ul, .page-article ol {
    color: #4b5563;
    line-height: 1.8;
    margin-bottom: 20px;
    padding-left: 30px;
}

.page-article li {
    margin-bottom: 8px;
}

.page-article a {
    color: #3b82f6;
    text-decoration: none;
    font-weight: 500;
}

.page-article a:hover {
    color: #1e40af;
    text-decoration: underline;
}

.sidebar {
    background: #f8fafc;
    border-radius: 8px;
    padding: 30px;
    height: fit-content;
}

.sidebar-widget {
    margin-bottom: 40px;
}

.sidebar-widget h3 {
    color: #1e3a8a;
    font-size: 1.3rem;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #3b82f6;
}

.quick-links, .popular-museums {
    list-style: none;
    padding: 0;
    margin: 0;
}

.quick-links li, .popular-museums li {
    margin-bottom: 12px;
}

.quick-links a, .popular-museums a {
    color: #4b5563;
    text-decoration: none;
    font-weight: 500;
    display: block;
    padding: 8px 0;
    border-bottom: 1px solid #e5e7eb;
    transition: all 0.3s ease;
}

.quick-links a:hover, .popular-museums a:hover {
    color: #3b82f6;
    padding-left: 10px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .content-wrapper {
        grid-template-columns: 1fr;
        gap: 40px;
    }
    
    .page-title {
        font-size: 2.5rem;
    }
    
    .main-content {
        padding: 30px 20px;
    }
    
    .sidebar {
        padding: 20px;
    }
}

@media (max-width: 480px) {
    .page-hero {
        padding: 60px 0 40px;
    }
    
    .page-title {
        font-size: 2rem;
    }
    
    .page-content {
        padding: 40px 0;
    }
    
    .main-content {
        padding: 20px 15px;
    }
}
</style>

<?php get_footer('reference'); ?>
