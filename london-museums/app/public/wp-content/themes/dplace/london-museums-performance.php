<?php
/**
 * London Museums Performance Optimization
 * Based on WordPress Performance Best Practices
 */

// 1. Object Caching
if (!wp_using_ext_object_cache()) {
    // Enable WordPress object cache
    wp_cache_init();
}

// 2. Database Optimization
function london_museums_performance_db_optimize() {
    global $wpdb;
    
    // Clean up database
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_%' AND option_value < UNIX_TIMESTAMP()");
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_%' AND option_value = ''");
    
    // Optimize database tables
    $tables = $wpdb->get_results("SHOW TABLES", ARRAY_N);
    foreach ($tables as $table) {
        $wpdb->query("OPTIMIZE TABLE {$table[0]}");
    }
}

// 3. Memory Management
function london_museums_performance_memory_management() {
    // Increase memory limit
    ini_set('memory_limit', '2048M');
    
    // Enable garbage collection
    if (function_exists('gc_enable')) {
        gc_enable();
    }
    
    // Force garbage collection on high memory usage
    add_action('wp_footer', function() {
        $memory_usage = memory_get_usage(true);
        $memory_limit = wp_convert_hr_to_bytes(ini_get('memory_limit'));
        
        if (($memory_usage / $memory_limit) > 0.8) {
            if (function_exists('gc_collect_cycles')) {
                gc_collect_cycles();
            }
            wp_cache_flush();
        }
    });
}

// 4. Query Optimization
function london_museums_performance_optimize_queries($query) {
    if (!is_admin() && $query->is_main_query()) {
        // Limit posts per page
        if (is_post_type_archive('at_biz_dir')) {
            $query->set('posts_per_page', 12);
        }
        
        // Disable unnecessary queries
        $query->set('no_found_rows', true);
        $query->set('update_post_meta_cache', false);
        $query->set('update_post_term_cache', false);
    }
}
add_action('pre_get_posts', 'london_museums_performance_optimize_queries');

// 5. Script Optimization
function london_museums_performance_optimize_scripts() {
    // Remove unnecessary scripts
    wp_dequeue_script('wp-embed');
    wp_dequeue_script('jquery-migrate');
    
    // Optimize jQuery loading
    if (!is_admin()) {
        wp_deregister_script('jquery');
        wp_register_script('jquery', includes_url('/js/jquery/jquery.min.js'), false, null, true);
        wp_enqueue_script('jquery');
    }
    
    // Defer non-critical scripts
    add_filter('script_loader_tag', function($tag, $handle) {
        if (strpos($handle, 'directorist') !== false || strpos($handle, 'elementor') !== false) {
            return str_replace('<script ', '<script defer ', $tag);
        }
        return $tag;
    }, 10, 2);
}

// 6. CSS Optimization
function london_museums_performance_optimize_css() {
    // Combine and minify CSS
    add_action('wp_head', function() {
        echo '<style>
        /* Critical CSS for London Museums */
        .london-museums-site { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        .atbdp-listing-card { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); transition: transform 0.3s; }
        .atbdp-listing-card:hover { transform: translateY(-5px); }
        .hero-section { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 4rem 2rem; text-align: center; }
        .hero-section h1 { font-size: 3rem; font-weight: 700; margin-bottom: 1rem; }
        </style>';
    }, 1);
}

// 7. Image Optimization
function london_museums_performance_optimize_images() {
    // Set image quality
    add_filter('jpeg_quality', function() { return 85; });
    add_filter('wp_editor_set_quality', function() { return 85; });
    
    // Disable unnecessary image sizes
    add_filter('intermediate_image_sizes', function($sizes) {
        return array('medium', 'large');
    });
    
    // Lazy loading for images
    add_filter('wp_get_attachment_image_attributes', function($attr) {
        $attr['loading'] = 'lazy';
        return $attr;
    });
}

// 8. Caching
function london_museums_performance_caching() {
    // Enable browser caching
    add_action('init', function() {
        if (!is_admin()) {
            header('Cache-Control: public, max-age=3600');
            header('Expires: ' . gmdate('D, d M Y H:i:s', time() + 3600) . ' GMT');
        }
    });
    
    // Cache API responses
    add_filter('directorist_cache_queries', '__return_true');
}

// 9. Disable Unnecessary Features
function london_museums_performance_disable_unnecessary() {
    // Disable emoji scripts
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    
    // Disable embed scripts
    remove_action('wp_head', 'wp_oembed_add_discovery_links');
    remove_action('wp_head', 'wp_oembed_add_host_js');
    
    // Disable XML-RPC
    add_filter('xmlrpc_enabled', '__return_false');
    
    // Disable pingbacks
    add_filter('xmlrpc_methods', function($methods) {
        unset($methods['pingback.ping']);
        return $methods;
    });
}

// 10. Elementor Optimization
function london_museums_performance_optimize_elementor() {
    if (class_exists('Elementor\Plugin')) {
        // Disable Elementor animations
        add_action('elementor/frontend/after_enqueue_styles', function() {
            wp_add_inline_style('elementor-frontend', '
                .elementor-widget-container { animation: none !important; }
                .elementor-animation-bounce,
                .elementor-animation-pulse,
                .elementor-animation-rubberBand,
                .elementor-animation-shake,
                .elementor-animation-swing,
                .elementor-animation-tada,
                .elementor-animation-wobble,
                .elementor-animation-jello { animation: none !important; }
            ');
        });
        
        // Disable Google Fonts
        add_filter('elementor/frontend/print_google_fonts', '__return_false');
        
        // Limit Elementor CSS
        add_filter('elementor/frontend/builder_content/before_print_css', function($post_id) {
            return $post_id;
        });
    }
}

// Initialize all optimizations
add_action('init', 'london_museums_performance_memory_management');
add_action('init', 'london_museums_performance_optimize_scripts');
add_action('init', 'london_museums_performance_optimize_css');
add_action('init', 'london_museums_performance_optimize_images');
add_action('init', 'london_museums_performance_caching');
add_action('init', 'london_museums_performance_disable_unnecessary');
add_action('init', 'london_museums_performance_optimize_elementor');

// Schedule database optimization
if (!wp_next_scheduled('london_museums_performance_db_optimize')) {
    wp_schedule_event(time(), 'daily', 'london_museums_performance_db_optimize');
}
add_action('london_museums_performance_db_optimize', 'london_museums_performance_db_optimize');

// Performance monitoring
function london_museums_performance_monitor() {
    if (defined('WP_DEBUG') && WP_DEBUG) {
        $memory_usage = memory_get_usage(true);
        $memory_limit = wp_convert_hr_to_bytes(ini_get('memory_limit'));
        $memory_percentage = ($memory_usage / $memory_limit) * 100;
        
        if ($memory_percentage > 80) {
            error_log("London Museums: High memory usage: " . round($memory_percentage, 2) . "%");
        }
        
        // Log slow queries
        add_filter('log_query_custom_data', function($query_data, $query) {
            if ($query['duration'] > 1) {
                error_log("London Museums: Slow query detected: " . $query['query']);
            }
            return $query_data;
        }, 10, 2);
    }
}
add_action('wp_footer', 'london_museums_performance_monitor');
?>
