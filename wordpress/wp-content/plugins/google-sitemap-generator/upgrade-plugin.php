<?php
/**
 * Handles the "Yes, I am in" action from the beta program banner.
 *
 * Loaded by the main plugin file and hooked into admin_post, so it is only
 * reachable through admin-post.php by a logged-in user.
 *
 * @package Sitemap
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Records the beta opt-in once the capability and nonce have been verified.
 *
 * @since 4.1.26
 * @return void
 */
function sm_handle_beta_consent() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'google-sitemap-generator' ), '', array( 'response' => 403 ) );
	}

	check_admin_referer( 'sm_beta_consent' );

	$settings_url = admin_url( 'options-general.php?page=' . GoogleSitemapGeneratorLoader::get_base_name() );

	// A count of 2 means the banner is finished, so a stale link must not send the data again.
	if ( (int) get_option( 'sm_beta_banner_discarded_count' ) >= 2 ) {
		wp_safe_redirect( $settings_url );
		exit;
	}

	global $wp_version;

	$user = wp_get_current_user();

	$data = array(
		'domain'         => home_url(),
		'userEmail'      => $user->user_email,
		'userName'       => $user->user_nicename,
		'wp_version'     => $wp_version,
		'plugin_version' => GoogleSitemapGeneratorLoader::get_version(),
		'phpVersion'     => PHP_VERSION,
	);

	$response = wp_remote_post(
		SM_BETA_USER_INFO_URL,
		array(
			'headers' => array( 'Content-Type' => 'application/json' ),
			'body'    => wp_json_encode( $data ),
			'timeout' => 15,
		)
	);
	$body     = json_decode( wp_remote_retrieve_body( $response ) );

	if ( ! is_object( $body ) || ! isset( $body->status ) || 200 !== $body->status ) {
		wp_die( esc_html__( 'We could not complete your beta signup. Please try again later.', 'google-sitemap-generator' ), '', array( 'response' => 502 ) );
	}

	add_option( 'sm_show_beta_banner', 'false' );
	add_option( 'sm_beta_opt_in', true );
	update_option( 'sm_beta_banner_discarded_count', (int) 2 );
	GoogleSitemapGeneratorLoader::setup_rewrite_hooks();
	GoogleSitemapGeneratorLoader::activate_rewrite();
	GoogleSitemapGeneratorLoader::activation_indexnow_setup();

	$allow_auctollo = function ( $hosts ) {
		$hosts[] = 'url.auctollo.com';
		return $hosts;
	};
	add_filter( 'allowed_redirect_hosts', $allow_auctollo );
	wp_safe_redirect( SM_LEARN_MORE_API_URL . '/?utm_source=wordpress&utm_medium=notification&utm_campaign=waitlist&utm_id=v4' );
	remove_filter( 'allowed_redirect_hosts', $allow_auctollo );
	exit;
}

add_action( 'admin_post_sm_beta_consent', 'sm_handle_beta_consent' );
