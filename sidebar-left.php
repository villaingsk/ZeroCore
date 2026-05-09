<?php
/**
 * The Sidebar containing the main widget areas.
 *
 * @package zerocore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
?>
<div <?php ZC_do_attr( 'left-sidebar' ); ?>>
	<div class="inside-left-sidebar">
		<?php
		/**
		 * ZC_before_left_sidebar_content hook.
		 *
		 * @since 0.1
		 */
		do_action( 'ZC_before_left_sidebar_content' );

		if ( ! dynamic_sidebar( 'sidebar-2' ) ) {
			ZC_do_default_sidebar_widgets( 'left-sidebar' );
		}

		/**
		 * ZC_after_left_sidebar_content hook.
		 *
		 * @since 0.1
		 */
		do_action( 'ZC_after_left_sidebar_content' );
		?>
	</div>
</div>
