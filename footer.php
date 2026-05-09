<?php
/**
 * The template for displaying the footer.
 *
 * @package zerocore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>

	</div>
</div>

<?php
/**
 * ZC_before_footer hook.
 *
 * @since 0.1
 */
do_action( 'ZC_before_footer' );
?>

<div <?php ZC_do_attr( 'footer' ); ?>>
	<?php
	/**
	 * ZC_before_footer_content hook.
	 *
	 * @since 0.1
	 */
	do_action( 'ZC_before_footer_content' );

	/**
	 * ZC_footer hook.
	 *
	 * @since 1.3.42
	 *
	 * @hooked ZC_construct_footer_widgets - 5
	 * @hooked ZC_construct_footer - 10
	 */
	do_action( 'ZC_footer' );

	/**
	 * ZC_after_footer_content hook.
	 *
	 * @since 0.1
	 */
	do_action( 'ZC_after_footer_content' );
	?>
</div>

<?php
/**
 * ZC_after_footer hook.
 *
 * @since 2.1
 */
do_action( 'ZC_after_footer' );

wp_footer();
?>

</body>
</html>
