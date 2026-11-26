<?php
/**
 * Custom Page Template for London Museums Directory
 * Based on reference design
 */

get_header(); ?>

<div class="museums-page-wrapper">
	<?php
	// Use custom header for museums
	include get_template_directory() . '/template-parts/content-header-museums.php';
	?>

	<main id="main-content" class="site-main">
		<?php
		if (is_front_page()) {
			// Use custom home page template
			include get_template_directory() . '/template-parts/content-home-museums.php';
		} else {
			// Regular page content
			while (have_posts()) :
				the_post();
				?>
				<div class="container">
					<div class="page-content">
						<h1 class="page-title"><?php the_title(); ?></h1>
						<div class="page-body">
							<?php the_content(); ?>
						</div>
					</div>
				</div>
				<?php
			endwhile;
		}
		?>
	</main>

	<?php
	// Use custom footer for museums
	include get_template_directory() . '/template-parts/content-footer-museums.php';
	?>
</div>

<style>
.museums-page-wrapper {
	min-height: 100vh;
	display: flex;
	flex-direction: column;
}

.site-main {
	flex: 1;
}

.page-content {
	padding: 4rem 0;
}

.page-title {
	font-size: 2.5rem;
	font-weight: 700;
	color: #1f2937;
	margin: 0 0 2rem 0;
	text-align: center;
}

.page-body {
	font-size: 1.125rem;
	line-height: 1.7;
	color: #374151;
}

.page-body h2 {
	font-size: 2rem;
	font-weight: 600;
	color: #1f2937;
	margin: 2rem 0 1rem 0;
}

.page-body h3 {
	font-size: 1.5rem;
	font-weight: 600;
	color: #1f2937;
	margin: 1.5rem 0 0.75rem 0;
}

.page-body p {
	margin: 0 0 1.5rem 0;
}

.page-body ul,
.page-body ol {
	margin: 0 0 1.5rem 0;
	padding-left: 2rem;
}

.page-body li {
	margin: 0.5rem 0;
}

/* Directorist Integration */
.directorist-all-listings {
	margin: 2rem 0;
}

.directorist-listing-single {
	background: white;
	border-radius: 12px;
	box-shadow: 0 4px 6px rgba(0,0,0,0.1);
	margin-bottom: 2rem;
	overflow: hidden;
}

.directorist-listing-single .directorist-listing-single__header {
	background: #f9fafb;
	padding: 1.5rem;
	border-bottom: 1px solid #e5e7eb;
}

.directorist-listing-single .directorist-listing-single__title {
	font-size: 1.5rem;
	font-weight: 700;
	color: #1f2937;
	margin: 0 0 0.5rem 0;
}

.directorist-listing-single .directorist-listing-single__meta {
	color: #6b7280;
	font-size: 14px;
}

.directorist-listing-single .directorist-listing-single__content {
	padding: 1.5rem;
}

.directorist-listing-single .directorist-listing-single__excerpt {
	color: #374151;
	line-height: 1.6;
	margin: 0 0 1rem 0;
}

.directorist-listing-single .directorist-listing-single__footer {
	padding: 1rem 1.5rem;
	background: #f9fafb;
	border-top: 1px solid #e5e7eb;
}

.directorist-listing-single .directorist-listing-single__action {
	display: flex;
	justify-content: space-between;
	align-items: center;
}

.directorist-listing-single .directorist-listing-single__price {
	color: #059669;
	font-weight: 600;
}

.directorist-listing-single .directorist-listing-single__view-btn {
	background: #dc2626;
	color: white;
	padding: 8px 16px;
	border-radius: 6px;
	text-decoration: none;
	font-weight: 600;
	transition: background 0.3s ease;
}

.directorist-listing-single .directorist-listing-single__view-btn:hover {
	background: #b91c1c;
	color: white;
}
</style>

<?php get_footer(); ?>

