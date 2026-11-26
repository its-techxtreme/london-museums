<?php
/**
 * @author  wpWax
 * @since   1.0
 * @version 1.0
 */

if ( ! isset( $content_width ) ) {
	$content_width = 1140;
}

class dPlace_Main {

	public $theme = 'dplace';

	public function __construct() {
		add_action( 'after_setup_theme', array( $this, 'load_textdomain' ) );
		$this->includes();
	}

	public function load_textdomain() {
		load_theme_textdomain( $this->theme, get_template_directory() . '/languages' );
	}

	public function includes() {

		require_once get_template_directory() . '/lib/codestar-framework/codestar-framework.php';

		require_once get_template_directory() . '/lib/wpwax-theme-svg/init.php';
		require_once get_template_directory() . '/lib/wpwax-theme-breadcrumb/breadcrumbs.php';
		require_once get_template_directory() . '/lib/tgm/class-tgm-plugin-activation.php';
		require_once get_template_directory() . '/lib/directorist-theme-updater/theme-updater-admin.php';

		require_once get_template_directory() . '/inc/constants.php';
		require_once get_template_directory() . '/inc/traits/init.php';
		require_once get_template_directory() . '/inc/helper.php';
		require_once get_template_directory() . '/inc/tgm-config.php';
		require_once get_template_directory() . '/inc/updater-config.php';

		require_once get_template_directory() . '/inc/options/init.php';
		require_once get_template_directory() . '/inc/metabox.php';

		require_once get_template_directory() . '/inc/theme.php';
		require_once get_template_directory() . '/inc/general.php';
		require_once get_template_directory() . '/inc/scripts.php';
		require_once get_template_directory() . '/inc/layout-settings.php';
		
		require_once get_template_directory() . '/inc/directorist-notice.php';

		require_once get_template_directory() . '/widgets/init.php';
		
		// London Museums Custom Functions
		require_once get_template_directory() . '/london-museums-functions.php';
		
		// London Museums Compatibility
		require_once get_template_directory() . '/london-museums-compatibility.php';
		
		// London Museums Memory Optimization (Disabled to prevent conflicts)
		// require_once get_template_directory() . '/london-museums-optimization.php';
		
		// London Museums Lightweight SEO
		require_once get_template_directory() . '/london-museums-seo.php';
		
		// London Museums Ultimate Memory Fix
		require_once get_template_directory() . '/london-museums-ultimate-fix.php';

		if ( did_action( 'elementor/loaded' ) ) {
			require_once get_template_directory() . '/elementor-support/init.php';
		}

		if ( class_exists( 'Directorist_Base' ) ) {
			require_once get_template_directory() . '/inc/directorist-support.php';
			require_once get_template_directory() . '/migration/class-migration-v8.php';
		}

		require_once get_template_directory() . '/inc/demo-importer.php';
	}
}

new dPlace_Main();