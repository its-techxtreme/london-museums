<?php
/**
 * London Museums Directory - Custom Functions
 * 
 * This file contains custom functions for the London Museums Directory website
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue London Museums custom styles
 */
function london_museums_enqueue_styles() {
    wp_enqueue_style('london-museums-custom', get_template_directory_uri() . '/london-museums-custom-v2.css', array(), '2.0.0');
}
add_action('wp_enqueue_scripts', 'london_museums_enqueue_styles');

/**
 * Set up London Museums branding
 */
function london_museums_setup() {
    // Set default site title and tagline if not set
    if (get_option('blogname') === 'WordPress') {
        update_option('blogname', 'London Museums');
    }
    
    if (get_option('blogdescription') === 'Just another WordPress site') {
        update_option('blogdescription', 'Discover London\'s Amazing Museums & Cultural Attractions');
    }
}
add_action('after_setup_theme', 'london_museums_setup');

/**
 * Custom logo setup for London Museums
 */
function london_museums_custom_logo() {
    $custom_logo_id = get_theme_mod('custom_logo');
    
    if (!$custom_logo_id) {
        // Try to find the website-logo.jpeg in uploads
        $upload_dir = wp_upload_dir();
        $logo_path = $upload_dir['basedir'] . '/2025/09/website-logo.jpeg';
        
        if (file_exists($logo_path)) {
            $logo_url = $upload_dir['baseurl'] . '/2025/09/website-logo.jpeg';
            
            // Get attachment ID by URL
            $attachment_id = attachment_url_to_postid($logo_url);
            
            if ($attachment_id) {
                set_theme_mod('custom_logo', $attachment_id);
            }
        }
    }
}
add_action('wp_loaded', 'london_museums_custom_logo');

/**
 * Add custom body classes for London Museums
 */
function london_museums_body_classes($classes) {
    $classes[] = 'london-museums-site';
    
    if (is_front_page()) {
        $classes[] = 'london-museums-home';
    }
    
    if (is_singular('at_biz_dir') || is_post_type_archive('at_biz_dir')) {
        $classes[] = 'london-museums-directory';
    }
    
    return $classes;
}
add_filter('body_class', 'london_museums_body_classes');

/**
 * Customize the site identity for London Museums
 */
function london_museums_site_identity() {
    $custom_logo_id = get_theme_mod('custom_logo');
    $site_name = get_bloginfo('name');
    $tagline = get_bloginfo('description');
    
    echo '<div class="site-branding london-museums-brand">';
    
    if ($custom_logo_id) {
        $logo_url = wp_get_attachment_image_url($custom_logo_id, 'full');
        echo '<a href="' . esc_url(home_url('/')) . '" class="site-logo">';
        echo '<img src="' . esc_url($logo_url) . '" alt="' . esc_attr($site_name) . '" class="custom-logo">';
        echo '</a>';
    } else {
        echo '<a href="' . esc_url(home_url('/')) . '" class="site-title">';
        echo '<h1>' . esc_html($site_name) . '</h1>';
        echo '</a>';
    }
    
    if ($tagline) {
        echo '<p class="site-description london-museums-tagline">' . esc_html($tagline) . '</p>';
    }
    
    echo '</div>';
}

/**
 * Add London Museums specific meta tags
 */
function london_museums_meta_tags() {
    echo '<meta name="description" content="Discover London\'s amazing museums and cultural attractions. Find opening hours, admission prices, and visitor information for all major London museums.">' . "\n";
    echo '<meta name="keywords" content="London museums, British Museum, Natural History Museum, Tate Modern, National Gallery, museum directory, London attractions">' . "\n";
    echo '<meta property="og:site_name" content="London Museums">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    
    if (is_front_page()) {
        echo '<meta property="og:title" content="London Museums - Discover Amazing Cultural Attractions">' . "\n";
        echo '<meta property="og:description" content="Your complete guide to London\'s museums and cultural attractions. Find opening hours, prices, and visitor information.">' . "\n";
    }
}
add_action('wp_head', 'london_museums_meta_tags');

/**
 * Create custom post type for Museums (if Directorist is not available)
 */
function london_museums_create_museum_post_type() {
    if (!class_exists('Directorist_Base')) {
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
}
add_action('init', 'london_museums_create_museum_post_type');

/**
 * Add custom fields for museums
 */
function london_museums_add_meta_boxes() {
    add_meta_box(
        'museum_details',
        'Museum Details',
        'london_museums_meta_box_callback',
        'museum',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'london_museums_add_meta_boxes');

/**
 * Meta box callback function
 */
function london_museums_meta_box_callback($post) {
    wp_nonce_field('london_museums_meta_nonce', 'london_museums_meta_nonce');
    
    $fields = array(
        'address' => 'Address',
        'opening_hours' => 'Opening Hours',
        'admission_price' => 'Admission Price',
        'website' => 'Website URL',
        'phone' => 'Phone Number',
        'category' => 'Category',
        'borough' => 'Borough',
        'nearest_tube' => 'Nearest Tube Station',
        'rating' => 'Rating (1-5)',
        'free_entry' => 'Free Entry (Yes/No)'
    );
    
    echo '<table class="form-table">';
    foreach ($fields as $key => $label) {
        $value = get_post_meta($post->ID, '_museum_' . $key, true);
        echo '<tr>';
        echo '<th><label for="museum_' . $key . '">' . $label . '</label></th>';
        if ($key === 'free_entry') {
            echo '<td><select id="museum_' . $key . '" name="museum_' . $key . '">';
            echo '<option value="">Select...</option>';
            echo '<option value="Yes"' . selected($value, 'Yes', false) . '>Yes</option>';
            echo '<option value="No"' . selected($value, 'No', false) . '>No</option>';
            echo '</select></td>';
        } elseif ($key === 'opening_hours' || $key === 'address') {
            echo '<td><textarea id="museum_' . $key . '" name="museum_' . $key . '" rows="3" style="width:100%;">' . esc_textarea($value) . '</textarea></td>';
        } else {
            echo '<td><input type="text" id="museum_' . $key . '" name="museum_' . $key . '" value="' . esc_attr($value) . '" style="width:100%;" /></td>';
        }
        echo '</tr>';
    }
    echo '</table>';
}

/**
 * Save museum meta data
 */
function london_museums_save_meta($post_id) {
    if (!isset($_POST['london_museums_meta_nonce']) || !wp_verify_nonce($_POST['london_museums_meta_nonce'], 'london_museums_meta_nonce')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    $fields = array(
        'address', 'opening_hours', 'admission_price', 'website', 'phone',
        'category', 'borough', 'nearest_tube', 'rating', 'free_entry'
    );
    
    foreach ($fields as $field) {
        if (isset($_POST['museum_' . $field])) {
            update_post_meta($post_id, '_museum_' . $field, sanitize_text_field($_POST['museum_' . $field]));
        }
    }
}
add_action('save_post', 'london_museums_save_meta');

/**
 * Add custom columns to museum admin list
 */
function london_museums_admin_columns($columns) {
    $new_columns = array();
    foreach ($columns as $key => $value) {
        $new_columns[$key] = $value;
        if ($key === 'title') {
            $new_columns['category'] = 'Category';
            $new_columns['borough'] = 'Borough';
            $new_columns['free_entry'] = 'Free Entry';
            $new_columns['rating'] = 'Rating';
        }
    }
    return $new_columns;
}
add_filter('manage_museum_posts_columns', 'london_museums_admin_columns');

/**
 * Display custom column content
 */
function london_museums_admin_column_content($column, $post_id) {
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
        case 'rating':
            $rating = get_post_meta($post_id, '_museum_rating', true);
            if ($rating) {
                echo str_repeat('★', intval($rating)) . str_repeat('☆', 5 - intval($rating));
            } else {
                echo '—';
            }
            break;
    }
}
add_action('manage_museum_posts_custom_column', 'london_museums_admin_column_content', 10, 2);

/**
 * Add shortcode for museum search
 */
function london_museums_search_shortcode($atts) {
    $atts = shortcode_atts(array(
        'placeholder' => 'Search museums...',
        'button_text' => 'Search',
        'show_filters' => 'true'
    ), $atts);
    
    ob_start();
    ?>
    <div class="london-museums-search">
        <form role="search" method="get" class="search-form" action="<?php echo esc_url(home_url('/')); ?>">
            <div class="row">
                <div class="col-md-8">
                    <input type="search" class="form-control" placeholder="<?php echo esc_attr($atts['placeholder']); ?>" value="<?php echo get_search_query(); ?>" name="s" />
                    <input type="hidden" name="post_type" value="museum" />
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100"><?php echo esc_html($atts['button_text']); ?></button>
                </div>
            </div>
            
            <?php if ($atts['show_filters'] === 'true'): ?>
            <div class="row mt-3">
                <div class="col-md-6">
                    <select name="category" class="form-control">
                        <option value="">All Categories</option>
                        <option value="Art">Art</option>
                        <option value="History">History</option>
                        <option value="Science">Science</option>
                        <option value="Natural History">Natural History</option>
                        <option value="Military">Military</option>
                        <option value="Transport">Transport</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <select name="borough" class="form-control">
                        <option value="">All Boroughs</option>
                        <option value="Westminster">Westminster</option>
                        <option value="Camden">Camden</option>
                        <option value="Kensington and Chelsea">Kensington and Chelsea</option>
                        <option value="Greenwich">Greenwich</option>
                        <option value="Southwark">Southwark</option>
                        <option value="City of London">City of London</option>
                    </select>
                </div>
            </div>
            <?php endif; ?>
        </form>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('museum_search', 'london_museums_search_shortcode');

/**
 * Add shortcode for featured museums
 */
function london_museums_featured_shortcode($atts) {
    $atts = shortcode_atts(array(
        'count' => 6,
        'columns' => 3,
        'category' => '',
        'show_excerpt' => 'true'
    ), $atts);
    
    $args = array(
        'post_type' => 'museum',
        'posts_per_page' => intval($atts['count']),
        'post_status' => 'publish'
    );
    
    if (!empty($atts['category'])) {
        $args['meta_query'] = array(
            array(
                'key' => '_museum_category',
                'value' => $atts['category'],
                'compare' => 'LIKE'
            )
        );
    }
    
    $museums = new WP_Query($args);
    
    if (!$museums->have_posts()) {
        return '<p>No museums found.</p>';
    }
    
    ob_start();
    ?>
    <div class="london-museums-grid">
        <div class="row">
            <?php while ($museums->have_posts()): $museums->the_post(); ?>
                <div class="col-md-<?php echo 12 / intval($atts['columns']); ?> mb-4">
                    <div class="museum-card">
                        <?php if (has_post_thumbnail()): ?>
                            <div class="museum-card-image">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium', array('class' => 'img-fluid')); ?>
                                </a>
                            </div>
                        <?php endif; ?>
                        
                        <div class="museum-card-content">
                            <h3 class="museum-card-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                            
                            <div class="museum-card-meta">
                                <?php 
                                $category = get_post_meta(get_the_ID(), '_museum_category', true);
                                $borough = get_post_meta(get_the_ID(), '_museum_borough', true);
                                $free_entry = get_post_meta(get_the_ID(), '_museum_free_entry', true);
                                
                                if ($category): ?>
                                    <span class="museum-badge"><?php echo esc_html($category); ?></span>
                                <?php endif;
                                
                                if ($borough): ?>
                                    <span class="museum-badge"><?php echo esc_html($borough); ?></span>
                                <?php endif;
                                
                                if ($free_entry === 'Yes'): ?>
                                    <span class="museum-badge free-badge">Free Entry</span>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($atts['show_excerpt'] === 'true'): ?>
                                <div class="museum-card-description">
                                    <?php echo wp_trim_words(get_the_excerpt(), 20); ?>
                                </div>
                            <?php endif; ?>
                            
                            <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm">Learn More</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
    <?php
    wp_reset_postdata();
    return ob_get_clean();
}
add_shortcode('featured_museums', 'london_museums_featured_shortcode');

/**
 * Add museum stats shortcode
 */
function london_museums_stats_shortcode() {
    $total_museums = wp_count_posts('museum')->publish ?? 0;
    $free_museums = 0;
    $paid_museums = 0;
    
    // Count free vs paid museums
    $museums = get_posts(array(
        'post_type' => 'museum',
        'numberposts' => -1,
        'post_status' => 'publish'
    ));
    
    foreach ($museums as $museum) {
        $free_entry = get_post_meta($museum->ID, '_museum_free_entry', true);
        if ($free_entry === 'Yes') {
            $free_museums++;
        } else {
            $paid_museums++;
        }
    }
    
    ob_start();
    ?>
    <div class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $total_museums; ?></span>
                        <span class="stat-label">Total Museums</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $free_museums; ?></span>
                        <span class="stat-label">Free Museums</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-item">
                        <span class="stat-number"><?php echo $paid_museums; ?></span>
                        <span class="stat-label">Paid Museums</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('museum_stats', 'london_museums_stats_shortcode');

/**
 * Fallback menu for London Museums
 */
function london_museums_fallback_menu() {
    echo '<ul class="nav-menu">';
    echo '<li><a href="' . home_url('/') . '">Home</a></li>';
    echo '<li><a href="' . get_permalink(get_page_by_path('all-museums')) . '">All Museums</a></li>';
    echo '<li><a href="' . get_permalink(get_page_by_path('free-museums')) . '">Free Museums</a></li>';
    echo '<li><a href="' . get_permalink(get_page_by_path('art-museums')) . '">Art Museums</a></li>';
    echo '<li><a href="' . get_permalink(get_page_by_path('history-museums')) . '">History Museums</a></li>';
    echo '<li><a href="' . get_permalink(get_page_by_path('science-museums')) . '">Science Museums</a></li>';
    echo '</ul>';
}

/**
 * Import museums from CSV (triggered via URL parameter)
 */
function london_museums_import_csv() {
    if (!isset($_GET['import_museums']) || !current_user_can('manage_options')) {
        return;
    }
    
    set_time_limit(300);
    
    $csv_file = ABSPATH . 'London Museums data.csv';
    
    if (!file_exists($csv_file)) {
        wp_die('CSV file not found: ' . $csv_file);
    }
    
    echo '<div style="font-family: Arial, sans-serif; margin: 20px; background: #f0f0f1; padding: 20px; border-radius: 5px;">';
    echo '<h2>London Museums Import Progress</h2>';
    echo '<div id="import-log" style="background: white; padding: 15px; border-radius: 3px; max-height: 400px; overflow-y: auto;">';
    
    if (($handle = fopen($csv_file, "r")) !== FALSE) {
        $headers = fgetcsv($handle, 0, ",");
        $imported_count = 0;
        $skipped_count = 0;
        
        while (($data = fgetcsv($handle, 0, ",")) !== FALSE) {
            $museum_data = array_combine($headers, $data);
            
            if (empty($museum_data['Museum Name'])) {
                continue;
            }
            
            $museum_name = sanitize_text_field($museum_data['Museum Name']);
            
            // Check if exists
            $existing = get_posts(array(
                'post_type' => 'at_biz_dir',
                'title' => $museum_name,
                'post_status' => 'any',
                'numberposts' => 1
            ));
            
            if (!empty($existing)) {
                echo '<p style="color: #856404;">⚠️ Skipping existing: ' . esc_html($museum_name) . '</p>';
                $skipped_count++;
                continue;
            }
            
            // Create post
            $post_id = wp_insert_post(array(
                'post_title' => $museum_name,
                'post_content' => sanitize_textarea_field($museum_data['Full Description']),
                'post_excerpt' => sanitize_textarea_field($museum_data['Short Description']),
                'post_status' => 'publish',
                'post_type' => 'at_biz_dir'
            ));
            
            if (is_wp_error($post_id)) {
                echo '<p style="color: #dc3545;">❌ Error: ' . $post_id->get_error_message() . '</p>';
                continue;
            }
            
            // Add meta data
            $meta_fields = array(
                '_alternative_names' => 'Alternative Names',
                '_year_established' => 'Year Established',
                '_public_private' => 'Public/Private',
                '_size_sqm' => 'Size (sq m)',
                '_official_website' => 'Official Website',
                '_address' => 'Address',
                '_city' => 'City',
                '_postcode' => 'Postcode',
                '_borough' => 'Borough',
                '_latitude' => 'Latitude',
                '_longitude' => 'Longitude',
                '_nearest_tube_stations' => 'Nearest Tube Station(s)',
                '_parking_options' => 'Nearby Parking Options',
                '_opening_hours' => 'Opening Hours (Mon–Sun)',
                '_closed_days' => 'Closed Days',
                '_free_entry' => 'Free Entry',
                '_adult_price' => 'General Admission Price (Adult)',
                '_child_price' => 'Child Price',
                '_facilities' => 'Facilities',
                '_accessibility_features' => 'Accessibility Features',
                '_wheelchair_access' => 'Wheelchair Access',
                '_hearing_loop' => 'Hearing Loop',
                '_toilets' => 'Toilets',
                '_baby_changing' => 'Baby Changing',
                '_cafe_on_site' => 'Café on Site',
                '_outdoor_space' => 'Outdoor Space',
                '_age_suitability' => 'Age Suitability',
                '_typical_visit_duration' => 'Typical Visit Duration',
                '_peak_times' => 'Peak Times',
                '_annual_visitors' => 'Annual Visitors',
                '_current_exhibitions' => 'Current Exhibitions',
                '_permanent_highlights' => 'Permanent Highlights',
                '_collection_types' => 'Collection Type(s)',
                '_hero_image_url' => 'Hero Image URL',
                '_interior_image_url' => 'Interior Image URL',
                '_top_exhibit_image_1' => 'Top Exhibit Image 1',
                '_top_exhibit_image_2' => 'Top Exhibit Image 2',
                '_instagram_link' => 'Instagram Link',
                '_google_rating' => 'Google Rating',
                '_visitor_quote_1' => 'Visitor Quote 1',
                '_visitor_quote_2' => 'Visitor Quote 2',
                '_youtube_video_link' => 'YouTube Video Link'
            );
            
            foreach ($meta_fields as $meta_key => $csv_key) {
                if (isset($museum_data[$csv_key]) && !empty($museum_data[$csv_key])) {
                    update_post_meta($post_id, $meta_key, sanitize_text_field($museum_data[$csv_key]));
                }
            }
            
            // Set up Directorist fields
            if (!empty($museum_data['Address'])) {
                $address_data = array(
                    'manual_lat' => !empty($museum_data['Latitude']) ? floatval($museum_data['Latitude']) : '',
                    'manual_lng' => !empty($museum_data['Longitude']) ? floatval($museum_data['Longitude']) : '',
                    'address' => $museum_data['Address'],
                    'city' => $museum_data['City'] ?? 'London',
                    'state' => $museum_data['Borough'] ?? '',
                    'zip' => $museum_data['Postcode'] ?? '',
                    'country' => 'United Kingdom'
                );
                update_post_meta($post_id, '_address', $address_data);
            }
            
            if (!empty($museum_data['Official Website'])) {
                update_post_meta($post_id, '_website', esc_url_raw($museum_data['Official Website']));
            }
            
            // Set up categories
            if (!empty($museum_data['Category'])) {
                $categories = array_map('trim', explode(',', $museum_data['Category']));
                $category_ids = array();
                
                foreach ($categories as $category_name) {
                    $category = get_term_by('name', $category_name, ATBDP_CATEGORY);
                    if (!$category) {
                        $category = wp_insert_term($category_name, ATBDP_CATEGORY);
                        if (!is_wp_error($category)) {
                            $category_ids[] = $category['term_id'];
                        }
                    } else {
                        $category_ids[] = $category->term_id;
                    }
                }
                
                if (!empty($category_ids)) {
                    wp_set_post_terms($post_id, $category_ids, ATBDP_CATEGORY);
                }
            }
            
            // Set up locations
            if (!empty($museum_data['Borough'])) {
                $location = get_term_by('name', $museum_data['Borough'], ATBDP_LOCATION);
                if (!$location) {
                    $location = wp_insert_term($museum_data['Borough'], ATBDP_LOCATION);
                    if (!is_wp_error($location)) {
                        wp_set_post_terms($post_id, array($location['term_id']), ATBDP_LOCATION);
                    }
                } else {
                    wp_set_post_terms($post_id, array($location->term_id), ATBDP_LOCATION);
                }
            }
            
            // Mark major museums as featured
            $major_museums = array('British Museum', 'Natural History Museum', 'Science Museum', 'Tate Modern', 'National Gallery', 'Victoria and Albert Museum');
            if (in_array($museum_data['Museum Name'], $major_museums)) {
                update_post_meta($post_id, '_featured', '1');
            }
            
            echo '<p style="color: #155724;">✅ Successfully imported: ' . esc_html($museum_name) . '</p>';
            $imported_count++;
            
            if (ob_get_level()) {
                ob_flush();
            }
            flush();
        }
        
        fclose($handle);
        
        echo '</div>';
        echo '<div style="margin-top: 20px; padding: 15px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 3px; color: #155724;">';
        echo '<h3>Import Complete!</h3>';
        echo '<p><strong>Total imported:</strong> ' . $imported_count . ' museums</p>';
        echo '<p><strong>Skipped (already exist):</strong> ' . $skipped_count . ' museums</p>';
        echo '<p><a href="' . admin_url('edit.php?post_type=at_biz_dir') . '" class="button button-primary">View Imported Museums</a></p>';
        echo '</div>';
        echo '</div>';
        
        exit;
    } else {
        wp_die('Could not open CSV file for reading.');
    }
}
add_action('init', 'london_museums_import_csv', 1);
