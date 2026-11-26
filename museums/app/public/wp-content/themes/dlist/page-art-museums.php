<?php
/**
 * Template Name: Art Museums Page
 * 
 * This template displays only art museums
 */

get_header('custom'); ?>

<div class="art-museums-page london-museums-page">
    <div class="container">
            <div class="page-header" style="background: #f5f2ea !important; color: #1e3a8a !important; padding: 100px 0 20px !important; margin: 0 !important; text-align: center !important;">
                <h1 class="page-title" style="font-weight: 700 !important; margin-bottom: 15px !important; color: #1e3a8a !important;">Art Museums<br><span style="font-weight: 700 !important;">in London</span></h1>
                <p class="page-description" style="font-size: 1.1rem !important; color: #2c3e50 !important; max-width: 600px !important; margin: 0 auto !important;">Discover world-class art museums and galleries showcasing masterpieces from around the world.</p>
            </div>
        
        <!-- Custom Search Bar -->
        <div class="museums-search-section">
            <div class="search-container">
                <form class="museums-search-form" id="museums-search-form">
                    <div class="search-input-group">
                        <input type="text" class="search-input" id="museum-search" placeholder="Search art museums..." autocomplete="off">
                        <button type="submit" class="search-button">
                            <span class="search-icon">🔍</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Museums Grid -->
        <div class="museums-listing">
            <div class="listings-header">
                <div class="listings-count">
                    <span id="listings-count">Loading...</span>
                </div>
                <div class="view-options">
                    <span>Sort By:</span>
                    <select id="sort-options">
                        <option value="title">Name A-Z</option>
                        <option value="date">Recently Added</option>
                        <option value="rating">Highest Rated</option>
                    </select>
                </div>
            </div>
            
            <div class="museums-grid" id="museums-grid">
                <?php
                // Get art museums by category
                $art_museums = get_posts(array(
                    'post_type' => 'at_biz_dir',
                    'numberposts' => -1,
                    'post_status' => 'publish',
                    'orderby' => 'title',
                    'order' => 'ASC',
                    'meta_query' => array(
                        array(
                            'key' => '_museum_category',
                            'value' => 'Art',
                            'compare' => 'LIKE'
                        )
                    )
                ));
                
                $art_count = 0;
                foreach ($art_museums as $museum) {
                    $hero_image = get_post_meta($museum->ID, '_hero_image_url', true);
                    $short_description = get_post_meta($museum->ID, '_short_description', true) ?: wp_trim_words($museum->post_content, 20);
                    $address = get_post_meta($museum->ID, '_address', true);
                    $rating = get_post_meta($museum->ID, '_google_rating', true);
                    $free_entry = get_post_meta($museum->ID, '_free_entry', true);
                    $art_count++;
                    ?>
                    <div class="museum-card" data-title="<?php echo esc_attr(strtolower($museum->post_title)); ?>" data-description="<?php echo esc_attr(strtolower($short_description)); ?>">
                        <div class="museum-image">
                            <?php if ($hero_image): ?>
                                <img src="<?php echo esc_url($hero_image); ?>" alt="<?php echo esc_attr($museum->post_title); ?>" loading="lazy">
                            <?php else: ?>
                                <div class="placeholder-image">
                                    <span>🎨</span>
                                </div>
                            <?php endif; ?>
                            <?php if ($free_entry === 'Yes'): ?>
                                <div class="free-badge">FREE</div>
                            <?php endif; ?>
                        </div>
                        <a href="<?php echo get_permalink($museum->ID); ?>" class="museum-content-link">
                            <div class="museum-content">
                                <h3 class="museum-title"><?php echo esc_html($museum->post_title); ?></h3>
                                <p class="museum-description"><?php echo esc_html($short_description); ?></p>
                                <div class="museum-meta">
                                    <?php if ($address): ?>
                                        <div class="museum-location"><?php echo esc_html($address); ?></div>
                                    <?php endif; ?>
                                    <?php if ($rating): ?>
                                        <div class="museum-rating"><?php echo esc_html($rating); ?>/5</div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php
                }
                
                if ($art_count === 0) {
                    echo '<div class="no-results"><h3>No art museums found</h3><p>We are working on adding more art museums to our directory.</p></div>';
                }
                ?>
            </div>
        </div>
    </div>
</div>

<style>
/* Define creme background color */
:root {
    --bg-primary: #f5f2ea; /* Darker Creme */
}

    .art-museums-page {
        padding: 0;
        background: #f5f2ea !important; /* Darker creme background */
        min-height: 100vh;
    }
    
    .search-container {
        padding: 10px !important; /* Slimmer search container */
    }
    
    .search-input {
        padding: 8px 16px !important; /* Slimmer search input */
        font-size: 14px !important;
    }
    
    .search-button {
        padding: 8px 16px !important; /* Slimmer search button */
    }

.page-header {
    background: linear-gradient(135deg, #1e3a8a, #3b82f6) !important;
    color: white !important;
    padding: 100px 0 80px !important;
    margin: 0 !important;
    text-align: center !important;
}

.page-title {
    font-size: 3rem !important;
    font-weight: 700 !important;
    margin-bottom: 20px !important;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3) !important;
    color: white !important;
}

.page-description {
    font-size: 1.2rem !important;
    opacity: 0.9 !important;
    max-width: 600px !important;
    margin: 0 auto !important;
    color: white !important;
}

.museums-search-section {
    padding: 40px 0;
    background: #f5f2ea;
}


.page-title {
    font-size: 2.5rem;
    color: #1f2937;
    margin-bottom: 15px;
    font-weight: 700;
}

.page-description {
    font-size: 1.1rem;
    color: #6b7280;
    max-width: 600px;
    margin: 0 auto;
}

/* Custom Search Section */
.museums-search-section {
    margin-bottom: 40px;
}

.search-container {
    max-width: 600px;
    margin: 0 auto;
}

.museums-search-form {
    width: 100%;
}

.search-input-group {
    display: flex;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    overflow: hidden;
}

.search-input {
    flex: 1;
    padding: 15px 20px;
    border: none;
    outline: none;
    font-size: 16px;
    color: #1f2937;
    background: white !important;
}

.search-input::placeholder {
    color: #9ca3af;
}

.search-button {
    background: #3b82f6;
    color: white;
    border: none;
    padding: 15px 10px;
    cursor: pointer;
    transition: background 0.3s ease;
    width: 50px;
}

.search-button:hover {
    background: #2563eb;
}

.search-icon {
    font-size: 18px;
}

/* Museums Listing */
.museums-listing {
    background: white;
    border-radius: 8px;
    padding: 30px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.listings-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e5e7eb;
}

.listings-count {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1f2937;
}

.view-options {
    display: flex;
    align-items: center;
    gap: 10px;
}

.view-options span {
    color: #6b7280;
    font-weight: 500;
}

#sort-options {
    padding: 8px 12px;
    border: 1px solid #d1d5db;
    border-radius: 5px;
    background: white;
    color: #1f2937;
    font-size: 14px;
}

/* Museums Grid */
.museums-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 30px;
}

.museum-card {
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    background: white;
}

.museum-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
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
    height: 200px;
    overflow: hidden;
}

.museum-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.placeholder-image {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #8b5cf6, #7c3aed);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 2rem;
}

.placeholder-image span {
    font-size: 2rem;
}

.free-badge {
    position: absolute;
    top: 10px;
    right: 10px;
    background: #10b981;
    color: white;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}

.museum-content {
    padding: 20px;
}

.museum-title {
    margin: 0 0 10px 0;
    font-size: 1.25rem;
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
    color: #dc2626;
}

.museum-description {
    color: #6b7280;
    line-height: 1.6;
    margin-bottom: 15px;
    font-size: 14px;
}

.museum-meta {
    display: flex;
    flex-direction: column;
    gap: 8px;
    font-size: 13px;
    color: #6b7280;
}

.museum-location,
.museum-rating {
    display: flex;
    align-items: center;
    gap: 5px;
}

.museum-location::before,
.museum-rating::before {
    font-size: 0.8em;
}

.museum-location {
    position: relative;
}

.museum-location::before {
    content: "📍";
    margin-right: 5px;
    font-size: 0.8em;
}

.museum-rating {
    position: relative;
}

.museum-rating::before {
    content: "⭐";
    margin-right: 5px;
    font-size: 0.8em;
}

/* Search Results */
.no-results {
    text-align: center;
    padding: 60px 20px;
    color: #6b7280;
}

.no-results h3 {
    margin-bottom: 10px;
    color: #1f2937;
}

/* Desktop font sizes */
.page-title {
    font-size: 5rem !important;
}

.page-title span {
    font-size: 4rem !important;
}

/* Responsive */
@media (max-width: 768px) {
    .page-header {
        padding: 100px 0 20px !important;
    }
    
    .page-title {
        font-size: 2.2rem !important;
        line-height: 1.2 !important;
        margin-bottom: 15px !important;
    }
    
    .page-title span {
        font-size: 1.8rem !important;
    }
    
    .page-description {
        font-size: 1rem !important;
        padding: 0 20px !important;
    }
    
    .museums-search-section {
        padding: 20px 15px;
    }
    
    .search-container {
        max-width: 100%;
        padding: 0;
    }
    
    .search-input {
        font-size: 16px;
        padding: 12px 16px;
    }
    
    .search-button {
        padding: 12px 16px;
    }
    
    .museums-listing {
        padding: 0 15px;
    }
    
    .listings-header {
        flex-direction: column;
        gap: 15px;
        align-items: flex-start;
        margin-bottom: 25px;
    }
    
    .listings-count {
        font-size: 1rem;
    }
    
    .view-options {
        font-size: 0.9rem;
    }
    
    .view-options select {
        font-size: 0.9rem;
        padding: 8px 12px;
    }
    
    .museums-grid {
        grid-template-columns: 1fr;
        gap: 20px;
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
    
    .museum-meta {
        font-size: 0.85rem;
    }
    
    .museum-rating {
        font-size: 0.9rem;
    }
}

@media (max-width: 480px) {
    .page-header {
        padding: 80px 0 15px !important;
    }
    
    .page-title {
        font-size: 1.8rem !important;
        margin-bottom: 12px !important;
    }
    
    .page-description {
        font-size: 0.9rem !important;
        padding: 0 15px !important;
    }
    
    .museums-search-section {
        padding: 15px 10px;
    }
    
    .search-input {
        font-size: 14px;
        padding: 10px 12px;
    }
    
    .search-button {
        padding: 10px 12px;
    }
    
    .museums-listing {
        padding: 0 10px;
    }
    
    .listings-header {
        gap: 12px;
        margin-bottom: 20px;
    }
    
    .listings-count {
        font-size: 0.9rem;
    }
    
    .view-options {
        font-size: 0.85rem;
    }
    
    .view-options select {
        font-size: 0.85rem;
        padding: 6px 10px;
    }
    
    .museums-grid {
        gap: 15px;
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
    
    .museum-meta {
        font-size: 0.8rem;
    }
    
    .museum-rating {
        font-size: 0.85rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('museum-search');
    const museumsGrid = document.getElementById('museums-grid');
    const listingsCount = document.getElementById('listings-count');
    const sortOptions = document.getElementById('sort-options');
    const searchForm = document.getElementById('museums-search-form');
    
    let allMuseums = Array.from(document.querySelectorAll('.museum-card'));
    
    // Update count on load
    listingsCount.textContent = `${allMuseums.length} Art Museums Found`;
    
    // Search functionality
    function filterMuseums(searchTerm) {
        const filtered = allMuseums.filter(museum => {
            const title = museum.dataset.title || '';
            const description = museum.dataset.description || '';
            const searchLower = searchTerm.toLowerCase();
            
            return title.includes(searchLower) || description.includes(searchLower);
        });
        
        // Hide all museums
        allMuseums.forEach(museum => museum.style.display = 'none');
        
        // Show filtered museums
        filtered.forEach(museum => museum.style.display = 'block');
        
        // Update count
        listingsCount.textContent = `${filtered.length} Art Museums Found`;
        
        // Show no results message if needed
        if (filtered.length === 0) {
            showNoResults();
        } else {
            hideNoResults();
        }
    }
    
    function showNoResults() {
        let noResults = document.querySelector('.no-results');
        if (!noResults) {
            noResults = document.createElement('div');
            noResults.className = 'no-results';
            noResults.innerHTML = '<h3>No art museums found</h3><p>Try adjusting your search terms</p>';
            museumsGrid.appendChild(noResults);
        }
        noResults.style.display = 'block';
    }
    
    function hideNoResults() {
        const noResults = document.querySelector('.no-results');
        if (noResults) {
            noResults.style.display = 'none';
        }
    }
    
    // Real-time search
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.trim();
        if (searchTerm.length > 0) {
            filterMuseums(searchTerm);
        } else {
            // Show all museums
            allMuseums.forEach(museum => museum.style.display = 'block');
            listingsCount.textContent = `${allMuseums.length} Art Museums Found`;
            hideNoResults();
        }
    });
    
    // Search form submission
    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const searchTerm = searchInput.value.trim();
        if (searchTerm.length > 0) {
            filterMuseums(searchTerm);
        }
    });
    
    // Sort functionality
    sortOptions.addEventListener('change', function() {
        const sortBy = this.value;
        const museumsArray = Array.from(allMuseums);
        
        museumsArray.sort((a, b) => {
            switch(sortBy) {
                case 'title':
                    return a.querySelector('.museum-title a').textContent.localeCompare(b.querySelector('.museum-title a').textContent);
                case 'date':
                    return new Date(b.dataset.date) - new Date(a.dataset.date);
                case 'rating':
                    const ratingA = parseFloat(a.querySelector('.museum-rating')?.textContent?.match(/(\d+\.?\d*)/)?.[1] || 0);
                    const ratingB = parseFloat(b.querySelector('.museum-rating')?.textContent?.match(/(\d+\.?\d*)/)?.[1] || 0);
                    return ratingB - ratingA;
                default:
                    return 0;
            }
        });
        
        // Reorder in DOM
        museumsArray.forEach(museum => museumsGrid.appendChild(museum));
    });
});
</script>

<?php get_footer('reference'); ?>
