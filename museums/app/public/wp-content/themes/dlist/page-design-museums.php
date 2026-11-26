<?php
/**
 * Design Museums Page - Redirect to Home
 * This page redirects users to the home page since Design Museums page has been removed
 */

// Redirect to home page
wp_redirect(home_url('/'), 301);
exit;
?>
