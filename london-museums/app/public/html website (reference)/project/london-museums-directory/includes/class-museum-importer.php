<?php
/**
 * Museum Data Importer Class
 */

if (!defined('ABSPATH')) {
    exit;
}

class LMD_Museum_Importer {
    
    public function __construct() {
        add_action('admin_menu', array($this, 'add_import_page'));
        add_action('wp_ajax_import_museums_csv', array($this, 'handle_csv_import'));
    }
    
    /**
     * Add Import Page to Admin Menu
     */
    public function add_import_page() {
        add_submenu_page(
            'edit.php?post_type=museum',
            'Import Museums',
            'Import Data',
            'manage_options',
            'museum-import',
            array($this, 'import_page_callback')
        );
    }
    
    /**
     * Import Page HTML
     */
    public function import_page_callback() {
        ?>
        <div class="wrap">
            <h1>Import Museum Data</h1>
            <div class="lmd-import-container">
                <div class="lmd-import-section">
                    <h2>CSV Import</h2>
                    <p>Upload a CSV file with museum data. The CSV should match the field structure used by the plugin.</p>
                    
                    <form id="lmd-csv-import-form" enctype="multipart/form-data">
                        <?php wp_nonce_field('lmd_import_nonce', 'lmd_import_nonce'); ?>
                        <table class="form-table">
                            <tr>
                                <th><label for="csv_file">CSV File</label></th>
                                <td>
                                    <input type="file" id="csv_file" name="csv_file" accept=".csv" required>
                                    <p class="description">Select a CSV file containing museum data.</p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="update_existing">Update Existing</label></th>
                                <td>
                                    <input type="checkbox" id="update_existing" name="update_existing" value="1">
                                    <label for="update_existing">Update existing museums if they already exist</label>
                                </td>
                            </tr>
                        </table>
                        
                        <p class="submit">
                            <button type="submit" class="button button-primary">Import Museums</button>
                        </p>
                    </form>
                    
                    <div id="import-progress" style="display: none;">
                        <h3>Import Progress</h3>
                        <div class="progress-bar">
                            <div class="progress-fill"></div>
                        </div>
                        <div id="import-status"></div>
                    </div>
                </div>
                
                <div class="lmd-import-section">
                    <h2>Sample CSV Format</h2>
                    <p>Your CSV file should include the following columns:</p>
                    <div class="csv-sample">
                        <code>Museum Name,Alternative Names,Category,Short Description,Full Description,...</code>
                    </div>
                    <p><a href="<?php echo LMD_PLUGIN_URL; ?>assets/sample-museums.csv" download>Download Sample CSV</a></p>
                </div>
            </div>
        </div>
        
        <style>
        .lmd-import-container {
            max-width: 800px;
        }
        .lmd-import-section {
            background: #fff;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid #ccd0d4;
            box-shadow: 0 1px 1px rgba(0,0,0,.04);
        }
        .progress-bar {
            width: 100%;
            height: 20px;
            background: #f0f0f1;
            border-radius: 10px;
            overflow: hidden;
            margin: 10px 0;
        }
        .progress-fill {
            height: 100%;
            background: #00a32a;
            width: 0%;
            transition: width 0.3s ease;
        }
        .csv-sample {
            background: #f6f7f7;
            padding: 10px;
            border-left: 4px solid #72aee6;
            margin: 10px 0;
        }
        </style>
        
        <script>
        jQuery(document).ready(function($) {
            $('#lmd-csv-import-form').on('submit', function(e) {
                e.preventDefault();
                
                var formData = new FormData(this);
                formData.append('action', 'import_museums_csv');
                
                $('#import-progress').show();
                $('.progress-fill').css('width', '0%');
                $('#import-status').html('Starting import...');
                
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.success) {
                            $('.progress-fill').css('width', '100%');
                            $('#import-status').html('<strong>Import completed successfully!</strong><br>' + response.data.message);
                        } else {
                            $('#import-status').html('<strong>Import failed:</strong> ' + response.data);
                        }
                    },
                    error: function() {
                        $('#import-status').html('<strong>Import failed:</strong> Server error occurred.');
                    }
                });
            });
        });
        </script>
        <?php
    }
    
    /**
     * Handle CSV Import
     */
    public function handle_csv_import() {
        check_ajax_referer('lmd_import_nonce', 'lmd_import_nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die('Insufficient permissions');
        }
        
        if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            wp_send_json_error('No file uploaded or upload error occurred.');
        }
        
        $file = $_FILES['csv_file']['tmp_name'];
        $update_existing = isset($_POST['update_existing']) && $_POST['update_existing'] === '1';
        
        $imported = 0;
        $updated = 0;
        $errors = array();
        
        if (($handle = fopen($file, 'r')) !== FALSE) {
            $headers = fgetcsv($handle);
            
            while (($data = fgetcsv($handle)) !== FALSE) {
                $museum_data = array_combine($headers, $data);
                
                if (empty($museum_data['Museum Name'])) {
                    continue;
                }
                
                $result = $this->import_single_museum($museum_data, $update_existing);
                
                if ($result['success']) {
                    if ($result['updated']) {
                        $updated++;
                    } else {
                        $imported++;
                    }
                } else {
                    $errors[] = $result['error'];
                }
            }
            fclose($handle);
        }
        
        $message = sprintf(
            'Import completed: %d museums imported, %d updated.',
            $imported,
            $updated
        );
        
        if (!empty($errors)) {
            $message .= ' Errors: ' . implode(', ', array_slice($errors, 0, 5));
        }
        
        wp_send_json_success(array('message' => $message));
    }
    
    /**
     * Import Single Museum
     */
    private function import_single_museum($data, $update_existing = false) {
        $museum_name = sanitize_text_field($data['Museum Name']);
        
        // Check if museum already exists
        $existing = get_posts(array(
            'post_type' => 'museum',
            'title' => $museum_name,
            'post_status' => 'any',
            'numberposts' => 1
        ));
        
        if (!empty($existing) && !$update_existing) {
            return array('success' => false, 'error' => 'Museum already exists: ' . $museum_name);
        }
        
        $post_data = array(
            'post_title' => $museum_name,
            'post_content' => sanitize_textarea_field($data['Full Description'] ?? ''),
            'post_excerpt' => sanitize_textarea_field($data['Short Description'] ?? ''),
            'post_status' => 'publish',
            'post_type' => 'museum'
        );
        
        if (!empty($existing)) {
            $post_data['ID'] = $existing[0]->ID;
            $post_id = wp_update_post($post_data);
            $updated = true;
        } else {
            $post_id = wp_insert_post($post_data);
            $updated = false;
        }
        
        if (is_wp_error($post_id)) {
            return array('success' => false, 'error' => $post_id->get_error_message());
        }
        
        // Map CSV fields to meta fields
        $field_mapping = array(
            'Alternative Names' => 'alternative_names',
            'Category' => 'category',
            'Short Description' => 'short_description',
            'Full Description' => 'full_description',
            'Year Established' => 'year_established',
            'Public/Private' => 'public_private',
            'Size (sq m)' => 'size_sqm',
            'Official Website' => 'official_website',
            'Address Line 1' => 'address_line_1',
            'Address Line 2' => 'address_line_2',
            'City' => 'city',
            'Postcode' => 'postcode',
            'Borough' => 'borough',
            'Latitude' => 'latitude',
            'Longitude' => 'longitude',
            'Google Maps URL' => 'google_maps_url',
            'Nearest Tube Station(s)' => 'nearest_tube_stations',
            'Nearby Parking Options' => 'parking_options',
            'Opening Hours (Mon–Sun)' => 'opening_hours',
            'Closed Days' => 'closed_days',
            'Free Entry' => 'free_entry',
            'General Admission Price (Adult)' => 'adult_price',
            'Child Price' => 'child_price',
            'Senior/Student Price' => 'senior_student_price',
            'Family Ticket Price' => 'family_ticket_price',
            'Online Booking Required' => 'online_booking_required',
            'Tiquets.com Page' => 'tiquets_page',
            'Museum Booking Link' => 'booking_link',
            'Group Tours Available' => 'group_tours_available',
            'Tour Details' => 'tour_details',
            'Facilities' => 'facilities',
            'Accessibility Features' => 'accessibility_features',
            'Wheelchair Access' => 'wheelchair_access',
            'Hearing Loop' => 'hearing_loop',
            'Toilets' => 'toilets',
            'Baby Changing' => 'baby_changing',
            'Café on Site' => 'cafe_on_site',
            'Outdoor Space' => 'outdoor_space',
            'Age Suitability' => 'age_suitability',
            'School Trip Friendly' => 'school_trip_friendly',
            'Typical Visit Duration' => 'typical_visit_duration',
            'Peak Times' => 'peak_times',
            'Annual Visitors' => 'annual_visitors',
            'Current Exhibitions' => 'current_exhibitions',
            'Exhibition Dates' => 'exhibition_dates',
            'Permanent Highlights' => 'permanent_highlights',
            'Collection Type(s)' => 'collection_types',
            'Kids Exhibits' => 'kids_exhibits',
            'Virtual Tour Available' => 'virtual_tour_available',
            'Audio Guide App' => 'audio_guide_app',
            'Gallery Floor Plan URL' => 'gallery_floor_plan_url',
            'Hero Image URL' => 'hero_image_url',
            'Interior Image URL' => 'interior_image_url',
            'Top Exhibit Image 1' => 'top_exhibit_image_1',
            'Top Exhibit Image 2' => 'top_exhibit_image_2',
            'Instagram Link' => 'instagram_link',
            'YouTube Video Link' => 'youtube_video_link',
            'Google Rating' => 'google_rating',
            'Google Review Count' => 'google_review_count',
            'Most Common Review Words' => 'common_review_words',
            'Visitor Quote 1' => 'visitor_quote_1',
            'Visitor Quote 2' => 'visitor_quote_2',
            'London Pass Accepted' => 'london_pass_accepted',
            'National Art Pass Accepted' => 'national_art_pass_accepted',
            'Student/NHS Discounts' => 'student_nhs_discounts',
            'Upcoming Events' => 'upcoming_events',
            'Event Booking Link' => 'event_booking_link',
            'Educational Programs' => 'educational_programs',
            'School Workshops' => 'school_workshops',
            'Art Classes / Courses' => 'art_classes_courses',
            'SEO Title' => 'seo_title',
            'SEO Description' => 'seo_description',
            'Slug' => 'slug',
            'Tags' => 'tags'
        );
        
        // Save meta fields
        foreach ($field_mapping as $csv_field => $meta_field) {
            if (isset($data[$csv_field]) && !empty($data[$csv_field])) {
                update_post_meta($post_id, '_museum_' . $meta_field, sanitize_text_field($data[$csv_field]));
            }
        }
        
        return array('success' => true, 'updated' => $updated);
    }
}

new LMD_Museum_Importer();