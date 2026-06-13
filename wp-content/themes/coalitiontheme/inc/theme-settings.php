<?php
/**
 * Theme Settings Page using the WordPress Settings API.
 *
 * @package CoalitionTheme
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme settings page under Appearance menu.
 */
function coalitiontheme_add_settings_page() {
	add_theme_page(
		__( 'Theme Settings', 'coalitiontheme' ),
		__( 'Theme Settings', 'coalitiontheme' ),
		'manage_options',
		'coalitiontheme-settings',
		'coalitiontheme_render_settings_page'
	);
}
add_action( 'admin_menu', 'coalitiontheme_add_settings_page' );

/**
 * Register settings, sections, and fields.
 */
function coalitiontheme_register_settings() {
	register_setting(
		'coalitiontheme_settings_group',
		'coalitiontheme_settings',
		array(
			'sanitize_callback' => 'coalitiontheme_sanitize_settings',
		)
	);

	add_settings_section(
		'coalitiontheme_general_section',
		__( 'General Settings', 'coalitiontheme' ),
		'coalitiontheme_general_section_cb',
		'coalitiontheme-settings'
	);

	$fields = array(
		'logo_id'      => array( 'label' => __( 'Logo Image', 'coalitiontheme' ), 'type' => 'media' ),
		'phone_number' => array( 'label' => __( 'Phone Number', 'coalitiontheme' ), 'type' => 'text' ),
		'address'      => array( 'label' => __( 'Address Information', 'coalitiontheme' ), 'type' => 'textarea' ),
		'fax_number'   => array( 'label' => __( 'Fax Number', 'coalitiontheme' ), 'type' => 'text' ),
		'facebook_url' => array( 'label' => __( 'Facebook URL', 'coalitiontheme' ), 'type' => 'url' ),
		'twitter_url'  => array( 'label' => __( 'Twitter URL', 'coalitiontheme' ), 'type' => 'url' ),
		'linkedin_url' => array( 'label' => __( 'LinkedIn URL', 'coalitiontheme' ), 'type' => 'url' ),
		'pinterest_url'=> array( 'label' => __( 'Pinterest URL', 'coalitiontheme' ), 'type' => 'url' ),
	);

	foreach ( $fields as $id => $field ) {
		add_settings_field(
			$id,
			$field['label'],
			'coalitiontheme_render_field',
			'coalitiontheme-settings',
			'coalitiontheme_general_section',
			array(
				'id'   => $id,
				'type' => $field['type'],
			)
		);
	}
}
add_action( 'admin_init', 'coalitiontheme_register_settings' );

/**
 * General section description.
 */
function coalitiontheme_general_section_cb() {
	echo '<p>' . esc_html__( 'Configure logo, contact information, and social media links for your site.', 'coalitiontheme' ) . '</p>';
}

/**
 * Render individual settings field.
 *
 * @param array $args Field arguments.
 */
function coalitiontheme_render_field( $args ) {
	$options = get_option( 'coalitiontheme_settings', array() );
	$id      = $args['id'];
	$type    = $args['type'];
	$value   = isset( $options[ $id ] ) ? $options[ $id ] : '';

	switch ( $type ) {
		case 'media':
			$image_url = $value ? wp_get_attachment_image_url( (int) $value, 'medium' ) : '';
			?>
			<div class="coalition-logo-upload">
				<input type="hidden" id="<?php echo esc_attr( $id ); ?>" name="coalitiontheme_settings[<?php echo esc_attr( $id ); ?>]" value="<?php echo esc_attr( $value ); ?>" />
				<div id="<?php echo esc_attr( $id ); ?>_preview" style="margin-bottom:10px;">
					<?php if ( $image_url ) : ?>
						<img src="<?php echo esc_url( $image_url ); ?>" style="max-width:200px;height:auto;" alt="" />
					<?php endif; ?>
				</div>
				<button type="button" class="button coalition-upload-logo" data-target="<?php echo esc_attr( $id ); ?>">
					<?php esc_html_e( 'Upload Logo', 'coalitiontheme' ); ?>
				</button>
				<button type="button" class="button coalition-remove-logo" data-target="<?php echo esc_attr( $id ); ?>">
					<?php esc_html_e( 'Remove Logo', 'coalitiontheme' ); ?>
				</button>
			</div>
			<?php
			break;

		case 'textarea':
			printf(
				'<textarea id="%1$s" name="coalitiontheme_settings[%1$s]" rows="4" cols="50" class="large-text">%2$s</textarea>',
				esc_attr( $id ),
				esc_textarea( $value )
			);
			break;

		case 'url':
			printf(
				'<input type="url" id="%1$s" name="coalitiontheme_settings[%1$s]" value="%2$s" class="regular-text" placeholder="https://" />',
				esc_attr( $id ),
				esc_attr( $value )
			);
			break;

		default:
			printf(
				'<input type="text" id="%1$s" name="coalitiontheme_settings[%1$s]" value="%2$s" class="regular-text" />',
				esc_attr( $id ),
				esc_attr( $value )
			);
			break;
	}
}

/**
 * Sanitize settings input.
 *
 * @param array $input Raw input.
 * @return array
 */
function coalitiontheme_sanitize_settings( $input ) {
	$sanitized = array();

	if ( ! is_array( $input ) ) {
		return $sanitized;
	}

	$sanitized['logo_id']       = isset( $input['logo_id'] ) ? absint( $input['logo_id'] ) : 0;
	$sanitized['phone_number']  = isset( $input['phone_number'] ) ? sanitize_text_field( $input['phone_number'] ) : '';
	$sanitized['fax_number']    = isset( $input['fax_number'] ) ? sanitize_text_field( $input['fax_number'] ) : '';
	$sanitized['address']       = isset( $input['address'] ) ? sanitize_textarea_field( $input['address'] ) : '';
	$sanitized['facebook_url']  = isset( $input['facebook_url'] ) ? esc_url_raw( $input['facebook_url'] ) : '';
	$sanitized['twitter_url']   = isset( $input['twitter_url'] ) ? esc_url_raw( $input['twitter_url'] ) : '';
	$sanitized['linkedin_url']  = isset( $input['linkedin_url'] ) ? esc_url_raw( $input['linkedin_url'] ) : '';
	$sanitized['pinterest_url'] = isset( $input['pinterest_url'] ) ? esc_url_raw( $input['pinterest_url'] ) : '';

	return $sanitized;
}

/**
 * Render the settings page.
 */
function coalitiontheme_render_settings_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
		<form action="options.php" method="post">
			<?php
			settings_fields( 'coalitiontheme_settings_group' );
			do_settings_sections( 'coalitiontheme-settings' );
			submit_button( __( 'Save Settings', 'coalitiontheme' ) );
			?>
		</form>
	</div>
	<?php
}

/**
 * Enqueue media uploader scripts on settings page.
 *
 * @param string $hook Current admin page hook.
 */
function coalitiontheme_admin_scripts( $hook ) {
	if ( 'appearance_page_coalitiontheme-settings' !== $hook ) {
		return;
	}

	wp_enqueue_media();
	wp_enqueue_script(
		'coalitiontheme-admin',
		get_template_directory_uri() . '/js/admin-settings.js',
		array( 'jquery' ),
		COALITION_THEME_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'coalitiontheme_admin_scripts' );
