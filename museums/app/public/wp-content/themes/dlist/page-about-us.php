<?php
/**
 * About Us Page Template - London Museums Directory
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <?php wp_head(); ?>
    <style>
        /* Custom Header Styles */
        .custom-header {
            background: #22272d;
            padding: 5px 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo-section {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logo-section img {
            height: 70px;
            width: auto;
            object-fit: cover;
            object-position: center;
        }
        .logo-text {
            color: #ffffff;
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 2px;
        }
        .nav-section ul {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
            gap: 30px;
        }
        .nav-section a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .nav-section a:hover {
            color: #f5f2ea;
        }
        .menu-dropdown {
            position: relative;
        }
        .menu-dropdown-content {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            background: #ffffff;
            min-width: 200px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            z-index: 1001;
            border-radius: 4px;
        }
        .menu-dropdown:hover .menu-dropdown-content {
            display: block;
        }
        .menu-dropdown-content a {
            color: #333;
            padding: 12px 16px;
            display: block;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .menu-dropdown-content a:hover {
            background-color: #f5f2ea;
        }
        .mobile-menu-toggle {
            display: none;
            background: none;
            border: none;
            color: #ffffff;
            font-size: 24px;
            cursor: pointer;
        }
        
        /* Mobile Menu Styles */
        .mobile-menu {
            display: none;
            position: fixed;
            top: 70px;
            left: 0;
            right: 0;
            background: #22272d;
            z-index: 999;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        
        .mobile-menu.active {
            display: block;
        }
        
        .mobile-menu ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .mobile-menu li {
            margin-bottom: 15px;
        }
        
        .mobile-menu a, .mobile-menu .menu-trigger {
            color: #ffffff;
            text-decoration: none;
            font-size: 16px;
            display: block;
            padding: 10px 0;
            width: 100%;
            text-align: left;
            border: none;
            background: none;
            cursor: pointer;
        }
        
        .mobile-menu a:hover, .mobile-menu .menu-trigger:hover {
            color: #fbbf24;
        }
        
        .mobile-submenu {
            display: none;
            padding-left: 20px;
            margin-top: 10px;
        }
        
        .mobile-submenu.active {
            display: block;
        }
        
        .mobile-submenu a {
            font-size: 14px;
            padding: 8px 0;
        }
        @media (max-width: 768px) {
            .nav-section ul {
                display: none;
            }
            .mobile-menu-toggle {
                display: block;
            }
            .logo-section img {
                height: 50px;
            }
            .logo-text {
                font-size: 18px;
            }
        }
    </style>
</head>
<body <?php body_class(); ?>>

<?php wp_body_open(); ?>

<header class="custom-header">
    <div class="header-content">
        <div class="logo-section">
            <a href="<?php echo home_url(); ?>">
                <?php 
                $logo_id = get_theme_mod('custom_logo');
                if ($logo_id) {
                    echo wp_get_attachment_image($logo_id, 'full');
                } else {
                    echo '<img src="' . get_template_directory_uri() . '/assets/img/logo.png" alt="London Museums">';
                }
                ?>
            </a>
            <div class="logo-text">LONDON MUSEUMS</div>
        </div>
        
        <div class="nav-section">
            <ul class="nav-links">
                <li><a href="<?php echo home_url(); ?>">Home</a></li>
                <li class="menu-dropdown">
                    <a href="#">Menu</a>
                    <div class="menu-dropdown-content">
                        <a href="<?php echo home_url('/art-museums'); ?>">Art Museums</a>
                        <a href="<?php echo home_url('/history-museums'); ?>">History Museums</a>
                        <a href="<?php echo home_url('/science-museums'); ?>">Science Museums</a>
                        <a href="<?php echo home_url('/free-museums'); ?>">Free Museums</a>
                    </div>
                </li>
                <li><a href="<?php echo home_url('/about-us'); ?>">About Us</a></li>
                <li><a href="<?php echo home_url('/contact'); ?>">Contact Us</a></li>
            </ul>
            <button class="mobile-menu-toggle">☰</button>
        </div>
    </div>
</header>

<!-- Mobile Menu -->
<div class="mobile-menu" id="mobile-menu">
    <ul>
        <li><a href="<?php echo home_url(); ?>">Home</a></li>
        <li>
            <button class="menu-trigger" onclick="toggleMobileSubmenu()">Museums</button>
            <div class="mobile-submenu" id="mobile-submenu">
                <a href="<?php echo home_url('/all-museums'); ?>">All Museums</a>
                <a href="<?php echo home_url('/free-museums'); ?>">Free Museums</a>
                <a href="<?php echo home_url('/art-museums'); ?>">Art Museums</a>
                <a href="<?php echo home_url('/history-museums'); ?>">History Museums</a>
                <a href="<?php echo home_url('/science-museums'); ?>">Science Museums</a>
            </div>
        </li>
        <li><a href="<?php echo home_url('/about-us'); ?>">About Us</a></li>
        <li><a href="<?php echo home_url('/contact'); ?>">Contact Us</a></li>
    </ul>
</div>

<div class="london-museums-page">
    <div class="page-hero" style="position: relative; height: 40vh; min-height: unset !important; display: flex; align-items: center; justify-content: center; text-align: center; color: white; overflow: hidden; padding: 80px 0 0 !important; padding-bottom: 0 !important; margin: 0 !important; margin-bottom: 0 !important;">
        <div class="hero-background" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; z-index: 1;">
            <img src="<?php echo get_site_url(); ?>/wp-content/uploads/2025/09/Hero-background-image.jpg" alt="London Skyline" style="width: 100%; height: 100%; object-fit: cover; object-position: center;">
            <div class="hero-overlay" style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.3); z-index: 2;"></div>
        </div>
        <div class="container" style="position: relative; z-index: 3; max-width: 800px; margin: 0 auto; padding: 0 20px; height: 100%; display: flex; align-items: center; justify-content: center;">
            <div class="page-hero-content" style="background: rgba(0, 0, 0, 0.6); padding: 15px; border-radius: 12px; backdrop-filter: blur(10px); text-align: center;">
                <h1 class="page-title" style="color: #fbbf24 !important; margin-bottom: 15px !important; text-shadow: 2px 2px 4px rgba(0,0,0,0.8) !important;">About London Museums Directory</h1>
                <p class="page-subtitle" style="color: #f3f4f6 !important; margin: 0 !important; text-shadow: 1px 1px 2px rgba(0,0,0,0.8) !important;">Your comprehensive guide to the best museums in London</p>
            </div>
        </div>
    </div>
    
    <div class="page-content">
        <div class="container" style="padding-top: 0 !important; margin-top: 0 !important;">
            <div class="content-wrapper" style="padding-top: 0 !important; margin-top: 0 !important;">
                <div class="main-content" style="padding-top: 0 !important; margin-top: 0 !important;">
                    <article class="page-article" style="padding-top: 0 !important; margin-top: 0 !important;">
                        <div class="entry-content" style="padding-top: 0 !important; margin-top: 0 !important;">
                            <h2>Discover London's Cultural Treasures</h2>
                            <p>London Museums Directory is your comprehensive guide to the best museums in London. We help visitors discover, explore, and enjoy the rich cultural heritage that London has to offer. From world-renowned institutions like the British Museum to hidden gems waiting to be discovered, we provide everything you need to plan the perfect museum visit.</p>
                            
                            <h3>Our Mission</h3>
                            <p>To make London's incredible museum scene accessible to everyone, from first-time visitors to seasoned museum-goers. We believe that culture should be accessible, and our platform helps you find the perfect museum experience for your interests, schedule, and budget.</p>
                            
                            <h3>What We Offer</h3>
                            <ul>
                                <li><strong>Comprehensive Museum Listings:</strong> Detailed information about over 200 museums across London</li>
                                <li><strong>Visitor Information:</strong> Opening hours, admission prices, accessibility details, and contact information</li>
                                <li><strong>Exhibition Updates:</strong> Stay informed about current and upcoming exhibitions</li>
                                <li><strong>Practical Guides:</strong> Visiting tips, transportation information, and insider knowledge</li>
                                <li><strong>Category Filtering:</strong> Find museums by type - art, history, science, design, and more</li>
                                <li><strong>Free Museum Guide:</strong> Discover which museums offer free admission</li>
                            </ul>
                            
                            <h3>Our Team</h3>
                            <p>Our team consists of passionate museum enthusiasts, local experts, and cultural professionals who are dedicated to sharing London's rich cultural landscape. We regularly visit museums, attend exhibitions, and stay updated with the latest developments in London's cultural scene.</p>
                            
                            <h3>Why Choose Us</h3>
                            <p>Unlike generic travel guides, we specialize exclusively in London's museums. Our detailed, up-to-date information is curated by locals who know the city's cultural scene inside and out. We provide practical, actionable information that helps you make the most of your museum visits.</p>
                            
                            <h3>Get In Touch</h3>
                            <p>Have a question about a specific museum? Found an error in our information? Want to suggest a museum we should feature? We'd love to hear from you! Contact us at <a href="mailto:info@londonmuseums.co.uk">info@londonmuseums.co.uk</a> or through our <a href="<?php echo home_url('/contact'); ?>">contact page</a>.</p>
                            
                            <div class="cta-section">
                                <h3>Start Exploring Today</h3>
                                <p>Ready to discover London's amazing museums? Browse our <a href="<?php echo home_url('/all-museums'); ?>">complete museum directory</a> or explore by category to find your perfect cultural experience.</p>
                                <div class="cta-buttons">
                                    <a href="<?php echo home_url('/all-museums'); ?>" class="btn btn-primary">Browse All Museums</a>
                                    <a href="<?php echo home_url('/free-museums'); ?>" class="btn btn-secondary">Free Museums</a>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>
                
                <div class="sidebar">
                    <div class="sidebar-widget">
                        <h3>Quick Links</h3>
                        <ul class="quick-links">
                            <li><a href="<?php echo home_url('/all-museums'); ?>">All Museums</a></li>
                            <li><a href="<?php echo home_url('/art-museums'); ?>">Art Museums</a></li>
                            <li><a href="<?php echo home_url('/science-museums'); ?>">Science Museums</a></li>
                            <li><a href="<?php echo home_url('/history-museums'); ?>">History Museums</a></li>
                            <li><a href="<?php echo home_url('/free-museums'); ?>">Free Museums</a></li>
                        </ul>
                    </div>
                    
                    <div class="sidebar-widget">
                        <h3>Popular Museums</h3>
                        <ul class="popular-museums">
                            <li><a href="<?php echo home_url('/directory/british-museum'); ?>">British Museum</a></li>
                            <li><a href="<?php echo home_url('/directory/natural-history-museum'); ?>">Natural History Museum</a></li>
                            <li><a href="<?php echo home_url('/directory/tate-modern'); ?>">Tate Modern</a></li>
                            <li><a href="<?php echo home_url('/directory/national-gallery'); ?>">National Gallery</a></li>
                        </ul>
                    </div>
                    
                    <div class="sidebar-widget">
                        <h3>Contact Us</h3>
                        <p><strong>Email:</strong> info@londonmuseums.co.uk</p>
                        <p><strong>Phone:</strong> +44 20 7942 2000</p>
                        <p><strong>Address:</strong> London, United Kingdom</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* About Us Specific Styles */
.london-museums-page {
    background: #f5f2ea !important; /* Darker creme background */
    min-height: 100vh;
}

.page-content {
    background: #f5f2ea !important; /* Darker creme background */
    padding: 0 !important;
    margin-top: 0 !important;
}

.content-wrapper {
    background: #f5f2ea !important; /* Darker creme background */
    padding: 0 !important;
    margin: 0 !important;
}

.main-content {
    background: #f5f2ea !important; /* Darker creme background */
}

.page-article {
    background: #f5f2ea !important; /* Darker creme background */
}

.entry-content {
    background: #f5f2ea !important; /* Darker creme background */
    color: #2c3e50 !important; /* Dark text for readability */
}

.entry-content h2,
.entry-content h3 {
    color: #1e3a8a !important; /* Blue headings for readability */
}

.entry-content h2 {
    margin-top: 0 !important;
    padding-top: 0 !important;
}

.entry-content p,
.entry-content li {
    color: #2c3e50 !important; /* Dark text for readability */
}

.entry-content a {
    color: #3b82f6 !important; /* Blue links for readability */
}

.cta-section {
    background: #f8fafc;
    padding: 30px;
    border-radius: 8px;
    margin-top: 40px;
    text-align: center;
}

.cta-section h3 {
    color: #1e3a8a;
    margin-bottom: 15px;
}

.cta-buttons {
    margin-top: 20px;
    display: flex;
    gap: 15px;
    justify-content: center;
    flex-wrap: wrap;
}

.btn {
    display: inline-block;
    padding: 12px 24px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
}

.cta-buttons .btn-primary {
    background: #3b82f6 !important;
    color: #ffffff !important;
    border: 2px solid #3b82f6 !important;
    text-decoration: none !important;
    font-weight: 600 !important;
    text-shadow: none !important;
}

.cta-buttons .btn-primary:hover {
    background: #1e40af !important;
    color: #ffffff !important;
    border-color: #1e40af !important;
    text-decoration: none !important;
    text-shadow: none !important;
}

.cta-buttons .btn-secondary {
    background: #6b7280 !important;
    color: #ffffff !important;
    border: 2px solid #6b7280 !important;
    text-decoration: none !important;
    font-weight: 600 !important;
    text-shadow: none !important;
}

.cta-buttons .btn-secondary:hover {
    background: #4b5563 !important;
    color: #ffffff !important;
    border-color: #4b5563 !important;
    text-decoration: none !important;
    text-shadow: none !important;
}

/* List Styling - Fix Bullet Alignment */
.entry-content ul {
    padding-left: 20px !important;
    margin-left: 0 !important;
}

.entry-content li {
    margin-bottom: 10px !important;
    padding-left: 5px !important;
}

/* Sidebar Widget Styling - Improved Readability */
.sidebar-widget {
    background: #ffffff !important;
    border: 1px solid #e5e7eb !important;
    border-radius: 8px !important;
    padding: 25px !important;
    margin-bottom: 30px !important;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;
}

.sidebar-widget h3 {
    color: #1e3a8a !important;
    font-size: 1.25rem !important;
    font-weight: 700 !important;
    margin-bottom: 15px !important;
    padding-bottom: 10px !important;
    border-bottom: 2px solid #3b82f6 !important;
}

.sidebar-widget ul {
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
}

.sidebar-widget li {
    margin-bottom: 8px !important;
}

.sidebar-widget a {
    color: #374151 !important;
    text-decoration: none !important;
    font-weight: 500 !important;
    padding: 8px 12px !important;
    display: block !important;
    border-radius: 6px !important;
    transition: all 0.3s ease !important;
    background: #f8fafc !important;
}

.sidebar-widget a:hover {
    color: #ffffff !important;
    background: #3b82f6 !important;
    text-decoration: none !important;
}

.sidebar-widget p {
    color: #374151 !important;
    margin-bottom: 10px !important;
    line-height: 1.6 !important;
}

.sidebar-widget strong {
    color: #1e3a8a !important;
    font-weight: 600 !important;
}

@media (max-width: 768px) {
    .page-hero {
        height: 50vh !important;
        min-height: unset !important;
        padding: 100px 0 0 !important;
        padding-bottom: 0 !important;
        margin-bottom: 0 !important;
    }
    
    .page-hero-content {
        padding: 12px 10px !important;
        max-width: 85% !important;
    }
    
    .page-title {
        font-size: 0.8rem !important;
        margin-bottom: 4px !important;
    }
    
    .page-subtitle {
        font-size: 0.75rem !important;
        line-height: 1.2 !important;
    }
    
    .cta-buttons {
        flex-direction: column;
        align-items: center;
    }
    
    .btn {
        width: auto;
        min-width: 150px;
        text-align: center;
        padding: 10px 20px;
    }
}

@media (max-width: 480px) {
    .page-hero {
        height: 45vh !important;
        min-height: unset !important;
        padding: 80px 0 0 !important;
        padding-bottom: 0 !important;
        margin-bottom: 0 !important;
    }
    
    .page-hero-content {
        padding: 10px 8px !important;
        max-width: 90% !important;
    }
    
    .page-title {
        font-size: 0.7rem !important;
        margin-bottom: 3px !important;
    }
    
    .page-subtitle {
        font-size: 0.65rem !important;
        line-height: 1.1 !important;
    }
}

@media (max-width: 768px) {
    .page-hero-content .page-title {
        font-size: 1.2rem !important;
        margin-bottom: 8px !important;
    }
    
    .page-hero-content .page-subtitle {
        font-size: 0.9rem !important;
        line-height: 1.3 !important;
    }
}

@media (max-width: 480px) {
    .page-hero-content .page-title {
        font-size: 1rem !important;
        margin-bottom: 6px !important;
    }
    
    .page-hero-content .page-subtitle {
        font-size: 0.8rem !important;
        line-height: 1.2 !important;
    }
}

/* Desktop font sizes */
.page-title {
    font-size: 2.5rem !important;
}

.page-subtitle {
    font-size: 1.3rem !important;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const mobileSubmenu = document.getElementById('mobile-submenu');
    
    if (mobileMenuToggle && mobileMenu) {
        mobileMenuToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            mobileMenu.classList.toggle('active');
            
            if (mobileMenu.classList.contains('active') && mobileSubmenu) {
                mobileSubmenu.classList.remove('active');
            }
        });
        
        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!mobileMenuToggle.contains(event.target) && !mobileMenu.contains(event.target)) {
                mobileMenu.classList.remove('active');
                if (mobileSubmenu) {
                    mobileSubmenu.classList.remove('active');
                }
            }
        });
    }
});

function toggleMobileSubmenu() {
    const submenu = document.getElementById('mobile-submenu');
    if (submenu) {
        submenu.classList.toggle('active');
    }
}
</script>

<?php get_footer('reference'); ?>

</body>
</html>
