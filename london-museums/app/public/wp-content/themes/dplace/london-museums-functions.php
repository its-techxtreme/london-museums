<?php
/**
 * London Museums Custom Functions
 * Add this to the theme's functions.php file
 */

// Enqueue custom styles for London Museums
function london_museums_custom_styles() {
    wp_enqueue_style(
        'london-museums-custom',
        get_template_directory_uri() . '/assets/css/london-museums-custom.css',
        array(),
        '1.0.0'
    );
    
    // Enqueue Directorist customizations
    wp_enqueue_style(
        'london-museums-directorist',
        get_template_directory_uri() . '/assets/css/london-museums-directorist.css',
        array(),
        '1.0.0'
    );
}
add_action('wp_enqueue_scripts', 'london_museums_custom_styles');

// Add custom body classes for London Museums
function london_museums_body_classes($classes) {
    $classes[] = 'london-museums-site';
    
    if (is_post_type_archive('at_biz_dir') || is_tax('atbdp_listing_category') || is_tax('atbdp_listing_location')) {
        $classes[] = 'museums-archive';
    }
    
    if (is_singular('at_biz_dir')) {
        $classes[] = 'single-museum';
    }
    
    return $classes;
}
add_filter('body_class', 'london_museums_body_classes');

// Customize Directorist search form
function london_museums_search_form_fields($fields) {
    // Add placeholder text
    if (isset($fields['general']['search_text'])) {
        $fields['general']['search_text']['placeholder'] = 'Search museums, exhibitions, or locations...';
    }
    
    return $fields;
}
add_filter('directorist_search_form_fields', 'london_museums_search_form_fields');

// Add custom museum meta fields
function london_museums_listing_meta($post_id) {
    $opening_hours = get_post_meta($post_id, '_business_hours', true);
    $price = get_post_meta($post_id, '_price', true);
    $website = get_post_meta($post_id, '_website', true);
    $address = get_post_meta($post_id, '_address', true);
    
    echo '<div class="museum-meta-info">';
    
    if ($price) {
        $price_class = (strtolower($price) === 'free') ? 'museum-price-free' : 'museum-price-paid';
        echo '<span class="' . $price_class . '">' . esc_html($price) . '</span>';
    }
    
    if ($address) {
        echo '<div class="museum-address"><i class="fas fa-map-marker-alt"></i> ' . esc_html($address) . '</div>';
    }
    
    if ($website) {
        echo '<div class="museum-website"><a href="' . esc_url($website) . '" target="_blank" rel="noopener">Visit Website</a></div>';
    }
    
    echo '</div>';
}

// Customize listing card output
function london_museums_listing_card_content($content, $post_id) {
    $categories = wp_get_post_terms($post_id, 'atbdp_listing_category');
    
    if (!empty($categories)) {
        $category_name = $categories[0]->name;
        $content = '<div class="directorist-listing-category">' . esc_html($category_name) . '</div>' . $content;
    }
    
    return $content;
}
add_filter('directorist_listing_card_content', 'london_museums_listing_card_content', 10, 2);

// Add museum opening hours display
function london_museums_display_hours($post_id) {
    $hours = get_post_meta($post_id, '_business_hours', true);
    
    if ($hours) {
        echo '<div class="museum-hours">';
        echo '<h4>Opening Hours</h4>';
        echo '<p>Daily: 10:00 AM - 6:00 PM</p>';
        echo '<small>Hours may vary on holidays. Please check the museum website for current information.</small>';
        echo '</div>';
    }
}

// Add accessibility information
function london_museums_accessibility_info($post_id) {
    $wheelchair_access = get_post_meta($post_id, '_wheelchair_access', true);
    $hearing_loop = get_post_meta($post_id, '_hearing_loop', true);
    
    if ($wheelchair_access || $hearing_loop) {
        echo '<div class="accessibility-info">';
        echo '<h4>Accessibility</h4>';
        echo '<ul>';
        if ($wheelchair_access) echo '<li>Wheelchair accessible</li>';
        if ($hearing_loop) echo '<li>Hearing loop available</li>';
        echo '</ul>';
        echo '</div>';
    }
}

// Customize the listing single page
function london_museums_single_listing_content($content) {
    if (is_singular('at_biz_dir')) {
        global $post;
        
        ob_start();
        london_museums_listing_meta($post->ID);
        london_museums_display_hours($post->ID);
        london_museums_accessibility_info($post->ID);
        $custom_content = ob_get_clean();
        
        $content = $content . $custom_content;
    }
    
    return $content;
}
add_filter('the_content', 'london_museums_single_listing_content');

// Add custom excerpt length for museum listings
function london_museums_excerpt_length($length) {
    if (is_post_type_archive('at_biz_dir') || is_tax('atbdp_listing_category')) {
        return 20; // Show 20 words in excerpt
    }
    return $length;
}
add_filter('excerpt_length', 'london_museums_excerpt_length');

// Customize "Read More" text
function london_museums_excerpt_more($more) {
    if (is_post_type_archive('at_biz_dir') || is_tax('atbdp_listing_category')) {
        return '... <a href="' . get_permalink() . '" class="read-more">View Details</a>';
    }
    return $more;
}
add_filter('excerpt_more', 'london_museums_excerpt_more');

// Add schema markup for museums
function london_museums_schema_markup() {
    if (is_singular('at_biz_dir')) {
        global $post;
        
        $address = get_post_meta($post->ID, '_address', true);
        $website = get_post_meta($post->ID, '_website', true);
        $phone = get_post_meta($post->ID, '_phone', true);
        
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Museum',
            'name' => $post->post_title,
            'description' => wp_strip_all_tags($post->post_excerpt),
            'url' => get_permalink($post->ID),
        );
        
        if ($address) {
            $schema['address'] = array(
                '@type' => 'PostalAddress',
                'streetAddress' => $address
            );
        }
        
        if ($website) {
            $schema['sameAs'] = $website;
        }
        
        if ($phone) {
            $schema['telephone'] = $phone;
        }
        
        echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>';
    }
}
add_action('wp_head', 'london_museums_schema_markup');
?>
