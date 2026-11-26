<?php
/**
 * Single Post Template - London Museums Directory
 * Custom template for blog posts with hero sections
 */

get_header('reference'); ?>

<div class="london-museums-page">
    <div class="page-hero" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/1.-British-Museum-Hero-Image.jpeg'); background-size: cover; background-position: center; background-attachment: fixed; background-repeat: no-repeat;">
        <div class="hero-background-blur"></div>
        <div class="container">
            <div class="page-hero-content">
                <h1 class="page-title"><?php the_title(); ?></h1>
                <div class="post-meta">
                    <span class="post-date"><?php echo get_the_date(); ?></span>
                    <span class="post-author">by <?php the_author(); ?></span>
                    <span class="post-category">in <?php the_category(', '); ?></span>
                </div>
            </div>
        </div>
    </div>
    
    <div class="page-content">
        <div class="container">
            <div class="content-wrapper">
                <div class="main-content">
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
                        
                        <div class="post-footer">
                            <div class="post-tags">
                                <?php the_tags('Tags: ', ', ', ''); ?>
                            </div>
                        </div>
                    </article>
                    
                    <!-- Post Navigation -->
                    <div class="post-navigation">
                        <div class="nav-previous">
                            <?php previous_post_link('%link', '← Previous Post'); ?>
                        </div>
                        <div class="nav-next">
                            <?php next_post_link('%link', 'Next Post →'); ?>
                        </div>
                    </div>
                </div>
                
                <div class="sidebar">
                    <div class="sidebar-widget">
                        <h3>Recent Posts</h3>
                        <ul class="recent-posts">
                            <?php
                            $recent_posts = wp_get_recent_posts(array(
                                'numberposts' => 5,
                                'post_status' => 'publish'
                            ));
                            foreach($recent_posts as $post) :
                            ?>
                            <li>
                                <a href="<?php echo get_permalink($post['ID']); ?>">
                                    <?php echo $post['post_title']; ?>
                                </a>
                                <span class="post-date"><?php echo get_the_date('', $post['ID']); ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <div class="sidebar-widget">
                        <h3>Categories</h3>
                        <ul class="categories">
                            <?php wp_list_categories(array('title_li' => '')); ?>
                        </ul>
                    </div>
                    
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
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Single Post Specific Styles */
.post-meta {
    margin-top: 20px;
    font-size: 1rem;
    opacity: 0.9;
}

.post-meta span {
    margin-right: 20px;
    padding: 5px 12px;
    background: rgba(255,255,255,0.2);
    border-radius: 20px;
    font-size: 0.9rem;
}

.post-footer {
    margin-top: 40px;
    padding-top: 30px;
    border-top: 2px solid #e5e7eb;
}

.post-tags {
    margin-bottom: 20px;
}

.post-tags a {
    display: inline-block;
    background: #f3f4f6;
    color: #374151;
    padding: 5px 12px;
    margin: 5px 5px 5px 0;
    border-radius: 20px;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s ease;
}

.post-tags a:hover {
    background: #3b82f6;
    color: white;
}

.post-navigation {
    display: flex;
    justify-content: space-between;
    margin-top: 40px;
    padding-top: 30px;
    border-top: 2px solid #e5e7eb;
}

.nav-previous, .nav-next {
    flex: 1;
}

.nav-previous {
    text-align: left;
}

.nav-next {
    text-align: right;
}

.post-navigation a {
    display: inline-block;
    padding: 12px 20px;
    background: #f8fafc;
    color: #374151;
    text-decoration: none;
    border-radius: 8px;
    border: 1px solid #e5e7eb;
    transition: all 0.3s ease;
    font-weight: 500;
}

.post-navigation a:hover {
    background: #3b82f6;
    color: white;
    border-color: #3b82f6;
}

.recent-posts {
    list-style: none;
    padding: 0;
    margin: 0;
}

.recent-posts li {
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #e5e7eb;
}

.recent-posts li:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.recent-posts a {
    color: #374151;
    text-decoration: none;
    font-weight: 500;
    display: block;
    margin-bottom: 5px;
    transition: color 0.3s ease;
}

.recent-posts a:hover {
    color: #3b82f6;
}

.recent-posts .post-date {
    font-size: 0.9rem;
    color: #6b7280;
}

.categories {
    list-style: none;
    padding: 0;
    margin: 0;
}

.categories li {
    margin-bottom: 10px;
}

.categories a {
    color: #374151;
    text-decoration: none;
    font-weight: 500;
    display: block;
    padding: 8px 0;
    transition: all 0.3s ease;
}

.categories a:hover {
    color: #3b82f6;
    padding-left: 10px;
}

/* Responsive Design for Single Posts */
@media (max-width: 768px) {
    .post-navigation {
        flex-direction: column;
        gap: 15px;
    }
    
    .nav-previous, .nav-next {
        text-align: center;
    }
    
    .post-meta span {
        display: block;
        margin: 5px 0;
        text-align: center;
    }
}
</style>

<?php get_footer('reference'); ?>