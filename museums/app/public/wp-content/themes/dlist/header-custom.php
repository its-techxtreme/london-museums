<!DOCTYPE html>
<html <?php language_attributes( '/languages' ); ?> class="<?php echo dlist_is_page( 'dashboard' ) ? esc_attr( 'scrollspy-disable' ) : ''; ?>">

<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<?php wp_head(); ?>
	<style>
		/* Custom Header Styles */
		.custom-header {
			background: #22272d; /* Exact color from logo background analysis */
			padding: 0;
			position: fixed;
			top: 0;
			left: 0;
			right: 0;
			z-index: 9999;
			box-shadow: 0 2px 10px rgba(0,0,0,0.1);
		}
		
		.header-content {
			display: flex;
			align-items: center;
			justify-content: space-between;
			padding: 5px 40px; /* Reduced vertical padding by 15px (20px - 15px = 5px) */
			max-width: 1400px; /* Increased max-width */
			margin: 0 auto;
		}
		
		.logo-section {
			display: flex;
			align-items: center;
		}
		
		.logo-section img {
			height: 70px;
			width: auto;
			object-fit: cover;
			object-position: center;
		}
		
		.logo-text {
			color: white;
			font-size: 18px;
			font-weight: bold;
			margin-left: 10px;
		}
		
		.nav-section {
			display: flex;
			align-items: center;
			gap: 30px;
		}
		
		.nav-links {
			display: flex;
			align-items: center;
			gap: 25px;
			list-style: none;
			margin: 0;
			padding: 0;
		}
		
		.nav-links li {
			position: relative;
		}
		
		.nav-links a {
			color: white;
			text-decoration: none;
			font-weight: 500;
			padding: 8px 12px;
			border-radius: 4px;
			transition: all 0.3s ease;
		}
		
		.nav-links a:hover {
			background: rgba(255,255,255,0.1);
		}
		
		/* Menu Dropdown Styles */
		.menu-dropdown {
			position: relative;
		}
		
		.menu-trigger {
			background: none;
			border: none;
			color: white;
			cursor: pointer;
			font-weight: 500;
			padding: 8px 12px;
			border-radius: 4px;
			transition: all 0.3s ease;
			text-decoration: none;
			display: block;
		}
		
		.menu-trigger:hover {
			background: rgba(255,255,255,0.1);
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
			display: block;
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
			color: #333;
		}
		
		/* Mobile Menu Styles */
		.mobile-menu-toggle {
			display: none;
			background: none;
			border: none;
			color: white;
			font-size: 24px;
			cursor: pointer;
			padding: 8px;
		}
		
		.mobile-menu {
			display: none;
			position: fixed;
			top: 65px;
			left: 0;
			right: 0;
			background: #22272d;
			box-shadow: 0 4px 6px rgba(0,0,0,0.1);
			z-index: 10000;
		}
		
		.mobile-menu.active {
			display: block;
		}
		
		.mobile-menu ul {
			list-style: none;
			margin: 0;
			padding: 0;
		}
		
		.mobile-menu li {
			border-bottom: 1px solid #333;
		}
		
		.mobile-menu li:last-child {
			border-bottom: none;
		}
		
		.mobile-menu a, .mobile-menu .menu-trigger {
			display: block;
			color: white;
			text-decoration: none;
			padding: 15px 20px;
			font-weight: 500;
			transition: background 0.3s ease;
			width: 100%;
			text-align: left;
			border: none;
			background: none;
		}
		
		.mobile-menu a:hover, .mobile-menu .menu-trigger:hover {
			background: rgba(255,255,255,0.1);
			color: white;
		}
		
		.mobile-submenu {
			display: none;
			background: #1a1a1a;
		}
		
		.mobile-submenu.active {
			display: block;
		}
		
		.mobile-submenu a {
			padding: 12px 40px;
			font-size: 14px;
			color: #ccc;
		}
		
		.mobile-submenu a:hover {
			color: white;
		}
		
		@media (max-width: 768px) {
			.nav-links {
				display: none !important;
			}
			
			.mobile-menu-toggle {
				display: block !important;
				visibility: visible !important;
				opacity: 1 !important;
			}
			
			.header-content {
				padding: 10px 15px;
			}
			
			.logo-section img {
				height: 50px;
			}
			
			.logo-text {
				font-size: 14px;
			}
		}
		
		@media (max-width: 480px) {
			.header-content {
				padding: 8px 10px;
			}
			
			.logo-section img {
				height: 40px;
			}
			
			.logo-text {
				font-size: 12px;
				margin-left: 5px;
			}
		}
	</style>
</head>

<?php
$banner   = get_post_meta( dlist_page_id(), 'banner_style', true );
$banner   = ( 'banner_off' !== $banner ) || empty( $banner ) || is_search() ? true : false;
$template = basename( get_page_template() );
if ( ( 'dashboard.php' === $template ) || ( 'author.php' === $template ) ) {
	$template = true;
} else {
	$template = false;
}
?>

<body <?php body_class(); ?>>

	<?php
	// Prevent default header from loading
	ob_start();
	
	// Always use custom header for museum pages
	?>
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
						<a href="#" class="menu-trigger">Menu</a>
						<div class="menu-dropdown-content">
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
				
				<button class="mobile-menu-toggle">☰</button>
			</div>
		</div>
		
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
	</header>
	
	<script>
	document.addEventListener('DOMContentLoaded', function() {
		const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
		const mobileMenu = document.getElementById('mobile-menu');
		
		if (mobileMenuToggle && mobileMenu) {
			mobileMenuToggle.addEventListener('click', function(e) {
				e.preventDefault();
				e.stopPropagation();
				mobileMenu.classList.toggle('active');
			});
			
			// Close mobile menu when clicking outside
			document.addEventListener('click', function(event) {
				if (!mobileMenuToggle.contains(event.target) && !mobileMenu.contains(event.target)) {
					mobileMenu.classList.remove('active');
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
	<?php
	?>
