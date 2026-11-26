<?php
/**
 * Archive Museum Template - Enhanced Version
 */

get_header(); ?>

<div class="lmd-archive">
    <div class="lmd-container">
        
        <header class="lmd-archive-header">
            <h1>London Museums Directory</h1>
            <p>Discover the best museums London has to offer</p>
            <div class="lmd-archive-stats">
                <?php
                $total_museums = wp_count_posts('museum')->publish;
                $free_museums = get_posts(array(
                    'post_type' => 'museum',
                    'posts_per_page' => -1,
                    'meta_query' => array(
                        array(
                            'key' => '_museum_free_entry',
                            'value' => 'Yes',
                            'compare' => '='
                        )
                    ),
                    'fields' => 'ids'
                ));
                ?>
                <div class="lmd-stat">
                    <span class="lmd-stat-number"><?php echo $total_museums; ?></span>
                    <span class="lmd-stat-label">Museums</span>
                </div>
                <div class="lmd-stat">
                    <span class="lmd-stat-number"><?php echo count($free_museums); ?></span>
                    <span class="lmd-stat-label">Free Entry</span>
                </div>
            </div>
        </header>
        
        <!-- Enhanced Search -->
        <?php echo do_shortcode('[museum_search]'); ?>
        
        <!-- Quick Filters -->
        <div class="lmd-quick-filters">
            <h3>Popular Filters</h3>
            <div class="lmd-filter-tags">
                <a href="?category=History" class="lmd-filter-tag">History</a>
                <a href="?category=Art" class="lmd-filter-tag">Art</a>
                <a href="?category=Science" class="lmd-filter-tag">Science</a>
                <a href="?free_entry=Yes" class="lmd-filter-tag">Free Entry</a>
                <a href="?borough=Westminster" class="lmd-filter-tag">Westminster</a>
                <a href="?borough=Camden" class="lmd-filter-tag">Camden</a>
            </div>
        </div>
        
        <!-- Museums Grid -->
        <div id="lmd-museums-grid" class="lmd-museums-grid">
            <?php if (have_posts()): ?>
                <?php while (have_posts()): the_post(); ?>
                    <?php include plugin_dir_path(__FILE__) . 'museum-card.php'; ?>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="lmd-no-museums">
                    <h3>No museums found</h3>
                    <p>Try adjusting your search criteria or browse all museums.</p>
                    <a href="<?php echo get_post_type_archive_link('museum'); ?>" class="lmd-btn lmd-btn-primary">View All Museums</a>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Pagination -->
        <?php
        $pagination = paginate_links(array(
            'type' => 'array',
            'prev_text' => '← Previous',
            'next_text' => 'Next →'
        ));
        
        if ($pagination): ?>
            <nav class="lmd-pagination">
                <?php foreach ($pagination as $page): ?>
                    <?php echo $page; ?>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
        
        <!-- Featured Content -->
        <section class="lmd-featured-content">
            <h2>Discover London's Museum Scene</h2>
            <div class="lmd-featured-grid">
                <div class="lmd-featured-item">
                    <h3>🎨 Art Galleries</h3>
                    <p>From the Tate Modern to the National Gallery, explore London's incredible art scene.</p>
                    <a href="?category=Art" class="lmd-featured-link">Explore Art Museums →</a>
                </div>
                <div class="lmd-featured-item">
                    <h3>🏛️ History Museums</h3>
                    <p>Dive into centuries of history at the British Museum, Imperial War Museum, and more.</p>
                    <a href="?category=History" class="lmd-featured-link">Discover History →</a>
                </div>
                <div class="lmd-featured-item">
                    <h3>🔬 Science & Nature</h3>
                    <p>Perfect for families - explore the Natural History Museum and Science Museum.</p>
                    <a href="?category=Science" class="lmd-featured-link">Learn & Explore →</a>
                </div>
            </div>
        </section>
        
    </div>
</div>

<style>
.lmd-archive-stats {
    display: flex;
    justify-content: center;
    gap: 40px;
    margin-top: 20px;
}

.lmd-stat {
    text-align: center;
}

.lmd-stat-number {
    display: block;
    font-size: 2.5rem;
    font-weight: 700;
    color: #fff;
}

.lmd-stat-label {
    font-size: 1rem;
    opacity: 0.9;
}

.lmd-quick-filters {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.lmd-quick-filters h3 {
    margin: 0 0 15px;
    color: #2c3e50;
}

.lmd-filter-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.lmd-filter-tag {
    display: inline-block;
    padding: 8px 16px;
    background: #e8f4fd;
    color: #3498db;
    text-decoration: none;
    border-radius: 20px;
    font-size: 0.9rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.lmd-filter-tag:hover {
    background: #3498db;
    color: white;
    transform: translateY(-2px);
}

.lmd-no-museums {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    background: #f8f9fa;
    border-radius: 10px;
}

.lmd-featured-content {
    margin-top: 60px;
    padding: 60px 0;
    background: #f8f9fa;
    border-radius: 15px;
}

.lmd-featured-content h2 {
    text-align: center;
    font-size: 2.5rem;
    color: #2c3e50;
    margin-bottom: 40px;
}

.lmd-featured-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.lmd-featured-item {
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    text-align: center;
    transition: transform 0.3s ease;
}

.lmd-featured-item:hover {
    transform: translateY(-5px);
}

.lmd-featured-item h3 {
    font-size: 1.5rem;
    margin-bottom: 15px;
    color: #2c3e50;
}

.lmd-featured-item p {
    color: #7f8c8d;
    line-height: 1.6;
    margin-bottom: 20px;
}

.lmd-featured-link {
    color: #3498db;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.lmd-featured-link:hover {
    color: #2980b9;
}

@media (max-width: 768px) {
    .lmd-archive-stats {
        gap: 20px;
    }
    
    .lmd-filter-tags {
        justify-content: center;
    }
    
    .lmd-featured-content h2 {
        font-size: 2rem;
    }
}
</style>

<?php get_footer(); ?>