<?php
/**
 * Universal Page Template - London Museums Directory
 * Forces all pages to use custom header and footer with beautiful hero sections
 */

// Include hero image fallback system
require_once get_template_directory() . '/hero-image-fallback.php';

get_header('custom'); ?>

<div class="london-museums-page">
    <?php
    // Get page-specific hero image
    $page_slug = get_post_field('post_name', get_the_ID());
    $hero_image_url = '';
    
    // Define hero images for different pages
    $hero_images = array(
        'about-us' => get_site_url() . '/wp-content/uploads/2025/10/1.-British-Museum-Hero-Image.jpeg',
        'contact' => get_site_url() . '/wp-content/uploads/2025/10/2.-2-Willow-Road-Hero-Image.jpeg',
        'visiting-guide' => get_site_url() . '/wp-content/uploads/2025/10/3.-Natural-History-Museum-Hero-Image.jpeg',
        'museum-map' => get_site_url() . '/wp-content/uploads/2025/10/Museum-maps.webp',
        'opening-hours' => get_site_url() . '/wp-content/uploads/2025/10/Opening-hours-scaled.jpeg',
        'accessibility' => get_site_url() . '/wp-content/uploads/2025/10/Accessibility-scaled.jpeg',
        'group-visits' => get_site_url() . '/wp-content/uploads/2025/10/Group-visits-scaled.jpeg',
        'privacy-policy' => get_site_url() . '/wp-content/uploads/2025/10/8.-National-Gallery-Hero-Image.jpeg',
        'terms-of-service' => get_site_url() . '/wp-content/uploads/2025/10/5.-Victoria-and-Albert-Museum-Hero-Image.jpeg',
        'sitemap' => get_site_url() . '/wp-content/uploads/2025/10/11.-Horniman-Museum-and-Gardens-Hero-Image.jpeg'
    );
    
    $hero_image_url = isset($hero_images[$page_slug]) ? $hero_images[$page_slug] : get_site_url() . '/wp-content/uploads/2025/10/1.-British-Museum-Hero-Image.jpeg';
    
    // Add CSS class for resources pages (migration-resistant)
    $hero_css_class = '';
    if (in_array($page_slug, ['museum-map', 'opening-hours', 'group-visits', 'accessibility'])) {
        $hero_css_class = ' ' . $page_slug . '-hero';
    }
    if ($page_slug === 'terms-of-service') {
        $hero_css_class .= ' terms-hero';
    }
    ?>
    
    <div class="page-hero<?php echo esc_attr($hero_css_class); ?>" style="background-image: url('<?php echo esc_url($hero_image_url); ?>');<?php if ($page_slug === 'terms-of-service'): ?> background-size: cover !important; background-position: center center !important; min-height: 50vh !important; padding: 0 !important; display: flex !important; align-items: center !important; justify-content: center !important;<?php endif; ?>">
        <div class="hero-background-blur"<?php if ($page_slug === 'terms-of-service'): ?> style="filter: blur(2px) !important; transform: scale(1.05) !important;"<?php endif; ?>></div>
        <div class="container">
            <div class="page-hero-content">
                <h1 class="page-title"><?php the_title(); ?></h1>
                <?php 
                // Custom subtitle for Group Visits page
                if ($page_slug === 'group-visits'): 
                ?>
                    <p class="page-subtitle">Plan group visits to London's museums with special rates.</p>
                <?php elseif ($page_slug === 'terms-of-service'): 
                ?>
                    <p class="page-subtitle">These terms of service govern your use of London Museums Directory.</p>
                <?php else:
                    $excerpt = get_the_excerpt();
                    if ($excerpt && strlen($excerpt) > 0): 
                        // Limit excerpt to 2-3 lines maximum
                        $excerpt = wp_trim_words($excerpt, 15, '...');
                ?>
                        <p class="page-subtitle"><?php echo esc_html($excerpt); ?></p>
                    <?php endif; 
                endif; ?>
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
/* Universal Page Styles with Hero Sections */
.london-museums-page {
    background: #f5f2ea !important; /* Darker creme background */
    min-height: 100vh;
}

.page-hero {
    position: relative;
    background-size: cover;
    background-position: center;
    background-attachment: fixed; /* Parallax effect */
    background-repeat: no-repeat;
    color: white;
    padding: 200px 0 120px;
    margin-top: 0;
    overflow: hidden;
    min-height: 60vh;
    will-change: transform;
}

/* Specific hero image positioning to show important features */
.page-hero[style*="Museum-maps.webp"] {
    background-size: cover !important;
    background-position: center 30% !important; /* Focus on map details */
}

.page-hero[style*="Opening-hours-scaled.jpeg"] {
    background-size: cover !important;
    background-position: center 40% !important; /* Focus on clock/time elements */
}

.page-hero[style*="Group-visits-scaled.jpeg"] {
    background-size: cover !important;
    background-position: center 35% !important; /* Focus on people/groups */
}

.page-hero[style*="Accessibility-scaled.jpeg"] {
    background-size: cover !important;
    background-position: center 25% !important; /* Focus on accessibility features */
}


.hero-background-blur {
    position: absolute;
    top: -10%;
    left: -10%;
    right: -10%;
    bottom: -10%;
    background: inherit;
    filter: blur(3px);
    transform: scale(1.1);
    z-index: 1;
}

.page-hero .container {
    position: relative;
    z-index: 2;
}

.page-hero-content {
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.7);
    background: rgba(0, 0, 0, 0.4);
    padding: 40px 30px;
    border-radius: 12px;
    backdrop-filter: blur(2px);
}

/* Terms of Service page specific styles */
.page-hero.terms-hero {
    min-height: 50vh !important;
    height: auto !important;
    padding: 0 !important;
    margin-top: 0 !important;
    background-size: cover !important;
    background-position: center center !important;
    background-attachment: scroll !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
}

.page-hero.terms-hero .container {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    height: 100% !important;
}

.page-hero.terms-hero .page-hero-content {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    text-align: center !important;
    padding: 30px 20px !important;
    margin: 0 auto !important;
    max-width: 100% !important;
}

.page-title {
    font-size: 4rem;
    font-weight: 800;
    margin-bottom: 30px;
    text-shadow: 4px 4px 8px rgba(0,0,0,0.9);
    color: #ffffff;
    letter-spacing: -0.02em;
}

.page-subtitle {
    font-size: 1.4rem;
    opacity: 1;
    margin-bottom: 0;
    text-shadow: 3px 3px 6px rgba(0,0,0,0.8);
    color: #ffffff;
    font-weight: 500;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.page-content {
    padding: 80px 0;
    background: #f5f2ea !important; /* Darker creme background */
}

.content-wrapper {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 60px;
    align-items: start;
}

.main-content {
    background: #ffffff !important; /* White content area on creme background */
    border-radius: 12px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    padding: 50px;
    border: 1px solid #e5e7eb;
}

.page-article h2 {
    color: #1e3a8a;
    font-size: 2.2rem;
    margin-top: 50px;
    margin-bottom: 25px;
    border-bottom: 4px solid #3b82f6;
    padding-bottom: 15px;
    position: relative;
}

.page-article h2::after {
    content: '';
    position: absolute;
    bottom: -4px;
    left: 0;
    width: 60px;
    height: 4px;
    background: #fbbf24;
}

.page-article h3 {
    color: #374151;
    font-size: 1.6rem;
    margin-top: 40px;
    margin-bottom: 20px;
    position: relative;
    padding-left: 20px;
}

.page-article h3::before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 4px;
    height: 20px;
    background: #3b82f6;
    border-radius: 2px;
}

.page-article h4 {
    color: #4b5563;
    font-size: 1.3rem;
    margin-top: 30px;
    margin-bottom: 15px;
    font-weight: 600;
}

.page-article p {
    color: #4b5563;
    line-height: 1.8;
    margin-bottom: 25px;
    font-size: 1.1rem;
}

.page-article ul, .page-article ol {
    color: #4b5563;
    line-height: 1.8;
    margin-bottom: 25px;
    padding-left: 30px;
    font-size: 1.1rem;
}

.page-article li {
    margin-bottom: 12px;
}

.page-article a {
    color: #3b82f6;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.page-article a:hover {
    color: #1e40af;
    text-decoration: underline;
}

.sidebar {
    background: #f8fafc;
    border-radius: 12px;
    padding: 40px;
    height: fit-content;
    border: 1px solid #e5e7eb;
}

.sidebar-widget {
    margin-bottom: 40px;
}

.sidebar-widget h3 {
    color: #1e3a8a;
    font-size: 1.4rem;
    margin-bottom: 25px;
    padding-bottom: 15px;
    border-bottom: 3px solid #3b82f6;
    position: relative;
}

.sidebar-widget h3::after {
    content: '';
    position: absolute;
    bottom: -3px;
    left: 0;
    width: 40px;
    height: 3px;
    background: #fbbf24;
}

.quick-links, .popular-museums {
    list-style: none;
    padding: 0;
    margin: 0;
}

.quick-links li, .popular-museums li {
    margin-bottom: 15px;
}

.quick-links a, .popular-museums a {
    color: #4b5563;
    text-decoration: none;
    font-weight: 500;
    display: block;
    padding: 12px 0;
    border-bottom: 1px solid #e5e7eb;
    transition: all 0.3s ease;
    position: relative;
}

.quick-links a:hover, .popular-museums a:hover {
    color: #3b82f6;
    padding-left: 15px;
    background: rgba(59, 130, 246, 0.05);
    border-radius: 6px;
}

.quick-links a::before, .popular-museums a::before {
    content: '→';
    position: absolute;
    left: -20px;
    opacity: 0;
    transition: all 0.3s ease;
}

.quick-links a:hover::before, .popular-museums a:hover::before {
    opacity: 1;
    left: 0;
}

/* Contact Form Styles */
.contact-form {
    background: #f8fafc;
    padding: 30px;
    border-radius: 12px;
    margin-top: 30px;
    border: 1px solid #e5e7eb;
}

.form-group {
    margin-bottom: 25px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #374151;
}

.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.btn {
    display: inline-block;
    padding: 14px 28px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    font-size: 1rem;
}

.btn-primary {
    background: #3b82f6;
    color: white;
}

.btn-primary:hover {
    background: #1e40af;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

/* FAQ Styles */
.faq-section {
    background: #f8fafc;
    padding: 30px;
    border-radius: 12px;
    margin-top: 30px;
    border: 1px solid #e5e7eb;
}

.faq-section h4 {
    color: #1e3a8a;
    margin-bottom: 15px;
    font-size: 1.2rem;
}

/* Museum Hours Styles */
.museum-hours {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-top: 30px;
}

.museum-schedule {
    background: #f8fafc;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
}

.museum-schedule h4 {
    color: #1e3a8a;
    margin-bottom: 15px;
    font-size: 1.3rem;
}

/* Accessibility Info Styles */
.accessibility-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    margin-top: 30px;
}

.museum-access {
    background: #f8fafc;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
}

.museum-access h4 {
    color: #1e3a8a;
    margin-bottom: 15px;
    font-size: 1.3rem;
}

/* Group Types Styles */
.group-types {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    margin-top: 30px;
}

.visit-type {
    background: #f8fafc;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
}

.visit-type h4 {
    color: #1e3a8a;
    margin-bottom: 15px;
    font-size: 1.2rem;
}

/* Popular Groups Styles */
.popular-groups {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
    margin-top: 30px;
}

.museum-group {
    background: #f8fafc;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
}

.museum-group h4 {
    color: #1e3a8a;
    margin-bottom: 15px;
    font-size: 1.3rem;
}

/* Museum Clusters Styles */
.museum-clusters {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
    margin-top: 30px;
}

.cluster {
    background: #f8fafc;
    padding: 25px;
    border-radius: 12px;
    border: 1px solid #e5e7eb;
}

.cluster h4 {
    color: #1e3a8a;
    margin-bottom: 15px;
    font-size: 1.3rem;
}

/* Parallax Enhancement */
@media (min-width: 769px) {
    .page-hero {
        background-attachment: fixed;
    }
}

/* Parallax JavaScript */
<script>
document.addEventListener('DOMContentLoaded', function() {
    const hero = document.querySelector('.page-hero');
    if (hero && window.innerWidth > 768) {
        window.addEventListener('scroll', function() {
            const scrolled = window.pageYOffset;
            const rate = scrolled * -0.5;
            hero.style.transform = 'translateY(' + rate + 'px)';
        });
    }
});
</script>

/* Responsive Design */
@media (max-width: 768px) {
    .page-hero {
        min-height: 60vh !important;
        padding: 120px 0 80px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        background-attachment: scroll; /* Disable parallax on mobile */
    }
    
    .page-hero.removed-contact {
        min-height: 100vh !important;
        height: 100vh !important;
        padding: 0 !important;
        background-size: 200% auto !important;
        background-position: center center !important;
        background-attachment: scroll !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        background-repeat: no-repeat !important;
    }
    
    .page-hero.terms-hero {
        min-height: 60vh !important;
        height: auto !important;
        padding: 0 !important;
        background-size: cover !important;
        background-position: center center !important;
        background-attachment: scroll !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    
    .page-hero.terms-hero .container {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        height: 100% !important;
    }
    
    .page-hero.terms-hero .page-hero-content {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
        padding: 30px 20px !important;
        margin: 0 auto !important;
        max-width: 100% !important;
    }
    
    .page-hero.contact-hero .container {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        height: 100% !important;
        padding: 20px !important;
    }
    
    .page-hero.contact-hero .page-hero-content {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
    }
    
    .page-hero .container {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        height: 100% !important;
    }
    
    .page-hero-content {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
        padding: 30px 20px !important;
        margin: 0 auto !important;
        max-width: 100% !important;
    }
    
    .page-title {
        font-size: 2.8rem !important;
        margin-bottom: 20px !important;
    }
    
    .page-subtitle {
        font-size: 1.2rem !important;
    }
    
    .content-wrapper {
        display: block !important;
        grid-template-columns: none !important;
        gap: 0 !important;
        max-width: 100% !important;
        margin: 0 auto !important;
        padding: 0 15px !important;
    }
    
    .main-content {
        padding: 30px 20px;
        margin: 0 auto !important;
        max-width: 100% !important;
        width: 100% !important;
        display: block !important;
    }
    
    .sidebar {
        padding: 25px;
        margin: 0 auto !important;
        max-width: 100% !important;
        width: 100% !important;
        display: block !important;
        margin-top: 20px !important;
    }
}

@media (max-width: 480px) {
    .page-hero {
        min-height: 55vh !important;
        padding: 100px 0 60px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        background-attachment: scroll; /* Disable parallax on mobile */
    }
    
    .page-hero.removed-contact {
        min-height: 100vh !important;
        height: 100vh !important;
        padding: 0 !important;
        background-size: 200% auto !important;
        background-position: center center !important;
        background-attachment: scroll !important;
        background-repeat: no-repeat !important;
    }
    
    .page-hero .container {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        height: 100% !important;
    }
    
    .page-hero-content {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;
        text-align: center !important;
        padding: 25px 15px !important;
        margin: 0 auto !important;
        max-width: 100% !important;
    }
    
    .page-title {
        font-size: 2.2rem !important;
        margin-bottom: 15px !important;
    }
    
    .page-subtitle {
        font-size: 1rem !important;
    }
    
    .page-content {
        padding: 60px 0;
    }
    
    .content-wrapper {
        display: block !important;
        grid-template-columns: none !important;
        gap: 0 !important;
        max-width: 100% !important;
        margin: 0 auto !important;
        padding: 0 10px !important;
    }
    
    .main-content {
        padding: 20px 15px;
        margin: 0 auto !important;
        max-width: 100% !important;
        width: 100% !important;
        display: block !important;
    }
    
    .sidebar {
        padding: 20px 15px !important;
        margin: 0 auto !important;
        max-width: 100% !important;
        width: 100% !important;
        display: block !important;
        margin-top: 15px !important;
    }
}

@media (max-width: 360px) {
    .page-hero {
        min-height: 50vh !important;
        padding: 80px 0 50px !important;
    }
    
    .page-hero.removed-contact {
        min-height: 100vh !important;
        height: 100vh !important;
        padding: 0 !important;
        background-size: 200% auto !important;
        background-position: center center !important;
        background-attachment: scroll !important;
        background-repeat: no-repeat !important;
    }
    
    .page-hero-content {
        padding: 20px 12px !important;
    }
    
    .page-title {
        font-size: 1.8rem !important;
        margin-bottom: 12px !important;
    }
    
    .page-subtitle {
        font-size: 0.9rem !important;
    }
}
</style>

<?php get_footer('custom'); ?>