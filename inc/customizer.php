<?php
/**
 * Customizer settings
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Customizer sections, settings, and controls.
 */
function crafted_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'crafted_hero',
		[
			'title'    => esc_html__( 'Crafted: Homepage Hero', 'crafted' ),
			'priority' => 29,
		]
	);

	$wp_customize->add_setting(
		'crafted_hero_heading',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		]
	);
	$wp_customize->add_control(
		'crafted_hero_heading',
		[
			'label'       => esc_html__( 'Hero heading (line 1)', 'crafted' ),
			'description' => esc_html__( 'First, ink-coloured line of the headline. Falls back to the site title.', 'crafted' ),
			'section'     => 'crafted_hero',
			'type'        => 'text',
		]
	);

	$wp_customize->add_setting(
		'crafted_hero_heading_muted',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		]
	);
	$wp_customize->add_control(
		'crafted_hero_heading_muted',
		[
			'label'       => esc_html__( 'Hero heading (line 2, muted)', 'crafted' ),
			'description' => esc_html__( 'Second line, shown in a muted grey below line 1. Leave blank for a single-line heading.', 'crafted' ),
			'section'     => 'crafted_hero',
			'type'        => 'text',
		]
	);

	$wp_customize->add_setting(
		'crafted_hero_lead',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_textarea_field',
			'transport'         => 'refresh',
		]
	);
	$wp_customize->add_control(
		'crafted_hero_lead',
		[
			'label'       => esc_html__( 'Hero lead paragraph', 'crafted' ),
			'description' => esc_html__( 'Intro text under the heading. Falls back to the site tagline.', 'crafted' ),
			'section'     => 'crafted_hero',
			'type'        => 'textarea',
		]
	);

	$wp_customize->add_setting(
		'crafted_catalog_note',
		[
			'default'           => 'Every product runs locally. No external calls, no admin nags.',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		]
	);
	$wp_customize->add_control(
		'crafted_catalog_note',
		[
			'label'       => esc_html__( 'Category readout note', 'crafted' ),
			'description' => esc_html__( 'Small note at the foot of the category archive readout panel.', 'crafted' ),
			'section'     => 'crafted_hero',
			'type'        => 'text',
		]
	);

	$wp_customize->add_section(
		'crafted_tagline',
		[
			'title'    => esc_html__( 'Crafted: Tagline Pill', 'crafted' ),
			'priority' => 30,
		]
	);

	$wp_customize->add_setting(
		'crafted_tagline_text',
		[
			'default'           => 'Tiny Tagline',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		]
	);
	$wp_customize->add_control(
		'crafted_tagline_text',
		[
			'label'   => esc_html__( 'Tagline text', 'crafted' ),
			'section' => 'crafted_tagline',
			'type'    => 'text',
		]
	);

	$wp_customize->add_setting(
		'crafted_tagline_icon',
		[
			'default'           => 'fa-solid fa-bolt',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		]
	);
	$wp_customize->add_control(
		'crafted_tagline_icon',
		[
			'label'       => esc_html__( 'Tagline icon (Font Awesome class)', 'crafted' ),
			'description' => esc_html__( 'Shown on every page beside the logo. Leave blank to hide.', 'crafted' ),
			'section'     => 'crafted_tagline',
			'type'        => 'text',
		]
	);

	$wp_customize->add_section(
		'crafted_byb',
		[
			'title'    => esc_html__( 'Crafted: Before You Buy', 'crafted' ),
			'priority' => 31,
		]
	);

	$byb_fields = [
		'crafted_byb_title'         => [ 'Before you buy', 'sanitize_text_field', esc_html__( 'Title', 'crafted' ) ],
		'crafted_byb_text'          => [ 'Questions about licensing, compatibility, or custom work? Ask directly — real answers, usually within a day.', 'sanitize_textarea_field', esc_html__( 'Paragraph', 'crafted' ) ],
		'crafted_byb_contact_label' => [ 'Contact', 'sanitize_text_field', esc_html__( 'Contact link label', 'crafted' ) ],
		'crafted_byb_contact_url'   => [ '', 'esc_url_raw', esc_html__( 'Contact link URL', 'crafted' ) ],
		'crafted_byb_other_label'   => [ 'Other Products', 'sanitize_text_field', esc_html__( 'Secondary link label', 'crafted' ) ],
		'crafted_byb_other_url'     => [ '', 'esc_url_raw', esc_html__( 'Secondary link URL', 'crafted' ) ],
	];
	foreach ( $byb_fields as $id => $meta ) {
		$wp_customize->add_setting(
			$id,
			[
				'default'           => $meta[0],
				'sanitize_callback' => $meta[1],
				'transport'         => 'refresh',
			]
		);
		$wp_customize->add_control(
			$id,
			[
				'label'   => $meta[2],
				'section' => 'crafted_byb',
				'type'    => ( 'sanitize_textarea_field' === $meta[1] ) ? 'textarea' : 'text',
			]
		);
	}

	$wp_customize->add_section(
		'crafted_contact',
		[
			'title'    => esc_html__( 'Crafted: Contact', 'crafted' ),
			'priority' => 32,
		]
	);
	$wp_customize->add_setting(
		'crafted_contact_recipient',
		[
			'default'           => get_option( 'admin_email' ),
			'sanitize_callback' => 'sanitize_email',
			'transport'         => 'refresh',
		]
	);
	$wp_customize->add_control(
		'crafted_contact_recipient',
		[
			'label'       => esc_html__( 'Contact form recipient', 'crafted' ),
			'description' => esc_html__( 'Where messages from the contact page are delivered.', 'crafted' ),
			'section'     => 'crafted_contact',
			'type'        => 'email',
		]
	);
}
add_action( 'customize_register', 'crafted_customize_register' );
