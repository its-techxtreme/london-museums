<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php wp_title('|', true, 'right'); ?><?php bloginfo('name'); ?></title>
    <?php wp_head(); ?>
</head>
<body <?php body_class('london-museums-body'); ?>>
    <?php wp_body_open(); ?>
    
    <div id="page" class="site">
        <header class="site-header">
            <div class="container">
                <div class="site-branding">
                    <a href="<?php echo home_url('/'); ?>" class="site-logo">
                        🏛️ London Museums
                    </a>
                    <p class="site-description"><?php bloginfo('description'); ?></p>
                </div>
            </div>
        </header>
        
        <main id="main-content" class="site-content">
