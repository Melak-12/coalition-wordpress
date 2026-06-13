<?php
/**
 * Coalition Technologies WordPress Skills Test
 * Post-installation setup script.
 *
 * Run this AFTER WordPress is installed at http://coalitiontest.local
 * Requires WP-CLI: wp --info
 *
 * Usage (from WordPress root):
 *   wp eval-file setup-wordpress.php
 *
 * Or run each section manually via wp-cli commands in SETUP.md
 */

if ( ! defined( 'ABSPATH' ) ) {
	// Load WordPress if run via CLI.
	$wp_load = __DIR__ . '/wp-load.php';
	if ( file_exists( $wp_load ) ) {
		require_once $wp_load;
	} else {
		die( 'WordPress not found. Run from site root after installation.' );
	}
}

/**
 * Activate Coalition Theme.
 */
switch_theme( 'coalitiontheme' );

/**
 * Set theme settings defaults.
 */
$theme_settings = array(
	'logo_id'       => 0,
	'phone_number'  => '(385) 555-1234',
	'address'       => "535 La Plata Street\n4200 Argentina",
	'fax_number'    => '(385) 555-5678',
	'facebook_url'  => 'https://facebook.com/',
	'twitter_url'   => 'https://twitter.com/',
	'linkedin_url'  => 'https://linkedin.com/',
	'pinterest_url' => 'https://pinterest.com/',
);
update_option( 'coalitiontheme_settings', $theme_settings );

/**
 * Create Homepage page with Contact Form 7 shortcode in content.
 */
$homepage_content = '<h2>Contact Us</h2>
<p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.</p>
<p>Please fill out the form below to get in touch with us.</p>';

// Create CF7 form if plugin is active.
if ( class_exists( 'WPCF7_ContactForm' ) ) {
	$form_title = 'Contact Form';
	$existing   = get_page_by_title( $form_title, OBJECT, 'wpcf7_contact_form' );

	if ( ! $existing ) {
		$form_content = '<div class="form-row-half">
[text* your-name placeholder "Your Name"]
[email* your-email placeholder "Your Email"]
</div>
<div class="form-row-half">
[tel your-phone placeholder "Phone Number"]
[text your-subject placeholder "Subject"]
</div>
[textarea your-message placeholder "Your Message"]
[submit "Send Message"]';

		$form_id = wp_insert_post(
			array(
				'post_title'   => $form_title,
				'post_content' => $form_content,
				'post_status'  => 'publish',
				'post_type'    => 'wpcf7_contact_form',
			)
		);

		if ( $form_id && ! is_wp_error( $form_id ) ) {
			$homepage_content .= "\n\n[contact-form-7 id=\"{$form_id}\" title=\"{$form_title}\"]";
		}
	}
}

// Create or update Homepage.
$homepage = get_page_by_title( 'Homepage' );
if ( ! $homepage ) {
	$homepage_id = wp_insert_post(
		array(
			'post_title'   => 'Homepage',
			'post_content' => $homepage_content,
			'post_status'  => 'publish',
			'post_type'    => 'page',
		)
	);
} else {
	$homepage_id = $homepage->ID;
	wp_update_post(
		array(
			'ID'           => $homepage_id,
			'post_content' => $homepage_content,
		)
	);
}

// Assign homepage.php template.
update_post_meta( $homepage_id, '_wp_page_template', 'homepage.php' );

// Set as front page.
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $homepage_id );

/**
 * Create primary menu.
 */
$menu_name = 'Primary Menu';
$menu      = wp_get_nav_menu_object( $menu_name );

if ( ! $menu ) {
	$menu_id = wp_create_nav_menu( $menu_name );
} else {
	$menu_id = $menu->term_id;
}

// Clear existing items and add Home.
$menu_items = wp_get_nav_menu_items( $menu_id );
if ( $menu_items ) {
	foreach ( $menu_items as $item ) {
		wp_delete_post( $item->ID, true );
	}
}

wp_update_nav_menu_item(
	$menu_id,
	0,
	array(
		'menu-item-title'     => 'Home',
		'menu-item-object'    => 'page',
		'menu-item-object-id' => $homepage_id,
		'menu-item-type'      => 'post_type',
		'menu-item-status'    => 'publish',
	)
);

$locations           = get_theme_mod( 'nav_menu_locations', array() );
$locations['primary'] = $menu_id;
set_theme_mod( 'nav_menu_locations', $locations );

/**
 * Activate Contact Form 7.
 */
if ( file_exists( WP_PLUGIN_DIR . '/contact-form-7/wp-contact-form-7.php' ) ) {
	activate_plugin( 'contact-form-7/wp-contact-form-7.php' );
}

echo "Setup complete!\n";
echo "- Theme: coalitiontheme activated\n";
echo "- Homepage created and set as front page\n";
echo "- Primary menu created\n";
echo "- Theme settings configured\n";
echo "- Contact Form 7 activated\n";
