<?php
/**
 * London Museums Essential Configuration
 * Minimal setup to ensure site works without memory issues
 */

// Set memory limits
ini_set('memory_limit', '4096M');

// Essential memory optimization only
function london_museums_essential_memory() {
    // Force garbage collection when needed
    register_shutdown_function(function() {
        if (function_exists('gc_collect_cycles')) {
            gc_collect_cycles();
        }
    });
}

// Essential query optimization only
function london_museums_essential_queries($query) {
    if (!is_admin() && $query->is_main_query()) {
        if (is_post_type_archive('at_biz_dir')) {
            $query->set('posts_per_page', 8);
            $query->set('no_found_rows', true);
        }
    }
}

// Essential script cleanup only
function london_museums_essential_scripts() {
    // Remove only the most memory-intensive scripts
    wp_dequeue_script('wp-embed');
    
    // Disable emoji scripts (memory hogs)
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
}

// Essential Elementor optimization
function london_museums_essential_elementor() {
    if (class_exists('Elementor\Plugin')) {
        // Disable Google Fonts only
        add_filter('elementor/frontend/print_google_fonts', '__return_false');
    }
}

// Initialize only essential optimizations
add_action('init', 'london_museums_essential_memory');
add_action('pre_get_posts', 'london_museums_essential_queries');
add_action('wp_enqueue_scripts', 'london_museums_essential_scripts', 999);
add_action('init', 'london_museums_essential_elementor');

// Emergency memory cleanup
function london_museums_emergency_cleanup() {
    $memory_usage = memory_get_usage(true);
    $memory_limit = wp_convert_hr_to_bytes(ini_get('memory_limit'));
    
    if ($memory_usage / $memory_limit > 0.95) {
        if (function_exists('gc_collect_cycles')) {
            gc_collect_cycles();
        }
        wp_cache_flush();
    }
}
add_action('wp_footer', 'london_museums_emergency_cleanup');
?>
