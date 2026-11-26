<?php
/**
 * WP-CLI runnable: same logic as fix-arsenal-hero-image.php (no browser needed).
 * Usage: wp eval-file wp-content/themes/dlist/run-fix-arsenal-hero.php
 * Requires: run from WordPress root; WP-CLI loads WordPress.
 */
if (!defined('ABSPATH')) {
    die('Load this with: wp eval-file wp-content/themes/dlist/run-fix-arsenal-hero.php');
}

$listing_id = null;
$listings = get_posts(array(
    'post_type'   => 'at_biz_dir',
    'title'       => 'Arsenal Football Club Museum',
    'post_status' => 'any',
    'numberposts' => 1,
    'fields'      => 'ids',
));
if (!empty($listings)) {
    $listing_id = (int) $listings[0];
}

if (!$listing_id) {
    if (class_exists('WP_CLI')) {
        WP_CLI::error('No listing found with title "Arsenal Football Club Museum".');
    } else {
        echo "Error: No listing found.\n";
    }
    exit(1);
}

$attachment_id = null;
$titles = array('29. Arsenal Football Club Museum Hero Image', 'Arsenal Football Club Museum Hero Image');
foreach ($titles as $title) {
    $attachments = get_posts(array(
        'post_type'   => 'attachment',
        'title'      => $title,
        'post_status'=> 'inherit',
        'numberposts'=> 1,
        'fields'     => 'ids',
    ));
    if (!empty($attachments)) {
        $attachment_id = (int) $attachments[0];
        break;
    }
}

if (!$attachment_id) {
    global $wpdb;
    $like = $wpdb->esc_like('Arsenal-Football-Club-Museum-Hero-Image') . '%';
    $row = $wpdb->get_row($wpdb->prepare(
        "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s ORDER BY post_id DESC LIMIT 1",
        $like
    ));
    if ($row) {
        $attachment_id = (int) $row->post_id;
    }
}

if (!$attachment_id) {
    if (class_exists('WP_CLI')) {
        WP_CLI::error('No Media Library attachment found for Arsenal hero image.');
    } else {
        echo "Error: No Media Library attachment found.\n";
    }
    exit(1);
}

$url = wp_get_attachment_url($attachment_id);
if (empty($url)) {
    if (class_exists('WP_CLI')) {
        WP_CLI::error("Attachment {$attachment_id} has no URL (file may be missing).");
    } else {
        echo "Error: Attachment has no URL.\n";
    }
    exit(1);
}

$old = get_post_meta($listing_id, '_hero_image_url', true);
update_post_meta($listing_id, '_hero_image_url', $url);

if (class_exists('WP_CLI')) {
    WP_CLI::success("Updated listing {$listing_id} hero image.");
    WP_CLI::log("URL: {$url}");
    if (!empty($old) && $old !== $url) {
        WP_CLI::log("Previous: {$old}");
    }
} else {
    echo "Updated listing {$listing_id} hero image.\nURL: {$url}\n";
}
