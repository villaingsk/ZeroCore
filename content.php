<?php
/**
 * The template for displaying posts within the loop.
 *
 * @package zerocore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> <?php ZC_do_microdata( 'article' ); ?>>
	<div class="inside-article">
		<?php
		/**
		 * ZC_before_content hook.
		 *
		 * @since 0.1
		 *
		 * @hooked ZC_featured_page_header_inside_single - 10
		 */
		do_action( 'ZC_before_content' );

		if ( ZC_show_entry_header() ) :
			?>
			<header <?php ZC_do_attr( 'entry-header' ); ?>>
				<?php
				/**
				 * ZC_before_entry_title hook.
				 *
				 * @since 0.1
				 */
				do_action( 'ZC_before_entry_title' );

				if ( ZC_show_title() ) {
					$params = ZC_get_the_title_parameters();

					the_title( $params['before'], $params['after'] );
				}

				/**
				 * ZC_after_entry_title hook.
				 *
				 * @since 0.1
				 *
				 * @hooked ZC_post_meta - 10
				 */
				do_action( 'ZC_after_entry_title' );
				?>
			</header>
			<?php
		endif;

		/**
		 * ZC_after_entry_header hook.
		 *
		 * @since 0.1
		 *
		 * @hooked ZC_post_image - 10
		 */
		do_action( 'ZC_after_entry_header' );

		$itemprop = '';

		if ( 'microdata' === ZC_get_schema_type() ) {
			$itemprop = ' itemprop="text"';
		}

		if ( ZC_show_excerpt() ) :
			?>

			<div class="entry-summary"<?php echo $itemprop; // phpcs:ignore -- No escaping needed. ?>>
				<?php the_excerpt(); ?>
			</div>

		<?php else : ?>

			<div class="entry-content"<?php echo $itemprop; // phpcs:ignore -- No escaping needed. ?>>
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<div class="page-links">' . __( 'Pages:', 'zerocore' ),
						'after'  => '</div>',
					)
				);
				?>
			</div>

			<?php
		endif;

		/**
		 * ZC_after_entry_content hook.
		 *
		 * @since 0.1
		 *
		 * @hooked ZC_footer_meta - 10
		 */
		do_action( 'ZC_after_entry_content' );

		/**
		 * ZC_after_content hook.
		 *
		 * @since 0.1
		 */
		do_action( 'ZC_after_content' );
		?>
	</div>
</article>
