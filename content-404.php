<?php
/**
 * The template for displaying 404 pages.
 *
 * @package zerocore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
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
	?>

	<header <?php ZC_do_attr( 'entry-header' ); ?>>
		<?php // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML is allowed in filter here. ?>
		<h1 class="entry-title" itemprop="headline"><?php echo apply_filters( 'ZC_404_title', __( 'Oops! That page can&rsquo;t be found.', 'zerocore' ) ); ?></h1>
	</header>

	<?php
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
	?>

	<div class="entry-content"<?php echo $itemprop; // phpcs:ignore -- No escaping needed. ?>>
		<?php
		printf(
			'<p>%s</p>',
			apply_filters( 'ZC_404_text', __( 'It looks like nothing was found at this location. Maybe try searching?', 'zerocore' ) ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML is allowed in filter here.
		);

		get_search_form();
		?>
	</div>

	<?php
	/**
	 * ZC_after_content hook.
	 *
	 * @since 0.1
	 */
	do_action( 'ZC_after_content' );
	?>

</div>
