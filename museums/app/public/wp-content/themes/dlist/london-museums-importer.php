<?php
/**
 * London Museums Data Importer
 * 
 * This script imports museum data from CSV into WordPress/Directorist
 * 
 * Usage: Add ?import_museums=1 to any page URL to trigger import
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Import museums from CSV file
 */
function london_museums_import_from_csv() {
    // Check if import is requested and user has permission
    if (!isset($_GET['import_museums']) || !current_user_can('manage_options')) {
        return;
    }
    
    $csv_file = get_template_directory() . '/../London Museums data.csv';
    
    if (!file_exists($csv_file)) {
        wp_die('CSV file not found: ' . $csv_file);
    }
    
    $handle = fopen($csv_file, 'r');
    if (!$handle) {
        wp_die('Could not open CSV file');
    }
    
    $imported_count = 0;
    $skipped_count = 0;
    
    // Skip header row
    fgetcsv($handle);
    
    while (($data = fgetcsv($handle)) !== FALSE) {
        if (count($data) < 5) continue; // Skip incomplete rows
        
        $museum_name = sanitize_text_field($data[0]);
        if (empty($museum_name)) continue;
        
        // Check if museum already exists
        $existing = get_posts(array(
            'post_type' => 'at_biz_dir',
            'title' => $museum_name,
            'post_status' => 'any',
            'numberposts' => 1
        ));
        
        if (!empty($existing)) {
            $skipped_count++;
            continue;
        }
        
        // Create new museum post
        $post_data = array(
            'post_title' => $museum_name,
            'post_type' => 'at_biz_dir',
            'post_status' => 'publish',
            'post_content' => !empty($data[1]) ? sanitize_textarea_field($data[1]) : ''
        );
        
        $post_id = wp_insert_post($post_data);
        
        if ($post_id && !is_wp_error($post_id)) {
            // Add meta fields
            $meta_fields = array(
                '_address' => $data[2] ?? '',
                '_city' => $data[3] ?? '',
                '_postcode' => $data[4] ?? '',
                '_borough' => $data[5] ?? '',
                '_latitude' => $data[6] ?? '',
                '_longitude' => $data[7] ?? '',
                '_opening_hours' => $data[8] ?? '',
                '_free_entry' => $data[9] ?? '',
                '_adult_price' => $data[10] ?? '',
                '_child_price' => $data[11] ?? '',
                '_senior_student_price' => $data[12] ?? '',
                '_family_ticket_price' => $data[13] ?? '',
                '_official_website' => $data[14] ?? '',
                '_instagram_link' => $data[15] ?? '',
                '_youtube_video_link' => $data[16] ?? '',
                '_hero_image_url' => $data[17] ?? '',
                '_interior_image_url' => $data[18] ?? '',
                '_top_exhibit_image_1' => $data[19] ?? '',
                '_top_exhibit_image_2' => $data[20] ?? ''
            );
            
            foreach ($meta_fields as $key => $value) {
                if (!empty($value)) {
                    update_post_meta($post_id, $key, sanitize_text_field($value));
                }
            }
            
            $imported_count++;
        }
    }
    
    fclose($handle);
    
    echo "<div class='notice notice-success'><p>Import completed! Imported: {$imported_count} museums, Skipped: {$skipped_count} museums</p></div>";
}

// Hook the import function
add_action('init', 'london_museums_import_from_csv');

/**
 * Add import menu to admin
 */
function london_museums_add_import_menu() {
    add_management_page(
        'Import Museums',
        'Import Museums',
        'manage_options',
        'import-museums',
        'london_museums_import_page'
    );
}
add_action('admin_menu', 'london_museums_add_import_menu');

/**
 * Import page callback
 */
function london_museums_import_page() {
    if (isset($_POST['import_museums'])) {
        london_museums_import_from_csv();
    }
    ?>
    <div class="wrap">
        <h1>Import Museums</h1>
        <p>Click the button below to import museums from the CSV file.</p>
        <form method="post">
            <?php wp_nonce_field('import_museums', 'import_nonce'); ?>
            <input type="submit" name="import_museums" class="button button-primary" value="Import Museums" />
        </form>
    </div>
    <?php
}
