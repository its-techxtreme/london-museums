<?php
/**
 * @author  WpWax
 * @since   1.7.05
 * @version 1.0
 */

if ( class_exists( 'woocommerce' ) && ( is_shop() || is_product_taxonomy() ) ) {
	$sidebar_name = 'shop_sidebar';
} elseif ( is_single( 'at_biz_dir' ) ) {
	$sidebar_name = 'right-sidebar-listing';
} else {
	$sidebar_name = 'blog_sidebar';
}

if ( is_active_sidebar( $sidebar_name ) ) { ?>
	<div class="col-lg-4 mt-5 mt-md-0">
		<div class="sidebar">
			<?php dynamic_sidebar( esc_html( $sidebar_name ) ); ?>
		</div>
	</div>
	<?php
}
