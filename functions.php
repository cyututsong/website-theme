<?php
/**
 * Theme functions and definitions.
 *
 * For additional information on potential customization options,
 * read the developers' documentation:
 *
 * https://developers.elementor.com/docs/hello-elementor-theme/
 *
 * @package HelloElementorChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'HELLO_ELEMENTOR_CHILD_VERSION', '2.0.0' );

/**
 * Load child theme scripts & styles.
 *
 * @return void
 */
function hello_elementor_child_scripts_styles() {

	wp_enqueue_style(
		'hello-elementor-child-style',
		get_stylesheet_directory_uri() . '/style.css',
		[
			'hello-elementor-theme-style',
		],
		HELLO_ELEMENTOR_CHILD_VERSION
	);

}
add_action( 'wp_enqueue_scripts', 'hello_elementor_child_scripts_styles', 20 );


// Restrict wp-admin access to Administrators only
add_action('admin_init', function () {
    // Allow AJAX requests
    if (wp_doing_ajax()) {
        return;
    }
    // If user is not logged in, let WordPress handle login
    if (!is_user_logged_in()) {
        return;
    }
    // If user is NOT administrator, redirect to /members/
    if (!current_user_can('manage_options')) {
        wp_safe_redirect(home_url('/members/'));
        exit;
    }
});


// Hide admin bar for non-admin users
add_filter('show_admin_bar', function($show) {
    if (!current_user_can('administrator')) {
        return false;
    }
    return $show;
});


function my_custom_login_styles() {
    wp_enqueue_style(
        'custom-login',
        get_stylesheet_directory_uri() . '/login-style.css'
    );
}
add_action('login_enqueue_scripts', 'my_custom_login_styles');

function custom_login_template() {
    if ($GLOBALS['pagenow'] == 'wp-login.php' && !isset($_GET['action'])) {
        include get_stylesheet_directory() . '/custom-login.php';
        exit;
    }
}
add_action('init', 'custom_login_template');



