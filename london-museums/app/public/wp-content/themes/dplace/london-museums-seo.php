<?php
/**
 * London Museums Lightweight SEO
 * Replaces heavy SEO plugins with essential functionality
 */

// Add essential SEO meta tags
function london_museums_seo_meta() {
    if (is_singular('at_biz_dir')) {
        global $post;
        
        $title = get_the_title() . ' - London Museums Directory';
        $description = wp_strip_all_tags(get_the_excerpt());
        if (empty($description)) {
            $description = 'Discover ' . get_the_title() . ' in London. Find museum details, opening hours, and visitor information.';
        }
        
        echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
        echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
        echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
        echo '<meta property="og:type" content="website">' . "\n";
        echo '<meta property="og:url" content="' . get_permalink() . '">' . "\n";
        echo '<meta name="twitter:card" content="summary">' . "\n";
        echo '<meta name="twitter:title" content="' . esc_attr($title) . '">' . "\n";
        echo '<meta name="twitter:description" content="' . esc_attr($description) . '">' . "\n";
    } elseif (is_home() || is_front_page()) {
        echo '<meta name="description" content="Discover the best museums in London. Your complete guide to art, history, science, and culture in London.">' . "\n";
        echo '<meta property="og:title" content="London Museums Directory - Discover the Best Museums in London">' . "\n";
        echo '<meta property="og:description" content="Discover the best museums in London. Your complete guide to art, history, science, and culture in London.">' . "\n";
        echo '<meta property="og:type" content="website">' . "\n";
        echo '<meta name="twitter:card" content="summary">' . "\n";
    }
}
add_action('wp_head', 'london_museums_seo_meta');

// Optimize page titles
function london_museums_page_title($title) {
    if (is_singular('at_biz_dir')) {
        return get_the_title() . ' - London Museums Directory';
    } elseif (is_tax('atbdp_listing_category')) {
        $term = get_queried_object();
        return $term->name . ' Museums in London - London Museums Directory';
    } elseif (is_tax('atbdp_listing_location')) {
        $term = get_queried_object();
        return 'Museums in ' . $term->name . ' - London Museums Directory';
    }
    return $title;
}
add_filter('wp_title', 'london_museums_page_title');

// Add structured data for museums
function london_museums_structured_data() {
    if (is_singular('at_biz_dir')) {
        global $post;
        
        $address = get_post_meta($post->ID, '_address', true);
        $phone = get_post_meta($post->ID, '_phone', true);
        $website = get_post_meta($post->ID, '_website', true);
        $price = get_post_meta($post->ID, '_price', true);
        
        $schema = array(
            '@context' => 'https://schema.org',
            '@type' => 'Museum',
            'name' => get_the_title(),
            'description' => wp_strip_all_tags(get_the_excerpt()),
            'url' => get_permalink(),
        );
        
        if ($address) {
            $schema['address'] = array(
                '@type' => 'PostalAddress',
                'streetAddress' => $address,
                'addressLocality' => 'London',
                'addressCountry' => 'GB'
            );
        }
        
        if ($phone) {
            $schema['telephone'] = $phone;
        }
        
        if ($website) {
            $schema['sameAs'] = $website;
        }
        
        if ($price) {
            $schema['offers'] = array(
                '@type' => 'Offer',
                'price' => $price === 'Free' ? '0' : $price,
                'priceCurrency' => 'GBP'
            );
        }
        
        echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>';
    }
}
add_action('wp_head', 'london_museums_structured_data');

// Add sitemap functionality
function london_museums_sitemap() {
    if (isset($_GET['sitemap']) && $_GET['sitemap'] === 'museums') {
        header('Content-Type: application/xml; charset=utf-8');
        
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        
        // Add homepage
        echo '<url>' . "\n";
        echo '<loc>' . home_url() . '</loc>' . "\n";
        echo '<lastmod>' . date('c') . '</lastmod>' . "\n";
        echo '<changefreq>daily</changefreq>' . "\n";
        echo '<priority>1.0</priority>' . "\n";
        echo '</url>' . "\n";
        
        // Add museum pages
        $museums = get_posts(array(
            'post_type' => 'at_biz_dir',
            'post_status' => 'publish',
            'numberposts' => -1
        ));
        
        foreach ($museums as $museum) {
            echo '<url>' . "\n";
            echo '<loc>' . get_permalink($museum->ID) . '</loc>' . "\n";
            echo '<lastmod>' . get_the_modified_date('c', $museum->ID) . '</lastmod>' . "\n";
            echo '<changefreq>weekly</changefreq>' . "\n";
            echo '<priority>0.8</priority>' . "\n";
            echo '</url>' . "\n";
        }
        
        echo '</urlset>';
        exit;
    }
}
add_action('init', 'london_museums_sitemap');

// Add robots.txt
function london_museums_robots_txt($output) {
    $output .= "\n# London Museums Directory\n";
    $output .= "Sitemap: " . home_url() . "/?sitemap=museums\n";
    return $output;
}
add_filter('robots_txt', 'london_museums_robots_txt');
?>

