<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 * Learn more: http://codex.wordpress.org/Template_Hierarchy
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
					 * ZC_before_loop hook.
					 *
					 * @since 3.1.0
					 */
					do_action( 'ZC_before_loop', 'index' );

					while ( have_posts() ) :

						the_post();

						ZC_do_template_part( 'index' );

					endwhile;

					/**
					 * ZC_after_loop hook.
					 *
					 * @since 2.3
					 */
					do_action( 'ZC_after_loop', 'index' );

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
