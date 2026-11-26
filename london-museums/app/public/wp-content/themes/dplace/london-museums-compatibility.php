<?php
/**
 * London Museums Compatibility Functions
 * Fixes theme compatibility issues
 */

// Define ATBDP_VERSION if not defined (for addonskit compatibility)
if (!defined('ATBDP_VERSION')) {
    define('ATBDP_VERSION', '7.0.0');
}

// Prevent fatal errors when Directorist functions don't exist
if (!function_exists('atbdp_is_page')) {
    function atbdp_is_page($page_type = '') {
        return false;
    }
}

if (!function_exists('get_directorist_option')) {
    function get_directorist_option($option_name, $default = '') {
        return $default;
    }
}

if (!function_exists('directorist_icon')) {
    function directorist_icon($icon_class, $echo = true, $additional_class = '') {
        $output = '<i class="' . esc_attr($icon_class) . ' ' . esc_attr($additional_class) . '"></i>';
        if ($echo) {
            echo $output;
        } else {
            return $output;
        }
    }
}

// Add compatibility for London Museums
function london_museums_theme_compatibility() {
    // Remove problematic theme hooks that depend on Directorist
    remove_all_actions('wp_enqueue_scripts');
    
    // Re-add essential WordPress scripts
    add_action('wp_enqueue_scripts', function() {
        // Enqueue WordPress default styles and scripts
        wp_enqueue_style('theme-style', get_stylesheet_uri());
        wp_enqueue_script('jquery');
        
        // Add our custom London Museums styles
        wp_add_inline_style('theme-style', '
        /* London Museums Custom Theme Styles */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            line-height: 1.6;
            color: #1f2937;
            margin: 0;
            padding: 0;
        }
        
        .site-header {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .site-branding {
            text-align: center;
        }
        
        .site-branding a {
            font-size: 1.5rem;
            font-weight: 700;
            color: #dc2626;
            text-decoration: none;
        }
        
        .site-content {
            min-height: 60vh;
        }
        
        .site-footer {
            background: #1f2937;
            color: white;
            padding: 2rem 0;
            text-align: center;
            margin-top: 4rem;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }
        
        /* Override any conflicting theme styles */
        .london-museums-site * {
            box-sizing: border-box;
        }
        ');
    });
}

// Initialize compatibility
add_action('init', 'london_museums_theme_compatibility', 1);

// Override theme header if needed
function london_museums_custom_header() {
    ?>
    <header class="site-header">
        <div class="container">
            <div class="site-branding">
                <a href="<?php echo home_url('/'); ?>">
                    🏛️ London Museums
                </a>
            </div>
        </div>
    </header>
    <?php
}

// Override theme footer if needed
function london_museums_custom_footer() {
    ?>
    <footer class="site-footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> London Museums Directory. Discover the best museums in London.</p>
        </div>
    </footer>
    <?php
}

// Clean up any problematic theme functions
remove_all_actions('wp_head');
add_action('wp_head', 'wp_head');

// Ensure clean output
ob_start();
?>
