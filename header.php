<?php
/**
 * The template for displaying the header.
 *
 * @package zerocore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?> <?php ZC_do_microdata( 'body' ); ?>>
	<?php
	/**
	 * wp_body_open hook.
	 *
	 * @since 2.3
	 */
	do_action( 'wp_body_open' ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- core WP hook.

	/**
	 * ZC_before_header hook.
	 *
	 * @since 0.1
	 *
	 * @hooked ZC_do_skip_to_content_link - 2
	 * @hooked ZC_top_bar - 5
	 * @hooked ZC_add_navigation_before_header - 5
	 */
	do_action( 'ZC_before_header' );

	/**
	 * ZC_header hook.
	 *
	 * @since 1.3.42
	 *
	 * @hooked ZC_construct_header - 10
	 */
	do_action( 'ZC_header' );

	/**
	 * ZC_after_header hook.
	 *
	 * @since 0.1
	 *
	 * @hooked ZC_featured_page_header - 10
	 */
	do_action( 'ZC_after_header' );
	?>

	<div <?php ZC_do_attr( 'page' ); ?>>
		<?php
		/**
		 * ZC_inside_site_container hook.
		 *
		 * @since 2.4
		 */
		do_action( 'ZC_inside_site_container' );
		?>
		<div <?php ZC_do_attr( 'site-content' ); ?>>
			<?php
			/**
			 * ZC_inside_container hook.
			 *
			 * @since 0.1
			 */
			do_action( 'ZC_inside_container' );
