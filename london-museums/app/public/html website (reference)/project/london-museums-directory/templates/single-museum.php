<?php
/**
 * Single Museum Template - Enhanced Version
 */

get_header(); ?>

<div class="lmd-single-museum">
    <?php while (have_posts()) : the_post(); ?>
        
        <?php
        // Get all museum meta data
        $museum_data = array();
        $meta_fields = array(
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
            'student_nhs_discounts'
        );
        
        // Add carousel image fields
        for ($i = 1; $i <= 8; $i++) {
            $meta_fields[] = 'carousel_image_' . $i . '_url';
        }
        
        foreach ($meta_fields as $field) {
            $museum_data[$field] = get_post_meta(get_the_ID(), '_museum_' . $field, true);
        }
        ?>
        
        <!-- Hero Section -->
        <section class="lmd-hero">
            <div class="lmd-hero-media">
                <?php if (!empty($museum_data['hero_image_url'])): ?>
                    <img src="<?php echo esc_url($museum_data['hero_image_url']); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" class="lmd-hero-image">
                <?php elseif (has_post_thumbnail()): ?>
                    <?php the_post_thumbnail('large', array('class' => 'lmd-hero-image')); ?>
                <?php endif; ?>
                
                <?php if (!empty($museum_data['youtube_video_link'])): ?>
                    <div class="lmd-video-container">
                        <?php
                        // Extract YouTube video ID
                        preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&\n?#]+)/', $museum_data['youtube_video_link'], $matches);
                        if (!empty($matches[1])):
                        ?>
                            <iframe src="https://www.youtube.com/embed/<?php echo esc_attr($matches[1]); ?>" frameborder="0" allowfullscreen></iframe>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="lmd-hero-content">
                <div class="lmd-container">
                    <h1 class="lmd-museum-title"><?php the_title(); ?></h1>
                    <?php if (!empty($museum_data['alternative_names'])): ?>
                        <p class="lmd-alternative-names"><?php echo esc_html($museum_data['alternative_names']); ?></p>
                    <?php endif; ?>
                    
                    <div class="lmd-hero-meta">
                        <?php if (!empty($museum_data['category'])): ?>
                            <span class="lmd-category"><?php echo esc_html($museum_data['category']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($museum_data['borough'])): ?>
                            <span class="lmd-borough"><?php echo esc_html($museum_data['borough']); ?></span>
                        <?php endif; ?>
                        <?php if (!empty($museum_data['google_rating'])): ?>
                            <span class="lmd-rating">★ <?php echo esc_html($museum_data['google_rating']); ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (!empty($museum_data['short_description'])): ?>
                        <p class="lmd-short-description"><?php echo esc_html($museum_data['short_description']); ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        
        <div class="lmd-container">
            <div class="lmd-content-wrapper">
                
                <!-- Main Content -->
                <main class="lmd-main-content">
                    
                    <!-- General Information -->
                    <?php if (!empty($museum_data['full_description']) || !empty($museum_data['year_established']) || !empty($museum_data['public_private'])): ?>
                    <section class="lmd-section">
                        <h2>General Information</h2>
                        <?php if (!empty($museum_data['full_description'])): ?>
                            <p><?php echo wp_kses_post(nl2br($museum_data['full_description'])); ?></p>
                        <?php endif; ?>
                        
                        <div class="lmd-info-grid">
                            <?php if (!empty($museum_data['year_established'])): ?>
                                <div class="lmd-info-item">
                                    <strong>Established:</strong> <?php echo esc_html($museum_data['year_established']); ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($museum_data['public_private'])): ?>
                                <div class="lmd-info-item">
                                    <strong>Type:</strong> <?php echo esc_html($museum_data['public_private']); ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($museum_data['size_sqm'])): ?>
                                <div class="lmd-info-item">
                                    <strong>Size:</strong> <?php echo esc_html($museum_data['size_sqm']); ?> sq m
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($museum_data['annual_visitors'])): ?>
                                <div class="lmd-info-item">
                                    <strong>Annual Visitors:</strong> <?php echo esc_html($museum_data['annual_visitors']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Booking Links moved here -->
                        <?php if (!empty($museum_data['booking_link']) || !empty($museum_data['official_website'])): ?>
                            <div class="lmd-booking-links">
                                <?php if (!empty($museum_data['booking_link'])): ?>
                                    <a href="<?php echo esc_url($museum_data['booking_link']); ?>" target="_blank" class="lmd-btn lmd-btn-primary">Book Tickets</a>
                                <?php endif; ?>
                                <?php if (!empty($museum_data['official_website'])): ?>
                                    <a href="<?php echo esc_url($museum_data['official_website']); ?>" target="_blank" class="lmd-btn lmd-btn-secondary">Official Website</a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </section>
                    <?php endif; ?>
                    
                    <!-- Image Carousel -->
                    <?php
                    $carousel_images = array();
                    for ($i = 1; $i <= 8; $i++) {
                        if (!empty($museum_data['carousel_image_' . $i . '_url'])) {
                            $carousel_images[] = $museum_data['carousel_image_' . $i . '_url'];
                        }
                    }
                    
                    if (!empty($carousel_images)): ?>
                    <section class="lmd-section">
                        <h2>Gallery</h2>
                        <div class="lmd-carousel-container">
                            <div class="lmd-carousel">
                                <?php foreach ($carousel_images as $index => $image_url): ?>
                                    <div class="lmd-carousel-slide <?php echo $index === 0 ? 'active' : ''; ?>">
                                        <img src="<?php echo esc_url($image_url); ?>" alt="Museum Gallery Image" loading="lazy">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <?php if (count($carousel_images) > 1): ?>
                                <div class="lmd-carousel-controls">
                                    <button class="lmd-carousel-prev" aria-label="Previous image">‹</button>
                                    <button class="lmd-carousel-next" aria-label="Next image">›</button>
                                </div>
                                
                                <div class="lmd-carousel-dots">
                                    <?php foreach ($carousel_images as $index => $image_url): ?>
                                        <button class="lmd-carousel-dot <?php echo $index === 0 ? 'active' : ''; ?>" data-slide="<?php echo $index; ?>"></button>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>
                    <?php endif; ?>
                    
                    <!-- Location & Getting There -->
                    <?php if (!empty($museum_data['address_line_1']) || !empty($museum_data['nearest_tube_stations'])): ?>
                    <section class="lmd-section">
                        <h2>Location & Getting There</h2>
                        
                        <?php if (!empty($museum_data['address_line_1'])): ?>
                            <div class="lmd-address">
                                <h3>Address</h3>
                                <p>
                                    <?php echo esc_html($museum_data['address_line_1']); ?><br>
                                    <?php if (!empty($museum_data['address_line_2'])): ?>
                                        <?php echo esc_html($museum_data['address_line_2']); ?><br>
                                    <?php endif; ?>
                                    <?php echo esc_html($museum_data['city']); ?> <?php echo esc_html($museum_data['postcode']); ?>
                                </p>
                                <?php if (!empty($museum_data['google_maps_url'])): ?>
                                    <a href="<?php echo esc_url($museum_data['google_maps_url']); ?>" target="_blank" class="lmd-maps-link">View on Google Maps</a>
                                <?php endif; ?>
                            </div>
                            
                            <!-- Google Maps Embed -->
                            <?php if (!empty($museum_data['google_maps_url'])): ?>
                                <div class="lmd-google-map">
                                    <?php
                                    // Convert Google Maps URL to embed URL
                                    $maps_url = $museum_data['google_maps_url'];
                                    if (strpos($maps_url, 'google.com/maps') !== false) {
                                        // Extract coordinates or place ID for embed
                                        $embed_url = str_replace('google.com/maps', 'google.com/maps/embed', $maps_url);
                                        if (strpos($embed_url, '?') === false) {
                                            $embed_url .= '?pb=!1m18!1m12!1m3!1d2483.2!2d-0.127!3d51.5194!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1';
                                        }
                                    } else {
                                        $embed_url = $maps_url;
                                    }
                                    ?>
                                    <iframe 
                                        src="<?php echo esc_url($embed_url); ?>" 
                                        width="100%" 
                                        height="300" 
                                        style="border:0;" 
                                        allowfullscreen="" 
                                        loading="lazy" 
                                        referrerpolicy="no-referrer-when-downgrade">
                                    </iframe>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <div class="lmd-transport-grid">
                            <?php if (!empty($museum_data['nearest_tube_stations'])): ?>
                                <div class="lmd-transport-item">
                                    <h3>
                                        <svg class="lmd-tube-icon" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                            <circle cx="12" cy="12" r="10"/>
                                            <rect x="8" y="8" width="8" height="8" rx="2" fill="white"/>
                                        </svg>
                                        Nearest Tube Stations
                                    </h3>
                                    <p><?php echo esc_html($museum_data['nearest_tube_stations']); ?></p>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($museum_data['parking_options'])): ?>
                                <div class="lmd-transport-item">
                                    <h3>🅿️ Parking</h3>
                                    <p><?php echo esc_html($museum_data['parking_options']); ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </section>
                    <?php endif; ?>
                    
                    <!-- Visitor Information -->
                    <?php if (!empty($museum_data['opening_hours']) || !empty($museum_data['free_entry'])): ?>
                    <section class="lmd-section">
                        <h2>Visitor Information</h2>
                        
                        <div class="lmd-visitor-grid">
                            <?php if (!empty($museum_data['opening_hours'])): ?>
                                <div class="lmd-visitor-item lmd-compact">
                                    <h3>Opening Hours</h3>
                                    <p><?php echo esc_html($museum_data['opening_hours']); ?></p>
                                    <?php if (!empty($museum_data['closed_days'])): ?>
                                        <p><strong>Closed:</strong> <?php echo esc_html($museum_data['closed_days']); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($museum_data['free_entry']) || !empty($museum_data['adult_price'])): ?>
                                <div class="lmd-visitor-item lmd-compact">
                                    <h3>Admission</h3>
                                    <?php if ($museum_data['free_entry'] === 'Yes'): ?>
                                        <p class="lmd-free-entry">Free Entry</p>
                                    <?php else: ?>
                                        <?php if (!empty($museum_data['adult_price'])): ?>
                                            <p><strong>Adult:</strong> <?php echo esc_html($museum_data['adult_price']); ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($museum_data['child_price'])): ?>
                                            <p><strong>Child:</strong> <?php echo esc_html($museum_data['child_price']); ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($museum_data['senior_student_price'])): ?>
                                            <p><strong>Senior/Student:</strong> <?php echo esc_html($museum_data['senior_student_price']); ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($museum_data['family_ticket_price'])): ?>
                                            <p><strong>Family:</strong> <?php echo esc_html($museum_data['family_ticket_price']); ?></p>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="lmd-visitor-details">
                            <?php if (!empty($museum_data['typical_visit_duration'])): ?>
                                <p><strong>Typical Visit Duration:</strong> <?php echo esc_html($museum_data['typical_visit_duration']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($museum_data['peak_times'])): ?>
                                <p><strong>Peak Times:</strong> <?php echo esc_html($museum_data['peak_times']); ?></p>
                            <?php endif; ?>
                            <?php if (!empty($museum_data['age_suitability'])): ?>
                                <p><strong>Age Suitability:</strong> <?php echo esc_html($museum_data['age_suitability']); ?></p>
                            <?php endif; ?>
                        </div>
                    </section>
                    <?php endif; ?>
                    
                    <!-- Current Exhibitions -->
                    <?php if (!empty($museum_data['current_exhibitions']) || !empty($museum_data['permanent_highlights'])): ?>
                    <section class="lmd-section">
                        <h2>Exhibitions & Collections</h2>
                        
                        <?php if (!empty($museum_data['current_exhibitions'])): ?>
                            <div class="lmd-exhibitions">
                                <h3>Current Exhibitions</h3>
                                <p><?php echo wp_kses_post(nl2br($museum_data['current_exhibitions'])); ?></p>
                                <?php if (!empty($museum_data['exhibition_dates'])): ?>
                                    <p><strong>Dates:</strong> <?php echo esc_html($museum_data['exhibition_dates']); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($museum_data['permanent_highlights'])): ?>
                            <div class="lmd-permanent">
                                <h3>Permanent Highlights</h3>
                                <p><?php echo wp_kses_post(nl2br($museum_data['permanent_highlights'])); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($museum_data['collection_types'])): ?>
                            <div class="lmd-collections">
                                <h3>Collection Types</h3>
                                <p><?php echo esc_html($museum_data['collection_types']); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Exhibit Images -->
                        <?php if (!empty($museum_data['top_exhibit_image_1']) || !empty($museum_data['top_exhibit_image_2'])): ?>
                            <div class="lmd-exhibit-images">
                                <?php if (!empty($museum_data['top_exhibit_image_1'])): ?>
                                    <img src="<?php echo esc_url($museum_data['top_exhibit_image_1']); ?>" alt="Top Exhibit" class="lmd-exhibit-image">
                                <?php endif; ?>
                                <?php if (!empty($museum_data['top_exhibit_image_2'])): ?>
                                    <img src="<?php echo esc_url($museum_data['top_exhibit_image_2']); ?>" alt="Top Exhibit" class="lmd-exhibit-image">
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </section>
                    <?php endif; ?>
                    
                    <!-- Facilities -->
                    <?php if (!empty($museum_data['facilities']) || $museum_data['wheelchair_access'] === 'Yes'): ?>
                    <section class="lmd-section">
                        <h2>Facilities & Accessibility</h2>
                        
                        <?php if (!empty($museum_data['facilities'])): ?>
                            <div class="lmd-facilities">
                                <h3>Facilities</h3>
                                <p><?php echo esc_html($museum_data['facilities']); ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <div class="lmd-accessibility">
                            <h3>Accessibility</h3>
                            <div class="lmd-accessibility-grid">
                                <?php if ($museum_data['wheelchair_access'] === 'Yes'): ?>
                                    <span class="lmd-facility-badge">♿ Wheelchair Access</span>
                                <?php endif; ?>
                                <?php if ($museum_data['hearing_loop'] === 'Yes'): ?>
                                    <span class="lmd-facility-badge">🔊 Hearing Loop</span>
                                <?php endif; ?>
                                <?php if ($museum_data['toilets'] === 'Yes'): ?>
                                    <span class="lmd-facility-badge">🚻 Toilets</span>
                                <?php endif; ?>
                                <?php if ($museum_data['baby_changing'] === 'Yes'): ?>
                                    <span class="lmd-facility-badge">👶 Baby Changing</span>
                                <?php endif; ?>
                                <?php if ($museum_data['cafe_on_site'] === 'Yes'): ?>
                                    <span class="lmd-facility-badge">☕ Café</span>
                                <?php endif; ?>
                                <?php if ($museum_data['outdoor_space'] === 'Yes'): ?>
                                    <span class="lmd-facility-badge">🌳 Outdoor Space</span>
                                <?php endif; ?>
                            </div>
                            
                            <?php if (!empty($museum_data['accessibility_features'])): ?>
                                <p><?php echo esc_html($museum_data['accessibility_features']); ?></p>
                            <?php endif; ?>
                        </div>
                    </section>
                    <?php endif; ?>
                    
                    <!-- Reviews -->
                    <?php if (!empty($museum_data['visitor_quote_1']) || !empty($museum_data['google_rating'])): ?>
                    <section class="lmd-section">
                        <h2>Reviews</h2>
                        
                        <?php if (!empty($museum_data['google_rating'])): ?>
                            <div class="lmd-rating-summary lmd-compact">
                                <?php if (!empty($museum_data['google_reviews_url'])): ?>
                                    <a href="<?php echo esc_url($museum_data['google_reviews_url']); ?>" target="_blank" class="lmd-reviews-link">
                                <?php endif; ?>
                                <div class="lmd-rating-score">
                                    <span class="lmd-rating-number"><?php echo esc_html($museum_data['google_rating']); ?></span>
                                    <span class="lmd-rating-stars">★★★★★</span>
                                    <?php if (!empty($museum_data['google_review_count'])): ?>
                                        <span class="lmd-review-count">(<?php echo esc_html($museum_data['google_review_count']); ?> reviews)</span>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($museum_data['common_review_words'])): ?>
                                    <p class="lmd-review-keywords"><?php echo esc_html($museum_data['common_review_words']); ?></p>
                                <?php endif; ?>
                                <?php if (!empty($museum_data['google_reviews_url'])): ?>
                                    </a>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($museum_data['visitor_quote_1']) || !empty($museum_data['visitor_quote_2'])): ?>
                            <div class="lmd-visitor-quotes">
                                <?php if (!empty($museum_data['visitor_quote_1'])): ?>
                                    <blockquote class="lmd-quote">
                                        "<?php echo esc_html($museum_data['visitor_quote_1']); ?>"
                                    </blockquote>
                                <?php endif; ?>
                                <?php if (!empty($museum_data['visitor_quote_2'])): ?>
                                    <blockquote class="lmd-quote">
                                        "<?php echo esc_html($museum_data['visitor_quote_2']); ?>"
                                    </blockquote>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </section>
                    <?php endif; ?>
                    
                </main>
                
                <!-- Sidebar -->
                <aside class="lmd-sidebar">
                    
                    <!-- Quick Info -->
                    <div class="lmd-sidebar-widget">
                        <h3>Quick Info</h3>
                        <div class="lmd-quick-info">
                            <?php if (!empty($museum_data['opening_hours'])): ?>
                                <div class="lmd-quick-item">
                                    <strong>Hours:</strong><br>
                                    <?php echo esc_html($museum_data['opening_hours']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($museum_data['free_entry'] === 'Yes'): ?>
                                <div class="lmd-quick-item">
                                    <strong>Entry:</strong><br>
                                    <span class="lmd-free">Free</span>
                                </div>
                            <?php elseif (!empty($museum_data['adult_price'])): ?>
                                <div class="lmd-quick-item">
                                    <strong>Entry:</strong><br>
                                    <?php echo esc_html($museum_data['adult_price']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($museum_data['nearest_tube_stations'])): ?>
                                <div class="lmd-quick-item">
                                    <strong>Nearest Tube:</strong><br>
                                    <?php echo esc_html($museum_data['nearest_tube_stations']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Digital Resources -->
                    <?php if ($museum_data['virtual_tour_available'] === 'Yes' || $museum_data['audio_guide_app'] === 'Yes'): ?>
                    <div class="lmd-sidebar-widget">
                        <h3>Digital Resources</h3>
                        <div class="lmd-digital-resources">
                            <?php if ($museum_data['virtual_tour_available'] === 'Yes'): ?>
                                <p>✓ Virtual Tour Available</p>
                            <?php endif; ?>
                            <?php if ($museum_data['audio_guide_app'] === 'Yes'): ?>
                                <p>✓ Audio Guide App</p>
                            <?php endif; ?>
                            <?php if (!empty($museum_data['gallery_floor_plan_url'])): ?>
                                <a href="<?php echo esc_url($museum_data['gallery_floor_plan_url']); ?>" target="_blank">View Floor Plan</a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Social Links -->
                    <?php if (!empty($museum_data['instagram_link']) || !empty($museum_data['youtube_channel_link'])): ?>
                    <div class="lmd-sidebar-widget">
                        <h3>Museum Official Social Media</h3>
                        <div class="lmd-social-links">
                            <?php if (!empty($museum_data['instagram_link'])): ?>
                                <a href="<?php echo esc_url($museum_data['instagram_link']); ?>" target="_blank" class="lmd-social-link">
                                    <svg class="lmd-social-icon" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                    </svg>
                                    Instagram
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($museum_data['youtube_channel_link'])): ?>
                                <a href="<?php echo esc_url($museum_data['youtube_channel_link']); ?>" target="_blank" class="lmd-social-link">
                                    <svg class="lmd-social-icon" width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                    </svg>
                                    YouTube
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                </aside>
                
            </div>
        </div>
        
        <!-- Related Blog Articles -->
        <?php
        $museum_name = get_the_title();
        $related_posts = get_posts(array(
            'post_type' => 'post',
            'posts_per_page' => 5,
            'tag' => sanitize_title($museum_name),
            'post_status' => 'publish'
        ));
        
        if ($related_posts): ?>
            <section class="lmd-related-articles">
                <div class="lmd-container">
                    <h2>Related Blog Articles</h2>
                    <div class="lmd-articles-grid">
                        <?php foreach ($related_posts as $related_post): ?>
                            <article class="lmd-article-card">
                                <?php if (has_post_thumbnail($related_post->ID)): ?>
                                    <div class="lmd-article-image">
                                        <?php echo get_the_post_thumbnail($related_post->ID, 'medium'); ?>
                                    </div>
                                <?php endif; ?>
                                <div class="lmd-article-content">
                                    <h3><a href="<?php echo get_permalink($related_post->ID); ?>"><?php echo get_the_title($related_post->ID); ?></a></h3>
                                    <p><?php echo wp_trim_words(get_the_excerpt($related_post->ID), 20); ?></p>
                                    <a href="<?php echo get_permalink($related_post->ID); ?>" class="lmd-read-more">Read More</a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>
        
    <?php endwhile; ?>
</div>

<?php get_footer(); ?>