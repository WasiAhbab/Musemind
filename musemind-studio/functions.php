<?php
/**
 * Theme setup, portable image paths, and the local inquiry form.
 *
 * @package Musemind_Studio
 */

function musemind_setup() {
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
}
add_action( 'after_setup_theme', 'musemind_setup' );

function musemind_enqueue_styles() {
	wp_enqueue_style(
		'morrowline-studio',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'musemind_enqueue_styles' );

/** Resolve bundled images when WordPress uses a different content directory. */
function musemind_asset_url( $content ) {
	$default_path = 'src="/wp-content/themes/musemind-studio/assets/studio/';
	$theme_path   = trailingslashit( get_theme_file_uri( 'assets/studio' ) );
	return str_replace( $default_path, 'src="' . esc_url( $theme_path ), $content );
}
add_filter( 'render_block_core/image', 'musemind_asset_url' );

function musemind_register_inquiries() {
	register_post_type(
		'studio_inquiry',
		array(
			'labels' => array(
				'name'          => __( 'Inquiries', 'musemind-studio' ),
				'singular_name' => __( 'Inquiry', 'musemind-studio' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'menu_icon'    => 'dashicons-email',
			'supports'     => array( 'title', 'editor' ),
			'map_meta_cap' => false,
			'capabilities' => array(
				'create_posts'         => 'do_not_allow',
				'edit_post'            => 'manage_options',
				'read_post'            => 'manage_options',
				'delete_post'          => 'manage_options',
				'edit_posts'           => 'manage_options',
				'edit_others_posts'    => 'manage_options',
				'publish_posts'        => 'manage_options',
				'read_private_posts'   => 'manage_options',
				'delete_posts'         => 'manage_options',
				'delete_private_posts' => 'manage_options',
				'delete_others_posts'  => 'manage_options',
			),
		)
	);
}
add_action( 'init', 'musemind_register_inquiries' );

function musemind_inquiry_choices() {
	return array(
		'service' => array(
			'product'  => __( 'Product and UI/UX design', 'musemind-studio' ),
			'brand'    => __( 'Brand design', 'musemind-studio' ),
			'website'  => __( 'Web design and development', 'musemind-studio' ),
			'software' => __( 'SaaS or mobile app', 'musemind-studio' ),
			'unsure'   => __( 'Still deciding', 'musemind-studio' ),
		),
		'budget' => array(
			'under10'    => __( 'Under $10,000', 'musemind-studio' ),
			'10to25'     => __( '$10,000–$25,000', 'musemind-studio' ),
			'25to50'     => __( '$25,000–$50,000', 'musemind-studio' ),
			'50plus'     => __( '$50,000 or more', 'musemind-studio' ),
			'undecided'  => __( 'Budget to be decided', 'musemind-studio' ),
		),
	);
}

function musemind_inquiry_form() {
	$status = isset( $_GET['studio-inquiry'] ) && is_string( $_GET['studio-inquiry'] )
		? sanitize_key( wp_unslash( $_GET['studio-inquiry'] ) )
		: '';
	$choices = musemind_inquiry_choices();
	$messages = array(
		'sent'  => __( 'Thanks. Your inquiry was received.', 'musemind-studio' ),
		'check' => __( 'Check the required fields and try again.', 'musemind-studio' ),
		'error' => __( 'Your inquiry could not be saved. Refresh the page and try again.', 'musemind-studio' ),
	);
	ob_start();
	?>
	<div class="inquiry-panel">
		<?php if ( isset( $messages[ $status ] ) ) : ?>
			<p class="inquiry-notice" role="status"><?php echo esc_html( $messages[ $status ] ); ?></p>
		<?php endif; ?>
		<form class="inquiry-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="musemind_inquiry">
			<?php wp_nonce_field( 'musemind_inquiry', 'studio_nonce' ); ?>
			<label class="inquiry-full">
				<?php esc_html_e( 'Full name *', 'musemind-studio' ); ?>
				<input name="studio_name" type="text" autocomplete="name" required maxlength="120" placeholder="Your name">
			</label>
			<label>
				<?php esc_html_e( 'Company', 'musemind-studio' ); ?>
				<input name="studio_company" type="text" autocomplete="organization" maxlength="120" placeholder="Company name">
			</label>
			<label>
				<?php esc_html_e( 'Email address *', 'musemind-studio' ); ?>
				<input name="studio_email" type="email" autocomplete="email" required maxlength="254" placeholder="you@example.com">
			</label>
			<label>
				<?php esc_html_e( 'Service needed *', 'musemind-studio' ); ?>
				<select name="studio_service" required>
					<option value=""><?php esc_html_e( 'Select a service', 'musemind-studio' ); ?></option>
					<?php foreach ( $choices['service'] as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label>
				<?php esc_html_e( 'Project budget *', 'musemind-studio' ); ?>
				<select name="studio_budget" required>
					<option value=""><?php esc_html_e( 'Select a range', 'musemind-studio' ); ?></option>
					<?php foreach ( $choices['budget'] as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
			<label class="inquiry-full">
				<?php esc_html_e( 'Project details *', 'musemind-studio' ); ?>
				<textarea name="studio_message" required maxlength="4000" rows="4" placeholder="What are you working on?"></textarea>
			</label>
			<div class="inquiry-bait" aria-hidden="true">
				<label>Leave empty<input name="studio_address" tabindex="-1" autocomplete="off"></label>
			</div>
			<div class="wp-block-button inquiry-actions">
				<button type="submit" class="inquiry-submit wp-block-button__link wp-element-button">
					<?php esc_html_e( 'Send inquiry', 'musemind-studio' ); ?>
				</button>
			</div>
		</form>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'musemind_inquiry', 'musemind_inquiry_form' );

function musemind_post_field( $key ) {
	return isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : '';
}

function musemind_submit_inquiry() {
	$nonce = sanitize_text_field( musemind_post_field( 'studio_nonce' ) );
	$name  = sanitize_text_field( musemind_post_field( 'studio_name' ) );
	$email = sanitize_email( musemind_post_field( 'studio_email' ) );
	$body    = sanitize_textarea_field( musemind_post_field( 'studio_message' ) );
	$company = sanitize_text_field( musemind_post_field( 'studio_company' ) );
	$choices = musemind_inquiry_choices();
	$service = $choices['service'][ sanitize_key( musemind_post_field( 'studio_service' ) ) ] ?? '';
	$budget  = $choices['budget'][ sanitize_key( musemind_post_field( 'studio_budget' ) ) ] ?? '';

	$status = 'check';
	if ( ! wp_verify_nonce( $nonce, 'musemind_inquiry' ) ) {
		$status = 'error';
	} elseif ( '' !== musemind_post_field( 'studio_address' ) ) {
		$status = 'sent';
	} elseif ( $name && is_email( $email ) && $body && $service && $budget && strlen( $name ) <= 480 && strlen( $company ) <= 480 && strlen( $body ) <= 16000 ) {
		$inquiry = wp_insert_post(
			wp_slash(
				array(
					'post_title'   => $name,
					'post_content' => "Email: {$email}\nCompany: {$company}\nService: {$service}\nBudget: {$budget}\n\n{$body}",
					'post_type'    => 'studio_inquiry',
					'post_status'  => 'private',
				)
			),
			true
		);
		$status = is_wp_error( $inquiry ) || ! $inquiry ? 'error' : 'sent';
	}

	wp_safe_redirect( add_query_arg( 'studio-inquiry', $status, home_url( '/' ) ) . '#contact', 303 );
	exit;
}
add_action( 'admin_post_musemind_inquiry', 'musemind_submit_inquiry' );
add_action( 'admin_post_nopriv_musemind_inquiry', 'musemind_submit_inquiry' );
