<?php
/**
 * London Museums Ultimate Memory Fix
 * Based on WordPress Performance Best Practices
 */

// 1. Set maximum memory limits
ini_set('memory_limit', '8192M'); // 8GB
ini_set('max_execution_time', 300); // 5 minutes

// 2. Disable problematic WordPress features
function london_museums_disable_memory_hogs() {
    // Disable WordPress heartbeat (major memory saver)
    wp_deregister_script('heartbeat');
    
    // Disable WordPress emoji scripts
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('admin_print_styles', 'print_emoji_styles');
    
    // Disable WordPress embeds
    remove_action('wp_head', 'wp_oembed_add_discovery_links');
    remove_action('wp_head', 'wp_oembed_add_host_js');
    
    // Disable XML-RPC
    add_filter('xmlrpc_enabled', '__return_false');
    
    // Disable pingbacks
    add_filter('xmlrpc_methods', function($methods) {
        unset($methods['pingback.ping']);
        return $methods;
    });
    
    // Disable WordPress REST API for non-logged users
    add_filter('rest_authentication_errors', function($result) {
        if (!is_user_logged_in()) {
            return new WP_Error('rest_not_logged_in', 'You are not currently logged in.', array('status' => 401));
        }
        return $result;
    });
}

// 3. Optimize database queries
function london_museums_optimize_queries($query) {
    if (!is_admin() && $query->is_main_query()) {
        // Limit posts per page
        if (is_post_type_archive('at_biz_dir')) {
            $query->set('posts_per_page', 6);
        }
        
        // Disable unnecessary queries
        $query->set('no_found_rows', true);
        $query->set('update_post_meta_cache', false);
        $query->set('update_post_term_cache', false);
        $query->set('cache_results', true);
    }
}

// 4. Optimize scripts and styles
function london_museums_optimize_assets() {
    // Remove unnecessary scripts
    wp_dequeue_script('wp-embed');
    wp_dequeue_script('jquery-migrate');
    wp_dequeue_script('heartbeat');
    
    // Optimize jQuery loading
    if (!is_admin()) {
        wp_deregister_script('jquery');
        wp_register_script('jquery', includes_url('/js/jquery/jquery.min.js'), false, null, true);
        wp_enqueue_script('jquery');
    }
    
    // Defer non-critical scripts
    add_filter('script_loader_tag', function($tag, $handle) {
        if (strpos($handle, 'directorist') !== false) {
            return str_replace('<script ', '<script defer ', $tag);
        }
        return $tag;
    }, 10, 2);
}

// 5. Optimize images
function london_museums_optimize_images() {
    // Set image quality
    add_filter('jpeg_quality', function() { return 80; });
    add_filter('wp_editor_set_quality', function() { return 80; });
    
    // Disable unnecessary image sizes
    add_filter('intermediate_image_sizes', function($sizes) {
        return array('medium'); // Only keep medium size
    });
    
    // Lazy loading
    add_filter('wp_get_attachment_image_attributes', function($attr) {
        $attr['loading'] = 'lazy';
        return $attr;
    });
}

// 6. Optimize database
function london_museums_optimize_database() {
    global $wpdb;
    
    // Clean up transients
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_%' AND option_value < UNIX_TIMESTAMP()");
    $wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_%' AND option_value = ''");
    
    // Clean up revisions
    $wpdb->query("DELETE FROM {$wpdb->posts} WHERE post_type = 'revision'");
    
    // Clean up spam comments
    wp_delete_comment_spam();
}

// 7. Emergency memory management
function london_museums_emergency_memory() {
    $memory_usage = memory_get_usage(true);
    $memory_limit = wp_convert_hr_to_bytes(ini_get('memory_limit'));
    
    if ($memory_usage / $memory_limit > 0.7) {
        // Force garbage collection
        if (function_exists('gc_collect_cycles')) {
            gc_collect_cycles();
        }
        
        // Clear WordPress cache
        wp_cache_flush();
        
        // Clear object cache
        if (function_exists('wp_cache_delete')) {
            wp_cache_delete('alloptions', 'options');
        }
    }
}

// 8. Optimize Directorist specifically
function london_museums_optimize_directorist() {
    if (class_exists('Directorist_Base')) {
        // Disable Directorist animations
        add_action('wp_head', function() {
            echo '<style>
            .atbdp-listing-card { animation: none !important; }
            .elementor-widget-container { animation: none !important; }
            </style>';
        });
        
        // Optimize Directorist queries
        add_filter('directorist_cache_queries', '__return_true');
        
        // Limit Directorist listings
        add_filter('atbdp_listing_query_args', function($args) {
            $args['posts_per_page'] = 6;
            $args['no_found_rows'] = true;
            return $args;
        });
    }
}

// 9. Disable unnecessary WordPress features
function london_museums_disable_unnecessary() {
    // Disable WordPress admin bar
    add_filter('show_admin_bar', '__return_false');
    
    // Disable WordPress version in head
    remove_action('wp_head', 'wp_generator');
    
    // Disable WordPress shortlink
    remove_action('wp_head', 'wp_shortlink_wp_head');
    
    // Disable WordPress RSD link
    remove_action('wp_head', 'rsd_link');
    
    // Disable WordPress wlwmanifest link
    remove_action('wp_head', 'wlwmanifest_link');
}

// 10. Initialize all optimizations
add_action('init', 'london_museums_disable_memory_hogs', 1);
add_action('pre_get_posts', 'london_museums_optimize_queries');
add_action('wp_enqueue_scripts', 'london_museums_optimize_assets', 999);
add_action('init', 'london_museums_optimize_images');
add_action('init', 'london_museums_optimize_directorist');
add_action('init', 'london_museums_disable_unnecessary');
add_action('wp_footer', 'london_museums_emergency_memory');

// 11. Schedule database cleanup
if (!wp_next_scheduled('london_museums_db_cleanup')) {
    wp_schedule_event(time(), 'daily', 'london_museums_db_cleanup');
}
add_action('london_museums_db_cleanup', 'london_museums_optimize_database');

// 12. Add memory monitoring
function london_museums_memory_monitor() {
    $memory_usage = memory_get_usage(true);
    $memory_limit = wp_convert_hr_to_bytes(ini_get('memory_limit'));
    $percentage = ($memory_usage / $memory_limit) * 100;
    
    if ($percentage > 90) {
        error_log("London Museums: Critical memory usage: " . round($percentage, 2) . "%");
        
        // Emergency cleanup
        if (function_exists('gc_collect_cycles')) {
            gc_collect_cycles();
        }
        wp_cache_flush();
    }
}
add_action('shutdown', 'london_museums_memory_monitor');
?>
