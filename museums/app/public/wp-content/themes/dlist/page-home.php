<?php
/**
 * Template Name: London Museums Home Page
 * 
 * Custom home page template for London Museums Directory
 */

get_header(); ?>

<div class="london-museums-home">
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h1 class="hero-title">Discover London's Amazing Museums</h1>
                    <p class="lead">Your complete guide to London's world-class museums and cultural attractions</p>
                    
                    <!-- Search Form -->
                    <div class="search-form">
                        <form role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
                            <div class="row align-items-end">
                                <div class="col-md-4 mb-3">
                                    <label for="museum-search" class="form-label">Search Museums</label>
                                    <input type="search" id="museum-search" class="form-control" placeholder="British Museum, Tate Modern..." name="s" />
                                    <input type="hidden" name="post_type" value="at_biz_dir" />
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="category-filter" class="form-label">Category</label>
                                    <select id="category-filter" name="category" class="form-control">
                                        <option value="">All Categories</option>
                                        <option value="Art">Art</option>
                                        <option value="History">History</option>
                                        <option value="Science">Science</option>
                                        <option value="Natural History">Natural History</option>
                                        <option value="Military">Military</option>
                                        <option value="Transport">Transport</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="borough-filter" class="form-label">Borough</label>
                                    <select id="borough-filter" name="borough" class="form-control">
                                        <option value="">All Boroughs</option>
                                        <option value="Westminster">Westminster</option>
                                        <option value="Camden">Camden</option>
                                        <option value="Kensington and Chelsea">Kensington and Chelsea</option>
                                        <option value="Greenwich">Greenwich</option>
                                        <option value="Southwark">Southwark</option>
                                        <option value="City of London">City of London</option>
                                        <option value="Lambeth">Lambeth</option>
                                    </select>
                                </div>
                                <div class="col-md-2 mb-3">
                                    <button type="submit" class="btn btn-primary w-100">Search</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <span class="stat-number">200+</span>
                        <span class="stat-label">Museums & Galleries</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <span class="stat-number">150+</span>
                        <span class="stat-label">Free Entry</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <span class="stat-number">32</span>
                        <span class="stat-label">London Boroughs</span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <span class="stat-number">24/7</span>
                        <span class="stat-label">Always Updated</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Museums Section -->
    <section class="featured-museums py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Featured Museums</h2>
                    <p class="section-subtitle">Discover London's most popular and iconic museums</p>
                </div>
            </div>
            
            <?php
            // Get featured museums from Directorist or custom post type
            $featured_args = array(
                'post_type' => function_exists('atbdp_post_type') ? atbdp_post_type() : 'museum',
                'posts_per_page' => 6,
                'post_status' => 'publish',
                'meta_query' => array(
                    array(
                        'key' => '_featured',
                        'value' => '1',
                        'compare' => '='
                    )
                )
            );
            
            $featured_museums = new WP_Query($featured_args);
            
            if (!$featured_museums->have_posts()) {
                // Fallback to regular museums if no featured ones
                $featured_args['meta_query'] = array();
                $featured_museums = new WP_Query($featured_args);
            }
            ?>
            
            <div class="row">
                <?php if ($featured_museums->have_posts()): ?>
                    <?php while ($featured_museums->have_posts()): $featured_museums->the_post(); ?>
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="museum-card">
                                <?php if (has_post_thumbnail()): ?>
                                    <div class="museum-card-image">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php the_post_thumbnail('dlist_blog_grid', array('class' => 'img-fluid')); ?>
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <div class="museum-card-image">
                                        <div class="placeholder-image d-flex align-items-center justify-content-center" style="height: 220px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                                            <i class="fas fa-building fa-3x"></i>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="museum-card-content">
                                    <h3 class="museum-card-title">
                                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                    </h3>
                                    
                                    <div class="museum-card-meta">
                                        <?php 
                                        // Get meta data based on post type
                                        if (function_exists('atbdp_post_type') && get_post_type() === atbdp_post_type()) {
                                            // Directorist meta
                                            $category = wp_get_post_terms(get_the_ID(), ATBDP_CATEGORY, array('fields' => 'names'));
                                            $location = wp_get_post_terms(get_the_ID(), ATBDP_LOCATION, array('fields' => 'names'));
                                            
                                            if (!empty($category)): ?>
                                                <span class="museum-badge"><?php echo esc_html($category[0]); ?></span>
                                            <?php endif;
                                            
                                            if (!empty($location)): ?>
                                                <span class="museum-badge"><?php echo esc_html($location[0]); ?></span>
                                            <?php endif;
                                        } else {
                                            // Custom post type meta
                                            $category = get_post_meta(get_the_ID(), '_museum_category', true);
                                            $borough = get_post_meta(get_the_ID(), '_museum_borough', true);
                                            $free_entry = get_post_meta(get_the_ID(), '_museum_free_entry', true);
                                            
                                            if ($category): ?>
                                                <span class="museum-badge"><?php echo esc_html($category); ?></span>
                                            <?php endif;
                                            
                                            if ($borough): ?>
                                                <span class="museum-badge"><?php echo esc_html($borough); ?></span>
                                            <?php endif;
                                            
                                            if ($free_entry === 'Yes'): ?>
                                                <span class="museum-badge free-badge">Free Entry</span>
                                            <?php endif;
                                        }
                                        ?>
                                    </div>
                                    
                                    <div class="museum-card-description">
                                        <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                                    </div>
                                    
                                    <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm">Learn More</a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-12 text-center">
                        <p>No museums found. Please add some museums to get started.</p>
                    </div>
                <?php endif; ?>
                <?php wp_reset_postdata(); ?>
            </div>
            
            <div class="row">
                <div class="col-12 text-center mt-4">
                    <a href="<?php echo get_post_type_archive_link(function_exists('atbdp_post_type') ? atbdp_post_type() : 'museum'); ?>" class="btn btn-outline-primary btn-lg">
                        View All Museums
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section py-5" style="background-color: #f8f9fa;">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Browse by Category</h2>
                    <p class="section-subtitle">Find museums by your interests</p>
                </div>
            </div>
            
            <div class="category-grid">
                <div class="category-item">
                    <div class="category-icon">🎨</div>
                    <h4 class="category-name">Art & Design</h4>
                    <p class="category-count">50+ Museums</p>
                    <a href="<?php echo add_query_arg('category', 'Art', get_post_type_archive_link(function_exists('atbdp_post_type') ? atbdp_post_type() : 'museum')); ?>" class="btn btn-sm btn-outline-primary">Explore</a>
                </div>
                
                <div class="category-item">
                    <div class="category-icon">🏛️</div>
                    <h4 class="category-name">History</h4>
                    <p class="category-count">40+ Museums</p>
                    <a href="<?php echo add_query_arg('category', 'History', get_post_type_archive_link(function_exists('atbdp_post_type') ? atbdp_post_type() : 'museum')); ?>" class="btn btn-sm btn-outline-primary">Explore</a>
                </div>
                
                <div class="category-item">
                    <div class="category-icon">🔬</div>
                    <h4 class="category-name">Science</h4>
                    <p class="category-count">25+ Museums</p>
                    <a href="<?php echo add_query_arg('category', 'Science', get_post_type_archive_link(function_exists('atbdp_post_type') ? atbdp_post_type() : 'museum')); ?>" class="btn btn-sm btn-outline-primary">Explore</a>
                </div>
                
                <div class="category-item">
                    <div class="category-icon">🦕</div>
                    <h4 class="category-name">Natural History</h4>
                    <p class="category-count">15+ Museums</p>
                    <a href="<?php echo add_query_arg('category', 'Natural History', get_post_type_archive_link(function_exists('atbdp_post_type') ? atbdp_post_type() : 'museum')); ?>" class="btn btn-sm btn-outline-primary">Explore</a>
                </div>
                
                <div class="category-item">
                    <div class="category-icon">⚔️</div>
                    <h4 class="category-name">Military</h4>
                    <p class="category-count">10+ Museums</p>
                    <a href="<?php echo add_query_arg('category', 'Military', get_post_type_archive_link(function_exists('atbdp_post_type') ? atbdp_post_type() : 'museum')); ?>" class="btn btn-sm btn-outline-primary">Explore</a>
                </div>
                
                <div class="category-item">
                    <div class="category-icon">🚂</div>
                    <h4 class="category-name">Transport</h4>
                    <p class="category-count">8+ Museums</p>
                    <a href="<?php echo add_query_arg('category', 'Transport', get_post_type_archive_link(function_exists('atbdp_post_type') ? atbdp_post_type() : 'museum')); ?>" class="btn btn-sm btn-outline-primary">Explore</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Free Museums Section -->
    <section class="free-museums py-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Free Museums</h2>
                    <p class="section-subtitle">Explore London's amazing free museums and galleries</p>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <div class="alert alert-success text-center">
                        <h4>💰 Did you know?</h4>
                        <p class="mb-0">Over 150 museums in London offer completely free entry, including world-famous institutions like the British Museum, National Gallery, and Tate Modern!</p>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12 text-center">
                    <a href="<?php echo add_query_arg('free_entry', 'Yes', get_post_type_archive_link(function_exists('atbdp_post_type') ? atbdp_post_type() : 'museum')); ?>" class="btn btn-success btn-lg">
                        View All Free Museums
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Latest Updates Section -->
    <section class="latest-updates py-5" style="background-color: #f8f9fa;">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-5">
                    <h2 class="section-title">Latest Updates</h2>
                    <p class="section-subtitle">Stay informed about opening hours, exhibitions, and special events</p>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="update-card">
                        <h4>🕐 Opening Hours</h4>
                        <p>All museum opening hours are regularly updated to ensure you have the latest information.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="update-card">
                        <h4>🎫 Ticket Prices</h4>
                        <p>Current admission prices and booking information for all London museums.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="update-card">
                        <h4>🎨 Exhibitions</h4>
                        <p>Discover current and upcoming special exhibitions across London's museums.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
.update-card {
    background: white;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    height: 100%;
}

.update-card h4 {
    color: var(--secondary-color);
    margin-bottom: 15px;
}

.section-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--secondary-color);
    margin-bottom: 15px;
}

.section-subtitle {
    font-size: 1.1rem;
    color: #7f8c8d;
    margin-bottom: 0;
}

/* Mobile Optimization */
@media (max-width: 768px) {
    .hero-section {
        padding: 60px 0 40px;
    }
    
    .hero-title {
        font-size: 2.5rem !important;
        margin-bottom: 20px !important;
    }
    
    .lead {
        font-size: 1.1rem !important;
        margin-bottom: 30px !important;
    }
    
    .search-form {
        padding: 20px !important;
    }
    
    .form-control {
        font-size: 16px !important;
        padding: 12px 15px !important;
    }
    
    .btn {
        padding: 12px 20px !important;
        font-size: 16px !important;
    }
    
    .museums-grid {
        grid-template-columns: 1fr !important;
        gap: 20px !important;
    }
    
    .museum-card {
        margin-bottom: 20px !important;
    }
    
    .section-title {
        font-size: 2rem !important;
    }
    
    .section-subtitle {
        font-size: 1.1rem !important;
    }
    
    .update-card {
        padding: 20px !important;
        margin-bottom: 20px !important;
    }
}

@media (max-width: 480px) {
    .hero-title {
        font-size: 2rem !important;
    }
    
    .lead {
        font-size: 1rem !important;
    }
    
    .search-form {
        padding: 15px !important;
    }
    
    .form-control {
        font-size: 14px !important;
        padding: 10px 12px !important;
    }
    
    .btn {
        padding: 10px 15px !important;
        font-size: 14px !important;
    }
    
    .section-title {
        font-size: 1.8rem !important;
    }
    
    .update-card {
        padding: 15px !important;
    }
}
</style>

<?php get_footer(); ?>

