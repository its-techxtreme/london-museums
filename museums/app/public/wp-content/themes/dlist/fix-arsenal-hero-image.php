<?php
/**
 * One-time fix: Set Arsenal Football Club Museum listing hero image from WP Media.
 * Finds the attachment by title or filename (works after re-upload with same name).
 *
 * Run once: visit /wp-admin/?fix_arsenal_hero=1 while logged in as Administrator.
 * Safe: requires manage_options; only updates the one listing's _hero_image_url.
 */

if (!defined('ABSPATH')) {
    exit;
}

add_action('admin_init', 'london_museums_fix_arsenal_hero_image');

function london_museums_fix_arsenal_hero_image() {
    if (!isset($_GET['fix_arsenal_hero']) || $_GET['fix_arsenal_hero'] !== '1') {
        return;
    }
    if (!current_user_can('manage_options')) {
        wp_die('Unauthorized.');
    }

    $report = array();
    $report[] = '<h2>Arsenal Hero Image Fix</h2>';

    // 1) Find the Arsenal listing (at_biz_dir)
    $listings = get_posts(array(
        'post_type'      => 'at_biz_dir',
        'title'          => 'Arsenal Football Club Museum',
        'post_status'    => 'any',
        'numberposts'    => 1,
        'fields'         => 'ids',
    ));

    if (empty($listings)) {
        $report[] = '<p style="color:red;">No listing found with title "Arsenal Football Club Museum".</p>';
        london_museums_fix_arsenal_hero_output($report);
        return;
    }

    $listing_id = (int) $listings[0];
    $report[] = '<p>Found listing ID: ' . $listing_id . '</p>';

    // 2) Find attachment by title (current or common names)
    $attachment_id = null;
    $titles = array(
        '29. Arsenal Football Club Museum Hero Image',
        'Arsenal Football Club Museum Hero Image',
    );
    foreach ($titles as $title) {
        $attachments = get_posts(array(
            'post_type'      => 'attachment',
            'title'          => $title,
            'post_status'    => 'inherit',
            'numberposts'    => 1,
            'fields'         => 'ids',
        ));
        if (!empty($attachments)) {
            $attachment_id = (int) $attachments[0];
            $report[] = '<p>Found attachment by title "' . esc_html($title) . '" (ID: ' . $attachment_id . ').</p>';
            break;
        }
    }

    // 3) If not found by title, find by _wp_attached_file containing the filename
    if (!$attachment_id) {
        global $wpdb;
        $like = $wpdb->esc_like('Arsenal-Football-Club-Museum-Hero-Image') . '%';
        $row = $wpdb->get_row($wpdb->prepare(
            "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attached_file' AND meta_value LIKE %s ORDER BY post_id DESC LIMIT 1",
            $like
        ));
        if ($row) {
            $attachment_id = (int) $row->post_id;
            $report[] = '<p>Found attachment by filename (ID: ' . $attachment_id . ').</p>';
        }
    }

    if (!$attachment_id) {
        $report[] = '<p style="color:red;">No Media Library attachment found for Arsenal hero image. Upload an image (e.g. "29. Arsenal Football Club Museum Hero Image"), then run this fix again.</p>';
        london_museums_fix_arsenal_hero_output($report);
        return;
    }

    $url = wp_get_attachment_url($attachment_id);
    if (empty($url)) {
        $report[] = '<p style="color:red;">Attachment ' . $attachment_id . ' has no URL (file may be missing). Re-upload the image in Media Library, then run this fix again.</p>';
        london_museums_fix_arsenal_hero_output($report);
        return;
    }

    $old_url = get_post_meta($listing_id, '_hero_image_url', true);
    update_post_meta($listing_id, '_hero_image_url', $url);

    $report[] = '<p style="color:green;"><strong>Updated.</strong> Hero image set to:</p><p><code>' . esc_html($url) . '</code></p>';
    if (!empty($old_url) && $old_url !== $url) {
        $report[] = '<p><small>Previous value: <code>' . esc_html($old_url) . '</code></small></p>';
    }
    $report[] = '<p><a href="' . esc_url(admin_url('edit.php?post_type=at_biz_dir')) . '">Back to Listings</a> &nbsp;|&nbsp; <a href="' . esc_url(home_url('/')) . '">View site</a></p>';

    london_museums_fix_arsenal_hero_output($report);
    exit;
}

function london_museums_fix_arsenal_hero_output($report) {
    if (!headers_sent()) {
        header('Content-Type: text/html; charset=utf-8');
    }
    echo '<!DOCTYPE html><html><head><meta charset="utf-8"><title>Arsenal hero fix</title></head><body style="font-family:sans-serif; padding: 2rem;">';
    echo implode("\n", $report);
    echo '</body></html>';
}
