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
<div <?php ZC_do_attr( 'right-sidebar' ); ?>>
	<div class="inside-right-sidebar">
		<?php
		/**
		 * ZC_before_right_sidebar_content hook.
		 *
		 * @since 0.1
		 */
		do_action( 'ZC_before_right_sidebar_content' );

		if ( ! dynamic_sidebar( 'sidebar-1' ) ) {
			ZC_do_default_sidebar_widgets( 'right-sidebar' );
		}

		/**
		 * ZC_after_right_sidebar_content hook.
		 *
		 * @since 0.1
		 */
		do_action( 'ZC_after_right_sidebar_content' );
		?>
	</div>
</div>
