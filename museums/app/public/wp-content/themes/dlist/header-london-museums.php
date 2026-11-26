<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <?php wp_head(); ?>
</head>

<body <?php body_class('london-museums-body'); ?>>

<?php wp_body_open(); ?>

<!-- Header -->
<header class="london-museums-header">
    <div class="container">
        <div class="header-content">
            <!-- Logo -->
            <div class="site-branding">
                <?php
                $custom_logo_id = get_theme_mod('custom_logo');
                if ($custom_logo_id) {
                    $logo_url = wp_get_attachment_image_url($custom_logo_id, 'full');
                    echo '<a href="' . esc_url(home_url('/')) . '" class="site-logo">';
                    echo '<img src="' . esc_url($logo_url) . '" alt="' . esc_attr(get_bloginfo('name')) . '" class="custom-logo">';
                    echo '</a>';
                } else {
                    echo '<a href="' . esc_url(home_url('/')) . '" class="site-title">';
                    echo '<h1>' . esc_html(get_bloginfo('name')) . '</h1>';
                    echo '</a>';
                }
                ?>
            </div>

            <!-- Navigation -->
            <nav class="main-navigation">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_class' => 'nav-menu',
                    'container' => false,
                    'fallback_cb' => 'london_museums_fallback_menu'
                ));
                ?>
            </nav>

            <!-- Header Actions -->
            <div class="header-actions">
                <?php if (is_user_logged_in()): ?>
                    <div class="user-menu">
                        <span class="user-greeting">Howdy, <?php echo wp_get_current_user()->display_name; ?></span>
                        <a href="<?php echo wp_logout_url(home_url()); ?>" class="logout-link">Logout</a>
                    </div>
                <?php else: ?>
                    <a href="<?php echo wp_login_url(); ?>" class="login-link">Login</a>
                <?php endif; ?>
                
                <a href="<?php echo esc_url(ATBDP_Permalink::get_add_listing_page_link()); ?>" class="add-listing-btn">
                    + Add Listing
                </a>
            </div>

            <!-- Mobile Menu Toggle -->
            <button class="mobile-menu-toggle" aria-label="Toggle mobile menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>

<!-- Mobile Menu -->
<div class="mobile-menu">
    <div class="mobile-menu-content">
        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'menu_class' => 'mobile-nav-menu',
            'container' => false,
            'fallback_cb' => 'london_museums_fallback_menu'
        ));
        ?>
    </div>
</div>

<style>
/* London Museums Header Styles */
.london-museums-header {
    background: #fff;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    padding: 15px 0;
}

.header-content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.site-branding {
    flex-shrink: 0;
}

.site-logo img {
    max-height: 50px;
    width: auto;
}

.site-title h1 {
    margin: 0;
    font-size: 24px;
    font-weight: 700;
    color: #2c3e50;
}

.site-title {
    text-decoration: none;
    color: inherit;
}

.main-navigation {
    flex: 1;
    display: flex;
    justify-content: center;
}

.nav-menu {
    display: flex;
    list-style: none;
    margin: 0;
    padding: 0;
    gap: 30px;
}

.nav-menu li {
    position: relative;
}

.nav-menu a {
    color: #2c3e50;
    text-decoration: none;
    font-weight: 500;
    padding: 10px 0;
    transition: color 0.3s ease;
}

.nav-menu a:hover {
    color: #3498db;
}

.header-actions {
    display: flex;
    align-items: center;
    gap: 20px;
}

.user-menu {
    display: flex;
    align-items: center;
    gap: 10px;
}

.user-greeting {
    color: #7f8c8d;
    font-size: 14px;
}

.logout-link {
    color: #e74c3c;
    text-decoration: none;
    font-size: 14px;
}

.login-link {
    color: #3498db;
    text-decoration: none;
    font-weight: 500;
}

.add-listing-btn {
    background: #e74c3c;
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    text-decoration: none;
    font-weight: 600;
    transition: background 0.3s ease;
}

.add-listing-btn:hover {
    background: #c0392b;
    color: white;
}

.mobile-menu-toggle {
    display: none;
    flex-direction: column;
    background: none;
    border: none;
    cursor: pointer;
    padding: 5px;
}

.mobile-menu-toggle span {
    width: 25px;
    height: 3px;
    background: #2c3e50;
    margin: 3px 0;
    transition: 0.3s;
}

.mobile-menu {
    display: none;
    position: fixed;
    top: 80px;
    left: 0;
    right: 0;
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    z-index: 999;
}

.mobile-menu-content {
    padding: 20px;
}

.mobile-nav-menu {
    list-style: none;
    margin: 0;
    padding: 0;
}

.mobile-nav-menu li {
    margin-bottom: 15px;
}

.mobile-nav-menu a {
    color: #2c3e50;
    text-decoration: none;
    font-weight: 500;
    font-size: 16px;
}

/* Body padding for fixed header */
.london-museums-body {
    padding-top: 80px;
}

/* Responsive */
@media (max-width: 768px) {
    .main-navigation {
        display: none;
    }
    
    .mobile-menu-toggle {
        display: flex;
    }
    
    .header-actions {
        gap: 10px;
    }
    
    .add-listing-btn {
        padding: 8px 15px;
        font-size: 14px;
    }
    
    .user-greeting {
        display: none;
    }
}

@media (max-width: 480px) {
    .header-content {
        padding: 0 15px;
    }
    
    .site-title h1 {
        font-size: 20px;
    }
    
    .add-listing-btn {
        padding: 6px 12px;
        font-size: 12px;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const mobileMenu = document.querySelector('.mobile-menu');
    
    if (mobileToggle && mobileMenu) {
        mobileToggle.addEventListener('click', function() {
            mobileMenu.style.display = mobileMenu.style.display === 'block' ? 'none' : 'block';
        });
    }
});
</script>


