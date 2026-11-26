<?php
/**
 * 404 Template - London Museums Directory
 * Custom 404 error page with hero section
 */

get_header('reference'); ?>

<div class="london-museums-page">
    <div class="page-hero" style="background-image: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), url('<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/1.-British-Museum-Hero-Image.jpeg');">
        <div class="hero-background-blur"></div>
        <div class="container">
            <div class="page-hero-content">
                <h1 class="page-title">404 - Page Not Found</h1>
                <p class="page-subtitle">Sorry, the page you're looking for doesn't exist.</p>
            </div>
        </div>
    </div>
    
    <div class="page-content">
        <div class="container">
            <div class="content-wrapper">
                <div class="main-content">
                    <div class="error-content">
                        <div class="error-icon">🏛️</div>
                        <h2>Oops! This Museum is Closed</h2>
                        <p>The page you're looking for seems to have wandered off like a lost artifact. Don't worry, we'll help you find what you're looking for!</p>
                        
                        <div class="search-section">
                            <h3>Search Our Museums</h3>
                            <form role="search" method="get" action="<?php echo home_url('/'); ?>" class="search-form">
                                <input type="search" placeholder="Search museums, exhibitions, or locations..." value="<?php echo get_search_query(); ?>" name="s" />
                                <button type="submit" class="search-submit">Search</button>
                            </form>
                        </div>
                        
                        <div class="helpful-links">
                            <h3>Popular Destinations</h3>
                            <div class="links-grid">
                                <a href="<?php echo home_url('/all-museums'); ?>" class="helpful-link">
                                    <span class="link-icon">🏛️</span>
                                    <span class="link-text">All Museums</span>
                                </a>
                                <a href="<?php echo home_url('/art-museums'); ?>" class="helpful-link">
                                    <span class="link-icon">🎨</span>
                                    <span class="link-text">Art Museums</span>
                                </a>
                                <a href="<?php echo home_url('/science-museums'); ?>" class="helpful-link">
                                    <span class="link-icon">🔬</span>
                                    <span class="link-text">Science Museums</span>
                                </a>
                                <a href="<?php echo home_url('/history-museums'); ?>" class="helpful-link">
                                    <span class="link-icon">📜</span>
                                    <span class="link-text">History Museums</span>
                                </a>
                                <a href="<?php echo home_url('/free-museums'); ?>" class="helpful-link">
                                    <span class="link-icon">🆓</span>
                                    <span class="link-text">Free Museums</span>
                                </a>
                                <a href="<?php echo home_url('/visiting-guide'); ?>" class="helpful-link">
                                    <span class="link-icon">📖</span>
                                    <span class="link-text">Visiting Guide</span>
                                </a>
                            </div>
                        </div>
                        
                        <div class="contact-help">
                            <h3>Still Can't Find What You're Looking For?</h3>
                            <p>Our museum experts are here to help! Contact us and we'll guide you to the right place.</p>
                            <a href="<?php echo home_url('/contact'); ?>" class="btn btn-primary">Contact Us</a>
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
/* 404 Page Specific Styles */
.error-content {
    text-align: center;
    padding: 60px 40px;
    background: #f8fafc;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
}

.error-icon {
    font-size: 4rem;
    margin-bottom: 30px;
}

.error-content h2 {
    color: #1e3a8a;
    font-size: 2.5rem;
    margin-bottom: 20px;
}

.error-content p {
    color: #4b5563;
    font-size: 1.2rem;
    margin-bottom: 40px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.search-section {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    margin: 40px 0;
    border: 1px solid #e5e7eb;
}

.search-section h3 {
    color: #1e3a8a;
    margin-bottom: 20px;
    font-size: 1.5rem;
}

.search-form {
    display: flex;
    max-width: 500px;
    margin: 0 auto;
    gap: 10px;
}

.search-form input {
    flex: 1;
    padding: 12px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 1rem;
}

.search-form input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.search-submit {
    padding: 12px 24px;
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.search-submit:hover {
    background: #1e40af;
}

.helpful-links {
    margin: 40px 0;
}

.helpful-links h3 {
    color: #1e3a8a;
    margin-bottom: 25px;
    font-size: 1.5rem;
}

.links-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-top: 25px;
}

.helpful-link {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 25px 20px;
    background: #ffffff;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    text-decoration: none;
    color: #374151;
    transition: all 0.3s ease;
}

.helpful-link:hover {
    border-color: #3b82f6;
    background: #f8fafc;
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.2);
}

.link-icon {
    font-size: 2rem;
    margin-bottom: 10px;
}

.link-text {
    font-weight: 600;
    font-size: 1rem;
}

.contact-help {
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    margin-top: 40px;
    border: 1px solid #e5e7eb;
}

.contact-help h3 {
    color: #1e3a8a;
    margin-bottom: 15px;
    font-size: 1.5rem;
}

.contact-help p {
    color: #4b5563;
    margin-bottom: 25px;
    font-size: 1.1rem;
}

/* Responsive Design for 404 */
@media (max-width: 768px) {
    .error-content {
        padding: 40px 20px;
    }
    
    .error-content h2 {
        font-size: 2rem;
    }
    
    .search-form {
        flex-direction: column;
    }
    
    .links-grid {
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
    }
    
    .helpful-link {
        padding: 20px 15px;
    }
}
</style>

<?php get_footer('reference'); ?>