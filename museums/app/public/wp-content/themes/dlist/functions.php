<?php
/**
 * @author  WpWax
 * @since   1.7.05
 * @version 1.0
 */

use Elementor\Plugin;

function dlist_setup() {

	require_once get_template_directory() . '/inc/customizer.php';
	require_once get_template_directory() . '/inc/comment_form.php';
	require_once get_template_directory() . '/inc/dlist-helper.php';
	
	// Include migration-resistant hero image system
	require_once get_template_directory() . '/hero-image-fallback.php';
	require_once get_template_directory() . '/backup-hero-images.php';
	
	// Enqueue migration-resistant CSS
	add_action('wp_enqueue_scripts', 'dlist_enqueue_migration_resistant_css');
	
	// Enqueue mobile fixes CSS
	add_action('wp_enqueue_scripts', 'dlist_enqueue_mobile_fixes_css');
	
	// Call the continued setup
	dlist_setup_continued();
}

/**
 * Enqueue migration-resistant CSS for hero images
 */
function dlist_enqueue_migration_resistant_css() {
	wp_enqueue_style(
		'dlist-migration-resistant-hero',
		get_template_directory_uri() . '/migration-resistant-hero.css',
		array(),
		'1.0.0'
	);
}

/**
 * Enqueue mobile fixes CSS
 */
function dlist_enqueue_mobile_fixes_css() {
	wp_enqueue_style(
		'dlist-mobile-fixes',
		get_template_directory_uri() . '/mobile-fixes.css',
		array(),
		'1.0.0'
	);
}

function dlist_setup_continued() {
	if ( did_action('directorist_loaded') ) {
		require_once get_template_directory() . '/inc/migration.php';
		require_once get_template_directory() . '/migration/class-migration-v8.php';
		require_once get_template_directory() . '/inc/directorist-support.php';
		require_once get_template_directory() . '/inc/directorist-notice.php';
		require_once get_template_directory() . '/updater/theme-updater-admin.php';
		require_once get_template_directory() . '/inc/updater-config.php';
	}

	require_once get_template_directory() . '/lib/tgm/plugin_ac.php';

	load_theme_textdomain( 'dlist', get_theme_file_path( '/languages' ) );

	add_image_size( 'dlist_blog', 730, 413, true );
	add_image_size( 'dlist_blog_grid', 350, 300, true );
	add_image_size( 'dlist_related_blog', 223, 136, true );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'style-editor.css' );
	remove_theme_support( 'widgets-block-editor' );

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Menu', 'dlist' ),
		)
	);

	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		)
	);

	add_theme_support(
		'custom-background',
		apply_filters(
			'dlist_custom_background_args',
			array(
				'default-color' => 'fff',
				'default-image' => '',
			)
		)
	);

	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 40,
			'width'       => 120,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}

add_action( 'after_setup_theme', 'dlist_setup' );

if ( ! function_exists( 'dlist_content_width' ) ) {
	function dlist_content_width() {
		$GLOBALS['content_width'] = apply_filters( 'dlist_content_width', 640 );
	}

	add_action( 'after_setup_theme', 'dlist_content_width', 0 );
}

/**
 * Register widget area.
 */

function dlist_sidebar_register() {

	register_sidebar(
		array(
			'name'          => esc_html__( 'All Listing Widgets ', 'dlist' ),
			'id'            => 'all_listing',
			'description'   => esc_html__( 'It will display on the left side of the All Listing element.', 'dlist' ),
			'before_widget' => '<div class="widget atbd_widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<div class="widget-header atbd_widget_title"><h6 class="widget-title">',
			'after_title'   => '</h6></div>',
		)
	);

	if( class_exists( 'WooCommerce' ) ){
		register_sidebar(
			array(
				'name'          => esc_html__( 'Shop Page Widgets', 'dlist' ),
				'id'            => 'shop_sidebar',
				'description'   => esc_html__( 'Appears in the shop page sidebar.', 'dlist' ),
				'before_widget' => '<div class="widget widget-wrapper %2$s"><div class="widget-default">',
				'after_widget'  => '</div></div>',
				'before_title'  => '<div class="widget-header"><h6 class="widget-title">',
				'after_title'   => '</h6> </div>',
			)
		);
	}

	register_sidebar(
		array(
			'name'          => esc_html__( 'Blog Widgets', 'dlist' ),
			'id'            => 'blog_sidebar',
			'description'   => esc_html__( 'Appears in the blog page sidebar.', 'dlist' ),
			'before_widget' => '<div class="widget widget-wrapper %2$s"><div class="widget-default">',
			'after_widget'  => '</div></div>',
			'before_title'  => '<div class="widget-header"><h6 class="widget-title">',
			'after_title'   => '</h6> </div>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Page Widgets', 'dlist' ),
			'id'            => 'page_sidebar',
			'description'   => esc_html__( 'Appears in the page sidebar.', 'dlist' ),
			'before_widget' => '<div class="widget widget-wrapper %2$s"><div class="widget-default">',
			'after_widget'  => '</div></div>',
			'before_title'  => '<div class="widget-header"><h6 class="widget-title">',
			'after_title'   => '</h6></div>',
		)
	);

	$footer_widget_titles = array(
		'1' => esc_html__( 'Footer 1', 'dlist' ),
		'2' => esc_html__( 'Footer 2', 'dlist' ),
		'3' => esc_html__( 'Footer 3', 'dlist' ),
		'4' => esc_html__( 'Footer 4', 'dlist' ),
	);

	foreach ( $footer_widget_titles as $id => $name ) {
		register_sidebar(
			array(
				'name'          => $name,
				'id'            => 'footer_sidebar_' . $id,
				'before_widget' => '<div class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}
}

add_action( 'widgets_init', 'dlist_sidebar_register' );

/*
=====================================================
Register custom fonts.
====================================================== = */
function dlist_fonts_url() {
	$fonts_url = '';
	$fonts     = array();
	$subsets   = 'arabic';

	if ( 'off' !== _x( 'on', 'DM Sans font: on or off', 'dlist' ) ) {
		$fonts[] = 'DM+Sans:400,500,700';
	}

	if ( $fonts ) {
		$fonts_url = add_query_arg(
			array(
				'family' => implode( '|', $fonts ),
				'subset' => $subsets,
			),
			'https://fonts.googleapis.com/css'
		);
	}
	
	return esc_url_raw( $fonts_url );
}

/**
 * Enqueue scripts and styles.
 */
function dlist_scripts() {
	
	wp_enqueue_style( 'dlist-fonts', dlist_fonts_url(), array(), null );
	wp_enqueue_style( 'dlist-gutenberg', get_theme_file_uri( 'assets/css/gutenberg.css' ) );
	wp_enqueue_style( 'magnific-popup', get_theme_file_uri( 'vendor_assets/css/magnific-popup.css' ), array(), null );
	wp_enqueue_style( 'owl-carousel', get_theme_file_uri( 'vendor_assets/css/owl.carousel.min.css' ), array(), null );
	
	if ( is_rtl() ) {
		wp_enqueue_style( 'elementor-rtl', get_theme_file_uri( 'assets/css/elementor-rtl.css' ) );
		wp_enqueue_style( 'directorist-rtl', get_theme_file_uri( 'assets/css/directorist-rtl.css' ) );
		wp_enqueue_style( 'bootstrap-rtl', get_theme_file_uri( 'vendor_assets/css/bootstrap/bootstrap-rtl.css' ), array(), null );
		wp_enqueue_style( 'dlist-rtl-style', get_theme_file_uri( 'assets/css/theme-style-rtl.css' ), array(), null );
		wp_enqueue_style( 'dlist-responsive-rtl', get_theme_file_uri( 'assets/css/theme-responsive-rtl.css' ), array(), null );
	} else {
		//Helpgent
		if( class_exists( 'HelpGent' ) ){
			wp_enqueue_style( 'dlist-helpgent', get_theme_file_uri( 'assets/css/helpgent.css' ) );
		}
		wp_enqueue_style( 'dlist-elementor', get_theme_file_uri( 'assets/css/elementor.css' ) );
		wp_enqueue_style( 'dlist-directorist', get_theme_file_uri( 'assets/css/directorist.css' ) );
		wp_enqueue_style( 'bootstrap', get_theme_file_uri( 'vendor_assets/css/bootstrap/bootstrap.css' ), array(), null );
		wp_enqueue_style( 'dlist-style', get_theme_file_uri( 'assets/css/style.css' ), array(), null );
		wp_enqueue_style( 'dlist-responsive', get_theme_file_uri( 'assets/css/responsive.css' ), array(), null );
	}

	//Custom color selection.
	dlist_dynamic_style();

	wp_enqueue_script( 'bootstrap_popper', get_theme_file_uri( 'vendor_assets/js/bootstrap/popper.js' ), array( 'jquery' ), null, false );
	wp_enqueue_script( 'bootstrap', get_theme_file_uri( 'vendor_assets/js/bootstrap/bootstrap.min.js' ), array( 'jquery', 'bootstrap_popper' ), null, false );
	wp_enqueue_script( 'jquery-ui-core', array( 'jquery' ) );
	wp_enqueue_script( 'waypoints', get_theme_file_uri( 'vendor_assets/js/jquery.waypoints.min.js' ), array( 'jquery' ), null, true );
	wp_enqueue_script( 'counterup', get_theme_file_uri( 'vendor_assets/js/jquery.counterup.min.js' ), array( 'jquery' ), null, true );
	wp_enqueue_script( 'magnific-popup', get_theme_file_uri( 'vendor_assets/js/jquery.magnific-popup.min.js' ), array( 'jquery' ), null, true );
	wp_enqueue_script( 'carousel', get_theme_file_uri( 'vendor_assets/js/owl.carousel.min.js' ), array( 'jquery' ), null, true );
	wp_enqueue_script( 'headroom', get_theme_file_uri( 'vendor_assets/js/headroom.min.js' ), array( 'jquery' ), null, true );
	wp_enqueue_script( 'dlist-main', get_theme_file_uri( 'theme_assets/js/main.js' ), array( 'jquery' ), null, true );

	

	$data = array(
		'rtl'     => is_rtl() ? 'true' : 'false',
		'ajaxurl' => admin_url( 'admin-ajax.php' ),
	);

	wp_localize_script( 'dlist-main', 'dlist_rtl', $data );

	if ( did_action( 'elementor/loaded' ) && Plugin::$instance->preview->is_preview_mode() ) {
		// JS scripts
		wp_enqueue_script( 'waypoints' );
		wp_enqueue_script( 'magnific-popup' );
		wp_enqueue_script( 'counterup' );
		wp_enqueue_script( 'carousel' );
	}
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}

add_action( 'wp_enqueue_scripts', 'dlist_scripts', 15 );

// Prevent default header from loading when using custom header
function prevent_default_header() {
    if (is_front_page() || is_page_template('page-about-us.php') || is_page_template('page-contact.php') || 
        is_page_template('page-all-museums.php') || is_page_template('page-art-museums.php') || 
        is_page_template('page-history-museums.php') || is_page_template('page-science-museums.php') || 
        is_page_template('page-free-museums.php') || is_singular('at_biz_dir')) {
        // Remove the default theme's header loading
        remove_action('wp_head', 'wp_head');
        remove_action('wp_body_open', 'wp_body_open');
    }
}
add_action('init', 'prevent_default_header');

// Override the default header loading for custom header
function override_header_loading() {
    if (is_front_page() || is_page_template('page-about-us.php') || is_page_template('page-contact.php') || 
        is_page_template('page-all-museums.php') || is_page_template('page-art-museums.php') || 
        is_page_template('page-history-museums.php') || is_page_template('page-science-museums.php') || 
        is_page_template('page-free-museums.php') || is_singular('at_biz_dir')) {
        // Prevent the default header from loading
        add_filter('show_admin_bar', '__return_false');
    }
}
add_action('template_redirect', 'override_header_loading');

// Add custom menu dropdown styles
function dlist_menu_dropdown_styles() {
	?>
	<style>
		/* Menu Dropdown Styles */
		.menu-dropdown {
			position: relative;
		}
		
		.menu-trigger {
			background: none;
			border: none;
			color: inherit;
			cursor: pointer;
			font-weight: inherit;
			padding: inherit;
			text-decoration: none;
			transition: all 0.3s ease;
		}
		
		.menu-trigger:hover {
			opacity: 0.8;
		}
		
		.menu-dropdown-content {
			position: absolute;
			top: 100%;
			left: 0;
			background: white;
			min-width: 200px;
			box-shadow: 0 8px 16px rgba(0,0,0,0.2);
			border-radius: 8px;
			opacity: 0;
			visibility: hidden;
			transform: translateY(-10px);
			transition: all 0.3s ease;
			z-index: 1000;
		}
		
		.menu-dropdown:hover .menu-dropdown-content {
			opacity: 1;
			visibility: visible;
			transform: translateY(0);
		}
		
		.menu-dropdown-content a {
			color: #333;
			padding: 12px 16px;
			text-decoration: none;
			display: block;
			border-bottom: 1px solid #f0f0f0;
			transition: background 0.3s ease;
		}
		
		.menu-dropdown-content a:last-child {
			border-bottom: none;
		}
		
		.menu-dropdown-content a:hover {
			background: #f8f9fa;
			color: #007bff;
		}
	</style>
	<?php
}
add_action( 'wp_head', 'dlist_menu_dropdown_styles' );

/*
=================================================
 Admin Enqueue scripts and styles.
=================================================*/
function dlist_admin_css() {
	wp_enqueue_style( 'dlist-admin-css', get_theme_file_uri( 'theme_assets/admin.css' ), array(), null );
	wp_enqueue_script( 'dlist-listing-image', get_theme_file_uri( 'theme_assets/listing-image.js' ), array( 'jquery' ), null, false );
}

add_action( 'admin_enqueue_scripts', 'dlist_admin_css' );

// Removing the 'directorist-inline-style' to prevent CSS conflict
// add_filter( 'directorist_load_inline_style', '__return_false' );

// Include London Museums custom functions
require_once get_template_directory() . '/london-museums-functions.php';
require_once get_template_directory() . '/search-museums.php';
require_once get_template_directory() . '/fix-arsenal-hero-image.php';

// Completely disable Directorist single listing functionality
add_action('init', function() {
    // Remove ALL Directorist single listing actions and filters
    remove_action('template_redirect', 'atbdp_template_redirect');
    remove_action('wp_head', 'atbdp_add_meta_tags');
    remove_action('wp_enqueue_scripts', 'atbdp_enqueue_scripts');
    remove_action('wp_footer', 'atbdp_footer_scripts');
    remove_action('wp_head', 'atbdp_add_meta_tags');
    
    // Remove ALL Directorist filters
    remove_filter('template_include', 'atbdp_template_include');
    remove_filter('the_content', 'atbdp_the_content');
    remove_filter('the_title', 'atbdp_the_title');
    remove_filter('single_template', 'atbdp_single_template');
    remove_filter('template_redirect', 'atbdp_template_redirect');
    
    // Disable Directorist scripts and styles for single listings
    add_action('wp_enqueue_scripts', function() {
        if (is_singular('at_biz_dir')) {
            wp_dequeue_script('atbdp-script');
            wp_dequeue_script('atbdp-single-listing');
            wp_dequeue_style('atbdp-style');
            wp_dequeue_style('atbdp-single-listing');
        }
    }, 999);
});

// Force our custom template for single listings with highest priority
add_filter('template_include', function($template) {
    if (is_singular('at_biz_dir')) {
        $custom_template = get_template_directory() . '/single-at_biz_dir.php';
        if (file_exists($custom_template)) {
            return $custom_template;
        }
    }
    return $template;
}, 9999);

// Include admin menu pages
require_once get_template_directory() . '/admin-menu-pages.php';

// Include London Museums data importer
require_once get_template_directory() . '/london-museums-importer.php';

// Contact form AJAX handler
add_action('wp_ajax_submit_contact_form', 'handle_contact_form_submission');
add_action('wp_ajax_nopriv_submit_contact_form', 'handle_contact_form_submission');

function handle_contact_form_submission() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['contact_form_nonce'], 'contact_form_action')) {
        wp_die('Security check failed');
    }
    
    // Sanitize form data
    $full_name = sanitize_text_field($_POST['full_name']);
    $email = sanitize_email($_POST['email']);
    $subject = sanitize_text_field($_POST['subject']);
    $message = sanitize_textarea_field($_POST['message']);
    
    // Validate required fields
    if (empty($full_name) || empty($email) || empty($subject) || empty($message)) {
        wp_send_json_error('All fields are required');
        return;
    }
    
    // Validate email
    if (!is_email($email)) {
        wp_send_json_error('Please enter a valid email address');
        return;
    }
    
    // Prepare email
    $to = get_option('admin_email');
    $email_subject = 'Contact Form: ' . $subject;
    $email_message = "Name: $full_name\n";
    $email_message .= "Email: $email\n";
    $email_message .= "Subject: $subject\n\n";
    $email_message .= "Message:\n$message";
    
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . $full_name . ' <' . $email . '>',
        'Reply-To: ' . $email
    );
    
    // Send email
    $sent = wp_mail($to, $email_subject, $email_message, $headers);
    
    if ($sent) {
        wp_send_json_success('Message sent successfully');
    } else {
        wp_send_json_error('Failed to send message. Please try again.');
    }
}