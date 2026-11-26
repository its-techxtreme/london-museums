<?php
/**
 * Hero Image Backup System
 * Creates multiple backup locations for hero images to prevent loss during migration
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class HeroImageBackup {
    
    private $backup_locations = array();
    
    public function __construct() {
        $this->init_backup_locations();
        add_action('init', array($this, 'create_backup_images'));
    }
    
    /**
     * Initialize backup locations
     */
    private function init_backup_locations() {
        $upload_dir = wp_upload_dir();
        $theme_dir = get_template_directory();
        
        $this->backup_locations = array(
            'theme_backup' => $theme_dir . '/backup-hero-images/',
            'upload_backup' => $upload_dir['basedir'] . '/hero-backups/',
            'wp_content_backup' => WP_CONTENT_DIR . '/hero-backups/'
        );
    }
    
    /**
     * Create backup images in multiple locations
     */
    public function create_backup_images() {
        $hero_images = array(
            'museum-map' => 'http://museums.local/wp-content/uploads/2025/10/Museum-maps.webp',
            'opening-hours' => 'http://museums.local/wp-content/uploads/2025/10/Opening-hours-scaled.jpeg',
            'group-visits' => 'http://museums.local/wp-content/uploads/2025/10/Group-visits-scaled.jpeg',
            'accessibility' => 'http://museums.local/wp-content/uploads/2025/10/Accessibility-scaled.jpeg'
        );
        
        foreach ($this->backup_locations as $location_name => $backup_path) {
            $this->create_backup_directory($backup_path);
            $this->backup_hero_images($hero_images, $backup_path);
        }
    }
    
    /**
     * Create backup directory
     */
    private function create_backup_directory($path) {
        if (!file_exists($path)) {
            wp_mkdir_p($path);
        }
    }
    
    /**
     * Backup hero images to specified location
     */
    private function backup_hero_images($hero_images, $backup_path) {
        foreach ($hero_images as $page_slug => $image_url) {
            $image_content = file_get_contents($image_url);
            if ($image_content !== false) {
                $filename = $page_slug . '-hero-backup' . $this->get_file_extension($image_url);
                $backup_file = $backup_path . $filename;
                file_put_contents($backup_file, $image_content);
            }
        }
    }
    
    /**
     * Get file extension from URL
     */
    private function get_file_extension($url) {
        $path_info = pathinfo($url);
        return isset($path_info['extension']) ? '.' . $path_info['extension'] : '.jpg';
    }
    
    /**
     * Get backup image URL
     */
    public function get_backup_image_url($page_slug, $location = 'theme_backup') {
        if (isset($this->backup_locations[$location])) {
            $backup_path = $this->backup_locations[$location];
            $filename = $page_slug . '-hero-backup' . $this->get_file_extension($this->get_original_url($page_slug));
            $backup_file = $backup_path . $filename;
            
            if (file_exists($backup_file)) {
                return str_replace(ABSPATH, home_url('/'), $backup_file);
            }
        }
        return '';
    }
    
    /**
     * Get original image URL
     */
    private function get_original_url($page_slug) {
        $hero_images = array(
            'museum-map' => 'http://museums.local/wp-content/uploads/2025/10/Museum-maps.webp',
            'opening-hours' => 'http://museums.local/wp-content/uploads/2025/10/Opening-hours-scaled.jpeg',
            'group-visits' => 'http://museums.local/wp-content/uploads/2025/10/Group-visits-scaled.jpeg',
            'accessibility' => 'http://museums.local/wp-content/uploads/2025/10/Accessibility-scaled.jpeg'
        );
        
        return isset($hero_images[$page_slug]) ? $hero_images[$page_slug] : '';
    }
}

// Initialize backup system
new HeroImageBackup();
?>

