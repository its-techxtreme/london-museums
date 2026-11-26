<?php
/**
 * Front Page Template for London Museums
 * Template Name: London Museums Homepage
 */

get_header(); ?>

<div class="museums-homepage">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="hero-background">
            <div class="hero-overlay"></div>
        </div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Discover London's Best Museums</h1>
                <p class="hero-subtitle">Your complete guide to art, history, science, and culture</p>
                
                <!-- Search Form -->
                <div class="hero-search">
                    <?php echo do_shortcode('[directorist_search_form]'); ?>
                </div>
                
                <!-- Quick Stats -->
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number"><?php echo wp_count_posts('at_biz_dir')->publish; ?>+</span>
                        <span class="stat-label">Museums</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">4</span>
                        <span class="stat-label">Categories</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">Free</span>
                        <span class="stat-label">Entry to Most</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Category Filter Section -->
    <section class="category-section">
        <div class="container">
            <h2 class="section-title">Browse by Category</h2>
            <div class="category-grid">
                <?php
                $categories = get_terms(array(
                    'taxonomy' => 'atbdp_listing_category',
                    'hide_empty' => false,
                ));
                
                $category_icons = array(
                    'Art Museums' => '🎨',
                    'Science Museums' => '🔬',
                    'History Museums' => '🏛️',
                    'Design Museums' => '✨'
                );
                
                foreach ($categories as $category) :
                    $icon = isset($category_icons[$category->name]) ? $category_icons[$category->name] : '🏛️';
                    $count = $category->count;
                ?>
                <div class="category-card">
                    <div class="category-icon"><?php echo $icon; ?></div>
                    <h3 class="category-name"><?php echo esc_html($category->name); ?></h3>
                    <p class="category-description"><?php echo esc_html($category->description); ?></p>
                    <div class="category-count"><?php echo $count; ?> museums</div>
                    <a href="<?php echo get_term_link($category); ?>" class="category-link">Explore</a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured Museums Section -->
    <section class="featured-section">
        <div class="container">
            <h2 class="section-title">Featured Museums</h2>
            <div class="museums-grid">
                <?php echo do_shortcode('[directorist_all_listings view="grid" listings_per_page="6" featured_only="yes" show_pagination="no"]'); ?>
            </div>
        </div>
    </section>

    <!-- All Museums Section -->
    <section class="all-museums-section">
        <div class="container">
            <h2 class="section-title">All Museums</h2>
            <?php echo do_shortcode('[directorist_all_listings view="grid" listings_per_page="12" show_pagination="yes"]'); ?>
        </div>
    </section>
</div>

<style>
/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 100px 0;
    position: relative;
    overflow: hidden;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><radialGradient id="a" cx="50%" cy="50%"><stop offset="0%" stop-color="%23ffffff" stop-opacity="0.1"/><stop offset="100%" stop-color="%23ffffff" stop-opacity="0"/></radialGradient></defs><circle cx="200" cy="200" r="100" fill="url(%23a)"/><circle cx="800" cy="300" r="150" fill="url(%23a)"/><circle cx="400" cy="700" r="120" fill="url(%23a)"/></svg>') no-repeat center center;
    background-size: cover;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.2);
}

.hero-content {
    position: relative;
    z-index: 2;
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 700;
    margin: 0 0 1rem 0;
    line-height: 1.2;
}

.hero-subtitle {
    font-size: 1.25rem;
    margin: 0 0 2rem 0;
    opacity: 0.9;
}

.hero-search {
    margin: 2rem 0;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
}

.hero-stats {
    display: flex;
    justify-content: center;
    gap: 3rem;
    margin-top: 3rem;
}

.stat-item {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.stat-label {
    font-size: 0.875rem;
    opacity: 0.8;
}

/* Category Section */
.category-section {
    padding: 4rem 0;
    background: #f9fafb;
}

.section-title {
    text-align: center;
    font-size: 2.5rem;
    font-weight: 700;
    color: #1f2937;
    margin: 0 0 3rem 0;
}

.category-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 2rem;
}

.category-card {
    background: white;
    padding: 2rem;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.category-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.category-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.category-name {
    font-size: 1.5rem;
    font-weight: 600;
    color: #1f2937;
    margin: 0 0 1rem 0;
}

.category-description {
    color: #6b7280;
    line-height: 1.6;
    margin: 0 0 1rem 0;
}

.category-count {
    color: #dc2626;
    font-weight: 600;
    margin-bottom: 1.5rem;
}

.category-link {
    display: inline-block;
    background: #dc2626;
    color: white;
    padding: 12px 24px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    transition: background 0.3s ease;
}

.category-link:hover {
    background: #b91c1c;
    color: white;
}

/* Featured and All Museums Sections */
.featured-section,
.all-museums-section {
    padding: 4rem 0;
}

.all-museums-section {
    background: #f9fafb;
}

.museums-grid {
    margin-top: 2rem;
}

/* Directorist Styling Overrides */
.directorist-all-listings .directorist-listing-single {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    margin-bottom: 2rem;
}

.directorist-all-listings .directorist-listing-single:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.directorist-all-listings .directorist-listing-single__thumb {
    height: 200px;
    overflow: hidden;
}

.directorist-all-listings .directorist-listing-single__thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.directorist-all-listings .directorist-listing-single__content {
    padding: 1.5rem;
}

.directorist-all-listings .directorist-listing-single__title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1f2937;
    margin: 0 0 0.75rem 0;
}

.directorist-all-listings .directorist-listing-single__title a {
    color: inherit;
    text-decoration: none;
}

.directorist-all-listings .directorist-listing-single__title a:hover {
    color: #dc2626;
}

.directorist-all-listings .directorist-listing-single__excerpt {
    color: #6b7280;
    line-height: 1.6;
    margin: 0 0 1rem 0;
}

.directorist-all-listings .directorist-listing-single__meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 1rem;
    border-top: 1px solid #e5e7eb;
}

.directorist-all-listings .directorist-listing-single__price {
    color: #059669;
    font-weight: 600;
}

/* Search Form Styling */
.directorist-search-form {
    background: white;
    border-radius: 50px;
    padding: 8px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.directorist-search-form .directorist-form-group {
    margin: 0;
}

.directorist-search-form input[type="text"] {
    border: none;
    border-radius: 50px;
    padding: 16px 24px;
    font-size: 16px;
    width: 100%;
}

.directorist-search-form .directorist-btn-primary {
    background: #dc2626;
    border: none;
    border-radius: 50px;
    padding: 12px 24px;
    color: white;
    font-weight: 600;
}

.directorist-search-form .directorist-btn-primary:hover {
    background: #b91c1c;
}

@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .hero-stats {
        flex-direction: column;
        gap: 1.5rem;
    }
    
    .category-grid {
        grid-template-columns: 1fr;
    }
    
    .museums-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php get_footer(); ?>
