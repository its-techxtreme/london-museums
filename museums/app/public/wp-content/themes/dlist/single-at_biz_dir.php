<?php
/**
 * Single Museum Template - Professional Design Matching Reference
 * Displays all detailed information from the data sheet in professional boxes
 */

get_header('custom');

// Get the post data
if (have_posts()) : while (have_posts()) : the_post();
    $post_id = get_the_ID();
    $museum_title = get_the_title();
    $museum_content = get_the_content();
    $museum_excerpt = get_the_excerpt();
    
    // Get all meta data fields
    $hero_image = get_post_meta($post_id, '_hero_image_url', true);
    $interior_image = get_post_meta($post_id, '_interior_image_url', true);
    $exhibit_image_1 = get_post_meta($post_id, '_top_exhibit_image_1', true);
    $exhibit_image_2 = get_post_meta($post_id, '_top_exhibit_image_2', true);
    $youtube_video = get_post_meta($post_id, '_youtube_video_link', true);
    $official_website = get_post_meta($post_id, '_official_website', true);
    $instagram_link = get_post_meta($post_id, '_instagram_link', true);
    
    // Basic Information
    $alternative_names = get_post_meta($post_id, '_alternative_names', true);
    $year_established = get_post_meta($post_id, '_year_established', true);
    $public_private = get_post_meta($post_id, '_public_private', true);
    $size_sqm = get_post_meta($post_id, '_size_sqm', true);
    $annual_visitors = get_post_meta($post_id, '_annual_visitors', true);
    
    // Location Information
    $address = get_post_meta($post_id, '_address', true);
    $city = get_post_meta($post_id, '_city', true);
    $postcode = get_post_meta($post_id, '_postcode', true);
    $borough = get_post_meta($post_id, '_borough', true);
    $latitude = get_post_meta($post_id, '_latitude', true);
    $longitude = get_post_meta($post_id, '_longitude', true);
    $nearest_tube = get_post_meta($post_id, '_nearest_tube_stations', true);
    $parking_options = get_post_meta($post_id, '_parking_options', true);
    
    // Visitor Information
    $opening_hours = get_post_meta($post_id, '_opening_hours', true);
    $closed_days = get_post_meta($post_id, '_closed_days', true);
    $free_entry = get_post_meta($post_id, '_free_entry', true);
    $adult_price = get_post_meta($post_id, '_adult_price', true);
    $child_price = get_post_meta($post_id, '_child_price', true);
    $senior_student_price = get_post_meta($post_id, '_senior_student_price', true);
    $family_ticket_price = get_post_meta($post_id, '_family_ticket_price', true);
    $online_booking_required = get_post_meta($post_id, '_online_booking_required', true);
    $booking_link = get_post_meta($post_id, '_booking_link', true);
    $group_tours_available = get_post_meta($post_id, '_group_tours_available', true);
    $tour_details = get_post_meta($post_id, '_tour_details', true);
    $typical_visit_duration = get_post_meta($post_id, '_typical_visit_duration', true);
    $peak_times = get_post_meta($post_id, '_peak_times', true);
    $age_suitability = get_post_meta($post_id, '_age_suitability', true);
    $school_trip_friendly = get_post_meta($post_id, '_school_trip_friendly', true);
    
    // Facilities & Accessibility
    $facilities = get_post_meta($post_id, '_facilities', true);
    $accessibility_features = get_post_meta($post_id, '_accessibility_features', true);
    $wheelchair_access = get_post_meta($post_id, '_wheelchair_access', true);
    $hearing_loop = get_post_meta($post_id, '_hearing_loop', true);
    $toilets = get_post_meta($post_id, '_toilets', true);
    $baby_changing = get_post_meta($post_id, '_baby_changing', true);
    $cafe_on_site = get_post_meta($post_id, '_cafe_on_site', true);
    $outdoor_space = get_post_meta($post_id, '_outdoor_space', true);
    
    // Exhibitions & Collections
    $current_exhibitions = get_post_meta($post_id, 'current_exhibitions', true);
    $exhibition_dates = get_post_meta($post_id, '_exhibition_dates', true);
    $permanent_highlights = get_post_meta($post_id, 'permanent_highlights', true);
    $collection_types = get_post_meta($post_id, 'collection_types', true);
    $kids_exhibits = get_post_meta($post_id, '_kids_exhibits', true);
    
    // Digital Resources
    $virtual_tour_available = get_post_meta($post_id, '_virtual_tour_available', true);
    $audio_guide_app = get_post_meta($post_id, '_audio_guide_app', true);
    $gallery_floor_plan_url = get_post_meta($post_id, '_gallery_floor_plan_url', true);
    
    // Reviews & Ratings
    $google_rating = get_post_meta($post_id, '_google_rating', true);
    $google_review_count = get_post_meta($post_id, '_google_review_count', true);
    $most_common_review_words = get_post_meta($post_id, '_most_common_review_words', true);
    $visitor_quote_1 = get_post_meta($post_id, '_visitor_quote_1', true);
    $visitor_quote_2 = get_post_meta($post_id, '_visitor_quote_2', true);
    $visitor_quote_3 = get_post_meta($post_id, '_visitor_quote_3', true);
    $google_reviews_url = get_post_meta($post_id, '_google_reviews_url', true);
    
    // Discounts & Passes
    $london_pass_accepted = get_post_meta($post_id, '_london_pass_accepted', true);
    $national_art_pass_accepted = get_post_meta($post_id, '_national_art_pass_accepted', true);
    $student_nhs_discounts = get_post_meta($post_id, '_student_nhs_discounts', true);
    
    // Events & Programs
    $upcoming_events = get_post_meta($post_id, '_upcoming_events', true);
    $event_booking_link = get_post_meta($post_id, '_event_booking_link', true);
    $educational_programs = get_post_meta($post_id, '_educational_programs', true);
    $school_workshops = get_post_meta($post_id, '_school_workshops', true);
    $art_classes_courses = get_post_meta($post_id, '_art_classes_courses', true);
    
    // SEO
    $seo_title = get_post_meta($post_id, '_seo_title', true);
    $seo_description = get_post_meta($post_id, '_seo_description', true);
    $tags = get_post_meta($post_id, '_tags', true);
?>


<style>
    .museum-single-page {
        background: #f5f2ea;
        min-height: 100vh;
        padding-top: 80px;
    }
    
    .museum-hero {
        position: relative;
        height: 400px;
        background: linear-gradient(135deg, rgba(30, 58, 138, 0.4), rgba(59, 130, 246, 0.4));
        background-size: cover;
        background-position: center;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 40px;
        border-radius: 12px;
        overflow: hidden;
    }
    
    .museum-hero[style*="background-image"] {
        background-size: cover !important;
        background-position: center !important;
    }
    
    .museum-hero::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-image: inherit;
        background-size: cover;
        background-position: center;
        filter: blur(3px);
        transform: scale(1.05);
        z-index: 1;
    }
    
    .museum-hero-content {
        position: relative;
        z-index: 2;
        text-align: center;
        color: white;
        max-width: 500px;
        padding: 25px 20px;
        background: rgba(0, 0, 0, 0.3);
        border-radius: 12px;
        backdrop-filter: blur(2px);
    }
    
    .museum-hero h1 {
        font-size: 2.5rem;
        font-weight: 700;
        margin-bottom: 15px;
        color: #fbbf24;
        text-shadow: 2px 2px 8px rgba(0,0,0,0.9);
    }
    
    .museum-hero p {
        font-size: 1.1rem;
        color: #f3f4f6;
        text-shadow: 1px 1px 6px rgba(0,0,0,0.9);
    }
    
    .museum-content-wrapper {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 40px;
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .museum-main-content {
        background: white;
        padding: 0;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    
    .museum-sidebar {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .info-box {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        overflow: hidden;
        border-left: 4px solid #e5e7eb;
    }
    
    .info-box.admission-box {
        border-left-color: #dc2626;
    }
    
    .info-box.opening-box {
        border-left-color: #10b981;
    }
    
    .info-box.address-box {
        border-left-color: #3b82f6;
    }
    
    .info-box.transport-box {
        border-left-color: #8b5cf6;
    }
    
    .info-box.facilities-box {
        border-left-color: #f59e0b;
    }
    
    .info-box.contact-box {
        border-left-color: #ec4899;
    }
    
    .info-box.connect-box {
        border-left-color: #6366f1;
    }
    
    .info-box.navigation-box {
        border-left-color: #6b7280;
    }
    
    .info-box.reviews-box {
        border-left-color: #f59e0b;
    }
    
    .info-box-header {
        padding: 20px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .info-box-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #1f2937;
        margin: 0;
    }
    
    /* Make emojis in info box headers much larger */
    .info-box-header span {
        font-size: 2.2rem !important;
        line-height: 1;
        display: inline-block;
        vertical-align: middle;
    }
    
    /* Make museum facilities emoji even larger */
    .facilities-box .info-box-header span {
        font-size: 2.8rem !important;
    }
    
    /* Make emojis in info rows larger */
    .info-label {
        font-weight: 600;
        color: #6b7280;
        font-size: 0.9rem;
    }
    
    .info-label span {
        font-size: 1.6rem !important;
        margin-right: 8px;
        display: inline-block;
        vertical-align: middle;
    }
    
    /* Make transport emojis even larger */
    .transport-box .info-label {
        font-size: 0.9rem;
        font-weight: 600;
        color: #6b7280;
    }
    
    /* Target the transport emoji spans specifically */
    .transport-emoji {
        font-size: 2.6rem !important;
        margin-right: 12px;
        display: inline-block;
        vertical-align: middle;
    }
    
    .info-box-content {
        padding: 20px;
    }
    
    .facilities-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }
    
    .facility-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #f3f4f6;
    }
    
    .facility-item:last-child {
        border-bottom: none;
    }
    
    .facility-name {
        font-weight: 500;
        color: #374151;
        font-size: 0.9rem;
    }
    
    .facility-available {
        color: #059669;
        font-weight: 600;
        font-size: 1.2rem;
    }
    
    .facility-unavailable {
        color: #dc2626;
        font-weight: 600;
        font-size: 1.2rem;
    }
    
    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #f3f4f6;
    }
    
    .info-row:last-child {
        border-bottom: none;
    }
    
    .info-label {
        font-weight: 600;
        color: #6b7280;
        font-size: 0.9rem;
    }
    
    .info-value {
        color: #1f2937;
        font-weight: 500;
    }
    
    .price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
    }
    
    .price-label {
        font-weight: 500;
        color: #374151;
    }
    
    .price-value {
        font-weight: 600;
        color: #1f2937;
    }
    
    .section {
        padding: 30px;
        border-bottom: 1px solid #f3f4f6;
    }
    
    .section:last-child {
        border-bottom: none;
    }
    
    .section-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 3px solid #3b82f6;
    }
    
    .museum-image {
        width: 100%;
        height: 300px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 20px;
    }
    
    .museum-text {
        line-height: 1.8;
        color: #4b5563;
        font-size: 1rem;
    }
    
    .facilities-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
        margin-top: 15px;
    }
    
    .facility-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 0;
        font-size: 0.9rem;
    }
    
    .facility-available {
        color: #059669;
        font-weight: 600;
    }
    
    .facility-unavailable {
        color: #dc2626;
        font-weight: 600;
    }
    
    .map-container {
        width: 100%;
        height: 250px;
        border-radius: 8px;
        overflow: hidden;
        margin-top: 15px;
    }
    
    .map-container iframe {
        width: 100%;
        height: 100%;
        border: none;
    }
    
    .btn {
        display: inline-block;
        background: #3b82f6;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        text-align: center;
    }
    
    .btn:hover {
        background: #2563eb;
        transform: translateY(-2px);
    }
    
    .btn-secondary {
        background: #6b7280;
    }
    
    .btn-secondary:hover {
        background: #4b5563;
    }
    
    .image-button {
        display: block;
        text-decoration: none;
        margin-bottom: 10px;
        height: 50px;
        border-radius: 8px;
        overflow: hidden;
        border: 2px solid #e5e7eb;
        transition: all 0.3s ease;
    }
    
    .image-button img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }
    
    .image-button.youtube-button {
        background: #000000;
        border: 2px solid #000000;
    }
    
    .image-button.youtube-button img {
        object-fit: cover;
        transform: scale(1.1);
    }
    
    .image-button:hover {
        transform: scale(1.02);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-color: #3b82f6;
    }
    
    .image-button.youtube-button:hover {
        border-color: #3b82f6;
    }
    
    .video-container {
        position: relative;
        width: 100%;
        height: 0;
        padding-bottom: 56.25%;
        margin: 20px 0;
    }
    
    .video-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border-radius: 8px;
    }
    
    .badge {
        display: inline-block;
        background: #10b981;
        color: white;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 600;
        margin-right: 5px;
    }
    
    .badge.free { background: #10b981; }
    .badge.paid { background: #f59e0b; }
    .badge.accessible { background: #3b82f6; }
    
    .reviews-horizontal-section {
        background: white;
        padding: 40px 0;
        margin: 40px 0 0 0;
        border-top: 1px solid #e5e7eb;
    }
    
    .reviews-horizontal-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
    }
    
    .reviews-horizontal-title {
        font-size: 2rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 30px;
        text-align: center;
        padding-bottom: 15px;
        border-bottom: 3px solid #3b82f6;
    }
    
    .reviews-horizontal-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        align-items: start;
    }
    
    .reviews-horizontal-left {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .reviews-horizontal-right {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    
    .rating-item, .review-words-item {
        background: #f8fafc;
        padding: 20px;
        border-radius: 8px;
        border-left: 4px solid #f59e0b;
    }
    
    .quote-horizontal {
        background: #f0f9ff;
        border-left: 4px solid #3b82f6;
        padding: 20px;
        border-radius: 0 8px 8px 0;
        font-style: italic;
        font-size: 1.1rem;
        line-height: 1.6;
    }
    
    .reviews-link-container {
        margin-top: 30px;
        text-align: center;
    }
    
    .google-reviews-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #4285f4;
        color: white;
        padding: 12px 24px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 500;
        font-size: 1rem;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(66, 133, 244, 0.3);
    }
    
    .google-reviews-link:hover {
        background: #3367d6;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(66, 133, 244, 0.4);
        color: white;
        text-decoration: none;
    }
    
    .google-reviews-icon {
        font-size: 1.2rem;
    }
    
    .external-link-icon {
        font-size: 0.9rem;
        opacity: 0.8;
    }
    
    @media (max-width: 768px) {
        .reviews-horizontal-grid {
            grid-template-columns: 1fr;
            gap: 30px;
        }
        
        .reviews-horizontal-title {
            font-size: 1.5rem;
        }
        
        /* Fix social media button images on mobile */
        .image-button img {
            width: 90% !important;
            height: 90% !important;
            object-fit: contain !important;
        }
        
        .image-button.youtube-button img {
            width: 90% !important;
            height: 90% !important;
            object-fit: contain !important;
            transform: none !important;
        }
    }
    
    .upcoming-events-detached {
        background: #f5f2ea;
        padding: 40px 0;
        margin: 40px 0;
    }
    
    .upcoming-events-box {
        background: white;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        padding: 30px;
        margin: 0 auto;
        max-width: 500px;
        text-align: center;
    }
    
    .upcoming-events-box .section-title {
        margin-bottom: 20px;
        text-align: center;
    }
    
    .events-content-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }
    
    .events-text {
        font-size: 1rem;
        color: #4b5563;
        line-height: 1.8;
    }
    
    .events-book-btn {
        display: inline-block;
        margin-top: 0 !important;
        padding: 8px 15px;
        font-size: 0.9rem;
    }
    
    .educational-programs-top-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }
    
    .educational-programs-bottom-row {
        display: flex;
        justify-content: center;
        align-items: flex-start;
    }
    
    .program-item-left {
        text-align: left;
        flex: 1;
        margin-right: 20px;
    }
    
    .program-item-right {
        text-align: right;
        flex: 1;
        margin-left: 20px;
    }
    
    .program-item-center {
        text-align: center;
    }
    
    .museum-text p {
        font-size: 1.1rem !important;
        font-weight: 600 !important;
        text-align: center !important;
    }
    
    .section .museum-text {
        text-align: center;
    }
    
    /* Educational Programs body text styling */
    .educational-programs-top-row .program-item-left,
    .educational-programs-top-row .program-item-right,
    .educational-programs-bottom-row .program-item-center {
        font-size: 1.1rem !important;
        font-weight: 600 !important;
    }
    
    /* Reviews section body text styling */
    .reviews-horizontal-content .rating-item,
    .reviews-horizontal-content .review-words-item,
    .reviews-horizontal-content .quote-horizontal {
        font-size: 1.1rem !important;
        font-weight: 600 !important;
        text-align: center !important;
    }
    
    /* Upcoming Events body text styling */
    .upcoming-events-box .events-text {
        font-size: 1.1rem !important;
        font-weight: 600 !important;
        text-align: center !important;
    }
    
    .quote {
        background: #f0f9ff;
        border-left: 4px solid #3b82f6;
        padding: 20px;
        margin: 20px 0;
        border-radius: 0 8px 8px 0;
        font-style: italic;
    }
    
    @media (max-width: 768px) {
        .museum-content-wrapper {
            grid-template-columns: 1fr;
            gap: 30px;
            display: block;
        }
        
        .museum-hero {
            height: 50vh;
            min-height: 300px;
            padding: 80px 20px 40px;
        }
        
        .museum-hero h1 {
            font-size: 1.8rem;
            line-height: 1.2;
            margin-bottom: 15px;
        }
        
        .museum-hero p {
            font-size: 0.95rem;
            line-height: 1.4;
        }
        
        .museum-sidebar {
            order: -1;
            margin-bottom: 20px;
            position: static;
            width: 100%;
        }
        
        .museum-main-content {
            width: 100%;
        }
        
        .info-box {
            margin-bottom: 15px;
            padding: 15px;
        }
        
        .info-box h3 {
            font-size: 1rem;
            margin-bottom: 10px;
        }
        
        .info-box p, .info-box .info-item {
            font-size: 0.9rem;
            margin-bottom: 8px;
        }
        
        .section {
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 1.4rem;
            margin-bottom: 15px;
        }
        
        .museum-text p {
            font-size: 0.95rem;
            line-height: 1.5;
        }
        
        .facilities-grid {
            grid-template-columns: 1fr;
            gap: 10px;
        }
        
        .facility-item {
            padding: 10px;
            font-size: 0.9rem;
        }
        
        .image-gallery {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        
        .gallery-item img {
            height: 200px;
        }
        
        .youtube-embed {
            height: 200px;
        }
        
        .reviews-horizontal-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .upcoming-events-box {
            padding: 20px;
            margin: 0 10px;
        }
        
        .events-content-wrapper {
            flex-direction: column;
            gap: 10px;
        }
        
        .events-book-btn {
            padding: 10px 20px;
            font-size: 0.9rem;
        }
    }
    
    @media (max-width: 480px) {
        .museum-hero {
            height: 40vh;
            min-height: 250px;
            padding: 70px 15px 30px;
        }
        
        .museum-hero h1 {
            font-size: 1.5rem;
        }
        
        .museum-hero p {
            font-size: 0.9rem;
        }
        
        .info-box {
            padding: 12px;
        }
        
        .info-box h3 {
            font-size: 0.9rem;
        }
        
        .info-box p, .info-box .info-item {
            font-size: 0.85rem;
        }
        
        .section-title {
            font-size: 1.2rem;
        }
        
        .museum-text p {
            font-size: 0.9rem;
        }
        
        .facility-item {
            padding: 8px;
            font-size: 0.85rem;
        }
        
        .gallery-item img {
            height: 150px;
        }
        
        .youtube-embed {
            height: 180px;
        }
        
        .upcoming-events-box {
            padding: 15px;
            margin: 0 5px;
        }
        
        .events-text {
            font-size: 0.9rem;
        }
        
        .events-book-btn {
            padding: 8px 16px;
            font-size: 0.85rem;
        }
    }
</style>

<div class="museum-single-page">
    <div class="container">
        <!-- Hero Section -->
        <div class="museum-hero" <?php if (!empty($hero_image)): ?>style="background-image: url('<?php echo esc_url($hero_image); ?>');"<?php endif; ?>>
            <div class="museum-hero-content">
                <h1><?php echo esc_html($museum_title); ?></h1>
                <?php if (!empty($museum_excerpt)): ?>
                    <p><?php echo esc_html($museum_excerpt); ?></p>
                <?php endif; ?>
                <?php if (!empty($alternative_names)): ?>
                    <p style="font-size: 1rem; opacity: 0.8; margin-top: 10px;">Also known as: <?php echo esc_html($alternative_names); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="museum-content-wrapper">
            <!-- Main Content -->
            <div class="museum-main-content">
                <!-- About Section -->
                <div class="section">
                    <h2 class="section-title">About This Museum</h2>
                    <div class="museum-text">
                        <?php if (!empty($museum_content)): ?>
                            <?php echo wpautop($museum_content); ?>
                        <?php else: ?>
                            <p>Welcome to <?php echo esc_html($museum_title); ?>. This is one of London's fascinating museums offering unique exhibits and experiences.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Museum Images -->
                <?php if (!empty($hero_image)): ?>
                <div class="section">
                    <h3 class="section-title">Museum View</h3>
                    <img src="<?php echo esc_url($hero_image); ?>" alt="<?php echo esc_attr($museum_title); ?>" class="museum-image" loading="lazy">
                </div>
                <?php endif; ?>

                <?php if (!empty($interior_image)): ?>
                <div class="section">
                    <h3 class="section-title">Interior Views</h3>
                    <img src="<?php echo esc_url($interior_image); ?>" alt="Interior of <?php echo esc_attr($museum_title); ?>" class="museum-image" loading="lazy">
                </div>
                <?php endif; ?>

                <!-- Featured Exhibits -->
                <?php if (!empty($exhibit_image_1) || !empty($exhibit_image_2)): ?>
                <div class="section">
                    <h3 class="section-title">Featured Exhibits</h3>
                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        <?php if (!empty($exhibit_image_1)): ?>
                            <img src="<?php echo esc_url($exhibit_image_1); ?>" alt="Featured exhibit at <?php echo esc_attr($museum_title); ?>" class="museum-image" loading="lazy" style="width: 100%; height: 300px; object-fit: cover; border-radius: 8px;">
                        <?php endif; ?>
                        <?php if (!empty($exhibit_image_2)): ?>
                            <img src="<?php echo esc_url($exhibit_image_2); ?>" alt="Featured exhibit at <?php echo esc_attr($museum_title); ?>" class="museum-image" loading="lazy" style="width: 100%; height: 300px; object-fit: cover; border-radius: 8px;">
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- YouTube Video -->
                <?php if (!empty($youtube_video)): 
                    // Convert YouTube URL to embed format
                    $embed_url = '';
                    if (strpos($youtube_video, 'youtube.com/watch?v=') !== false) {
                        $video_id = substr($youtube_video, strpos($youtube_video, 'v=') + 2);
                        $embed_url = 'https://www.youtube.com/embed/' . $video_id;
                    } elseif (strpos($youtube_video, 'youtu.be/') !== false) {
                        $video_id = substr($youtube_video, strpos($youtube_video, 'youtu.be/') + 9);
                        $embed_url = 'https://www.youtube.com/embed/' . $video_id;
                    } elseif (strpos($youtube_video, 'youtube.com/embed/') !== false) {
                        $embed_url = $youtube_video;
                    } else {
                        $embed_url = $youtube_video;
                    }
                ?>
                <div class="section">
                    <h3 class="section-title">Virtual Tour</h3>
                    <div class="video-container">
                        <iframe src="<?php echo esc_url($embed_url); ?>" frameborder="0" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Current Exhibitions -->
                <?php if (!empty($current_exhibitions)): ?>
                <div class="section">
                    <h3 class="section-title">Current Exhibitions</h3>
                    <div class="museum-text">
                        <?php echo wpautop(esc_html($current_exhibitions)); ?>
                        <?php if (!empty($exhibition_dates)): ?>
                            <p><strong>Dates:</strong> <?php echo esc_html($exhibition_dates); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Permanent Highlights -->
                <?php if (!empty($permanent_highlights)): ?>
                <div class="section">
                    <h3 class="section-title">Permanent Highlights</h3>
                    <div class="museum-text">
                        <?php echo wpautop(esc_html($permanent_highlights)); ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Collection Types -->
                <?php if (!empty($collection_types)): ?>
                <div class="section">
                    <h3 class="section-title">Collection Types</h3>
                    <div class="museum-text">
                        <?php echo wpautop(esc_html($collection_types)); ?>
                    </div>
                </div>
                <?php endif; ?>

                    <!-- Kids Exhibits -->
                    <?php if (!empty($kids_exhibits)): ?>
                    <div class="section">
                        <h3 class="section-title">Kids Exhibits</h3>
                        <div class="museum-text">
                            <?php echo wpautop(wp_kses($kids_exhibits === 'Yes' ? '<span style="color: #10b981;">✓</span> Available' : ($kids_exhibits === 'No' ? '<span style="color: #ef4444;">✗</span> Not available' : $kids_exhibits), array('span' => array('style' => array())))); ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Educational Programs -->
                    <?php if (!empty($educational_programs) || !empty($school_workshops) || !empty($art_classes_courses)): ?>
                    <div class="section">
                        <h3 class="section-title">Educational Programs</h3>
                        <div class="museum-text">
                            <div class="educational-programs-top-row">
                                <?php if (!empty($educational_programs)): ?>
                                <div class="program-item-left">
                                    <strong>Educational Programs:</strong><br><?php echo wp_kses($educational_programs === 'Yes' ? '<span style="color: #10b981;">✓</span> Available' : ($educational_programs === 'No' ? '<span style="color: #ef4444;">✗</span> Not available' : $educational_programs), array('span' => array('style' => array()))); ?>
                                </div>
                                <?php endif; ?>
                                <?php if (!empty($school_workshops)): ?>
                                <div class="program-item-right">
                                    <strong>School Workshops:</strong><br><?php echo wp_kses($school_workshops === 'Yes' ? '<span style="color: #10b981;">✓</span> Available' : ($school_workshops === 'No' ? '<span style="color: #ef4444;">✗</span> Not available' : $school_workshops), array('span' => array('style' => array()))); ?>
                                </div>
                                <?php endif; ?>
                            </div>
                            <?php if (!empty($art_classes_courses)): ?>
                            <div class="educational-programs-bottom-row">
                                <div class="program-item-center">
                                    <strong>Art Classes:</strong><br><?php echo wp_kses($art_classes_courses === 'Yes' ? '<span style="color: #10b981;">✓</span> Available' : ($art_classes_courses === 'No' ? '<span style="color: #ef4444;">✗</span> Not available' : $art_classes_courses), array('span' => array('style' => array()))); ?>
                                </div>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>


            </div>

            <!-- Sidebar -->
            <div class="museum-sidebar">
                <!-- Admission Box -->
                <div class="info-box admission-box">
                    <div class="info-box-header">
                        <span style="color: #dc2626;">🎫</span>
                        <h3 class="info-box-title">ADMISSION</h3>
                    </div>
                    <div class="info-box-content">
                        <?php if ($free_entry === 'Yes'): ?>
                            <div class="info-row">
                                <span class="info-label">Entry</span>
                                <span class="badge free">FREE</span>
                            </div>
                        <?php else: ?>
                            <?php if (!empty($adult_price)): ?>
                            <div class="price-row">
                                <span class="price-label">Adult</span>
                                <span class="price-value"><?php echo esc_html($adult_price); ?></span>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($child_price)): ?>
                            <div class="price-row">
                                <span class="price-label">Child</span>
                                <span class="price-value"><?php echo esc_html($child_price); ?></span>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($senior_student_price)): ?>
                            <div class="price-row">
                                <span class="price-label">Senior/Student</span>
                                <span class="price-value"><?php echo esc_html($senior_student_price); ?></span>
                            </div>
                            <?php endif; ?>
                            <?php if (!empty($family_ticket_price)): ?>
                            <div class="price-row">
                                <span class="price-label">Family</span>
                                <span class="price-value"><?php echo esc_html($family_ticket_price); ?></span>
                            </div>
                            <?php endif; ?>
                        <?php endif; ?>
                        
                        <?php if ($london_pass_accepted === 'Yes' || $national_art_pass_accepted === 'Yes'): ?>
                        <div style="margin-top: 15px; padding-top: 15px; border-top: 1px solid #e5e7eb;">
                            <div class="info-box-title" style="font-size: 0.9rem; margin-bottom: 10px;">MEMBERSHIP DISCOUNTS</div>
                            <?php if ($london_pass_accepted === 'Yes'): ?>
                            <div class="price-row">
                                <span class="price-label">♥ Art Fund</span>
                                <span class="price-value" style="color: #059669;">FREE entry</span>
                            </div>
                            <?php endif; ?>
                            <?php if ($national_art_pass_accepted === 'Yes'): ?>
                            <div class="price-row">
                                <span class="price-label">🌿 National Trust</span>
                                <span class="price-value" style="color: #059669;">Discount available</span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Opening Hours Box -->
                <?php if (!empty($opening_hours)): ?>
                <div class="info-box opening-box">
                    <div class="info-box-header">
                        <span style="color: #10b981;">🕒</span>
                        <h3 class="info-box-title">OPEN TIMES</h3>
                    </div>
                    <div class="info-box-content">
                        <div class="museum-text" style="font-size: 0.9rem;">
                            <?php echo esc_html($opening_hours); ?>
                            <?php if (!empty($closed_days)): ?>
                                <br><br><strong>Closed:</strong> <?php echo esc_html($closed_days); ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Address Box -->
                <?php if (!empty($address)): ?>
                <div class="info-box address-box">
                    <div class="info-box-header">
                        <span style="color: #3b82f6;">📍</span>
                        <h3 class="info-box-title">ADDRESS</h3>
                    </div>
                    <div class="info-box-content">
                        <div class="museum-text" style="font-size: 0.9rem;">
                            <?php echo esc_html($address); ?><br>
                            <?php if (!empty($postcode)): ?>
                                <?php echo esc_html($postcode); ?><br>
                            <?php endif; ?>
                            <?php if (!empty($borough)): ?>
                                <?php echo esc_html($borough); ?>, London
                            <?php endif; ?>
                        </div>
                        
                        <!-- Google Maps -->
                        <div class="map-container">
                            <iframe
                                src="https://maps.google.com/maps?q=<?php echo urlencode($address . ', London, UK'); ?>&t=&z=15&ie=UTF8&iwloc=&output=embed"
                                allowfullscreen="" loading="lazy">
                            </iframe>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- How to Get There Box -->
                <?php if (!empty($nearest_tube) || !empty($parking_options)): ?>
                <div class="info-box transport-box">
                    <div class="info-box-header">
                        <span style="color: #8b5cf6;">🚇</span>
                        <h3 class="info-box-title">HOW TO GET THERE</h3>
                    </div>
                    <div class="info-box-content">
                        <?php if (!empty($nearest_tube)): ?>
                        <div class="info-row">
                            <span class="info-label">
                                <span class="transport-emoji">🚇</span> UNDERGROUND
                            </span>
                            <span class="info-value"><?php echo esc_html($nearest_tube); ?></span>
                        </div>
                        <?php endif; ?>
                        <?php if (!empty($parking_options)): ?>
                        <div class="info-row">
                            <span class="info-label">
                                <span class="transport-emoji">🅿️</span> PARKING
                            </span>
                            <span class="info-value"><?php echo esc_html($parking_options); ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Museum Facilities Box -->
                <div class="info-box facilities-box">
                    <div class="info-box-header">
                        <span style="color: #f59e0b;">🏢</span>
                        <h3 class="info-box-title">MUSEUM FACILITIES</h3>
                    </div>
                    <div class="info-box-content">
                            <div class="facilities-grid">
                                <div class="facility-item">
                                    <span class="facility-name">Cafe</span>
                                    <span class="<?php echo $cafe_on_site === 'Yes' ? 'facility-available' : 'facility-unavailable'; ?>"><?php echo $cafe_on_site === 'Yes' ? '✓' : '✗'; ?></span>
                                </div>
                                <div class="facility-item">
                                    <span class="facility-name">Toilets</span>
                                    <span class="<?php echo $toilets === 'Yes' ? 'facility-available' : 'facility-unavailable'; ?>"><?php echo $toilets === 'Yes' ? '✓' : '✗'; ?></span>
                                </div>
                                <div class="facility-item">
                                    <span class="facility-name">Wheelchair Access</span>
                                    <span class="<?php echo $wheelchair_access === 'Yes' ? 'facility-available' : 'facility-unavailable'; ?>"><?php echo $wheelchair_access === 'Yes' ? '✓' : '✗'; ?></span>
                                </div>
                                <div class="facility-item">
                                    <span class="facility-name">Hearing Loop</span>
                                    <span class="<?php echo $hearing_loop === 'Yes' ? 'facility-available' : 'facility-unavailable'; ?>"><?php echo $hearing_loop === 'Yes' ? '✓' : '✗'; ?></span>
                                </div>
                                <div class="facility-item">
                                    <span class="facility-name">Baby Changing</span>
                                    <span class="<?php echo $baby_changing === 'Yes' ? 'facility-available' : 'facility-unavailable'; ?>"><?php echo $baby_changing === 'Yes' ? '✓' : '✗'; ?></span>
                                </div>
                                <div class="facility-item">
                                    <span class="facility-name">Outdoor Space</span>
                                    <span class="<?php echo $outdoor_space === 'Yes' ? 'facility-available' : 'facility-unavailable'; ?>"><?php echo $outdoor_space === 'Yes' ? '✓' : '✗'; ?></span>
                                </div>
                            </div>
                    </div>
                </div>

                <!-- Contact Details Box -->
                <div class="info-box contact-box">
                    <div class="info-box-header">
                        <span style="color: #ec4899;">📞</span>
                        <h3 class="info-box-title">CONTACT DETAILS</h3>
                    </div>
                    <div class="info-box-content">
                        <?php if (!empty($official_website)): ?>
                        <div class="info-row">
                            <span class="info-label">🌐 Website</span>
                            <span class="info-value"><a href="<?php echo esc_url($official_website); ?>" target="_blank" style="color: #3b82f6;">Visit website</a></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (!empty($instagram_link)): ?>
                        <div class="info-row">
                            <span class="info-label">📱 Social</span>
                            <span class="info-value"><a href="<?php echo esc_url($instagram_link); ?>" target="_blank" style="color: #3b82f6;">Instagram</a></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Social Media Buttons -->
                <?php if (!empty($instagram_link) || !empty($youtube_video)): ?>
                <div class="info-box connect-box">
                    <div class="info-box-header">
                        <span style="color: #6366f1;">🔗</span>
                        <h3 class="info-box-title">CONNECT</h3>
                    </div>
                    <div class="info-box-content">
                        <?php if (!empty($instagram_link)): ?>
                        <a href="<?php echo esc_url($instagram_link); ?>" target="_blank" class="image-button">
                            <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/instagram-button.webp" alt="Follow us on Instagram">
                        </a>
                        <?php endif; ?>
                        
                        <?php if (!empty($youtube_video)): ?>
                        <a href="<?php echo esc_url($youtube_video); ?>" target="_blank" class="image-button youtube-button">
                            <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/10/youtube-button.webp" alt="Watch our virtual tour on YouTube">
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>


                <!-- Back to Museums -->
                <div class="info-box navigation-box">
                    <div class="info-box-content">
                        <a href="<?php echo esc_url(home_url('/all-museums')); ?>" class="btn btn-secondary" style="width: 100%; text-align: center;">← Back to All Museums</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Events Detached Section -->
    <?php if (!empty($upcoming_events)): ?>
    <div class="upcoming-events-detached">
        <div class="container">
            <div class="upcoming-events-box">
                <h3 class="section-title">Upcoming Events</h3>
                <div class="events-content-wrapper">
                    <span class="events-text"><?php echo esc_html($upcoming_events); ?></span>
                    <?php if (!empty($event_booking_link)): ?>
                        <a href="<?php echo esc_url($event_booking_link); ?>" target="_blank" class="btn events-book-btn">Book Events</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Reviews & Ratings Horizontal Section -->
    <?php if (!empty($google_rating) || !empty($visitor_quote_1) || !empty($visitor_quote_2) || !empty($visitor_quote_3)): ?>
    <div class="reviews-horizontal-section">
        <div class="container">
            <div class="reviews-horizontal-content">
                <h2 class="reviews-horizontal-title">Reviews & Ratings</h2>
                
                <div class="reviews-horizontal-grid">
                    <div class="reviews-horizontal-left">
                        <?php if (!empty($google_rating)): ?>
                        <div class="rating-item">
                            <strong>⭐ Google Rating:</strong> <?php echo esc_html($google_rating); ?>/5
                            <?php if (!empty($google_review_count)): ?>
                                (<?php echo esc_html($google_review_count); ?> reviews)
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($most_common_review_words)): ?>
                        <div class="review-words-item">
                            <strong>💬 Common Review Words:</strong><br>
                            <?php echo esc_html($most_common_review_words); ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="reviews-horizontal-right">
                        <?php if (!empty($visitor_quote_1)): ?>
                        <div class="quote-horizontal">
                            "<?php echo esc_html($visitor_quote_1); ?>"
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($visitor_quote_2)): ?>
                        <div class="quote-horizontal">
                            "<?php echo esc_html($visitor_quote_2); ?>"
                        </div>
                        <?php endif; ?>

                        <?php if (!empty($visitor_quote_3)): ?>
                        <div class="quote-horizontal">
                            "<?php echo esc_html($visitor_quote_3); ?>"
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if (!empty($google_reviews_url)): ?>
                <div class="reviews-link-container">
                    <a href="<?php echo esc_url($google_reviews_url); ?>" target="_blank" rel="noopener noreferrer" class="google-reviews-link">
                        <span class="google-reviews-icon">⭐</span>
                        Read more reviews on Google
                        <span class="external-link-icon">↗</span>
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php get_footer('reference'); ?>

<?php
endwhile;
endif;
?>