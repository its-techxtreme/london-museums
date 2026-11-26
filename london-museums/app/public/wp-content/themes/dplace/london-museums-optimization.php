<?php
/**
 * London Museums Memory Optimization
 * Prevents memory issues and optimizes performance
 */

// Increase memory limit for this theme
if (!defined('WP_MEMORY_LIMIT')) {
    define('WP_MEMORY_LIMIT', '2048M');
}

// Optimize memory usage
function london_museums_memory_optimization() {
    // Increase memory limit
    ini_set('memory_limit', '2048M');
    
    // Optimize WordPress queries
    add_action('pre_get_posts', 'london_museums_optimize_queries');
    
    // Limit post revisions
    if (!defined('WP_POST_REVISIONS')) {
        define('WP_POST_REVISIONS', 3);
    }
    
    // Optimize autosave interval
    if (!defined('AUTOSAVE_INTERVAL')) {
        define('AUTOSAVE_INTERVAL', 300); // 5 minutes
    }
    
    // Disable unnecessary features that consume memory
    add_action('init', 'london_museums_disable_memory_hogs');
}

// Optimize database queries
function london_museums_optimize_queries($query) {
    if (!is_admin() && $query->is_main_query()) {
        // Limit posts per page for archive pages
        if (is_post_type_archive('at_biz_dir') || is_tax('atbdp_listing_category') || is_tax('atbdp_listing_location')) {
            $query->set('posts_per_page', 12);
        }
        
        // Optimize meta queries
        $query->set('no_found_rows', true);
        $query->set('update_post_meta_cache', false);
        $query->set('update_post_term_cache', false);
    }
}

// Disable memory-intensive features
function london_museums_disable_memory_hogs() {
    // Disable emoji scripts
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    
    // Disable embed scripts
    remove_action('wp_head', 'wp_oembed_add_discovery_links');
    remove_action('wp_head', 'wp_oembed_add_host_js');
    
    // Disable unnecessary admin bar styles
    add_theme_support('admin-bar', array('callback' => '__return_false'));
    
    // Optimize script loading
    add_action('wp_enqueue_scripts', 'london_museums_optimize_scripts', 20);
}

// Optimize script and style loading
function london_museums_optimize_scripts() {
    // Remove unnecessary scripts
    wp_dequeue_script('wp-embed');
    wp_dequeue_script('jquery-migrate');
    
    // Load jQuery only when needed
    if (!is_admin()) {
        wp_deregister_script('jquery');
        wp_register_script('jquery', includes_url('/js/jquery/jquery.min.js'), false, null, true);
        wp_enqueue_script('jquery');
    }
    
    // Optimize CSS loading
    add_action('wp_head', 'london_museums_critical_css', 1);
}

// Add critical CSS inline
function london_museums_critical_css() {
    echo '<style>
    /* Critical CSS for London Museums */
    .london-museums-site { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
    .atbdp-listing-card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .hero-section { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
    </style>';
}

// Optimize database queries for Directorist
function london_museums_optimize_directorist_queries() {
    // Cache expensive queries
    add_filter('directorist_cache_queries', '__return_true');
    
    // Optimize listing queries
    add_filter('atbdp_listing_query_args', function($args) {
        $args['no_found_rows'] = true;
        $args['update_post_meta_cache'] = false;
        $args['update_post_term_cache'] = false;
        return $args;
    });
}

// Add query caching
function london_museums_add_query_cache() {
    if (!is_admin()) {
        add_action('pre_get_posts', function($query) {
            if ($query->is_main_query() && (is_post_type_archive('at_biz_dir') || is_tax('atbdp_listing_category'))) {
                $query->set('cache_results', true);
            }
        });
    }
}

// Optimize images
function london_museums_optimize_images() {
    // Disable automatic image resizing
    add_filter('intermediate_image_sizes', function($sizes) {
        return array('medium', 'large'); // Only keep essential sizes
    });
    
    // Optimize image quality
    add_filter('jpeg_quality', function() { return 85; });
    add_filter('wp_editor_set_quality', function() { return 85; });
}

// Initialize optimizations
add_action('init', 'london_museums_memory_optimization');
add_action('init', 'london_museums_optimize_directorist_queries');
add_action('init', 'london_museums_add_query_cache');
add_action('init', 'london_museums_optimize_images');

// Add memory monitoring (for debugging)
function london_museums_memory_monitor() {
    if (defined('WP_DEBUG') && WP_DEBUG) {
        $memory_usage = memory_get_usage(true);
        $memory_limit = ini_get('memory_limit');
        $memory_limit_bytes = wp_convert_hr_to_bytes($memory_limit);
        $memory_percentage = ($memory_usage / $memory_limit_bytes) * 100;
        
        if ($memory_percentage > 80) {
            error_log("London Museums: High memory usage: " . round($memory_percentage, 2) . "%");
        }
    }
}
add_action('wp_footer', 'london_museums_memory_monitor');

// Optimize admin area
function london_museums_optimize_admin() {
    if (is_admin()) {
        // Disable unnecessary admin features
        remove_action('admin_init', 'wp_admin_bar_init');
        remove_action('admin_init', 'wp_admin_bar_init');
        
        // Optimize admin queries
        add_action('pre_get_posts', function($query) {
            if (is_admin() && $query->is_main_query()) {
                $query->set('posts_per_page', 20);
            }
        });
    }
}
add_action('admin_init', 'london_museums_optimize_admin');

// Add object caching support
function london_museums_object_cache() {
    if (!wp_using_ext_object_cache()) {
        // Use WordPress transients for caching
        add_filter('directorist_cache_key', function($key) {
            return 'london_museums_' . $key;
        });
    }
}
add_action('init', 'london_museums_object_cache');

// Optimize database
function london_museums_optimize_database() {
    // Clean up database periodically
    if (!wp_next_scheduled('london_museums_cleanup')) {
        wp_schedule_event(time(), 'daily', 'london_museums_cleanup');
    }
}

function london_museums_cleanup_database() {
    // Clean up expired transients
    global $wpdb;
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_%' AND option_value < UNIX_TIMESTAMP()");
    
    // Clean up spam comments
    wp_delete_comment_spam();
    
    // Clean up revisions
    $revisions = get_posts(array(
        'post_type' => 'revision',
        'numberposts' => -1,
        'post_status' => 'any'
    ));
    
    foreach ($revisions as $revision) {
        wp_delete_post($revision->ID, true);
    }
}

add_action('init', 'london_museums_optimize_database');
add_action('london_museums_cleanup', 'london_museums_cleanup_database');

// Elementor-specific optimizations
function london_museums_optimize_elementor() {
    // Disable Elementor animations to save memory
    add_action('elementor/frontend/after_enqueue_styles', function() {
        wp_add_inline_style('elementor-frontend', '
            .elementor-widget-container {
                animation: none !important;
                transition: none !important;
            }
        ');
    });
    
    // Disable Google Fonts loading
    add_filter('elementor/frontend/print_google_fonts', '__return_false');
    
    // Limit Elementor CSS
    add_filter('elementor/frontend/print_google_fonts', '__return_false');
    
    // Optimize Elementor queries
    add_filter('elementor/frontend/builder_content/before_print_css', function($post_id) {
        // Limit CSS generation
        return $post_id;
    });
}

// Initialize Elementor optimizations
if (class_exists('Elementor\Plugin')) {
    add_action('init', 'london_museums_optimize_elementor');
}

// Emergency memory management
function london_museums_emergency_memory_management() {
    $memory_usage = memory_get_usage(true);
    $memory_limit = wp_convert_hr_to_bytes(ini_get('memory_limit'));
    $memory_percentage = ($memory_usage / $memory_limit) * 100;
    
    if ($memory_percentage > 90) {
        // Force garbage collection
        if (function_exists('gc_collect_cycles')) {
            gc_collect_cycles();
        }
        
        // Clear WordPress object cache
        wp_cache_flush();
        
        // Log memory usage
        error_log("London Museums: Emergency memory management triggered. Usage: " . round($memory_percentage, 2) . "%");
    }
}
add_action('wp_footer', 'london_museums_emergency_memory_management');
?>
