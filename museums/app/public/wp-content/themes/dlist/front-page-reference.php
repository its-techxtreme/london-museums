<?php
/**
 * Front Page Template - Matching Reference Design Exactly
 */

get_header('reference'); ?>

<div class="london-museums-homepage">
    <!-- Hero Section - Exact Reference Match -->
    <section class="hero-section">
        <div class="hero-background">
            <div class="hero-overlay"></div>
        </div>
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">Discover London's Amazing Museums</h1>
                <p class="hero-subtitle">Your complete guide to London's world-class museums and cultural attractions</p>
                
                <!-- Search Form - Reference Design -->
                <div class="search-container">
                    <form class="search-form" method="get" action="<?php echo esc_url(get_post_type_archive_link('at_biz_dir')); ?>">
                        <div class="search-row">
                            <div class="search-field">
                                <input type="text" name="q" placeholder="Search museums..." class="search-input" value="<?php echo get_search_query(); ?>">
                            </div>
                            <div class="search-field">
                                <select name="in_category" class="search-select">
                                    <option value="">All Categories</option>
                                    <option value="art">Art & Design</option>
                                    <option value="history">History</option>
                                    <option value="science">Science</option>
                                    <option value="natural-history">Natural History</option>
                                    <option value="military">Military</option>
                                    <option value="transport">Transport</option>
                                </select>
                            </div>
                            <div class="search-field">
                                <select name="in_location" class="search-select">
                                    <option value="">All Locations</option>
                                    <option value="westminster">Westminster</option>
                                    <option value="camden">Camden</option>
                                    <option value="kensington">Kensington</option>
                                    <option value="greenwich">Greenwich</option>
                                    <option value="southwark">Southwark</option>
                                </select>
                            </div>
                            <button type="submit" class="search-button">Search</button>
                        </div>
                    </form>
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
                // Get featured museums
                $featured_args = array(
                    'post_type' => 'at_biz_dir',
                    'posts_per_page' => 6,
                    'post_status' => 'publish',
                    'orderby' => 'date',
                    'order' => 'DESC'
                );
                
                $featured_museums = new WP_Query($featured_args);
                
                if ($featured_museums->have_posts()):
                    while ($featured_museums->have_posts()): $featured_museums->the_post();
                        ?>
                        <div class="museum-card">
                            <div class="museum-image">
                                <?php 
                                $hero_image_url = get_post_meta(get_the_ID(), '_hero_image_url', true);
                                if ($hero_image_url): ?>
                                    <img src="<?php echo esc_url($hero_image_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" class="card-image">
                                <?php else: ?>
                                    <div class="placeholder-image">
                                        <i class="fas fa-building"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="museum-overlay">
                                    <a href="<?php the_permalink(); ?>" class="view-museum-btn">View Museum</a>
                                </div>
                            </div>
                            
                            <div class="museum-content">
                                <h3 class="museum-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                
                                <div class="museum-meta">
                                    <span class="meta-tag category">Art & History</span>
                                    <span class="meta-tag location">Westminster</span>
                                </div>
                                
                                <div class="museum-description">
                                    <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                                </div>
                                
                                <div class="museum-footer">
                                    <div class="museum-rating">
                                        <span class="stars">★★★★★</span>
                                        <span class="rating-text">4.8 (2,450 reviews)</span>
                                    </div>
                                    <a href="<?php the_permalink(); ?>" class="learn-more-btn">Learn More →</a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile;
                    wp_reset_postdata();
                else: ?>
                    <div class="no-museums">
                        <h3>No museums found</h3>
                        <p>The directory will be populated with amazing London museums soon!</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="view-all-section">
                <a href="<?php echo get_post_type_archive_link('at_biz_dir'); ?>" class="view-all-btn">View All Museums</a>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Browse by Category</h2>
                <p class="section-subtitle">Find museums by your interests</p>
            </div>
            
            <div class="categories-grid">
                <div class="category-card">
                    <div class="category-icon">🎨</div>
                    <h3 class="category-name">Art & Design</h3>
                    <p class="category-count">50+ Museums</p>
                    <a href="#" class="category-link">Explore</a>
                </div>
                
                <div class="category-card">
                    <div class="category-icon">🏛️</div>
                    <h3 class="category-name">History</h3>
                    <p class="category-count">40+ Museums</p>
                    <a href="#" class="category-link">Explore</a>
                </div>
                
                <div class="category-card">
                    <div class="category-icon">🔬</div>
                    <h3 class="category-name">Science</h3>
                    <p class="category-count">25+ Museums</p>
                    <a href="#" class="category-link">Explore</a>
                </div>
                
                <div class="category-card">
                    <div class="category-icon">🦕</div>
                    <h3 class="category-name">Natural History</h3>
                    <p class="category-count">15+ Museums</p>
                    <a href="#" class="category-link">Explore</a>
                </div>
                
                <div class="category-card">
                    <div class="category-icon">⚔️</div>
                    <h3 class="category-name">Military</h3>
                    <p class="category-count">10+ Museums</p>
                    <a href="#" class="category-link">Explore</a>
                </div>
                
                <div class="category-card">
                    <div class="category-icon">🚂</div>
                    <h3 class="category-name">Transport</h3>
                    <p class="category-count">8+ Museums</p>
                    <a href="#" class="category-link">Explore</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">200+</div>
                    <div class="stat-label">Museums & Galleries</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">150+</div>
                    <div class="stat-label">Free Entry</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">32</div>
                    <div class="stat-label">London Boroughs</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Always Updated</div>
                </div>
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
    background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #f59e0b 100%);
    color: white;
    padding: 120px 0 80px;
    text-align: center;
    overflow: hidden;
}

.hero-background {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 50%, #f59e0b 100%);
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
    max-width: 1000px;
    margin: 0 auto;
    padding: 0 20px;
}

.hero-title {
    font-size: 3.5rem;
    font-weight: 800;
    margin-bottom: 20px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.hero-subtitle {
    font-size: 1.25rem;
    margin-bottom: 40px;
    opacity: 0.95;
}

.search-container {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    margin-top: 40px;
}

.search-form {
    width: 100%;
}

.search-row {
    display: flex;
    gap: 15px;
    align-items: end;
}

.search-field {
    flex: 1;
}

.search-input,
.search-select {
    width: 100%;
    padding: 15px;
    border: 2px solid #e5e7eb;
    border-radius: 8px;
    font-size: 16px;
    transition: all 0.3s ease;
    background: white;
}

.search-input:focus,
.search-select:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.search-button {
    background: #dc2626;
    color: white;
    padding: 15px 30px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
}

.search-button:hover {
    background: #b91c1c;
    transform: translateY(-2px);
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
}

.museum-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 25px rgba(0,0,0,0.15);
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

.museum-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
}

.museum-card:hover .museum-overlay {
    opacity: 1;
}

.view-museum-btn {
    background: white;
    color: #1f2937;
    padding: 12px 24px;
    border-radius: 25px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.view-museum-btn:hover {
    background: #3b82f6;
    color: white;
}

.museum-content {
    padding: 25px;
}

.museum-title {
    margin: 0 0 15px;
    font-size: 1.4rem;
    font-weight: 700;
    color: #1f2937;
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

.learn-more-btn {
    color: #3b82f6;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.learn-more-btn:hover {
    color: #1d4ed8;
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

/* Categories Section */
.categories-section {
    padding: 80px 0;
    background: white;
}

.categories-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 30px;
}

.category-card {
    background: #f8fafc;
    padding: 40px 30px;
    border-radius: 12px;
    text-align: center;
    transition: all 0.3s ease;
    border: 2px solid transparent;
}

.category-card:hover {
    transform: translateY(-5px);
    border-color: #3b82f6;
    background: white;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.category-icon {
    font-size: 3rem;
    margin-bottom: 20px;
    display: block;
}

.category-name {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 10px;
}

.category-count {
    color: #6b7280;
    margin-bottom: 25px;
    font-size: 0.875rem;
}

.category-link {
    background: #3b82f6;
    color: white;
    padding: 10px 20px;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.875rem;
    transition: all 0.3s ease;
    display: inline-block;
}

.category-link:hover {
    background: #2563eb;
    color: white;
}

/* Stats Section */
.stats-section {
    background: #1f2937;
    color: white;
    padding: 60px 0;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 40px;
    text-align: center;
}

.stat-item {
    padding: 20px;
}

.stat-number {
    font-size: 3rem;
    font-weight: 800;
    color: #fbbf24;
    margin-bottom: 10px;
    display: block;
}

.stat-label {
    font-size: 1.1rem;
    color: #d1d5db;
    font-weight: 500;
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2.5rem;
    }
    
    .search-row {
        flex-direction: column;
    }
    
    .search-button {
        width: 100%;
    }
    
    .museums-grid {
        grid-template-columns: 1fr;
    }
    
    .categories-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
    }
}

@media (max-width: 480px) {
    .hero-section {
        padding: 100px 0 60px;
    }
    
    .hero-title {
        font-size: 2rem;
    }
    
    .search-container {
        padding: 20px;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .section-title {
        font-size: 2rem;
    }
}
</style>

<?php get_footer(); ?>

