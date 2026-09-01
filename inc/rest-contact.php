<?php
/**
 * Contact form REST endpoint.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the contact route.
 */
function crafted_register_contact_route() {
	register_rest_route(
		'crafted/v1',
		'/contact',
		[
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'crafted_handle_contact',
			'permission_callback' => 'crafted_contact_permission',
			'args'                => [
				'name'    => [
					'required'          => true,
					'sanitize_callback' => 'sanitize_text_field',
				],
				'email'   => [
					'required'          => true,
					'sanitize_callback' => 'sanitize_email',
					'validate_callback' => function ( $value ) {
						return is_email( $value ) ? true : new WP_Error( 'invalid_email', __( 'Please enter a valid email address.', 'crafted' ) );
					},
				],
				'subject' => [
					'required'          => false,
					'sanitize_callback' => 'sanitize_text_field',
				],
				'topic'   => [
					'required'          => false,
					'sanitize_callback' => 'sanitize_text_field',
				],
				'message' => [
					'required'          => true,
					'sanitize_callback' => 'sanitize_textarea_field',
				],
				'website' => [
					'required'          => false,
					'sanitize_callback' => 'sanitize_text_field',
				],
			],
		]
	);

	register_rest_route(
		'crafted/v1',
		'/nonce',
		[
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'crafted_get_contact_nonce',
			'permission_callback' => '__return_true',
		]
	);
}
add_action( 'rest_api_init', 'crafted_register_contact_route' );

/**
 * Return a current wp_rest nonce for the contact form.
 */
function crafted_get_contact_nonce() {
	$response = new WP_REST_Response( [ 'nonce' => wp_create_nonce( 'wp_rest' ) ], 200 );
	$response->header( 'Cache-Control', 'no-store, max-age=0' );

	return $response;
}

/**
 * Permission check for valid wp_rest nonce
 */
function crafted_contact_permission( $request ) {
	$nonce = $request->get_header( 'X-WP-Nonce' );
	if ( ! $nonce || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
		return new WP_Error(
			'crafted_bad_nonce',
			__( 'Your session expired. Please reload the page and try again.', 'crafted' ),
			[ 'status' => 403 ]
		);
	}

	return true;
}

/**
 * Handle a contact submission via REST.
 */
function crafted_handle_contact( $request ) {
	$result = crafted_process_contact(
		[
			'name'    => (string) $request->get_param( 'name' ),
			'email'   => (string) $request->get_param( 'email' ),
			'topic'   => (string) $request->get_param( 'topic' ),
			'subject' => (string) $request->get_param( 'subject' ),
			'message' => (string) $request->get_param( 'message' ),
			'website' => (string) $request->get_param( 'website' ),
		]
	);

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	return new WP_REST_Response( [ 'message' => $result ], 200 );
}

/**
 * Validate, rate-limit, and send a contact message.
 */
function crafted_process_contact( $data ) {
	if ( '' !== trim( (string) ( $data['website'] ?? '' ) ) ) {
		return __( 'Thanks — your message has been sent.', 'crafted' );
	}

	if ( empty( $data['name'] ) || empty( $data['message'] ) || ! is_email( $data['email'] ?? '' ) ) {
		return new WP_Error(
			'crafted_invalid',
			__( 'Please fill in your name, a valid email, and a message.', 'crafted' ),
			[ 'status' => 400 ]
		);
	}

	$key = 'crafted_contact_' . md5( crafted_client_ip() );
	if ( crafted_rate_limit_hit( $key ) ) {
		return new WP_Error(
			'crafted_rate_limited',
			__( 'Please wait a moment before sending another message.', 'crafted' ),
			[ 'status' => 429 ]
		);
	}

	$recipient = get_theme_mod( 'crafted_contact_recipient', get_option( 'admin_email' ) );
	if ( ! is_email( $recipient ) ) {
		$recipient = get_option( 'admin_email' );
	}

	$mail_subject = sprintf(
		__( '[%1$s] Contact: %2$s', 'crafted' ),
		get_bloginfo( 'name' ),
		$data['subject'] ? $data['subject'] : ( $data['topic'] ? $data['topic'] : __( 'New message', 'crafted' ) )
	);

	$body  = sprintf( __( 'Name: %s', 'crafted' ), $data['name'] ) . "\n";
	$body .= sprintf( __( 'Email: %s', 'crafted' ), $data['email'] ) . "\n";
	if ( $data['topic'] ) {
		$body .= sprintf( __( 'Topic: %s', 'crafted' ), $data['topic'] ) . "\n";
	}
	if ( $data['subject'] ) {
		$body .= sprintf( __( 'Subject: %s', 'crafted' ), $data['subject'] ) . "\n";
	}
	$body .= "\n" . $data['message'] . "\n";

	$headers = [
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'Reply-To: %1$s <%2$s>', $data['name'], $data['email'] ),
	];

	crafted_rate_limit_record( $key );

	$sent = wp_mail( $recipient, $mail_subject, $body, $headers );

	if ( ! $sent ) {
		crafted_rate_limit_clear( $key );

		return new WP_Error(
			'crafted_mail_failed',
			__( 'Sorry — the message could not be sent. Please email us directly.', 'crafted' ),
			[ 'status' => 500 ]
		);
	}

	return __( 'Thanks — your message has been sent.', 'crafted' );
}

/**
 * Best-effort client IP.
 */
function crafted_client_ip() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';

	/**
	 * Filter the client IP used to key contact form rate limiting.
	 *
	 * @param string $ip Address taken from REMOTE_ADDR.
	 */
	return (string) apply_filters( 'crafted_client_ip', $ip );
}

/**
 * Whether this key is currently rate limited.
 */
function crafted_rate_limit_hit( $key ) {
	if ( wp_using_ext_object_cache() ) {
		return (bool) wp_cache_get( $key, 'crafted_rate_limit' );
	}

	return (bool) get_transient( $key );
}

/**
 * Open the rate limit window for this key.
 */
function crafted_rate_limit_record( $key ) {
	$window = (int) apply_filters( 'crafted_contact_rate_limit', 30 );

	if ( wp_using_ext_object_cache() ) {
		wp_cache_set( $key, 1, 'crafted_rate_limit', $window );

		return;
	}

	set_transient( $key, 1, $window );
}

/**
 * Close the rate limit window early, so a failed send is not counted against the
 * sender.
 */
function crafted_rate_limit_clear( $key ) {
	if ( wp_using_ext_object_cache() ) {
		wp_cache_delete( $key, 'crafted_rate_limit' );

		return;
	}

	delete_transient( $key );
}
