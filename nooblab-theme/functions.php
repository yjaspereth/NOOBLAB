<?php
/**
 * NOOBLAB Theme Functions & Definitions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NOOBLAB_VERSION', '1.0.0' );

/**
 * Theme Setup
 */
function nooblab_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus( array(
		'primary' => __( 'Primary Navigation', 'nooblab' ),
		'footer'  => __( 'Footer Links', 'nooblab' ),
	) );
}
add_action( 'after_setup_theme', 'nooblab_setup' );

/**
 * Enqueue Google Fonts & Theme Assets
 */
function nooblab_enqueue_assets() {
	wp_enqueue_style(
		'nooblab-fonts',
		'https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Inter:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'nooblab-main',
		get_template_directory_uri() . '/assets/css/nooblab.css',
		array( 'nooblab-fonts' ),
		NOOBLAB_VERSION
	);

	wp_enqueue_script(
		'nooblab-main',
		get_template_directory_uri() . '/assets/js/nooblab.js',
		array(),
		NOOBLAB_VERSION,
		true
	);

	wp_localize_script( 'nooblab-main', 'nooblabAjax', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'nooblab_inquiry_nonce' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'nooblab_enqueue_assets' );

/**
 * Register Custom Post Types:
 * 1. Projects (Our Work)
 * 2. Inquiries (Start a Project / Quote Form Leads)
 */
function nooblab_register_cpts() {
	register_post_type( 'nooblab_project', array(
		'labels' => array(
			'name'          => __( 'Projects', 'nooblab' ),
			'singular_name' => __( 'Project', 'nooblab' ),
			'add_new_item'  => __( 'Add New Project', 'nooblab' ),
			'edit_item'     => __( 'Edit Project', 'nooblab' ),
		),
		'public'       => true,
		'has_archive'  => true,
		'menu_icon'    => 'dashicons-portfolio',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		'show_in_rest' => true,
		'rewrite'      => array( 'slug' => 'projects' ),
	) );

	register_post_type( 'nooblab_inquiry', array(
		'labels' => array(
			'name'          => __( 'Project Inquiries', 'nooblab' ),
			'singular_name' => __( 'Inquiry', 'nooblab' ),
		),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-email-alt',
		'supports'     => array( 'title', 'editor', 'custom-fields' ),
		'capabilities' => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap' => true,
	) );
}
add_action( 'init', 'nooblab_register_cpts' );

/**
 * AJAX Handler for "Start a Project" / Pricing Quote Form
 */
function nooblab_handle_inquiry() {
	check_ajax_referer( 'nooblab_inquiry_nonce', 'nonce' );

	$name    = sanitize_text_field( $_POST['name'] ?? '' );
	$email   = sanitize_email( $_POST['email'] ?? '' );
	$package = sanitize_text_field( $_POST['package'] ?? 'Custom Project' );
	$message = sanitize_textarea_field( $_POST['message'] ?? '' );

	if ( empty( $name ) || ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'Please enter a valid name and email address.' ), 400 );
	}

	$post_id = wp_insert_post( array(
		'post_type'    => 'nooblab_inquiry',
		'post_status'  => 'publish',
		'post_title'   => sprintf( '%s — %s (%s)', $name, $package, current_time( 'Y-m-d H:i' ) ),
		'post_content' => sprintf( "Name: %s\nEmail: %s\nPackage: %s\n\nProject Details:\n%s", $name, $email, $package, $message ),
	) );

	if ( is_wp_error( $post_id ) ) {
		wp_send_json_error( array( 'message' => 'Could not save inquiry. Please try again.' ), 500 );
	}

	update_post_meta( $post_id, '_nooblab_email', $email );
	update_post_meta( $post_id, '_nooblab_package', $package );

	// Notify site admin
	wp_mail(
		get_option( 'admin_email' ),
		'[NOOBLAB] New Project Inquiry from ' . $name,
		"Name: $name\nEmail: $email\nPackage: $package\n\nDetails:\n$message"
	);

	wp_send_json_success( array( 'message' => 'Thanks! Your project inquiry has been received.' ) );
}
add_action( 'wp_ajax_nooblab_submit_inquiry', 'nooblab_handle_inquiry' );
add_action( 'wp_ajax_nopriv_nooblab_submit_inquiry', 'nooblab_handle_inquiry' );

/**
 * Helper: Asset URL inside theme or parent NOOBLAB folder fallback
 */
function nooblab_asset_url( $filename ) {
	$theme_file = get_template_directory() . '/assets/images/' . $filename;
	if ( file_exists( $theme_file ) ) {
		return get_template_directory_uri() . '/assets/images/' . rawurlencode( $filename );
	}
	return home_url( '/' . rawurlencode( $filename ) );
}
