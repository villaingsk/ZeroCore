<?php
/**
 * The template for displaying Archive pages.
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

			if ( ZC_has_default_loop() ) {
				if ( have_posts() ) :

					/**
					 * ZC_archive_title hook.
					 *
					 * @since 0.1
					 *
					 * @hooked ZC_archive_title - 10
					 */
					do_action( 'ZC_archive_title' );

					/**
					 * ZC_before_loop hook.
					 *
					 * @since 3.1.0
					 */
					do_action( 'ZC_before_loop', 'archive' );

					while ( have_posts() ) :

						the_post();

						ZC_do_template_part( 'archive' );

					endwhile;

					/**
					 * ZC_after_loop hook.
					 *
					 * @since 2.3
					 */
					do_action( 'ZC_after_loop', 'archive' );

				else :

					ZC_do_template_part( 'none' );

				endif;
			}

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
