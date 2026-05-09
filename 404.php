<?php
/**
 * The template for displaying 404 pages (Not Found).
 *
 * @package zerocore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

get_header(); ?>

	<div <?php ZC_do_attr( 'content' ); ?>>
		<main <?php ZC_do_attr( 'main' ); ?>>
			<?php
			/**
			 * ZC_before_main_content hook.
			 *
			 * @since 0.1
			 */
			do_action( 'ZC_before_main_content' );

			ZC_do_template_part( '404' );

			/**
			 * ZC_after_main_content hook.
			 *
			 * @since 0.1
			 */
			do_action( 'ZC_after_main_content' );
			?>
		</main>
	</div>

	<?php
	/**
	 * ZC_after_primary_content_area hook.
	 *
	 * @since 2.0
	 */
	do_action( 'ZC_after_primary_content_area' );

	ZC_construct_sidebars();

	get_footer();
