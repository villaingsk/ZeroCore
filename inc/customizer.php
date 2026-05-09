<?php
/**
 * Builds our Customizer controls.
 *
 * @package zerocore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

add_action( 'customize_register', 'ZC_set_customizer_helpers', 1 );
/**
 * Set up helpers early so they're always available.
 * Other modules might need access to them at some point.
 *
 * @since 2.0
 */
function ZC_set_customizer_helpers() {
	require_once trailingslashit( get_template_directory() ) . 'inc/customizer/customizer-helpers.php';
}

if ( ! function_exists( 'ZC_customize_register' ) ) {
	add_action( 'customize_register', 'ZC_customize_register', 20 );
	/**
	 * Add our base options to the Customizer.
	 *
	 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
	 */
	function ZC_customize_register( $wp_customize ) {
		if ( version_compare( PHP_VERSION, '5.6', '<' ) ) {
			return;
		}

		$defaults = ZC_get_defaults();
		$color_defaults = ZC_get_color_defaults();
		$typography_defaults = ZC_get_default_fonts();

		if ( $wp_customize->get_control( 'blogdescription' ) ) {
			$wp_customize->get_control( 'blogdescription' )->priority = 3;
			$wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';
		}

		if ( $wp_customize->get_control( 'blogname' ) ) {
			$wp_customize->get_control( 'blogname' )->priority = 1;
			$wp_customize->get_setting( 'blogname' )->transport = 'postMessage';
		}

		if ( $wp_customize->get_control( 'custom_logo' ) ) {
			$wp_customize->get_setting( 'custom_logo' )->transport = 'refresh';
		}

		if ( method_exists( $wp_customize, 'register_control_type' ) ) {
			$wp_customize->register_control_type( 'ZC_Customize_Misc_Control' );
			$wp_customize->register_control_type( 'ZC_Range_Slider_Control' );
			$wp_customize->register_control_type( 'zerocore_Customize_React_Control' );
		}

		if ( method_exists( $wp_customize, 'register_section_type' ) ) {
			$wp_customize->register_section_type( 'zerocore_Upsell_Section' );
		}

		if ( isset( $wp_customize->selective_refresh ) ) {
			$wp_customize->selective_refresh->add_partial(
				'blogname',
				array(
					'selector' => '.main-title a',
					'render_callback' => 'ZC_customize_partial_blogname',
				)
			);

			$wp_customize->selective_refresh->add_partial(
				'blogdescription',
				array(
					'selector' => '.site-description',
					'render_callback' => 'ZC_customize_partial_blogdescription',
				)
			);
		}

		if ( ! defined( 'ZC_PREMIUM_VERSION' ) ) {
			$wp_customize->add_section(
				new zerocore_Upsell_Section(
					$wp_customize,
					'zerocore_upsell_section',
					array(
						'pro_text' => __( 'Premium Modules Available', 'zerocore' ),
						'pro_url' => ZC_get_premium_url( 'https://zerocore.com/premium' ),
						'capability' => 'edit_theme_options',
						'priority' => 0,
						'type' => 'gp-upsell-section',
					)
				)
			);
		}

		$wp_customize->add_setting(
			'ZC_settings[hide_title]',
			array(
				'default' => $defaults['hide_title'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_checkbox',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[hide_title]',
			array(
				'type' => 'checkbox',
				'label' => __( 'Hide site title', 'zerocore' ),
				'section' => 'title_tagline',
				'priority' => 2,
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[hide_tagline]',
			array(
				'default' => $defaults['hide_tagline'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_checkbox',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[hide_tagline]',
			array(
				'type' => 'checkbox',
				'label' => __( 'Hide site tagline', 'zerocore' ),
				'section' => 'title_tagline',
				'priority' => 4,
			)
		);

		if ( ! function_exists( 'the_custom_logo' ) ) {
			$wp_customize->add_setting(
				'ZC_settings[logo]',
				array(
					'default' => $defaults['logo'],
					'type' => 'option',
					'sanitize_callback' => 'esc_url_raw',
				)
			);

			$wp_customize->add_control(
				new WP_Customize_Image_Control(
					$wp_customize,
					'ZC_settings[logo]',
					array(
						'label' => __( 'Logo', 'zerocore' ),
						'section' => 'title_tagline',
						'settings' => 'ZC_settings[logo]',
					)
				)
			);
		}

		$wp_customize->add_setting(
			'ZC_settings[retina_logo]',
			array(
				'default' => $defaults['retina_logo'],
				'type' => 'option',
				'sanitize_callback' => 'esc_url_raw',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Image_Control(
				$wp_customize,
				'ZC_settings[retina_logo]',
				array(
					'label' => __( 'Retina Logo', 'zerocore' ),
					'section' => 'title_tagline',
					'settings' => 'ZC_settings[retina_logo]',
				)
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[logo_width]',
			array(
				'default' => $defaults['logo_width'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_empty_absint',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new ZC_Range_Slider_Control(
				$wp_customize,
				'ZC_settings[logo_width]',
				array(
					'label' => __( 'Logo Width', 'zerocore' ),
					'section' => 'title_tagline',
					'settings' => array(
						'desktop' => 'ZC_settings[logo_width]',
					),
					'choices' => array(
						'desktop' => array(
							'min' => 20,
							'max' => 1200,
							'step' => 10,
							'edit' => true,
							'unit' => 'px',
						),
					),
				)
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[inline_logo_site_branding]',
			array(
				'default' => $defaults['inline_logo_site_branding'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_checkbox',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[inline_logo_site_branding]',
			array(
				'type' => 'checkbox',
				'label' => esc_html__( 'Place logo next to title', 'zerocore' ),
				'section' => 'title_tagline',
				'active_callback' => 'ZC_show_inline_logo_callback',
			)
		);

		$wp_customize->add_section(
			'ZC_colors_section',
			array(
				'title' => esc_attr__( 'Colors', 'zerocore' ),
				'priority' => 30,
			)
		);

		zerocore_Customize_Field::add_title(
			'ZC_color_manager_title',
			array(
				'section' => 'ZC_colors_section',
				'title' => __( 'Global Colors', 'zerocore' ),
			)
		);

		zerocore_Customize_Field::add_field(
			'ZC_settings[global_colors]',
			'zerocore_Customize_React_Control',
			array(
				'default' => $defaults['global_colors'],
				'sanitize_callback' => function( $colors ) {
					if ( ! is_array( $colors ) ) {
						return;
					}

					$new_settings = array();

					foreach ( (array) $colors as $key => $data ) {
						if ( empty( $data['slug'] ) || empty( $data['color'] ) ) {
							continue;
						}

						$slug = preg_replace( '/[^a-z0-9-\s]+/i', '', $data['slug'] );
						$slug = strtolower( $slug );
						$new_settings[ $key ]['name'] = sanitize_text_field( $slug );
						$new_settings[ $key ]['slug'] = sanitize_text_field( $slug );
						$new_settings[ $key ]['color'] = ZC_sanitize_rgba_color( $data['color'] );
					}

					// Reset array keys starting at 0.
					$new_settings = array_values( $new_settings );

					return $new_settings;
				},
				'transport' => 'postMessage',
			),
			array(
				'type' => 'zerocore-color-manager-control',
				'label' => __( 'Choose Color', 'zerocore' ),
				'section' => 'ZC_colors_section',
				'choices' => array(
					'alpha' => true,
					'showPalette' => false,
					'showReset' => false,
					'showVarName' => true,
				),
			)
		);

		$fields_dir = trailingslashit( get_template_directory() ) . 'inc/customizer/fields';
		require_once $fields_dir . '/body.php';
		require_once $fields_dir . '/top-bar.php';
		require_once $fields_dir . '/header.php';
		require_once $fields_dir . '/primary-navigation.php';

		do_action( 'ZC_customize_after_primary_navigation', $wp_customize );

		require_once $fields_dir . '/buttons.php';
		require_once $fields_dir . '/content.php';
		require_once $fields_dir . '/forms.php';
		require_once $fields_dir . '/sidebar-widgets.php';
		require_once $fields_dir . '/footer-widgets.php';
		require_once $fields_dir . '/footer-bar.php';
		require_once $fields_dir . '/back-to-top.php';
		require_once $fields_dir . '/search-modal.php';

		do_action( 'ZC_customize_after_controls', $wp_customize );

		$wp_customize->add_section(
			'ZC_typography_section',
			array(
				'title' => esc_attr__( 'Typography', 'zerocore' ),
				'priority' => 35,
				'active_callback' => function() {
					if ( ! ZC_is_using_dynamic_typography() ) {
						return false;
					}

					return true;
				},
			)
		);

		zerocore_Customize_Field::add_title(
			'ZC_font_manager_title',
			array(
				'section' => 'ZC_typography_section',
				'title' => __( 'Font Manager', 'zerocore' ),
			)
		);

		zerocore_Customize_Field::add_field(
			'ZC_settings[font_manager]',
			'zerocore_Customize_React_Control',
			array(
				'default' => $defaults['font_manager'],
				'sanitize_callback' => function( $fonts ) {
					if ( ! is_array( $fonts ) ) {
						return;
					}

					$options = array(
						'fontFamily' => 'sanitize_text_field',
						'googleFont' => 'rest_sanitize_boolean',
						'googleFontApi' => 'absint',
						'googleFontCategory' => 'sanitize_text_field',
						'googleFontVariants' => 'sanitize_text_field',
					);

					$new_settings = array();

					foreach ( (array) $fonts as $key => $data ) {
						if ( empty( $data['fontFamily'] ) ) {
							continue;
						}

						foreach ( $options as $option => $sanitize ) {
							if ( array_key_exists( $option, $data ) ) {
								$new_settings[ $key ][ $option ] = $sanitize( $data[ $option ] );
							}
						}
					}

					// Reset array keys starting at 0.
					$new_settings = array_values( $new_settings );

					return $new_settings;
				},
				'transport' => 'refresh',
			),
			array(
				'type' => 'zerocore-font-manager-control',
				'label' => __( 'Choose Font', 'zerocore' ),
				'section' => 'ZC_typography_section',
			)
		);

		zerocore_Customize_Field::add_field(
			'ZC_settings[google_font_display]',
			'',
			array(
				'default' => $defaults['google_font_display'],
				'sanitize_callback' => 'ZC_sanitize_choices',
				'transport' => 'refresh',
			),
			array(
				'type' => 'select',
				'label' => __( 'Google font-display', 'zerocore' ),
				'description' => sprintf(
					'<a href="%s" target="_blank" rel="noreferrer noopener">%s</a>',
					'https://developer.mozilla.org/en-US/docs/Web/CSS/@font-face/font-display',
					esc_html__( 'Learn about font-display', 'zerocore' )
				),
				'section' => 'ZC_typography_section',
				'choices' => array(
					'auto' => esc_html__( 'Auto', 'zerocore' ),
					'block' => esc_html__( 'Block', 'zerocore' ),
					'swap' => esc_html__( 'Swap', 'zerocore' ),
					'fallback' => esc_html__( 'Fallback', 'zerocore' ),
					'optional' => esc_html__( 'Optional', 'zerocore' ),
				),
				'active_callback' => function() {
					$font_manager = ZC_get_option( 'font_manager' );
					$has_google_font = false;

					foreach ( (array) $font_manager as $key => $data ) {
						if ( ! empty( $data['googleFont'] ) ) {
							$has_google_font = true;
							break;
						}
					}

					return $has_google_font;
				},
			)
		);

		zerocore_Customize_Field::add_title(
			'ZC_typography_manager_title',
			array(
				'section' => 'ZC_typography_section',
				'title' => __( 'Typography Manager', 'zerocore' ),
			)
		);

		zerocore_Customize_Field::add_field(
			'ZC_settings[typography]',
			'zerocore_Customize_React_Control',
			array(
				'default' => $defaults['typography'],
				'sanitize_callback' => function( $settings ) {
					if ( ! is_array( $settings ) ) {
						return;
					}

					$options = array(
						'selector' => 'sanitize_text_field',
						'customSelector' => 'sanitize_text_field',
						'fontFamily' => 'sanitize_text_field',
						'fontWeight' => 'sanitize_text_field',
						'textTransform' => 'sanitize_text_field',
						'textDecoration' => 'sanitize_text_field',
						'fontStyle' => 'sanitize_text_field',
						'fontSize' => 'sanitize_text_field',
						'fontSizeTablet' => 'sanitize_text_field',
						'fontSizeMobile' => 'sanitize_text_field',
						'fontSizeUnit' => 'sanitize_text_field',
						'lineHeight' => 'sanitize_text_field',
						'lineHeightTablet' => 'sanitize_text_field',
						'lineHeightMobile' => 'sanitize_text_field',
						'lineHeightUnit' => 'sanitize_text_field',
						'letterSpacing' => 'sanitize_text_field',
						'letterSpacingTablet' => 'sanitize_text_field',
						'letterSpacingMobile' => 'sanitize_text_field',
						'letterSpacingUnit' => 'sanitize_text_field',
						'marginBottom' => 'sanitize_text_field',
						'marginBottomTablet' => 'sanitize_text_field',
						'marginBottomMobile' => 'sanitize_text_field',
						'marginBottomUnit' => 'sanitize_text_field',
						'module' => 'sanitize_text_field',
						'group' => 'sanitize_text_field',
					);

					$new_settings = array();

					foreach ( (array) $settings as $key => $data ) {
						if ( empty( $data['selector'] ) ) {
							continue;
						}

						foreach ( $options as $option => $sanitize ) {
							if ( array_key_exists( $option, $data ) ) {
								$new_settings[ $key ][ $option ] = $sanitize( $data[ $option ] );
							}
						}
					}

					// Reset array keys starting at 0.
					$new_settings = array_values( $new_settings );

					return $new_settings;
				},
				'transport' => 'refresh',
			),
			array(
				'type' => 'zerocore-typography-control',
				'label' => __( 'Configure', 'zerocore' ),
				'section' => 'ZC_typography_section',
			)
		);

		if ( ! $wp_customize->get_panel( 'ZC_layout_panel' ) ) {
			$wp_customize->add_panel(
				'ZC_layout_panel',
				array(
					'priority' => 25,
					'title' => __( 'Layout', 'zerocore' ),
				)
			);
		}

		$wp_customize->add_section(
			'ZC_layout_container',
			array(
				'title' => __( 'Container', 'zerocore' ),
				'priority' => 10,
				'panel' => 'ZC_layout_panel',
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[container_width]',
			array(
				'default' => $defaults['container_width'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_integer',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			new ZC_Range_Slider_Control(
				$wp_customize,
				'ZC_settings[container_width]',
				array(
					'type' => 'zerocore-range-slider',
					'label' => __( 'Container Width', 'zerocore' ),
					'section' => 'ZC_layout_container',
					'settings' => array(
						'desktop' => 'ZC_settings[container_width]',
					),
					'choices' => array(
						'desktop' => array(
							'min' => 700,
							'max' => 2000,
							'step' => 5,
							'edit' => true,
							'unit' => 'px',
						),
					),
					'priority' => 0,
				)
			)
		);

		$wp_customize->add_section(
			'ZC_top_bar',
			array(
				'title' => __( 'Top Bar', 'zerocore' ),
				'priority' => 15,
				'panel' => 'ZC_layout_panel',
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[top_bar_width]',
			array(
				'default' => $defaults['top_bar_width'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[top_bar_width]',
			array(
				'type' => 'select',
				'label' => __( 'Top Bar Width', 'zerocore' ),
				'section' => 'ZC_top_bar',
				'choices' => array(
					'full' => __( 'Full', 'zerocore' ),
					'contained' => __( 'Contained', 'zerocore' ),
				),
				'settings' => 'ZC_settings[top_bar_width]',
				'priority' => 5,
				'active_callback' => 'ZC_is_top_bar_active',
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[top_bar_inner_width]',
			array(
				'default' => $defaults['top_bar_inner_width'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[top_bar_inner_width]',
			array(
				'type' => 'select',
				'label' => __( 'Top Bar Inner Width', 'zerocore' ),
				'section' => 'ZC_top_bar',
				'choices' => array(
					'full' => __( 'Full', 'zerocore' ),
					'contained' => __( 'Contained', 'zerocore' ),
				),
				'settings' => 'ZC_settings[top_bar_inner_width]',
				'priority' => 10,
				'active_callback' => 'ZC_is_top_bar_active',
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[top_bar_alignment]',
			array(
				'default' => $defaults['top_bar_alignment'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[top_bar_alignment]',
			array(
				'type' => 'select',
				'label' => __( 'Top Bar Alignment', 'zerocore' ),
				'section' => 'ZC_top_bar',
				'choices' => array(
					'left' => __( 'Left', 'zerocore' ),
					'center' => __( 'Center', 'zerocore' ),
					'right' => __( 'Right', 'zerocore' ),
				),
				'settings' => 'ZC_settings[top_bar_alignment]',
				'priority' => 15,
				'active_callback' => 'ZC_is_top_bar_active',
			)
		);

		$wp_customize->add_section(
			'ZC_layout_header',
			array(
				'title' => __( 'Header', 'zerocore' ),
				'priority' => 20,
				'panel' => 'ZC_layout_panel',
			)
		);

		$wp_customize->add_setting(
			'ZC_header_helper',
			array(
				'default' => 'current',
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_preset_layout',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'ZC_header_helper',
			array(
				'type' => 'select',
				'label' => __( 'Header Presets', 'zerocore' ),
				'section' => 'ZC_layout_header',
				'choices' => array(
					'current' => __( 'Current', 'zerocore' ),
					'default' => __( 'Default', 'zerocore' ),
					'classic' => __( 'Classic', 'zerocore' ),
					'nav-before' => __( 'Navigation Before', 'zerocore' ),
					'nav-after' => __( 'Navigation After', 'zerocore' ),
					'nav-before-centered' => __( 'Navigation Before - Centered', 'zerocore' ),
					'nav-after-centered' => __( 'Navigation After - Centered', 'zerocore' ),
					'nav-left' => __( 'Navigation Left', 'zerocore' ),
				),
				'settings' => 'ZC_header_helper',
				'priority' => 4,
			)
		);

		if ( ! $wp_customize->get_setting( 'ZC_settings[site_title_font_size]' ) ) {
			$typography_defaults = ZC_get_default_fonts();

			$wp_customize->add_setting(
				'ZC_settings[site_title_font_size]',
				array(
					'default' => $typography_defaults['site_title_font_size'],
					'type' => 'option',
					'sanitize_callback' => 'absint',
					'transport' => 'postMessage',
				)
			);
		}

		if ( ! $wp_customize->get_setting( 'ZC_spacing_settings[header_top]' ) ) {
			$spacing_defaults = ZC_spacing_get_defaults();

			$wp_customize->add_setting(
				'ZC_spacing_settings[header_top]',
				array(
					'default' => $spacing_defaults['header_top'],
					'type' => 'option',
					'sanitize_callback' => 'absint',
					'transport' => 'postMessage',
				)
			);
		}

		if ( ! $wp_customize->get_setting( 'ZC_spacing_settings[header_bottom]' ) ) {
			$spacing_defaults = ZC_spacing_get_defaults();

			$wp_customize->add_setting(
				'ZC_spacing_settings[header_bottom]',
				array(
					'default' => $spacing_defaults['header_bottom'],
					'type' => 'option',
					'sanitize_callback' => 'absint',
					'transport' => 'postMessage',
				)
			);
		}

		$wp_customize->add_setting(
			'ZC_settings[header_layout_setting]',
			array(
				'default' => $defaults['header_layout_setting'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[header_layout_setting]',
			array(
				'type' => 'select',
				'label' => __( 'Header Width', 'zerocore' ),
				'section' => 'ZC_layout_header',
				'choices' => array(
					'fluid-header' => __( 'Full', 'zerocore' ),
					'contained-header' => __( 'Contained', 'zerocore' ),
				),
				'settings' => 'ZC_settings[header_layout_setting]',
				'priority' => 5,
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[header_inner_width]',
			array(
				'default' => $defaults['header_inner_width'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[header_inner_width]',
			array(
				'type' => 'select',
				'label' => __( 'Inner Header Width', 'zerocore' ),
				'section' => 'ZC_layout_header',
				'choices' => array(
					'contained' => __( 'Contained', 'zerocore' ),
					'full-width' => __( 'Full', 'zerocore' ),
				),
				'settings' => 'ZC_settings[header_inner_width]',
				'priority' => 6,
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[header_alignment_setting]',
			array(
				'default' => $defaults['header_alignment_setting'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[header_alignment_setting]',
			array(
				'type' => 'select',
				'label' => __( 'Header Alignment', 'zerocore' ),
				'section' => 'ZC_layout_header',
				'choices' => array(
					'left' => __( 'Left', 'zerocore' ),
					'center' => __( 'Center', 'zerocore' ),
					'right' => __( 'Right', 'zerocore' ),
				),
				'settings' => 'ZC_settings[header_alignment_setting]',
				'priority' => 10,
			)
		);

		$wp_customize->add_section(
			'ZC_layout_navigation',
			array(
				'title' => __( 'Primary Navigation', 'zerocore' ),
				'priority' => 30,
				'panel' => 'ZC_layout_panel',
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[nav_layout_setting]',
			array(
				'default' => $defaults['nav_layout_setting'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[nav_layout_setting]',
			array(
				'type' => 'select',
				'label' => __( 'Navigation Width', 'zerocore' ),
				'section' => 'ZC_layout_navigation',
				'choices' => array(
					'fluid-nav' => __( 'Full', 'zerocore' ),
					'contained-nav' => __( 'Contained', 'zerocore' ),
				),
				'settings' => 'ZC_settings[nav_layout_setting]',
				'priority' => 15,
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[nav_inner_width]',
			array(
				'default' => $defaults['nav_inner_width'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[nav_inner_width]',
			array(
				'type' => 'select',
				'label' => __( 'Inner Navigation Width', 'zerocore' ),
				'section' => 'ZC_layout_navigation',
				'choices' => array(
					'contained' => __( 'Contained', 'zerocore' ),
					'full-width' => __( 'Full', 'zerocore' ),
				),
				'settings' => 'ZC_settings[nav_inner_width]',
				'priority' => 16,
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[nav_alignment_setting]',
			array(
				'default' => $defaults['nav_alignment_setting'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[nav_alignment_setting]',
			array(
				'type' => 'select',
				'label' => __( 'Navigation Alignment', 'zerocore' ),
				'section' => 'ZC_layout_navigation',
				'choices' => array(
					'left' => __( 'Left', 'zerocore' ),
					'center' => __( 'Center', 'zerocore' ),
					'right' => __( 'Right', 'zerocore' ),
				),
				'settings' => 'ZC_settings[nav_alignment_setting]',
				'priority' => 20,
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[nav_position_setting]',
			array(
				'default' => $defaults['nav_position_setting'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
				'transport' => 'refresh',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[nav_position_setting]',
			array(
				'type' => 'select',
				'label' => __( 'Navigation Location', 'zerocore' ),
				'section' => 'ZC_layout_navigation',
				'choices' => array(
					'nav-below-header' => __( 'Below Header', 'zerocore' ),
					'nav-above-header' => __( 'Above Header', 'zerocore' ),
					'nav-float-right' => __( 'Float Right', 'zerocore' ),
					'nav-float-left' => __( 'Float Left', 'zerocore' ),
					'nav-left-sidebar' => __( 'Left Sidebar', 'zerocore' ),
					'nav-right-sidebar' => __( 'Right Sidebar', 'zerocore' ),
					'' => __( 'No Navigation', 'zerocore' ),
				),
				'settings' => 'ZC_settings[nav_position_setting]',
				'priority' => 22,
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[nav_drop_point]',
			array(
				'default' => $defaults['nav_drop_point'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_empty_absint',
			)
		);

		$wp_customize->add_control(
			new ZC_Range_Slider_Control(
				$wp_customize,
				'ZC_settings[nav_drop_point]',
				array(
					'label' => __( 'Navigation Drop Point', 'zerocore' ),
					'sub_description' => __( 'The width when the navigation ceases to float and drops below your logo.', 'zerocore' ),
					'section' => 'ZC_layout_navigation',
					'settings' => array(
						'desktop' => 'ZC_settings[nav_drop_point]',
					),
					'choices' => array(
						'desktop' => array(
							'min' => 500,
							'max' => 2000,
							'step' => 10,
							'edit' => true,
							'unit' => 'px',
						),
					),
					'priority' => 22,
				)
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[nav_dropdown_type]',
			array(
				'default' => $defaults['nav_dropdown_type'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[nav_dropdown_type]',
			array(
				'type' => 'select',
				'label' => __( 'Navigation Dropdown', 'zerocore' ),
				'section' => 'ZC_layout_navigation',
				'choices' => array(
					'hover' => __( 'Hover', 'zerocore' ),
					'click' => __( 'Click - Menu Item', 'zerocore' ),
					'click-arrow' => __( 'Click - Arrow', 'zerocore' ),
				),
				'settings' => 'ZC_settings[nav_dropdown_type]',
				'priority' => 22,
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[nav_dropdown_direction]',
			array(
				'default' => $defaults['nav_dropdown_direction'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[nav_dropdown_direction]',
			array(
				'type' => 'select',
				'label' => __( 'Dropdown Direction', 'zerocore' ),
				'section' => 'ZC_layout_navigation',
				'choices' => array(
					'right' => __( 'Right', 'zerocore' ),
					'left' => __( 'Left', 'zerocore' ),
				),
				'settings' => 'ZC_settings[nav_dropdown_direction]',
				'priority' => 22,
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[nav_search]',
			array(
				'default' => $defaults['nav_search'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[nav_search]',
			array(
				'type' => 'select',
				'label' => __( 'Navigation Search', 'zerocore' ),
				'section' => 'ZC_layout_navigation',
				'choices' => array(
					'enable' => __( 'Enable', 'zerocore' ),
					'disable' => __( 'Disable', 'zerocore' ),
				),
				'settings' => 'ZC_settings[nav_search]',
				'priority' => 23,
				'active_callback' => function() {
					return 'enable' === ZC_get_option( 'nav_search' ) || 'floats' === ZC_get_option( 'structure' ) || 'font' === ZC_get_option( 'icons' );
				},
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[nav_search_modal]',
			array(
				'default' => $defaults['nav_search_modal'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_checkbox',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[nav_search_modal]',
			array(
				'type' => 'checkbox',
				'label' => esc_html__( 'Enable navigation search modal', 'zerocore' ),
				'section' => 'ZC_layout_navigation',
				'priority' => 23,
				'active_callback' => function() {
					return 'disable' === ZC_get_option( 'nav_search' ) && 'flexbox' === ZC_get_option( 'structure' ) && 'svg' === ZC_get_option( 'icons' );
				},
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[content_layout_setting]',
			array(
				'default' => $defaults['content_layout_setting'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[content_layout_setting]',
			array(
				'type' => 'select',
				'label' => __( 'Content Layout', 'zerocore' ),
				'section' => 'ZC_layout_container',
				'choices' => array(
					'separate-containers' => __( 'Separate Containers', 'zerocore' ),
					'one-container' => __( 'One Container', 'zerocore' ),
				),
				'settings' => 'ZC_settings[content_layout_setting]',
				'priority' => 25,
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[container_alignment]',
			array(
				'default' => $defaults['container_alignment'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[container_alignment]',
			array(
				'type' => 'select',
				'label' => __( 'Container Alignment', 'zerocore' ),
				'section' => 'ZC_layout_container',
				'choices' => array(
					'boxes' => __( 'Boxes', 'zerocore' ),
					'text' => __( 'Text', 'zerocore' ),
				),
				'settings' => 'ZC_settings[container_alignment]',
				'priority' => 30,
			)
		);

		$wp_customize->add_section(
			'ZC_layout_sidebars',
			array(
				'title' => __( 'Sidebars', 'zerocore' ),
				'priority' => 40,
				'panel' => 'ZC_layout_panel',
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[layout_setting]',
			array(
				'default' => $defaults['layout_setting'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[layout_setting]',
			array(
				'type' => 'select',
				'label' => __( 'Sidebar Layout', 'zerocore' ),
				'section' => 'ZC_layout_sidebars',
				'choices' => array(
					'left-sidebar' => __( 'Sidebar / Content', 'zerocore' ),
					'right-sidebar' => __( 'Content / Sidebar', 'zerocore' ),
					'no-sidebar' => __( 'Content (no sidebars)', 'zerocore' ),
					'both-sidebars' => __( 'Sidebar / Content / Sidebar', 'zerocore' ),
					'both-left' => __( 'Sidebar / Sidebar / Content', 'zerocore' ),
					'both-right' => __( 'Content / Sidebar / Sidebar', 'zerocore' ),
				),
				'settings' => 'ZC_settings[layout_setting]',
				'priority' => 30,
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[blog_layout_setting]',
			array(
				'default' => $defaults['blog_layout_setting'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[blog_layout_setting]',
			array(
				'type' => 'select',
				'label' => __( 'Blog Sidebar Layout', 'zerocore' ),
				'section' => 'ZC_layout_sidebars',
				'choices' => array(
					'left-sidebar' => __( 'Sidebar / Content', 'zerocore' ),
					'right-sidebar' => __( 'Content / Sidebar', 'zerocore' ),
					'no-sidebar' => __( 'Content (no sidebars)', 'zerocore' ),
					'both-sidebars' => __( 'Sidebar / Content / Sidebar', 'zerocore' ),
					'both-left' => __( 'Sidebar / Sidebar / Content', 'zerocore' ),
					'both-right' => __( 'Content / Sidebar / Sidebar', 'zerocore' ),
				),
				'settings' => 'ZC_settings[blog_layout_setting]',
				'priority' => 35,
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[single_layout_setting]',
			array(
				'default' => $defaults['single_layout_setting'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[single_layout_setting]',
			array(
				'type' => 'select',
				'label' => __( 'Single Post Sidebar Layout', 'zerocore' ),
				'section' => 'ZC_layout_sidebars',
				'choices' => array(
					'left-sidebar' => __( 'Sidebar / Content', 'zerocore' ),
					'right-sidebar' => __( 'Content / Sidebar', 'zerocore' ),
					'no-sidebar' => __( 'Content (no sidebars)', 'zerocore' ),
					'both-sidebars' => __( 'Sidebar / Content / Sidebar', 'zerocore' ),
					'both-left' => __( 'Sidebar / Sidebar / Content', 'zerocore' ),
					'both-right' => __( 'Content / Sidebar / Sidebar', 'zerocore' ),
				),
				'settings' => 'ZC_settings[single_layout_setting]',
				'priority' => 36,
			)
		);

		$wp_customize->add_section(
			'ZC_layout_footer',
			array(
				'title' => __( 'Footer', 'zerocore' ),
				'priority' => 50,
				'panel' => 'ZC_layout_panel',
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[footer_layout_setting]',
			array(
				'default' => $defaults['footer_layout_setting'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[footer_layout_setting]',
			array(
				'type' => 'select',
				'label' => __( 'Footer Width', 'zerocore' ),
				'section' => 'ZC_layout_footer',
				'choices' => array(
					'fluid-footer' => __( 'Full', 'zerocore' ),
					'contained-footer' => __( 'Contained', 'zerocore' ),
				),
				'settings' => 'ZC_settings[footer_layout_setting]',
				'priority' => 40,
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[footer_inner_width]',
			array(
				'default' => $defaults['footer_inner_width'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[footer_inner_width]',
			array(
				'type' => 'select',
				'label' => __( 'Inner Footer Width', 'zerocore' ),
				'section' => 'ZC_layout_footer',
				'choices' => array(
					'contained' => __( 'Contained', 'zerocore' ),
					'full-width' => __( 'Full', 'zerocore' ),
				),
				'settings' => 'ZC_settings[footer_inner_width]',
				'priority' => 41,
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[footer_widget_setting]',
			array(
				'default' => $defaults['footer_widget_setting'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[footer_widget_setting]',
			array(
				'type' => 'select',
				'label' => __( 'Footer Widgets', 'zerocore' ),
				'section' => 'ZC_layout_footer',
				'choices' => array(
					'0' => '0',
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
					'5' => '5',
				),
				'settings' => 'ZC_settings[footer_widget_setting]',
				'priority' => 45,
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[footer_bar_alignment]',
			array(
				'default' => $defaults['footer_bar_alignment'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
				'transport' => 'postMessage',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[footer_bar_alignment]',
			array(
				'type' => 'select',
				'label' => __( 'Footer Bar Alignment', 'zerocore' ),
				'section' => 'ZC_layout_footer',
				'choices' => array(
					'left' => __( 'Left', 'zerocore' ),
					'center' => __( 'Center', 'zerocore' ),
					'right' => __( 'Right', 'zerocore' ),
				),
				'settings' => 'ZC_settings[footer_bar_alignment]',
				'priority' => 47,
				'active_callback' => 'ZC_is_footer_bar_active',
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[back_to_top]',
			array(
				'default' => $defaults['back_to_top'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[back_to_top]',
			array(
				'type' => 'select',
				'label' => __( 'Back to Top Button', 'zerocore' ),
				'section' => 'ZC_layout_footer',
				'choices' => array(
					'enable' => __( 'Enable', 'zerocore' ),
					'' => __( 'Disable', 'zerocore' ),
				),
				'settings' => 'ZC_settings[back_to_top]',
				'priority' => 50,
			)
		);

		$wp_customize->add_section(
			'ZC_blog_section',
			array(
				'title' => __( 'Blog', 'zerocore' ),
				'priority' => 55,
				'panel' => 'ZC_layout_panel',
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[post_content]',
			array(
				'default' => $defaults['post_content'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_blog_excerpt',
			)
		);

		$wp_customize->add_control(
			'blog_content_control',
			array(
				'type' => 'select',
				'label' => __( 'Content Type', 'zerocore' ),
				'section' => 'ZC_blog_section',
				'choices' => array(
					'full' => __( 'Full Content', 'zerocore' ),
					'excerpt' => __( 'Excerpt', 'zerocore' ),
				),
				'settings' => 'ZC_settings[post_content]',
				'priority' => 10,
			)
		);

		if ( ! function_exists( 'ZC_blog_customize_register' ) && ! defined( 'ZC_PREMIUM_VERSION' ) ) {
			$wp_customize->add_control(
				new ZC_Customize_Misc_Control(
					$wp_customize,
					'blog_get_addon_desc',
					array(
						'section' => 'ZC_blog_section',
						'type' => 'addon',
						'label' => __( 'Learn more', 'zerocore' ),
						'description' => __( 'More options are available for this section in our premium version.', 'zerocore' ),
						'url' => ZC_get_premium_url( 'https://zerocore.com/premium/#blog', false ),
						'priority' => 30,
						'settings' => ( isset( $wp_customize->selective_refresh ) ) ? array() : 'blogname',
					)
				)
			);
		}

		$wp_customize->add_section(
			'ZC_general_section',
			array(
				'title' => __( 'General', 'zerocore' ),
				'priority' => 99,
			)
		);

		if ( ! apply_filters( 'ZC_fontawesome_essentials', false ) ) {
			$wp_customize->add_setting(
				'ZC_settings[font_awesome_essentials]',
				array(
					'default' => $defaults['font_awesome_essentials'],
					'type' => 'option',
					'sanitize_callback' => 'ZC_sanitize_checkbox',
				)
			);

			$wp_customize->add_control(
				'ZC_settings[font_awesome_essentials]',
				array(
					'type' => 'checkbox',
					'label' => __( 'Load essential icons only', 'zerocore' ),
					'description' => __( 'Load essential Font Awesome icons instead of the full library.', 'zerocore' ),
					'section' => 'ZC_general_section',
					'settings' => 'ZC_settings[font_awesome_essentials]',
				)
			);
		}

		$show_flexbox_option = true;

		if ( defined( 'ZC_PREMIUM_VERSION' ) && version_compare( ZC_PREMIUM_VERSION, '1.11.0-alpha.1', '<' ) ) {
			$show_flexbox_option = false;
		}

		if ( ZC_is_using_flexbox() ) {
			$show_flexbox_option = false;
		}

		$show_flexbox_option = apply_filters( 'ZC_show_flexbox_customizer_option', $show_flexbox_option );

		if ( $show_flexbox_option ) {
			$wp_customize->add_setting(
				'ZC_settings[structure]',
				array(
					'default' => $defaults['structure'],
					'type' => 'option',
					'sanitize_callback' => 'ZC_sanitize_choices',
				)
			);

			$wp_customize->add_control(
				'ZC_settings[structure]',
				array(
					'type' => 'select',
					'label' => __( 'Structure', 'zerocore' ),
					'section' => 'ZC_general_section',
					'choices' => array(
						'flexbox' => __( 'Flexbox', 'zerocore' ),
						'floats' => __( 'Floats', 'zerocore' ),
					),
					'description' => sprintf(
						'<strong>%1$s</strong> %2$s',
						__( 'Caution:', 'zerocore' ),
						sprintf(
							/* translators: Learn more here */
							__( 'Switching your structure can change how your website displays. Review your website thoroughly before publishing this change, or use a staging site to review the potential changes. Learn more %s.', 'zerocore' ),
							'<a href="https://docs.zerocore.com/article/switching-from-floats-to-flexbox/" target="_blank" rel="noopener noreferrer">' . __( 'here', 'zerocore' ) . '</a>'
						)
					),
					'settings' => 'ZC_settings[structure]',
				)
			);
		}

		$wp_customize->add_setting(
			'ZC_settings[icons]',
			array(
				'default' => $defaults['icons'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[icons]',
			array(
				'type' => 'select',
				'label' => __( 'Icon Type', 'zerocore' ),
				'section' => 'ZC_general_section',
				'choices' => array(
					'svg' => __( 'SVG', 'zerocore' ),
					'font' => __( 'Font', 'zerocore' ),
				),
				'settings' => 'ZC_settings[icons]',
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[underline_links]',
			array(
				'default' => $defaults['underline_links'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_choices',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[underline_links]',
			array(
				'type' => 'select',
				'label' => __( 'Underline Links', 'zerocore' ),
				'description' => __( 'Add underlines to your links in your main content areas.', 'zerocore' ),
				'section' => 'ZC_general_section',
				'choices' => array(
					'always' => __( 'Always', 'zerocore' ),
					'hover' => __( 'On hover', 'zerocore' ),
					'not-hover' => __( 'Not on hover', 'zerocore' ),
					'never' => __( 'Never', 'zerocore' ),
				),
				'settings' => 'ZC_settings[underline_links]',
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[combine_css]',
			array(
				'default' => $defaults['combine_css'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_checkbox',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[combine_css]',
			array(
				'type' => 'checkbox',
				'label' => __( 'Combine CSS', 'zerocore' ),
				'description' => __( 'Reduce the number of CSS file requests and use a lite version of our grid system.', 'zerocore' ),
				'section' => 'ZC_general_section',
				'active_callback' => 'ZC_is_using_floats_callback',
			)
		);

		$wp_customize->add_setting(
			'ZC_settings[dynamic_css_cache]',
			array(
				'default' => $defaults['dynamic_css_cache'],
				'type' => 'option',
				'sanitize_callback' => 'ZC_sanitize_checkbox',
			)
		);

		$wp_customize->add_control(
			'ZC_settings[dynamic_css_cache]',
			array(
				'type' => 'checkbox',
				'label' => __( 'Cache dynamic CSS', 'zerocore' ),
				'description' => __( 'Cache CSS generated by your options to boost performance.', 'zerocore' ),
				'section' => 'ZC_general_section',
			)
		);

		$show_legacy_typography_option = true;

		if ( defined( 'ZC_PREMIUM_VERSION' ) && version_compare( ZC_PREMIUM_VERSION, '2.1.0-alpha.1', '<' ) ) {
			$show_legacy_typography_option = false;
		}

		if ( ZC_is_using_dynamic_typography() ) {
			$show_legacy_typography_option = false;
		}

		$show_legacy_typography_option = apply_filters( 'ZC_show_legacy_typography_customizer_option', $show_legacy_typography_option );

		if ( $show_legacy_typography_option ) {
			$wp_customize->add_setting(
				'ZC_settings[use_dynamic_typography]',
				array(
					'default' => $defaults['use_dynamic_typography'],
					'type' => 'option',
					'sanitize_callback' => 'ZC_sanitize_checkbox',
				)
			);

			$wp_customize->add_control(
				'ZC_settings[use_dynamic_typography]',
				array(
					'type' => 'checkbox',
					'label' => __( 'Use dynamic typography system', 'zerocore' ),
					'description' => sprintf(
						/* translators: Learn more here */
						__( 'Switching to our dynamic typography system can change how your fonts display. Review your website thoroughly before publishing this change. Learn more %s.', 'zerocore' ),
						'<a href="https://docs.zerocore.com/article/switching-to-dynamic-typography/" target="_blank" rel="noopener noreferrer">' . __( 'here', 'zerocore' ) . '</a>'
					),
					'section' => 'ZC_general_section',
					'settings' => 'ZC_settings[use_dynamic_typography]',
				)
			);
		}
	}
}
