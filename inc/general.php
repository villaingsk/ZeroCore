<?php
/**
 * General functions.
 *
 * @package zerocore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'ZC_scripts' ) ) {
	add_action( 'wp_enqueue_scripts', 'ZC_scripts' );
	/**
	 * Enqueue scripts and styles
	 */
	function ZC_scripts() {
		$suffix = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';
		$dir_uri = get_template_directory_uri();

		if ( ZC_is_using_flexbox() ) {
			// phpcs:ignore WordPress.PHP.StrictComparisons.LooseComparison -- Intentionally loose.
			if ( is_singular() && ( comments_open() || '0' != get_comments_number() ) ) {
				wp_enqueue_style( 'zerocore-comments', $dir_uri . "/assets/css/components/comments{$suffix}.css", array(), ZC_VERSION, 'all' );
			}

			if (
				is_active_sidebar( 'top-bar' ) ||
				is_active_sidebar( 'footer-bar' ) ||
				is_active_sidebar( 'footer-1' ) ||
				is_active_sidebar( 'footer-2' ) ||
				is_active_sidebar( 'footer-3' ) ||
				is_active_sidebar( 'footer-4' ) ||
				is_active_sidebar( 'footer-5' )
			) {
				wp_enqueue_style( 'zerocore-widget-areas', $dir_uri . "/assets/css/components/widget-areas{$suffix}.css", array(), ZC_VERSION, 'all' );
			}

			wp_enqueue_style( 'zerocore-style', $dir_uri . "/assets/css/main{$suffix}.css", array(), ZC_VERSION, 'all' );
		} else {
			if ( ZC_get_option( 'combine_css' ) && $suffix ) {
				wp_enqueue_style( 'zerocore-style', $dir_uri . "/assets/css/all{$suffix}.css", array(), ZC_VERSION, 'all' );
			} else {
				wp_enqueue_style( 'zerocore-style-grid', $dir_uri . "/assets/css/unsemantic-grid{$suffix}.css", false, ZC_VERSION, 'all' );
				wp_enqueue_style( 'zerocore-style', $dir_uri . "/assets/css/style{$suffix}.css", array(), ZC_VERSION, 'all' );
				wp_enqueue_style( 'zerocore-mobile-style', $dir_uri . "/assets/css/mobile{$suffix}.css", array(), ZC_VERSION, 'all' );
			}
		}

		if ( 'font' === ZC_get_option( 'icons' ) ) {
			wp_enqueue_style( 'zerocore-font-icons', $dir_uri . "/assets/css/components/font-icons{$suffix}.css", array(), ZC_VERSION, 'all' );
		}

		if ( ! apply_filters( 'ZC_fontawesome_essentials', false ) ) {
			wp_enqueue_style( 'font-awesome', $dir_uri . "/assets/css/components/font-awesome{$suffix}.css", false, '4.7', 'all' );
		}

		if ( is_rtl() ) {
			if ( ZC_is_using_flexbox() ) {
				wp_enqueue_style( 'zerocore-rtl', $dir_uri . "/assets/css/main-rtl{$suffix}.css", array(), ZC_VERSION, 'all' );
			} else {
				wp_enqueue_style( 'zerocore-rtl', $dir_uri . "/assets/css/style-rtl{$suffix}.css", array(), ZC_VERSION, 'all' );
			}
		}

		// Enqueue Parent Style.css (for custom edits)
		wp_enqueue_style( 'zerocore-parent-style', get_template_directory_uri() . '/style.css', array('zerocore-style'), ZC_VERSION, 'all' );

		if ( is_child_theme() && apply_filters( 'ZC_load_child_theme_stylesheet', true ) ) {
			wp_enqueue_style( 'zerocore-child', get_stylesheet_uri(), array( 'zerocore-style' ), filemtime( get_stylesheet_directory() . '/style.css' ), 'all' );
		}

		if ( ZC_has_active_menu() ) {
			wp_enqueue_script( 'zerocore-menu', $dir_uri . "/assets/js/menu{$suffix}.js", array(), ZC_VERSION, true );

			$menu_script_args = apply_filters(
				'ZC_localize_js_args',
				array(
					'toggleOpenedSubMenus' => true,
					'openSubMenuLabel'     => esc_attr__( 'Open Sub-Menu', 'zerocore' ),
					'closeSubMenuLabel'    => esc_attr__( 'Close Sub-Menu', 'zerocore' ),
				)
			);

			ZC_add_inline_script(
				'zerocore-menu',
				$menu_script_args,
				'zerocoreMenu'
			);
		}

		if ( 'click' === ZC_get_option( 'nav_dropdown_type' ) || 'click-arrow' === ZC_get_option( 'nav_dropdown_type' ) ) {
			wp_enqueue_script( 'zerocore-dropdown-click', $dir_uri . "/assets/js/dropdown-click{$suffix}.js", array(), ZC_VERSION, true );

			$dropdown_click_args = array(
				'openSubMenuLabel'  => esc_attr__( 'Open Sub-Menu', 'zerocore' ),
				'closeSubMenuLabel' => esc_attr__( 'Close Sub-Menu', 'zerocore' ),
			);

			ZC_add_inline_script(
				'zerocore-dropdown-click',
				$dropdown_click_args,
				'zerocoreDropdownClick'
			);
		}

		if ( apply_filters( 'ZC_enable_modal_script', false ) ) {
			wp_enqueue_script( 'zerocore-modal', $dir_uri . '/assets/dist/modal.js', array(), ZC_VERSION, true );
		}

		if ( 'enable' === ZC_get_option( 'nav_search' ) ) {
			wp_enqueue_script( 'zerocore-navigation-search', $dir_uri . "/assets/js/navigation-search{$suffix}.js", array(), ZC_VERSION, true );

			$nav_search_args = array(
				'open'  => esc_attr__( 'Open Search Bar', 'zerocore' ),
				'close' => esc_attr__( 'Close Search Bar', 'zerocore' ),
			);

			ZC_add_inline_script(
				'zerocore-navigation-search',
				$nav_search_args,
				'zerocoreNavSearch'
			);
		}

		if ( 'enable' === ZC_get_option( 'back_to_top' ) ) {
			wp_enqueue_script( 'zerocore-back-to-top', $dir_uri . "/assets/js/back-to-top{$suffix}.js", array(), ZC_VERSION, true );

			$back_to_top_args = apply_filters(
				'ZC_back_to_top_js_args',
				array(
					'smooth' => true,
				)
			);

			ZC_add_inline_script(
				'zerocore-back-to-top',
				$back_to_top_args,
				'zerocoreBackToTop'
			);
		}

		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
}

if ( ! function_exists( 'ZC_widgets_init' ) ) {
	add_action( 'widgets_init', 'ZC_widgets_init' );
	/**
	 * Register widgetized area and update sidebar with default widgets
	 */
	function ZC_widgets_init() {
		$widgets = array(
			'sidebar-1' => __( 'Right Sidebar', 'zerocore' ),
			'sidebar-2' => __( 'Left Sidebar', 'zerocore' ),
			'header' => __( 'Header', 'zerocore' ),
			'footer-1' => __( 'Footer Widget 1', 'zerocore' ),
			'footer-2' => __( 'Footer Widget 2', 'zerocore' ),
			'footer-3' => __( 'Footer Widget 3', 'zerocore' ),
			'footer-4' => __( 'Footer Widget 4', 'zerocore' ),
			'footer-5' => __( 'Footer Widget 5', 'zerocore' ),
			'footer-bar' => __( 'Footer Bar', 'zerocore' ),
			'top-bar' => __( 'Top Bar', 'zerocore' ),
		);

		foreach ( $widgets as $id => $name ) {
			register_sidebar(
				array(
					'name'          => $name,
					'id'            => $id,
					'before_widget' => '<aside id="%1$s" class="widget inner-padding %2$s">',
					'after_widget'  => '</aside>',
					'before_title'  => apply_filters( 'ZC_start_widget_title', '<h2 class="widget-title">' ),
					'after_title'   => apply_filters( 'ZC_end_widget_title', '</h2>' ),
				)
			);
		}
	}
}

if ( ! function_exists( 'ZC_smart_content_width' ) ) {
	add_action( 'wp', 'ZC_smart_content_width' );
	/**
	 * Set the $content_width depending on layout of current page
	 * Hook into "wp" so we have the correct layout setting from ZC_get_layout()
	 * Hooking into "after_setup_theme" doesn't get the correct layout setting
	 */
	function ZC_smart_content_width() {
		global $content_width;

		$container_width = ZC_get_option( 'container_width' );
		$right_sidebar_width = apply_filters( 'ZC_right_sidebar_width', '25' );
		$left_sidebar_width = apply_filters( 'ZC_left_sidebar_width', '25' );
		$layout = ZC_get_layout();

		if ( 'left-sidebar' === $layout ) {
			$content_width = $container_width * ( ( 100 - $left_sidebar_width ) / 100 );
		} elseif ( 'right-sidebar' === $layout ) {
			$content_width = $container_width * ( ( 100 - $right_sidebar_width ) / 100 );
		} elseif ( 'no-sidebar' === $layout ) {
			$content_width = $container_width;
		} else {
			$content_width = $container_width * ( ( 100 - ( $left_sidebar_width + $right_sidebar_width ) ) / 100 );
		}
	}
}

if ( ! function_exists( 'ZC_page_menu_args' ) ) {
	add_filter( 'wp_page_menu_args', 'ZC_page_menu_args' );
	/**
	 * Get our wp_nav_menu() fallback, wp_page_menu(), to show a home link.
	 *
	 * @since 0.1
	 *
	 * @param array $args The existing menu args.
	 * @return array Menu args.
	 */
	function ZC_page_menu_args( $args ) {
		$args['show_home'] = true;

		return $args;
	}
}

if ( ! function_exists( 'ZC_disable_title' ) ) {
	add_filter( 'ZC_show_title', 'ZC_disable_title' );
	/**
	 * Remove our title if set.
	 *
	 * @since 1.3.18
	 *
	 * @param bool $title Whether the title is displayed or not.
	 * @return bool Whether to display the content title.
	 */
	function ZC_disable_title( $title ) {
		if ( is_singular() ) {
			$disable_title = get_post_meta( get_the_ID(), '_zerocore-disable-headline', true );

			if ( $disable_title ) {
				$title = false;
			}
		}

		return $title;
	}
}

if ( ! function_exists( 'ZC_resource_hints' ) ) {
	add_filter( 'wp_resource_hints', 'ZC_resource_hints', 10, 2 );
	/**
	 * Add resource hints to our Google fonts call.
	 *
	 * @since 1.3.42
	 *
	 * @param array  $urls           URLs to print for resource hints.
	 * @param string $relation_type  The relation type the URLs are printed.
	 * @return array $urls           URLs to print for resource hints.
	 */
	function ZC_resource_hints( $urls, $relation_type ) {
		$handle = ZC_is_using_dynamic_typography() ? 'zerocore-google-fonts' : 'zerocore-fonts';
		$hint_type = apply_filters( 'ZC_google_font_resource_hint_type', 'preconnect' );
		$has_crossorigin_support = version_compare( $GLOBALS['wp_version'], '4.7-alpha', '>=' );

		if ( wp_style_is( $handle, 'queue' ) ) {
			if ( $relation_type === $hint_type ) {
				if ( $has_crossorigin_support && 'preconnect' === $hint_type ) {
					$urls[] = array(
						'href' => 'https://fonts.gstatic.com',
						'crossorigin',
					);

					$urls[] = array(
						'href' => 'https://fonts.googleapis.com',
						'crossorigin',
					);
				} else {
					$urls[] = 'https://fonts.gstatic.com';
					$urls[] = 'https://fonts.googleapis.com';
				}
			}

			if ( 'dns-prefetch' !== $hint_type ) {
				$googleapis_index = array_search( 'fonts.googleapis.com', $urls );

				if ( false !== $googleapis_index ) {
					unset( $urls[ $googleapis_index ] );
				}
			}
		}

		return $urls;
	}
}

if ( ! function_exists( 'ZC_remove_caption_padding' ) ) {
	add_filter( 'img_caption_shortcode_width', 'ZC_remove_caption_padding' );
	/**
	 * Remove WordPress's default padding on images with captions
	 *
	 * @param int $width Default WP .wp-caption width (image width + 10px).
	 * @return int Updated width to remove 10px padding.
	 */
	function ZC_remove_caption_padding( $width ) {
		return $width - 10;
	}
}

if ( ! function_exists( 'ZC_enhanced_image_navigation' ) ) {
	add_filter( 'attachment_link', 'ZC_enhanced_image_navigation', 10, 2 );
	/**
	 * Filter in a link to a content ID attribute for the next/previous image links on image attachment pages.
	 *
	 * @param string $url The input URL.
	 * @param int    $id The ID of the post.
	 */
	function ZC_enhanced_image_navigation( $url, $id ) {
		if ( ! is_attachment() && ! wp_attachment_is_image( $id ) ) {
			return $url;
		}

		$image = get_post( $id );
		// phpcs:ignore WordPress.PHP.StrictComparisons.LooseComparison -- Intentially loose.
		if ( ! empty( $image->post_parent ) && $image->post_parent != $id ) {
			$url .= '#main';
		}

		return $url;
	}
}

if ( ! function_exists( 'ZC_categorized_blog' ) ) {
	/**
	 * Determine whether blog/site has more than one category.
	 *
	 * @since 1.2.5
	 *
	 * @return bool True of there is more than one category, false otherwise.
	 */
	function ZC_categorized_blog() {
		if ( false === ( $all_the_cool_cats = get_transient( 'ZC_categories' ) ) ) { // phpcs:ignore
			// Create an array of all the categories that are attached to posts.
			$all_the_cool_cats = get_categories(
				array(
					'fields'     => 'ids',
					'hide_empty' => 1,

					// We only need to know if there is more than one category.
					'number'     => 2,
				)
			);

			// Count the number of categories that are attached to the posts.
			$all_the_cool_cats = count( $all_the_cool_cats );

			set_transient( 'ZC_categories', $all_the_cool_cats );
		}

		if ( $all_the_cool_cats > 1 ) {
			// This blog has more than 1 category so twentyfifteen_categorized_blog should return true.
			return true;
		} else {
			// This blog has only 1 category so twentyfifteen_categorized_blog should return false.
			return false;
		}
	}
}

if ( ! function_exists( 'ZC_category_transient_flusher' ) ) {
	add_action( 'edit_category', 'ZC_category_transient_flusher' );
	add_action( 'save_post', 'ZC_category_transient_flusher' );
	/**
	 * Flush out the transients used in {@see ZC_categorized_blog()}.
	 *
	 * @since 1.2.5
	 */
	function ZC_category_transient_flusher() {
		// Like, beat it. Dig?
		delete_transient( 'ZC_categories' );
	}
}

if ( ! function_exists( 'ZC_get_default_color_palettes' ) ) {
	/**
	 * Set up our colors for the color picker palettes and filter them so you can change them.
	 *
	 * @since 1.3.42
	 */
	function ZC_get_default_color_palettes() {
		$palettes = array(
			'#000000',
			'#FFFFFF',
			'#F1C40F',
			'#E74C3C',
			'#1ABC9C',
			'#1e72bd',
			'#8E44AD',
			'#00CC77',
		);

		return apply_filters( 'ZC_default_color_palettes', $palettes );
	}
}

add_filter( 'ZC_fontawesome_essentials', 'ZC_set_font_awesome_essentials' );
/**
 * Check to see if we should include the full Font Awesome library or not.
 *
 * @since 2.0
 *
 * @param bool $essentials The existing value.
 * @return bool
 */
function ZC_set_font_awesome_essentials( $essentials ) {
	if ( ZC_get_option( 'font_awesome_essentials' ) ) {
		return true;
	}

	return $essentials;
}

add_filter( 'ZC_dynamic_css_skip_cache', 'ZC_skip_dynamic_css_cache' );
/**
 * Skips caching of the dynamic CSS if set to false.
 *
 * @since 2.0
 *
 * @param bool $cache The existing value.
 * @return bool
 */
function ZC_skip_dynamic_css_cache( $cache ) {
	if ( ! ZC_get_option( 'dynamic_css_cache' ) ) {
		return true;
	}

	return $cache;
}

add_filter( 'wp_headers', 'ZC_set_wp_headers' );
/**
 * Set any necessary headers.
 *
 * @param array $headers The existing headers.
 *
 * @since 2.3
 */
function ZC_set_wp_headers( $headers ) {
	$headers['X-UA-Compatible'] = 'IE=edge';

	return $headers;
}

add_filter( 'ZC_after_element_class_attribute', 'ZC_set_microdata_markup', 10, 2 );
/**
 * Adds microdata to elements.
 *
 * @since 3.0.0
 * @param string $output The existing output after the class attribute.
 * @param string $context What element we're targeting.
 */
function ZC_set_microdata_markup( $output, $context ) {
	if ( 'left_sidebar' === $context || 'right_sidebar' === $context ) {
		$context = 'sidebar';
	}

	if ( 'footer' === $context ) {
		return $output;
	}

	if ( 'site-info' === $context ) {
		$context = 'footer';
	}

	$microdata = ZC_get_microdata( $context );

	if ( $microdata ) {
		return $microdata;
	}

	return $output;
}

add_action( 'wp_footer', 'ZC_do_a11y_scripts' );
/**
 * Enqueue scripts in the footer.
 *
 * @since 3.1.0
 */
function ZC_do_a11y_scripts() {
	if ( apply_filters( 'ZC_print_a11y_script', true ) && function_exists( 'wp_print_inline_script_tag' ) ) {
		wp_print_inline_script_tag(
			'!function(){"use strict";if("querySelector"in document&&"addEventListener"in window){var e=document.body;e.addEventListener("pointerdown",(function(){e.classList.add("using-mouse")}),{passive:!0}),e.addEventListener("keydown",(function(){e.classList.remove("using-mouse")}),{passive:!0})}}();',
			array(
				'id' => 'zerocore-a11y',
			)
		);
	}
}
