<?php
/**
 * Advanced Museum Search Class
 */

if (!defined('ABSPATH')) {
    exit;
}

class LMD_Museum_Search {
    
    public function __construct() {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_search_scripts'));
        add_action('wp_ajax_advanced_museum_search', array($this, 'handle_advanced_search'));
        add_action('wp_ajax_nopriv_advanced_museum_search', array($this, 'handle_advanced_search'));
        add_shortcode('museum_search', array($this, 'search_shortcode'));
    }
    
    /**
     * Enqueue Search Scripts
     */
    public function enqueue_search_scripts() {
        if (is_post_type_archive('museum') || is_singular('museum')) {
            wp_enqueue_script('lmd-search', LMD_PLUGIN_URL . 'assets/search.js', array('jquery'), LMD_VERSION, true);
            wp_localize_script('lmd-search', 'lmd_search', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('lmd_search_nonce')
            ));
        }
    }
    
    /**
     * Search Shortcode
     */
    public function search_shortcode($atts) {
        $atts = shortcode_atts(array(
            'show_filters' => 'true',
            'results_per_page' => 12,
            'layout' => 'grid'
        ), $atts);
        
        ob_start();
        ?>
        <div class="lmd-advanced-search">
            <?php if ($atts['show_filters'] === 'true'): ?>
            <div class="lmd-search-filters">
                <form id="lmd-advanced-search-form" class="lmd-search-form">
                    <div class="lmd-search-row">
                        <div class="lmd-search-field">
                            <label for="search_query">Search Museums</label>
                            <input type="text" id="search_query" name="search_query" placeholder="Enter museum name or keyword...">
                        </div>
                        <div class="lmd-search-field">
                            <label for="search_category">Category</label>
                            <select id="search_category" name="search_category">
                                <option value="">All Categories</option>
                                <?php echo $this->get_category_options(); ?>
                            </select>
                        </div>
                        <div class="lmd-search-field">
                            <label for="search_borough">Borough</label>
                            <select id="search_borough" name="search_borough">
                                <option value="">All Boroughs</option>
                                <?php echo $this->get_borough_options(); ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="lmd-search-row">
                        <div class="lmd-search-field">
                            <label for="search_free_entry">Entry Type</label>
                            <select id="search_free_entry" name="search_free_entry">
                                <option value="">All</option>
                                <option value="Yes">Free Entry</option>
                                <option value="No">Paid Entry</option>
                            </select>
                        </div>
                        <div class="lmd-search-field">
                            <label for="search_accessibility">Accessibility</label>
                            <select id="search_accessibility" name="search_accessibility">
                                <option value="">All</option>
                                <option value="wheelchair">Wheelchair Access</option>
                                <option value="hearing_loop">Hearing Loop</option>
                                <option value="baby_changing">Baby Changing</option>
                            </select>
                        </div>
                        <div class="lmd-search-field">
                            <label for="search_facilities">Facilities</label>
                            <select id="search_facilities" name="search_facilities">
                                <option value="">All</option>
                                <option value="cafe">Café</option>
                                <option value="outdoor_space">Outdoor Space</option>
                                <option value="kids_exhibits">Kids Exhibits</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="lmd-search-actions">
                        <button type="submit" class="lmd-btn lmd-btn-primary">Search Museums</button>
                        <button type="button" id="lmd-clear-search" class="lmd-btn lmd-btn-secondary">Clear All</button>
                    </div>
                </form>
            </div>
            <?php endif; ?>
            
            <div id="lmd-search-results" class="lmd-search-results">
                <div class="lmd-search-loading" style="display: none;">
                    <div class="lmd-spinner"></div>
                    <p>Searching museums...</p>
                </div>
                <div id="lmd-search-results-content"></div>
            </div>
        </div>
        
        <style>
        .lmd-advanced-search {
            margin: 20px 0;
        }
        .lmd-search-filters {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        .lmd-search-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .lmd-search-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        .lmd-search-field {
            display: flex;
            flex-direction: column;
        }
        .lmd-search-field label {
            font-weight: 600;
            margin-bottom: 5px;
            color: #2c3e50;
        }
        .lmd-search-field input,
        .lmd-search-field select {
            padding: 10px;
            border: 2px solid #dee2e6;
            border-radius: 6px;
            font-size: 1rem;
            background: white;
        }
        .lmd-search-field input:focus,
        .lmd-search-field select:focus {
            outline: none;
            border-color: #3498db;
        }
        .lmd-search-actions {
            display: flex;
            gap: 15px;
            justify-content: center;
        }
        .lmd-search-loading {
            text-align: center;
            padding: 40px;
        }
        .lmd-search-loading .lmd-spinner {
            margin: 0 auto 15px;
        }
        @media (max-width: 768px) {
            .lmd-search-row {
                grid-template-columns: 1fr;
            }
            .lmd-search-actions {
                flex-direction: column;
            }
        }
        </style>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Get Category Options
     */
    private function get_category_options() {
        $categories = get_posts(array(
            'post_type' => 'museum',
            'posts_per_page' => -1,
            'meta_key' => '_museum_category',
            'meta_query' => array(
                array(
                    'key' => '_museum_category',
                    'value' => '',
                    'compare' => '!='
                )
            )
        ));
        
        $unique_categories = array();
        foreach ($categories as $museum) {
            $category = get_post_meta($museum->ID, '_museum_category', true);
            if ($category && !in_array($category, $unique_categories)) {
                $unique_categories[] = $category;
            }
        }
        
        $options = '';
        foreach ($unique_categories as $category) {
            $options .= '<option value="' . esc_attr($category) . '">' . esc_html($category) . '</option>';
        }
        
        return $options;
    }
    
    /**
     * Get Borough Options
     */
    private function get_borough_options() {
        $boroughs = get_posts(array(
            'post_type' => 'museum',
            'posts_per_page' => -1,
            'meta_key' => '_museum_borough',
            'meta_query' => array(
                array(
                    'key' => '_museum_borough',
                    'value' => '',
                    'compare' => '!='
                )
            )
        ));
        
        $unique_boroughs = array();
        foreach ($boroughs as $museum) {
            $borough = get_post_meta($museum->ID, '_museum_borough', true);
            if ($borough && !in_array($borough, $unique_boroughs)) {
                $unique_boroughs[] = $borough;
            }
        }
        
        $options = '';
        foreach ($unique_boroughs as $borough) {
            $options .= '<option value="' . esc_attr($borough) . '">' . esc_html($borough) . '</option>';
        }
        
        return $options;
    }
    
    /**
     * Handle Advanced Search
     */
    public function handle_advanced_search() {
        check_ajax_referer('lmd_search_nonce', 'nonce');
        
        $search_query = sanitize_text_field($_POST['search_query'] ?? '');
        $category = sanitize_text_field($_POST['search_category'] ?? '');
        $borough = sanitize_text_field($_POST['search_borough'] ?? '');
        $free_entry = sanitize_text_field($_POST['search_free_entry'] ?? '');
        $accessibility = sanitize_text_field($_POST['search_accessibility'] ?? '');
        $facilities = sanitize_text_field($_POST['search_facilities'] ?? '');
        
        $args = array(
            'post_type' => 'museum',
            'posts_per_page' => 12,
            'post_status' => 'publish',
            'meta_query' => array('relation' => 'AND')
        );
        
        // Text search
        if (!empty($search_query)) {
            $args['s'] = $search_query;
        }
        
        // Category filter
        if (!empty($category)) {
            $args['meta_query'][] = array(
                'key' => '_museum_category',
                'value' => $category,
                'compare' => 'LIKE'
            );
        }
        
        // Borough filter
        if (!empty($borough)) {
            $args['meta_query'][] = array(
                'key' => '_museum_borough',
                'value' => $borough,
                'compare' => 'LIKE'
            );
        }
        
        // Free entry filter
        if (!empty($free_entry)) {
            $args['meta_query'][] = array(
                'key' => '_museum_free_entry',
                'value' => $free_entry,
                'compare' => '='
            );
        }
        
        // Accessibility filter
        if (!empty($accessibility)) {
            $args['meta_query'][] = array(
                'key' => '_museum_' . $accessibility,
                'value' => 'Yes',
                'compare' => '='
            );
        }
        
        // Facilities filter
        if (!empty($facilities)) {
            if ($facilities === 'cafe') {
                $args['meta_query'][] = array(
                    'key' => '_museum_cafe_on_site',
                    'value' => 'Yes',
                    'compare' => '='
                );
            } elseif ($facilities === 'outdoor_space') {
                $args['meta_query'][] = array(
                    'key' => '_museum_outdoor_space',
                    'value' => 'Yes',
                    'compare' => '='
                );
            } elseif ($facilities === 'kids_exhibits') {
                $args['meta_query'][] = array(
                    'key' => '_museum_kids_exhibits',
                    'value' => 'Yes',
                    'compare' => '='
                );
            }
        }
        
        $museums = new WP_Query($args);
        
        ob_start();
        if ($museums->have_posts()) {
            echo '<div class="lmd-museums-grid">';
            while ($museums->have_posts()) {
                $museums->the_post();
                include LMD_PLUGIN_PATH . 'templates/museum-card.php';
            }
            echo '</div>';
            
            echo '<div class="lmd-search-summary">';
            echo '<p>Found ' . $museums->found_posts . ' museum(s) matching your criteria.</p>';
            echo '</div>';
        } else {
            echo '<div class="lmd-no-results">';
            echo '<h3>No museums found</h3>';
            echo '<p>Try adjusting your search criteria or browse all museums.</p>';
            echo '</div>';
        }
        
        wp_reset_postdata();
        $content = ob_get_clean();
        
        wp_send_json_success($content);
    }
}

new LMD_Museum_Search();