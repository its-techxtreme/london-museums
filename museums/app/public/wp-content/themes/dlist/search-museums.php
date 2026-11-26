<?php
/**
 * Museum Search Functionality
 * Handles AJAX search for museums
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// AJAX handler for search suggestions
add_action('wp_ajax_get_search_suggestions', 'get_search_suggestions');
add_action('wp_ajax_nopriv_get_search_suggestions', 'get_search_suggestions');

function get_search_suggestions() {
    $search_term = sanitize_text_field($_POST['search_term']);
    
    if (empty($search_term)) {
        wp_die();
    }
    
    $museums = get_posts(array(
        'post_type' => 'at_biz_dir',
        'posts_per_page' => 5,
        's' => $search_term,
        'post_status' => 'publish'
    ));
    
    $suggestions = array();
    
    foreach ($museums as $museum) {
        $suggestions[] = array(
            'title' => $museum->post_title,
            'url' => get_permalink($museum->ID),
            'excerpt' => wp_trim_words($museum->post_excerpt, 15)
        );
    }
    
    wp_send_json($suggestions);
}

// AJAX handler for search results
add_action('wp_ajax_search_museums', 'search_museums');
add_action('wp_ajax_nopriv_search_museums', 'search_museums');

function search_museums() {
    $search_term = sanitize_text_field($_POST['search_term']);
    
    if (empty($search_term)) {
        wp_die();
    }
    
    $museums = get_posts(array(
        'post_type' => 'at_biz_dir',
        'posts_per_page' => 12,
        's' => $search_term,
        'post_status' => 'publish'
    ));
    
    $results = array();
    
    foreach ($museums as $museum) {
        $hero_image = get_post_meta($museum->ID, '_hero_image_url', true);
        
        $results[] = array(
            'id' => $museum->ID,
            'title' => $museum->post_title,
            'url' => get_permalink($museum->ID),
            'excerpt' => wp_trim_words($museum->post_excerpt, 20),
            'image' => $hero_image ? $hero_image : '',
            'location' => get_post_meta($museum->ID, '_borough', true),
            'rating' => get_post_meta($museum->ID, '_google_rating', true)
        );
    }
    
    wp_send_json($results);
}
?>

