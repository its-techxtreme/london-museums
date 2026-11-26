<?php
/**
 * Hero Image Fallback System
 * Prevents hero background images from disappearing after migration
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class HeroImageFallback {
    
    private $fallback_images = array();
    
    public function __construct() {
        $this->init_fallback_images();
        add_action('wp_head', array($this, 'add_hero_image_css'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_hero_image_script'));
    }
    
    /**
     * Initialize fallback images for resources pages
     */
    private function init_fallback_images() {
        $this->fallback_images = array(
            'museum-map' => array(
                'primary' => 'http://museums.local/wp-content/uploads/2025/10/Museum-maps.webp',
                'fallback' => 'http://museums.local/wp-content/uploads/2025/10/1.-British-Museum-Hero-Image.jpeg',
                'css_class' => 'museum-map-hero'
            ),
            'opening-hours' => array(
                'primary' => 'http://museums.local/wp-content/uploads/2025/10/Opening-hours-scaled.jpeg',
                'fallback' => 'http://museums.local/wp-content/uploads/2025/10/2.-2-Willow-Road-Hero-Image.jpeg',
                'css_class' => 'opening-hours-hero'
            ),
            'group-visits' => array(
                'primary' => 'http://museums.local/wp-content/uploads/2025/10/Group-visits-scaled.jpeg',
                'fallback' => 'http://museums.local/wp-content/uploads/2025/10/3.-Natural-History-Museum-Hero-Image.jpeg',
                'css_class' => 'group-visits-hero'
            ),
            'accessibility' => array(
                'primary' => 'http://museums.local/wp-content/uploads/2025/10/Accessibility-scaled.jpeg',
                'fallback' => 'http://museums.local/wp-content/uploads/2025/10/4.-Science-Museum-Hero-Image.jpeg',
                'css_class' => 'accessibility-hero'
            )
        );
    }
    
    /**
     * Add CSS for hero images with fallback support
     */
    public function add_hero_image_css() {
        $current_page = get_post_field('post_name', get_post());
        
        if (isset($this->fallback_images[$current_page])) {
            $image_data = $this->fallback_images[$current_page];
            ?>
            <style>
            /* Hero Image Fallback System */
            .page-hero.<?php echo esc_attr($image_data['css_class']); ?> {
                background-image: url('<?php echo esc_url($image_data['primary']); ?>') !important;
                background-size: cover !important;
                background-position: center center !important;
                background-attachment: fixed !important;
                background-repeat: no-repeat !important;
                position: relative !important;
            }
            
            /* Fallback image overlay */
            .page-hero.<?php echo esc_attr($image_data['css_class']); ?>::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-image: url('<?php echo esc_url($image_data['fallback']); ?>');
                background-size: cover;
                background-position: center center;
                background-attachment: fixed;
                background-repeat: no-repeat;
                opacity: 0;
                transition: opacity 0.3s ease;
                z-index: 1;
            }
            
            /* Show fallback if primary image fails to load */
            .page-hero.<?php echo esc_attr($image_data['css_class']); ?>.fallback-active::before {
                opacity: 1;
            }
            
            /* Ensure content stays above fallback */
            .page-hero.<?php echo esc_attr($image_data['css_class']); ?> .container {
                position: relative;
                z-index: 2;
            }
            </style>
            <?php
        }
    }
    
    /**
     * Enqueue JavaScript for image validation
     */
    public function enqueue_hero_image_script() {
        $current_page = get_post_field('post_name', get_post());
        
        if (isset($this->fallback_images[$current_page])) {
            $image_data = $this->fallback_images[$current_page];
            ?>
            <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Check if primary hero image loads successfully
                const heroElement = document.querySelector('.page-hero.<?php echo esc_js($image_data['css_class']); ?>');
                if (heroElement) {
                    const primaryImage = new Image();
                    primaryImage.onload = function() {
                        // Primary image loaded successfully
                        console.log('Primary hero image loaded successfully');
                    };
                    primaryImage.onerror = function() {
                        // Primary image failed to load, activate fallback
                        console.log('Primary hero image failed to load, activating fallback');
                        heroElement.classList.add('fallback-active');
                    };
                    primaryImage.src = '<?php echo esc_js($image_data['primary']); ?>';
                }
            });
            </script>
            <?php
        }
    }
    
    /**
     * Get hero image URL with fallback
     */
    public function get_hero_image_url($page_slug) {
        if (isset($this->fallback_images[$page_slug])) {
            return $this->fallback_images[$page_slug]['primary'];
        }
        return '';
    }
    
    /**
     * Get fallback image URL
     */
    public function get_fallback_image_url($page_slug) {
        if (isset($this->fallback_images[$page_slug])) {
            return $this->fallback_images[$page_slug]['fallback'];
        }
        return '';
    }
}

// Initialize the fallback system
new HeroImageFallback();
?>

