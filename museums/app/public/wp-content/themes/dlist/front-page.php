<?php
/**
 * Front Page Template - Matching Reference Design Exactly
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <?php wp_head(); ?>
    <style>
        /* Custom Header Styles */
        .custom-header {
            background: #22272d;
            padding: 5px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo-section {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo-section img {
            height: 70px;
            width: auto;
            object-fit: cover;
            object-position: center;
        }
        .logo-text {
            color: #ffffff;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 2px;
        }
        .nav-section ul {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            gap: 30px;
        }
        .nav-section a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .nav-section a:hover {
            color: #f5f2ea;
        }
        .menu-dropdown {
            position: relative;
        }
        .menu-dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background: #ffffff;
            min-width: 200px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 1001;
            border-radius: 4px;
        }
        .menu-dropdown:hover .menu-dropdown-content {
            display: block;
        }
        .menu-dropdown-content a {
            color: #333;
            padding: 12px 16px;
            display: block;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .menu-dropdown-content a:hover {
            background-color: #e9ecef;
            color: #007bff;
        }
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            color: #ffffff;
            font-size: 24px;
            cursor: pointer;
        }
        
        /* Mobile Menu Styles */
        .mobile-menu {
            display: none;
            position: fixed;
            top: 70px;
            left: 0;
            right: 0;
            background: #22272d;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        
        .mobile-menu.active {
            display: block;
        }
        
        .mobile-menu ul {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        
        .mobile-menu li {
            border-bottom: 1px solid #333;
        }
        
        .mobile-menu li:last-child {
            border-bottom: none;
        }
        
        .mobile-menu a, .mobile-menu .menu-trigger {
            display: block;
            color: white;
            text-decoration: none;
            padding: 15px 20px;
            font-weight: 500;
            transition: background 0.3s ease;
            width: 100%;
            text-align: left;
            border: none;
            background: none;
        }
        
        .mobile-menu a:hover, .mobile-menu .menu-trigger:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        
        .mobile-submenu {
            display: none;
            background: #1a1a1a;
        }
        
        .mobile-submenu.active {
            display: block;
        }
        
        .mobile-submenu a {
            padding: 12px 40px;
            font-size: 14px;
            color: #ccc;
        }
        
        .mobile-submenu a:hover {
            color: white;
        }
        
        @media (max-width: 768px) {
            .nav-section ul {
                display: none;
            }
            .mobile-menu-toggle {
                display: block;
            }
            .logo-section img {
                height: 50px;
            }
            .logo-text {
                font-size: 18px;
            }
        }
    </style>
</head>
<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<header class="custom-header">
    <div class="header-content">
        <div class="logo-section">
            <a href="<?php echo home_url(); ?>">
                <?php 
                $logo_id = get_theme_mod('custom_logo');
                if ($logo_id) {
                    echo wp_get_attachment_image($logo_id, 'full');
                } else {
                    echo '<img src="' . get_template_directory_uri() . '/assets/img/logo.png" alt="London Museums">';
                }
                ?>
            </a>
            <div class="logo-text">LONDON MUSEUMS</div>
        </div>
        
        <div class="nav-section">
            <ul class="nav-links">
                <li><a href="<?php echo home_url(); ?>">Home</a></li>
                <li class="menu-dropdown">
                    <a href="#">Menu</a>
                    <div class="menu-dropdown-content">
                        <a href="<?php echo home_url('/art-museums'); ?>">Art Museums</a>
                        <a href="<?php echo home_url('/history-museums'); ?>">History Museums</a>
                        <a href="<?php echo home_url('/science-museums'); ?>">Science Museums</a>
                        <a href="<?php echo home_url('/free-museums'); ?>">Free Museums</a>
                    </div>
                </li>
                <li><a href="<?php echo home_url('/about-us'); ?>">About Us</a></li>
                <li><a href="<?php echo home_url('/contact'); ?>">Contact Us</a></li>
            </ul>
            <button class="mobile-menu-toggle">☰</button>
        </div>
    </div>
</header>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobile-menu">
    <ul>
        <li><a href="<?php echo home_url(); ?>">Home</a></li>
        <li>
            <button class="menu-trigger" onclick="toggleMobileSubmenu()">Museums</button>
            <div class="mobile-submenu" id="mobile-submenu">
                <a href="<?php echo home_url('/all-museums'); ?>">All Museums</a>
                <a href="<?php echo home_url('/free-museums'); ?>">Free Museums</a>
                <a href="<?php echo home_url('/art-museums'); ?>">Art Museums</a>
                <a href="<?php echo home_url('/history-museums'); ?>">History Museums</a>
                <a href="<?php echo home_url('/science-museums'); ?>">Science Museums</a>
            </div>
        </li>
        <li><a href="<?php echo home_url('/about-us'); ?>">About Us</a></li>
        <li><a href="<?php echo home_url('/contact'); ?>">Contact Us</a></li>
    </ul>
</div>

<div class="london-museums-homepage">
    <!-- Hero Section - Exact Reference Match -->
    <section class="hero-section">
        <div class="hero-background">
            <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/09/Hero-background-image.jpg" alt="London Skyline" class="hero-bg-image">
            <div class="hero-overlay"></div>
        </div>
        <div class="container">
            <div class="hero-content">
                <!-- Search Bar - Reference Design -->
                <div class="search-container">
                    <form class="search-form" id="museum-search-form">
                        <div class="search-input-group">
                            <input type="text" id="museum-search-input" placeholder="Search museums..." class="search-input" autocomplete="off">
                            <button type="submit" class="search-button">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M21 21L16.514 16.506L21 21ZM19 10.5C19 15.194 15.194 19 10.5 19C5.806 19 2 15.194 2 10.5C2 5.806 5.806 2 10.5 2C15.194 2 19 5.806 19 10.5Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
                
                <div class="hero-text-container">
                    <h1 class="hero-title">Discover the Best Museums in London</h1>
                    <p class="hero-subtitle">Your one-stop directory for history, art, science, and more</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Museums Section -->
    <section class="featured-museums">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Featured Museums</h2>
                <p class="section-subtitle">Discover London's most popular and iconic museums</p>
            </div>
            
            <div class="museums-grid">
                <?php
                // Get unique featured museums - select major museums first
                $major_museums = array(
                    'British Museum',
                    'Natural History Museum', 
                    'Science Museum',
                    'Tate Modern',
                    'National Gallery',
                    'Victoria and Albert Museum'
                );
                
                $featured_museums = array();
                
                // First, get the major museums
                foreach ($major_museums as $museum_name) {
                    $museum = get_posts(array(
                        'post_type' => 'at_biz_dir',
                        'title' => $museum_name,
                        'post_status' => 'publish',
                        'numberposts' => 1
                    ));
                    
                    if (!empty($museum)) {
                        $featured_museums[] = $museum[0];
                    }
                }
                
                // If we need more museums, get additional ones
                if (count($featured_museums) < 9) {
                    $additional_museums = get_posts(array(
                        'post_type' => 'at_biz_dir',
                        'post_status' => 'publish',
                        'numberposts' => 9 - count($featured_museums),
                        'orderby' => 'title',
                        'order' => 'ASC',
                        'exclude' => array_map(function($m) { return $m->ID; }, $featured_museums)
                    ));
                    
                    $featured_museums = array_merge($featured_museums, $additional_museums);
                }
                
                // Limit to 9 museums
                $featured_museums = array_slice($featured_museums, 0, 9);
                
                if (!empty($featured_museums)):
                    foreach ($featured_museums as $museum):
                        $hero_image_url = get_post_meta($museum->ID, '_hero_image_url', true);
                        $short_description = get_post_meta($museum->ID, '_short_description', true) ?: wp_trim_words($museum->post_content, 20);
                        $address = get_post_meta($museum->ID, '_address', true);
                        $rating = get_post_meta($museum->ID, '_google_rating', true);
                        $review_count = get_post_meta($museum->ID, '_google_review_count', true);
                        $category = get_post_meta($museum->ID, '_museum_category', true);
                        $borough = get_post_meta($museum->ID, '_borough', true);
                        ?>
                        <div class="museum-card">
                            <div class="museum-image">
                                <?php if ($hero_image_url && !empty($hero_image_url)): ?>
                                    <img src="<?php echo esc_url($hero_image_url); ?>" alt="<?php echo esc_attr($museum->post_title); ?>" class="card-image" loading="lazy" style="width: 100%; height: 250px; object-fit: cover; border-radius: 8px;">
                                <?php else: ?>
                                    <div class="placeholder-image" style="width: 100%; height: 250px; background: linear-gradient(135deg, #3b82f6, #1e40af); display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; border-radius: 8px;">
                                        <span>🏛️</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <a href="<?php echo get_permalink($museum->ID); ?>" class="museum-content-link">
                                <div class="museum-content">
                                    <h3 class="museum-title">
                                        <?php echo esc_html($museum->post_title); ?>
                                    </h3>
                                    
                                    <div class="museum-meta">
                                        <span class="meta-tag category"><?php echo esc_html(ucfirst($category ?: 'Museum')); ?></span>
                                        <span class="meta-tag location"><?php echo esc_html($borough ?: 'London'); ?></span>
                                    </div>
                                    
                                    <div class="museum-description">
                                        <?php echo esc_html($short_description); ?>
                                    </div>
                                    
                                    <div class="museum-footer">
                                        <div class="museum-rating">
                                            <span class="stars">★★★★★</span>
                                            <span class="rating-text"><?php echo esc_html($rating ?: '4.8'); ?> (<?php echo esc_html($review_count ?: '2,450'); ?> reviews)</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <?php
                    endforeach;
                else: ?>
                    <div class="no-museums">
                        <h3>No museums found</h3>
                        <p>The directory will be populated with amazing London museums soon!</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="view-all-section">
                <a href="<?php echo esc_url(home_url('/all-museums')); ?>" class="view-all-btn">View All Museums</a>
            </div>
        </div>
    </section>


</div>

<style>
/* London Museums Homepage - Reference Design */
.london-museums-homepage {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    line-height: 1.6;
    color: #2c3e50;
}

/* Hero Section - Reference Match */
.hero-section {
    position: relative;
    height: 100vh;
    min-height: 600px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: white;
    overflow: hidden;
    padding-top: 80px;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 1;
}

.hero-bg-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.3);
    z-index: 2;
}

.hero-content {
    position: relative;
    z-index: 3;
    max-width: 800px;
    margin: 0 auto;
    padding: 0 20px;
    background: transparent !important;
}

.hero-text-container {
    background: transparent !important;
    padding: 0;
    margin-top: 20px;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 20px;
    text-shadow: 6px 6px 20px rgba(0,0,0,0.9), 4px 4px 12px rgba(0,0,0,0.95), 2px 2px 6px rgba(0,0,0,1);
    line-height: 1.2;
    color: #ffffff;
}

.hero-subtitle {
    font-size: 1.25rem;
    margin-bottom: 40px;
    opacity: 1;
    text-shadow: 2px 2px 6px rgba(0,0,0,0.8), 1px 1px 2px rgba(0,0,0,0.9);
    color: #ffffff;
    font-weight: 600;
}

.search-container {
    background: rgba(255, 255, 255, 0.95) !important;
    backdrop-filter: blur(10px);
    padding: 15px;
    border-radius: 50px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.1);
    margin-bottom: 40px;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
    margin-top: 0;
}

.search-form {
    width: 100%;
}

.search-input-group {
    display: flex;
    align-items: center;
    background: white;
    border-radius: 50px;
    padding: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.search-input {
    flex: 1;
    padding: 12px 20px;
    border: none;
    border-radius: 50px;
    font-size: 16px;
    outline: none;
    background: transparent;
    color: #333;
}

.search-input::placeholder {
    color: #999;
}

.search-button {
    background: #3b82f6;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 12px 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.3s ease;
    margin-left: 8px;
    font-weight: 600;
}

.search-button:hover {
    background: #1e40af;
    transform: scale(1.05);
}

.search-button svg {
    width: 20px;
    height: 20px;
}


.search-suggestion-excerpt {
    font-size: 0.875rem;
    color: #6b7280;
}

/* Search Results */
.search-results {
    margin-top: 40px;
}

.search-results-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
}

.search-result-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.search-result-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

/* Featured Museums Section */
.featured-museums {
    padding: 80px 0;
    background: #f8fafc;
}

.section-header {
    text-align: center;
    margin-bottom: 60px;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 15px;
}

.section-subtitle {
    font-size: 1.1rem;
    color: #6b7280;
}

.museums-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 50px;
}

.museum-card {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    border: 1px solid #e5e7eb;
    display: block;
    text-decoration: none;
    color: inherit;
    cursor: pointer;
}

.museum-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 25px rgba(0,0,0,0.15);
    text-decoration: none;
    color: inherit;
}

.museum-content-link {
    display: block;
    text-decoration: none;
    color: inherit;
    cursor: pointer;
}

.museum-content-link:hover {
    text-decoration: none;
    color: inherit;
}

.museum-image {
    position: relative;
    height: 250px;
    overflow: hidden;
}

.card-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.museum-card:hover .card-image {
    transform: scale(1.05);
}

.placeholder-image {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #3b82f6, #1e40af);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 3rem;
}


.museum-content {
    padding: 25px;
}

.museum-title {
    margin: 0 0 15px;
    font-size: 1.4rem;
    font-weight: 600;
    color: #1f2937;
    text-shadow: none !important;
    font-family: 'Montserrat', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    letter-spacing: -0.01em;
}

.museum-title a {
    color: inherit;
    text-decoration: none;
    transition: color 0.3s ease;
}

.museum-title a:hover {
    color: #3b82f6;
}

.museum-meta {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
    flex-wrap: wrap;
}

.meta-tag {
    background: #f3f4f6;
    color: #6b7280;
    padding: 4px 12px;
    border-radius: 12px;
    font-size: 0.875rem;
    font-weight: 500;
}

.meta-tag.category {
    background: #ddd6fe;
    color: #7c3aed;
}

.meta-tag.location {
    background: #dbeafe;
    color: #2563eb;
}

.museum-description {
    color: #6b7280;
    line-height: 1.6;
    margin-bottom: 20px;
}

.museum-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.museum-rating {
    display: flex;
    align-items: center;
    gap: 8px;
}

.stars {
    color: #fbbf24;
    font-size: 0.875rem;
}

.rating-text {
    color: #6b7280;
    font-size: 0.875rem;
}


.view-all-section {
    text-align: center;
}

.view-all-btn {
    background: #3b82f6;
    color: white;
    padding: 15px 30px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    display: inline-block;
}

.view-all-btn:hover {
    background: #2563eb;
    color: white;
    transform: translateY(-2px);
}



/* Responsive Design */
@media (max-width: 768px) {
    .hero-section {
        height: 70vh;
        min-height: unset !important;
        padding-top: 100px;
        padding-bottom: 0 !important;
        margin-bottom: 0 !important;
    }
    
    .hero-background {
        height: 100% !important;
    }
    
    .hero-bg-image {
        height: 100% !important;
        object-fit: cover !important;
    }
    
    .hero-title {
        font-size: 2.2rem;
        line-height: 1.2;
        margin-bottom: 15px;
    }
    
    .hero-subtitle {
        font-size: 1.1rem;
        margin-bottom: 30px;
    }
    
    .search-container {
        margin-bottom: 30px;
        padding: 12px;
        max-width: 90%;
    }
    
    .search-input-group {
        flex-direction: row;
        gap: 8px;
    }
    
    .search-input {
        font-size: 16px;
        padding: 10px 16px;
        flex: 1;
        border-radius: 25px;
    }
    
    .search-button {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        margin-left: 0;
        flex-shrink: 0;
        padding: 0;
    }
    
    .museums-grid {
        grid-template-columns: 1fr;
        gap: 20px;
        margin-bottom: 40px;
    }
    
    .museum-card {
        margin-bottom: 0;
    }
    
    .museum-content {
        padding: 20px;
    }
    
    .museum-title {
        font-size: 1.3rem;
        margin-bottom: 12px;
    }
    
    .museum-description {
        font-size: 0.9rem;
        line-height: 1.5;
    }
    
    .section-title {
        font-size: 2.2rem;
        margin-bottom: 12px;
    }
    
    .section-subtitle {
        font-size: 1rem;
    }
    
    .featured-museums {
        padding: 60px 0;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
    }
}

@media (max-width: 480px) {
    .hero-section {
        height: 60vh;
        min-height: unset !important;
        padding-top: 80px;
        padding-bottom: 0 !important;
        margin-bottom: 0 !important;
    }
    
    .hero-background {
        height: 100% !important;
    }
    
    .hero-bg-image {
        height: 100% !important;
        object-fit: cover !important;
    }
    
    .hero-title {
        font-size: 1.8rem;
        line-height: 1.1;
        margin-bottom: 12px;
    }
    
    .hero-subtitle {
        font-size: 1rem;
        margin-bottom: 25px;
    }
    
    .search-container {
        margin-bottom: 25px;
        padding: 10px;
        max-width: 95%;
    }
    
    .search-input-group {
        flex-direction: row;
        gap: 6px;
    }
    
    .search-input {
        font-size: 14px;
        padding: 8px 12px;
        flex: 1;
        border-radius: 20px;
    }
    
    .search-button {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        flex-shrink: 0;
        padding: 0;
        margin-left: 0;
    }
    
    .museums-grid {
        gap: 15px;
        margin-bottom: 30px;
    }
    
    .museum-content {
        padding: 15px;
    }
    
    .museum-title {
        font-size: 1.2rem;
        margin-bottom: 10px;
    }
    
    .museum-description {
        font-size: 0.85rem;
        line-height: 1.4;
    }
    
    .section-title {
        font-size: 1.8rem;
        margin-bottom: 10px;
    }
    
    .section-subtitle {
        font-size: 0.9rem;
    }
    
    .featured-museums {
        padding: 40px 0;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .view-all-btn {
        padding: 12px 24px;
        font-size: 14px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('museum-search-input');
    const searchForm = document.getElementById('museum-search-form');

    // Search form submission
    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const query = searchInput.value.trim();
        
        if (query.length > 0) {
            // Redirect to all museums page with search parameter
            window.location.href = '<?php echo esc_url(home_url('/all-museums')); ?>?search=' + encodeURIComponent(query);
        }
    });

    // Also allow Enter key to trigger search
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const query = this.value.trim();
            
            if (query.length > 0) {
                window.location.href = '<?php echo esc_url(home_url('/all-museums')); ?>?search=' + encodeURIComponent(query);
            }
        }
    });
});

// Test image loading and provide fallbacks
function testImageLoading() {
    const images = document.querySelectorAll('.card-image');
    images.forEach(function(img) {
        img.addEventListener('error', function() {
            this.style.display = 'none';
            const placeholder = this.nextElementSibling;
            if (placeholder) {
                placeholder.style.display = 'flex';
            }
        });
        
        img.addEventListener('load', function() {
            this.style.display = 'block';
            const placeholder = this.nextElementSibling;
            if (placeholder) {
                placeholder.style.display = 'none';
            }
        });
    });
}

// Run image test after page load
document.addEventListener('DOMContentLoaded', testImageLoading);

        // Mobile Menu Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
            const mobileMenu = document.getElementById('mobile-menu');
            const mobileSubmenu = document.getElementById('mobile-submenu');
            
            if (mobileMenuToggle && mobileMenu) {
                mobileMenuToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    mobileMenu.classList.toggle('active');
                    
                    // Reset submenu state when opening mobile menu
                    if (mobileMenu.classList.contains('active') && mobileSubmenu) {
                        mobileSubmenu.classList.remove('active');
                    }
                });
                
                // Close mobile menu when clicking outside
                document.addEventListener('click', function(event) {
                    if (!mobileMenuToggle.contains(event.target) && !mobileMenu.contains(event.target)) {
                        mobileMenu.classList.remove('active');
                        // Also close submenu when mobile menu is closed
                        if (mobileSubmenu) {
                            mobileSubmenu.classList.remove('active');
                        }
                    }
                });
            }
        });

function toggleMobileSubmenu() {
    const submenu = document.getElementById('mobile-submenu');
    if (submenu) {
        submenu.classList.toggle('active');
    }
}
</script>

<?php get_footer('reference'); ?>

</body>
</html>