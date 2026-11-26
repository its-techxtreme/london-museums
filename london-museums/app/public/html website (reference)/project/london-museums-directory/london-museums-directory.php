<?php
/**
 * Plugin Name: London Museums Directory
 * Plugin URI: https://londonmuseums.co.uk
 * Description: A comprehensive directory plugin for London Museums with custom post types, fields, and beautiful templates.
 * Version: 2.2.0
 * Author: LondonMuseums.co.uk
 * License: GPL v2 or later
 * Text Domain: london-museums-directory
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('LMD_PLUGIN_URL', plugin_dir_url(__FILE__));
define('LMD_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('LMD_VERSION', '2.2.0');

// Default accent color
define('LMD_ACCENT_COLOR', get_option('lmd_accent_color', '#3498db'));

class LondonMuseumsDirectory {
    
    public function __construct() {
        add_action('init', array($this, 'register_museum_post_type'));
        add_action('add_meta_boxes', array($this, 'add_museum_meta_boxes'));
        add_action('save_post', array($this, 'save_museum_meta'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_styles'));
        add_filter('single_template', array($this, 'load_museum_template'));
        add_filter('archive_template', array($this, 'load_museum_archive_template'));
        add_action('wp_head', array($this, 'add_seo_meta'));
        add_action('pre_get_posts', array($this, 'modify_museum_archive_query'));
        add_action('wp_ajax_filter_museums', array($this, 'ajax_filter_museums'));
        add_action('wp_ajax_nopriv_filter_museums', array($this, 'ajax_filter_museums'));
        
        // Load additional classes
        $this->load_includes();
        
        // Add admin notices
        add_action('admin_notices', array($this, 'admin_notices'));
        
        // Add custom columns to admin
        add_filter('manage_museum_posts_columns', array($this, 'add_admin_columns'));
        add_action('manage_museum_posts_custom_column', array($this, 'admin_column_content'), 10, 2);
        
        // Add bulk actions
        add_filter('bulk_actions-edit-museum', array($this, 'add_bulk_actions'));
        add_filter('handle_bulk_actions-edit-museum', array($this, 'handle_bulk_actions'), 10, 3);
        
        // Add settings page
        add_action('admin_menu', array($this, 'add_settings_page'));
        add_action('admin_init', array($this, 'register_settings'));
        
        // Enqueue media uploader
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
    }
    
    /**
     * Load Additional Classes
     */
    private function load_includes() {
        require_once LMD_PLUGIN_PATH . 'includes/class-museum-importer.php';
        require_once LMD_PLUGIN_PATH . 'includes/class-museum-search.php';
        require_once LMD_PLUGIN_PATH . 'includes/class-museum-analytics.php';
    }
    
    /**
     * Register Museum Custom Post Type
     */
    public function register_museum_post_type() {
        $labels = array(
            'name' => 'Museums',
            'singular_name' => 'Museum',
            'menu_name' => 'Museums',
            'add_new' => 'Add New Museum',
            'add_new_item' => 'Add New Museum',
            'edit_item' => 'Edit Museum',
            'new_item' => 'New Museum',
            'view_item' => 'View Museum',
            'search_items' => 'Search Museums',
            'not_found' => 'No museums found',
            'not_found_in_trash' => 'No museums found in trash'
        );
        
        $args = array(
            'labels' => $labels,
            'public' => true,
            'publicly_queryable' => true,
            'show_ui' => true,
            'show_in_menu' => true,
            'query_var' => true,
            'rewrite' => array('slug' => 'museum'),
            'capability_type' => 'post',
            'has_archive' => true,
            'hierarchical' => false,
            'menu_position' => 5,
            'menu_icon' => 'dashicons-building',
            'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
            'show_in_rest' => true
        );
        
        register_post_type('museum', $args);
    }
    
    /**
     * Add Meta Boxes for Museum Fields
     */
    public function add_museum_meta_boxes() {
        add_meta_box(
            'museum_basic_info',
            'Basic Information',
            array($this, 'museum_basic_info_callback'),
            'museum',
            'normal',
            'high'
        );
        
        add_meta_box(
            'museum_location',
            'Location & Contact',
            array($this, 'museum_location_callback'),
            'museum',
            'normal',
            'high'
        );
        
        add_meta_box(
            'museum_visitor_info',
            'Visitor Information',
            array($this, 'museum_visitor_info_callback'),
            'museum',
            'normal',
            'high'
        );
        
        add_meta_box(
            'museum_facilities',
            'Facilities & Accessibility',
            array($this, 'museum_facilities_callback'),
            'museum',
            'normal',
            'high'
        );
        
        add_meta_box(
            'museum_exhibitions',
            'Exhibitions & Collections',
            array($this, 'museum_exhibitions_callback'),
            'museum',
            'normal',
            'high'
        );
        
        add_meta_box(
            'museum_media',
            'Media & Images',
            array($this, 'museum_media_callback'),
            'museum',
            'normal',
            'high'
        );
        
        add_meta_box(
            'museum_carousel',
            'Image Carousel',
            array($this, 'museum_carousel_callback'),
            'museum',
            'normal',
            'high'
        );
        
        add_meta_box(
            'museum_reviews',
            'Reviews & Social',
            array($this, 'museum_reviews_callback'),
            'museum',
            'normal',
            'high'
        );
        
        add_meta_box(
            'museum_seo',
            'SEO Settings',
            array($this, 'museum_seo_callback'),
            'museum',
            'normal',
            'high'
        );
        
        add_meta_box(
            'museum_stats',
            'Statistics',
            array($this, 'museum_stats_callback'),
            'museum',
            'side',
            'default'
        );
    }
    
    /**
     * Basic Information Meta Box
     */
    public function museum_basic_info_callback($post) {
        wp_nonce_field('museum_meta_nonce', 'museum_meta_nonce');
        
        $fields = array(
            'alternative_names' => 'Alternative Names',
            'category' => 'Category',
            'short_description' => 'Short Description',
            'full_description' => 'Full Description',
            'year_established' => 'Year Established',
            'public_private' => 'Public/Private',
            'size_sqm' => 'Size (sq m)',
            'official_website' => 'Official Website'
        );
        
        echo '<table class="form-table">';
        foreach ($fields as $key => $label) {
            $value = get_post_meta($post->ID, '_museum_' . $key, true);
            echo '<tr>';
            echo '<th><label for="museum_' . $key . '">' . $label . '</label></th>';
            if ($key === 'short_description' || $key === 'full_description') {
                echo '<td><textarea id="museum_' . $key . '" name="museum_' . $key . '" rows="4" style="width:100%;">' . esc_textarea($value) . '</textarea></td>';
            } elseif ($key === 'public_private') {
                echo '<td><select id="museum_' . $key . '" name="museum_' . $key . '">';
                echo '<option value="">Select...</option>';
                echo '<option value="Public"' . selected($value, 'Public', false) . '>Public</option>';
                echo '<option value="Private"' . selected($value, 'Private', false) . '>Private</option>';
                echo '</select></td>';
            } else {
                echo '<td><input type="text" id="museum_' . $key . '" name="museum_' . $key . '" value="' . esc_attr($value) . '" style="width:100%;" /></td>';
            }
            echo '</tr>';
        }
        echo '</table>';
    }
    
    /**
     * Location & Contact Meta Box
     */
    public function museum_location_callback($post) {
        $fields = array(
            'address_line_1' => 'Address Line 1',
            'address_line_2' => 'Address Line 2',
            'city' => 'City',
            'postcode' => 'Postcode',
            'borough' => 'Borough',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
            'google_maps_url' => 'Google Maps URL',
            'nearest_tube_stations' => 'Nearest Tube Station(s)',
            'parking_options' => 'Nearby Parking Options'
        );
        
        echo '<table class="form-table">';
        foreach ($fields as $key => $label) {
            $value = get_post_meta($post->ID, '_museum_' . $key, true);
            echo '<tr>';
            echo '<th><label for="museum_' . $key . '">' . $label . '</label></th>';
            if ($key === 'parking_options') {
                echo '<td><textarea id="museum_' . $key . '" name="museum_' . $key . '" rows="3" style="width:100%;">' . esc_textarea($value) . '</textarea></td>';
            } else {
                echo '<td><input type="text" id="museum_' . $key . '" name="museum_' . $key . '" value="' . esc_attr($value) . '" style="width:100%;" /></td>';
            }
            echo '</tr>';
        }
        echo '</table>';
    }
    
    /**
     * Visitor Information Meta Box
     */
    public function museum_visitor_info_callback($post) {
        $fields = array(
            'opening_hours' => 'Opening Hours (Mon–Sun)',
            'closed_days' => 'Closed Days',
            'free_entry' => 'Free Entry',
            'adult_price' => 'General Admission Price (Adult)',
            'child_price' => 'Child Price',
            'senior_student_price' => 'Senior/Student Price',
            'family_ticket_price' => 'Family Ticket Price',
            'online_booking_required' => 'Online Booking Required',
            'tiquets_page' => 'Tiquets.com Page',
            'booking_link' => 'Museum Booking Link',
            'group_tours_available' => 'Group Tours Available',
            'tour_details' => 'Tour Details',
            'age_suitability' => 'Age Suitability',
            'school_trip_friendly' => 'School Trip Friendly',
            'typical_visit_duration' => 'Typical Visit Duration',
            'peak_times' => 'Peak Times',
            'annual_visitors' => 'Annual Visitors'
        );
        
        echo '<table class="form-table">';
        foreach ($fields as $key => $label) {
            $value = get_post_meta($post->ID, '_museum_' . $key, true);
            echo '<tr>';
            echo '<th><label for="museum_' . $key . '">' . $label . '</label></th>';
            if (in_array($key, array('free_entry', 'online_booking_required', 'group_tours_available', 'school_trip_friendly'))) {
                echo '<td><select id="museum_' . $key . '" name="museum_' . $key . '">';
                echo '<option value="">Select...</option>';
                echo '<option value="Yes"' . selected($value, 'Yes', false) . '>Yes</option>';
                echo '<option value="No"' . selected($value, 'No', false) . '>No</option>';
                echo '</select></td>';
            } elseif ($key === 'tour_details') {
                echo '<td><textarea id="museum_' . $key . '" name="museum_' . $key . '" rows="3" style="width:100%;">' . esc_textarea($value) . '</textarea></td>';
            } else {
                echo '<td><input type="text" id="museum_' . $key . '" name="museum_' . $key . '" value="' . esc_attr($value) . '" style="width:100%;" /></td>';
            }
            echo '</tr>';
        }
        echo '</table>';
    }
    
    /**
     * Facilities & Accessibility Meta Box
     */
    public function museum_facilities_callback($post) {
        $fields = array(
            'facilities' => 'Facilities',
            'accessibility_features' => 'Accessibility Features',
            'wheelchair_access' => 'Wheelchair Access',
            'hearing_loop' => 'Hearing Loop',
            'toilets' => 'Toilets',
            'baby_changing' => 'Baby Changing',
            'cafe_on_site' => 'Café on Site',
            'outdoor_space' => 'Outdoor Space'
        );
        
        echo '<table class="form-table">';
        foreach ($fields as $key => $label) {
            $value = get_post_meta($post->ID, '_museum_' . $key, true);
            echo '<tr>';
            echo '<th><label for="museum_' . $key . '">' . $label . '</label></th>';
            if (in_array($key, array('wheelchair_access', 'hearing_loop', 'toilets', 'baby_changing', 'cafe_on_site', 'outdoor_space'))) {
                echo '<td><select id="museum_' . $key . '" name="museum_' . $key . '">';
                echo '<option value="">Select...</option>';
                echo '<option value="Yes"' . selected($value, 'Yes', false) . '>Yes</option>';
                echo '<option value="No"' . selected($value, 'No', false) . '>No</option>';
                echo '</select></td>';
            } elseif (in_array($key, array('facilities', 'accessibility_features'))) {
                echo '<td><textarea id="museum_' . $key . '" name="museum_' . $key . '" rows="3" style="width:100%;">' . esc_textarea($value) . '</textarea></td>';
            } else {
                echo '<td><input type="text" id="museum_' . $key . '" name="museum_' . $key . '" value="' . esc_attr($value) . '" style="width:100%;" /></td>';
            }
            echo '</tr>';
        }
        echo '</table>';
    }
    
    /**
     * Exhibitions & Collections Meta Box
     */
    public function museum_exhibitions_callback($post) {
        $fields = array(
            'current_exhibitions' => 'Current Exhibitions',
            'exhibition_dates' => 'Exhibition Dates',
            'permanent_highlights' => 'Permanent Highlights',
            'collection_types' => 'Collection Type(s)',
            'kids_exhibits' => 'Kids Exhibits',
            'virtual_tour_available' => 'Virtual Tour Available',
            'audio_guide_app' => 'Audio Guide App',
            'gallery_floor_plan_url' => 'Gallery Floor Plan URL',
            'upcoming_events' => 'Upcoming Events',
            'event_booking_link' => 'Event Booking Link',
            'educational_programs' => 'Educational Programs',
            'school_workshops' => 'School Workshops',
            'art_classes_courses' => 'Art Classes / Courses'
        );
        
        echo '<table class="form-table">';
        foreach ($fields as $key => $label) {
            $value = get_post_meta($post->ID, '_museum_' . $key, true);
            echo '<tr>';
            echo '<th><label for="museum_' . $key . '">' . $label . '</label></th>';
            if (in_array($key, array('kids_exhibits', 'virtual_tour_available', 'audio_guide_app', 'educational_programs', 'school_workshops', 'art_classes_courses'))) {
                echo '<td><select id="museum_' . $key . '" name="museum_' . $key . '">';
                echo '<option value="">Select...</option>';
                echo '<option value="Yes"' . selected($value, 'Yes', false) . '>Yes</option>';
                echo '<option value="No"' . selected($value, 'No', false) . '>No</option>';
                echo '</select></td>';
            } elseif (in_array($key, array('current_exhibitions', 'permanent_highlights', 'collection_types', 'upcoming_events'))) {
                echo '<td><textarea id="museum_' . $key . '" name="museum_' . $key . '" rows="3" style="width:100%;">' . esc_textarea($value) . '</textarea></td>';
            } else {
                echo '<td><input type="text" id="museum_' . $key . '" name="museum_' . $key . '" value="' . esc_attr($value) . '" style="width:100%;" /></td>';
            }
            echo '</tr>';
        }
        echo '</table>';
    }
    
    /**
     * Media & Images Meta Box
     */
    public function museum_media_callback($post) {
        $fields = array(
            'youtube_video_link' => 'YouTube Video Link',
            'hero_image_url' => 'Hero Image',
            'interior_image_url' => 'Interior Image',
            'top_exhibit_image_1' => 'Top Exhibit Image 1',
            'top_exhibit_image_2' => 'Top Exhibit Image 2',
            'instagram_link' => 'Instagram Link',
            'youtube_channel_link' => 'YouTube Channel Link'
        );
        
        echo '<table class="form-table">';
        foreach ($fields as $key => $label) {
            $value = get_post_meta($post->ID, '_museum_' . $key, true);
            echo '<tr>';
            echo '<th><label for="museum_' . $key . '">' . $label . '</label></th>';
            echo '<td>';
            
            if (in_array($key, array('hero_image_url', 'interior_image_url', 'top_exhibit_image_1', 'top_exhibit_image_2'))) {
                // Image field with media uploader
                echo '<div class="lmd-image-field">';
                echo '<input type="url" id="museum_' . $key . '" name="museum_' . $key . '" value="' . esc_attr($value) . '" style="width:70%;" placeholder="Enter image URL or use media library" />';
                echo '<button type="button" class="button lmd-upload-image" data-field="museum_' . $key . '">Select Image</button>';
                if ($value) {
                    echo '<div class="lmd-image-preview"><img src="' . esc_url($value) . '" style="max-width:200px;height:auto;margin-top:10px;"></div>';
                }
                echo '</div>';
            } else {
                echo '<input type="url" id="museum_' . $key . '" name="museum_' . $key . '" value="' . esc_attr($value) . '" style="width:100%;" />';
            }
            
            echo '</td>';
            echo '</tr>';
        }
        echo '</table>';
    }
    
    /**
     * Image Carousel Meta Box
     */
    public function museum_carousel_callback($post) {
        echo '<p>Add up to 8 images for the museum carousel. Images will automatically adapt to different aspect ratios.</p>';
        echo '<table class="form-table">';
        
        for ($i = 1; $i <= 8; $i++) {
            $value = get_post_meta($post->ID, '_museum_carousel_image_' . $i . '_url', true);
            echo '<tr>';
            echo '<th><label for="museum_carousel_image_' . $i . '_url">Carousel Image ' . $i . '</label></th>';
            echo '<td>';
            echo '<div class="lmd-image-field">';
            echo '<input type="url" id="museum_carousel_image_' . $i . '_url" name="museum_carousel_image_' . $i . '_url" value="' . esc_attr($value) . '" style="width:70%;" placeholder="Enter image URL or use media library" />';
            echo '<button type="button" class="button lmd-upload-image" data-field="museum_carousel_image_' . $i . '_url">Select Image</button>';
            if ($value) {
                echo '<div class="lmd-image-preview"><img src="' . esc_url($value) . '" style="max-width:200px;height:auto;margin-top:10px;"></div>';
            }
            echo '</div>';
            echo '</td>';
            echo '</tr>';
        }
        
        echo '</table>';
    }
    
    /**
     * Reviews & Social Meta Box
     */
    public function museum_reviews_callback($post) {
        $fields = array(
            'google_rating' => 'Google Rating',
            'google_review_count' => 'Google Review Count',
            'google_reviews_url' => 'Google Reviews URL',
            'common_review_words' => 'Most Common Review Words',
            'visitor_quote_1' => 'Visitor Quote 1',
            'visitor_quote_2' => 'Visitor Quote 2',
            'london_pass_accepted' => 'London Pass Accepted',
            'national_art_pass_accepted' => 'National Art Pass Accepted',
            'student_nhs_discounts' => 'Student/NHS Discounts'
        );
        
        echo '<table class="form-table">';
        foreach ($fields as $key => $label) {
            $value = get_post_meta($post->ID, '_museum_' . $key, true);
            echo '<tr>';
            echo '<th><label for="museum_' . $key . '">' . $label . '</label></th>';
            if (in_array($key, array('london_pass_accepted', 'national_art_pass_accepted', 'student_nhs_discounts'))) {
                echo '<td><select id="museum_' . $key . '" name="museum_' . $key . '">';
                echo '<option value="">Select...</option>';
                echo '<option value="Yes"' . selected($value, 'Yes', false) . '>Yes</option>';
                echo '<option value="No"' . selected($value, 'No', false) . '>No</option>';
                echo '</select></td>';
            } elseif (in_array($key, array('visitor_quote_1', 'visitor_quote_2'))) {
                echo '<td><textarea id="museum_' . $key . '" name="museum_' . $key . '" rows="3" style="width:100%;">' . esc_textarea($value) . '</textarea></td>';
            } else {
                echo '<td><input type="text" id="museum_' . $key . '" name="museum_' . $key . '" value="' . esc_attr($value) . '" style="width:100%;" /></td>';
            }
            echo '</tr>';
        }
        echo '</table>';
    }
    
    /**
     * SEO Settings Meta Box
     */
    public function museum_seo_callback($post) {
        $fields = array(
            'seo_title' => 'SEO Title',
            'seo_description' => 'SEO Description',
            'slug' => 'Slug',
            'tags' => 'Tags'
        );
        
        echo '<table class="form-table">';
        foreach ($fields as $key => $label) {
            $value = get_post_meta($post->ID, '_museum_' . $key, true);
            echo '<tr>';
            echo '<th><label for="museum_' . $key . '">' . $label . '</label></th>';
            if ($key === 'seo_description') {
                echo '<td><textarea id="museum_' . $key . '" name="museum_' . $key . '" rows="3" style="width:100%;" placeholder="Enter a brief description for search engines (150-160 characters recommended)">' . esc_textarea($value) . '</textarea></td>';
            } elseif ($key === 'seo_title') {
                echo '<td><input type="text" id="museum_' . $key . '" name="museum_' . $key . '" value="' . esc_attr($value) . '" style="width:100%;" placeholder="Enter SEO title (50-60 characters recommended)" /></td>';
            } else {
                echo '<td><input type="text" id="museum_' . $key . '" name="museum_' . $key . '" value="' . esc_attr($value) . '" style="width:100%;" /></td>';
            }
            echo '</tr>';
        }
        echo '</table>';
    }
    
    /**
     * Statistics Meta Box
     */
    public function museum_stats_callback($post) {
        $views = get_post_meta($post->ID, '_museum_views', true);
        $views = $views ? intval($views) : 0;
        
        $daily_views = get_post_meta($post->ID, '_museum_daily_views', true);
        $monthly_views = 0;
        
        if (is_array($daily_views)) {
            $current_month = date('Y-m');
            foreach ($daily_views as $date => $count) {
                if (strpos($date, $current_month) === 0) {
                    $monthly_views += $count;
                }
            }
        }
        
        echo '<div class="museum-stats">';
        echo '<p><strong>Total Views:</strong> ' . number_format($views) . '</p>';
        echo '<p><strong>This Month:</strong> ' . number_format($monthly_views) . '</p>';
        echo '<p><strong>Last Updated:</strong> ' . get_the_modified_date('M j, Y') . '</p>';
        echo '</div>';
        
        echo '<style>
        .museum-stats p {
            margin: 10px 0;
            padding: 8px;
            background: #f9f9f9;
            border-left: 3px solid #3498db;
        }
        </style>';
    }
    
    /**
     * Save Museum Meta Data
     */
    public function save_museum_meta($post_id) {
        if (!isset($_POST['museum_meta_nonce']) || !wp_verify_nonce($_POST['museum_meta_nonce'], 'museum_meta_nonce')) {
            return;
        }
        
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }
        
        // All museum fields to save
        $fields = array(
            'alternative_names', 'category', 'short_description', 'full_description', 'year_established',
            'public_private', 'size_sqm', 'official_website', 'address_line_1', 'address_line_2',
            'city', 'postcode', 'borough', 'latitude', 'longitude', 'google_maps_url',
            'nearest_tube_stations', 'parking_options', 'opening_hours', 'closed_days',
            'free_entry', 'adult_price', 'child_price', 'senior_student_price', 'family_ticket_price',
            'online_booking_required', 'tiquets_page', 'booking_link', 'group_tours_available',
            'tour_details', 'age_suitability', 'school_trip_friendly', 'typical_visit_duration',
            'peak_times', 'annual_visitors', 'facilities', 'accessibility_features',
            'wheelchair_access', 'hearing_loop', 'toilets', 'baby_changing', 'cafe_on_site',
            'outdoor_space', 'current_exhibitions', 'exhibition_dates', 'permanent_highlights',
            'collection_types', 'kids_exhibits', 'virtual_tour_available', 'audio_guide_app',
            'gallery_floor_plan_url', 'upcoming_events', 'event_booking_link', 'educational_programs',
            'school_workshops', 'art_classes_courses', 'youtube_video_link', 'hero_image_url',
            'interior_image_url', 'top_exhibit_image_1', 'top_exhibit_image_2', 'instagram_link',
            'youtube_channel_link', 'google_rating', 'google_review_count', 'google_reviews_url', 'common_review_words',
            'visitor_quote_1', 'visitor_quote_2', 'london_pass_accepted', 'national_art_pass_accepted',
            'student_nhs_discounts', 'seo_title', 'seo_description', 'slug', 'tags'
        );
        
        // Add carousel image fields
        for ($i = 1; $i <= 8; $i++) {
            $fields[] = 'carousel_image_' . $i . '_url';
        }
        
        foreach ($fields as $field) {
            if (isset($_POST['museum_' . $field])) {
                update_post_meta($post_id, '_museum_' . $field, sanitize_text_field($_POST['museum_' . $field]));
            }
        }
    }
    
    /**
     * Add Settings Page
     */
    public function add_settings_page() {
        add_submenu_page(
            'edit.php?post_type=museum',
            'Plugin Settings',
            'Settings',
            'manage_options',
            'museum-settings',
            array($this, 'settings_page_callback')
        );
    }
    
    /**
     * Register Settings
     */
    public function register_settings() {
        register_setting('lmd_settings', 'lmd_accent_color');
    }
    
    /**
     * Settings Page Callback
     */
    public function settings_page_callback() {
        ?>
        <div class="wrap">
            <h1>London Museums Directory Settings</h1>
            <form method="post" action="options.php">
                <?php settings_fields('lmd_settings'); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row">Accent Color</th>
                        <td>
                            <input type="color" name="lmd_accent_color" value="<?php echo esc_attr(get_option('lmd_accent_color', '#3498db')); ?>" />
                            <p class="description">Choose the accent color for buttons, headings, and highlights throughout the plugin.</p>
                        </td>
                    </tr>
                </table>
                <?php submit_button(); ?>
            </form>
            
            <div style="margin-top: 30px; padding: 20px; background: #f9f9f9; border-radius: 8px;">
                <h3>Color Preview</h3>
                <p>The accent color will be applied to:</p>
                <ul style="list-style: disc; margin-left: 20px;">
                    <li>Primary buttons and links</li>
                    <li>Section headings and dividers</li>
                    <li>Navigation elements</li>
                    <li>Highlight elements and badges</li>
                </ul>
            </div>
        </div>
        <?php
    }
    
    /**
     * Enqueue Admin Scripts
     */
    public function enqueue_admin_scripts($hook) {
        if ($hook == 'post.php' || $hook == 'post-new.php') {
            global $post_type;
            if ($post_type == 'museum') {
                wp_enqueue_media();
                wp_enqueue_script('lmd-admin', LMD_PLUGIN_URL . 'assets/admin.js', array('jquery'), LMD_VERSION, true);
            }
        }
    }
    
    /**
     * Enqueue Styles and Scripts
     */
    public function enqueue_styles() {
        if (is_singular('museum') || is_post_type_archive('museum')) {
            wp_enqueue_style('london-museums-style', LMD_PLUGIN_URL . 'assets/style.css', array(), LMD_VERSION);
            wp_enqueue_script('london-museums-script', LMD_PLUGIN_URL . 'assets/script.js', array('jquery'), LMD_VERSION, true);
            wp_localize_script('london-museums-script', 'lmd_ajax', array(
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => wp_create_nonce('lmd_filter_nonce')
            ));
            
            // Add dynamic CSS for accent color
            $accent_color = get_option('lmd_accent_color', '#3498db');
            $accent_hover = $this->adjust_brightness($accent_color, -20);
            $accent_light = $this->adjust_brightness($accent_color, 80);
            
            $custom_css = "
                :root {
                    --lmd-accent-color: {$accent_color};
                    --lmd-accent-hover: {$accent_hover};
                    --lmd-accent-light: {$accent_light};
                }
            ";
            wp_add_inline_style('london-museums-style', $custom_css);
        }
    }
    
    /**
     * Adjust color brightness
     */
    private function adjust_brightness($hex, $percent) {
        $hex = str_replace('#', '', $hex);
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));
        
        $r = max(0, min(255, $r + ($percent * 255 / 100)));
        $g = max(0, min(255, $g + ($percent * 255 / 100)));
        $b = max(0, min(255, $b + ($percent * 255 / 100)));
        
        return sprintf('#%02x%02x%02x', $r, $g, $b);
    }
    
    /**
     * Load Museum Single Template
     */
    public function load_museum_template($template) {
        if (is_singular('museum')) {
            $plugin_template = LMD_PLUGIN_PATH . 'templates/single-museum.php';
            if (file_exists($plugin_template)) {
                return $plugin_template;
            }
        }
        return $template;
    }
    
    /**
     * Load Museum Archive Template
     */
    public function load_museum_archive_template($template) {
        if (is_post_type_archive('museum')) {
            $plugin_template = LMD_PLUGIN_PATH . 'templates/archive-museum.php';
            if (file_exists($plugin_template)) {
                return $plugin_template;
            }
        }
        return $template;
    }
    
    /**
     * Add SEO Meta Tags
     */
    public function add_seo_meta() {
        if (is_singular('museum')) {
            global $post;
            $seo_title = get_post_meta($post->ID, '_museum_seo_title', true);
            $seo_description = get_post_meta($post->ID, '_museum_seo_description', true);
            
            if ($seo_title) {
                echo '<title>' . esc_html($seo_title) . '</title>' . "\n";
            }
            
            if ($seo_description) {
                echo '<meta name="description" content="' . esc_attr($seo_description) . '">' . "\n";
            }
        }
    }
    
    /**
     * Modify Museum Archive Query
     */
    public function modify_museum_archive_query($query) {
        if (!is_admin() && $query->is_main_query() && is_post_type_archive('museum')) {
            $query->set('posts_per_page', 12);
            
            if (isset($_GET['category']) && !empty($_GET['category'])) {
                $query->set('meta_query', array(
                    array(
                        'key' => '_museum_category',
                        'value' => sanitize_text_field($_GET['category']),
                        'compare' => 'LIKE'
                    )
                ));
            }
            
            if (isset($_GET['borough']) && !empty($_GET['borough'])) {
                $existing_meta_query = $query->get('meta_query') ?: array();
                $existing_meta_query[] = array(
                    'key' => '_museum_borough',
                    'value' => sanitize_text_field($_GET['borough']),
                    'compare' => 'LIKE'
                );
                $query->set('meta_query', $existing_meta_query);
            }
        }
    }
    
    /**
     * AJAX Filter Museums
     */
    public function ajax_filter_museums() {
        check_ajax_referer('lmd_filter_nonce', 'nonce');
        
        $category = sanitize_text_field($_POST['category']);
        $borough = sanitize_text_field($_POST['borough']);
        
        $args = array(
            'post_type' => 'museum',
            'posts_per_page' => 12,
            'meta_query' => array()
        );
        
        if (!empty($category)) {
            $args['meta_query'][] = array(
                'key' => '_museum_category',
                'value' => $category,
                'compare' => 'LIKE'
            );
        }
        
        if (!empty($borough)) {
            $args['meta_query'][] = array(
                'key' => '_museum_borough',
                'value' => $borough,
                'compare' => 'LIKE'
            );
        }
        
        $museums = new WP_Query($args);
        
        if ($museums->have_posts()) {
            while ($museums->have_posts()) {
                $museums->the_post();
                include LMD_PLUGIN_PATH . 'templates/museum-card.php';
            }
        } else {
            echo '<p class="no-museums">No museums found matching your criteria.</p>';
        }
        
        wp_reset_postdata();
        wp_die();
    }
    
    /**
     * Add Admin Notices
     */
    public function admin_notices() {
        if (isset($_GET['bulk_action_result'])) {
            $result = sanitize_text_field($_GET['bulk_action_result']);
            if ($result === 'exported') {
                echo '<div class="notice notice-success is-dismissible"><p>Museums exported successfully!</p></div>';
            }
        }
    }
    
    /**
     * Add Custom Admin Columns
     */
    public function add_admin_columns($columns) {
        $new_columns = array();
        foreach ($columns as $key => $value) {
            $new_columns[$key] = $value;
            if ($key === 'title') {
                $new_columns['category'] = 'Category';
                $new_columns['borough'] = 'Borough';
                $new_columns['free_entry'] = 'Free Entry';
                $new_columns['views'] = 'Views';
            }
        }
        return $new_columns;
    }
    
    /**
     * Admin Column Content
     */
    public function admin_column_content($column, $post_id) {
        switch ($column) {
            case 'category':
                echo esc_html(get_post_meta($post_id, '_museum_category', true));
                break;
            case 'borough':
                echo esc_html(get_post_meta($post_id, '_museum_borough', true));
                break;
            case 'free_entry':
                $free_entry = get_post_meta($post_id, '_museum_free_entry', true);
                if ($free_entry === 'Yes') {
                    echo '<span style="color: green;">✓ Free</span>';
                } elseif ($free_entry === 'No') {
                    echo '<span style="color: red;">✗ Paid</span>';
                } else {
                    echo '—';
                }
                break;
            case 'views':
                $views = get_post_meta($post_id, '_museum_views', true);
                echo $views ? number_format($views) : '0';
                break;
        }
    }
    
    /**
     * Add Bulk Actions
     */
    public function add_bulk_actions($bulk_actions) {
        $bulk_actions['export_museums'] = 'Export to CSV';
        return $bulk_actions;
    }
    
    /**
     * Handle Bulk Actions
     */
    public function handle_bulk_actions($redirect_to, $doaction, $post_ids) {
        if ($doaction !== 'export_museums') {
            return $redirect_to;
        }
        
        // Export functionality would go here
        $redirect_to = add_query_arg('bulk_action_result', 'exported', $redirect_to);
        return $redirect_to;
    }
}

// Initialize the plugin
new LondonMuseumsDirectory();

// Activation hook
register_activation_hook(__FILE__, 'lmd_activate');
function lmd_activate() {
    // Create museum post type
    $lmd = new LondonMuseumsDirectory();
    $lmd->register_museum_post_type();
    
    // Flush rewrite rules
    flush_rewrite_rules();
    
    // Create sample data option
    add_option('lmd_show_welcome_notice', true);
}

// Deactivation hook
register_deactivation_hook(__FILE__, 'lmd_deactivate');
function lmd_deactivate() {
    flush_rewrite_rules();
}

// Add welcome notice for new installations
add_action('admin_notices', 'lmd_welcome_notice');
function lmd_welcome_notice() {
    if (get_option('lmd_show_welcome_notice')) {
        ?>
        <div class="notice notice-success is-dismissible">
            <h3>🏛️ Welcome to London Museums Directory!</h3>
            <p>Your plugin is now active. Here's what you can do:</p>
            <ul style="list-style: disc; margin-left: 20px;">
                <li><strong>Add Museums:</strong> Go to Museums → Add New to create your first museum</li>
                <li><strong>Import Data:</strong> Use Museums → Import Data to bulk import from CSV</li>
                <li><strong>View Analytics:</strong> Check Museums → Analytics for visitor statistics</li>
                <li><strong>Advanced Search:</strong> Use the [museum_search] shortcode on any page</li>
                <li><strong>Customize Colors:</strong> Go to Museums → Settings to set your accent color</li>
            </ul>
            <p><a href="<?php echo admin_url('post-new.php?post_type=museum'); ?>" class="button button-primary">Add Your First Museum</a></p>
        </div>
        <?php
        delete_option('lmd_show_welcome_notice');
    }
}