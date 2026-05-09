<?php
/**
 * The template for displaying the footer.
 *
 * @package zerocore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * ZC_after_footer hook.
 *
 * @since 2.1
 */
do_action( 'ZC_minimal_footer' );

wp_footer();
?>

</body>
</html>
