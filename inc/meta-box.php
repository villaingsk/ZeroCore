<?php
/**
 * Builds our main Layout meta box.
 *
 * @package zerocore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

add_action( 'admin_enqueue_scripts', 'ZC_enqueue_meta_box_scripts' );
/**
 * Adds any scripts for this meta box.
 *
 * @since 2.0
 *
 * @param string $hook The current admin page.
 */
function ZC_enqueue_meta_box_scripts( $hook ) {
	if ( in_array( $hook, array( 'post.php', 'post-new.php' ) ) ) {
		$post_types = get_post_types( array( 'public' => true ) );
		$screen = get_current_screen();
		$post_type = $screen->id;

		if ( in_array( $post_type, (array) $post_types ) ) {
			wp_enqueue_style( 'zerocore-layout-metabox', get_template_directory_uri() . '/assets/css/admin/meta-box.css', array(), ZC_VERSION );
		}
	}
}

add_action( 'add_meta_boxes', 'ZC_register_layout_meta_box' );
/**
 * Generate the layout metabox
 *
 * @since 2.0
 */
function ZC_register_layout_meta_box() {
	if ( ! current_user_can( apply_filters( 'ZC_metabox_capability', 'edit_theme_options' ) ) ) {
		return;
	}

	if ( ! defined( 'ZC_LAYOUT_META_BOX' ) ) {
		define( 'ZC_LAYOUT_META_BOX', true );
	}

	if ( ! defined( 'GENERATE_LAYOUT_META_BOX' ) ) {
		define( 'GENERATE_LAYOUT_META_BOX', true );
	}

	global $post;

	$blog_id = get_option( 'page_for_posts' );

	// No need for the Layout metabox on the blog page.
	if ( isset( $post->ID ) && $blog_id && (int) $blog_id === (int) $post->ID ) {
		return;
	}

	$post_types = get_post_types( array( 'public' => true ) );

	foreach ( $post_types as $type ) {
		if ( 'attachment' !== $type ) {
			add_meta_box(
				'ZC_layout_options_meta_box',
				esc_html__( 'Layout', 'zerocore' ),
				'ZC_do_layout_meta_box',
				$type,
				'side'
			);
		}
	}
}

/**
 * Build our meta box.
 *
 * @since 2.0
 *
 * @param object $post All post information.
 */
function ZC_do_layout_meta_box( $post ) {
	wp_nonce_field( basename( __FILE__ ), 'ZC_layout_nonce' );
	$stored_meta = (array) get_post_meta( $post->ID );
	$stored_meta['_zerocore-sidebar-layout-meta'][0] = ( isset( $stored_meta['_zerocore-sidebar-layout-meta'][0] ) ) ? $stored_meta['_zerocore-sidebar-layout-meta'][0] : '';
	$stored_meta['_zerocore-footer-widget-meta'][0] = ( isset( $stored_meta['_zerocore-footer-widget-meta'][0] ) ) ? $stored_meta['_zerocore-footer-widget-meta'][0] : '';
	$stored_meta['_zerocore-full-width-content'][0] = ( isset( $stored_meta['_zerocore-full-width-content'][0] ) ) ? $stored_meta['_zerocore-full-width-content'][0] : '';
	$stored_meta['_zerocore-disable-headline'][0] = ( isset( $stored_meta['_zerocore-disable-headline'][0] ) ) ? $stored_meta['_zerocore-disable-headline'][0] : '';

	$tabs_structure = array(
		'sidebars' => array(
			'title' => esc_html__( 'Sidebars', 'zerocore' ),
			'target' => '#zerocore-layout-sidebars',
			'class' => 'current',
		),
		'footer_widgets' => array(
			'title' => esc_html__( 'Footer Widgets', 'zerocore' ),
			'target' => '#zerocore-layout-footer-widgets',
			'class' => '',
		),
	);

	$tabs_structure['disable_elements'] = array(
		'title' => esc_html__( 'Disable Elements', 'zerocore' ),
		'target' => '#zerocore-layout-disable-elements',
		'class' => '',
	);

	$tabs_structure['container'] = array(
		'title' => esc_html__( 'Content Container', 'zerocore' ),
		'target' => '#zerocore-layout-page-builder-container',
		'class' => '',
	);

	$tabs = apply_filters(
		'ZC_metabox_tabs',
		$tabs_structure
	);
	?>
	<script>
		jQuery(document).ready(function($) {
			$( '.zerocore-meta-box-menu li a' ).on( 'click', function( event ) {
				event.preventDefault();
				$( this ).parent().addClass( 'current' );
				$( this ).parent().siblings().removeClass( 'current' );
				var tab = $( this ).attr( 'data-target' );

				// Page header module still using href.
				if ( ! tab ) {
					tab = $( this ).attr( 'href' );
				}

				$( '.zerocore-meta-box-content' ).children( 'div' ).not( tab ).css( 'display', 'none' );
				$( tab ).fadeIn( 100 );
			});
		});
	</script>
	<div id="zerocore-meta-box-container">
		<ul class="zerocore-meta-box-menu">
			<?php
			foreach ( (array) $tabs as $tab => $data ) {
				echo '<li class="' . esc_attr( $data['class'] ) . '"><a data-target="' . esc_attr( $data['target'] ) . '" href="#">' . esc_html( $data['title'] ) . '</a></li>';
			}

			do_action( 'ZC_layout_meta_box_menu_item' );
			?>
		</ul>
		<div class="zerocore-meta-box-content">
			<div id="zerocore-layout-sidebars">
				<div class="ZC_layouts">
					<label for="zerocore-sidebar-layout" class="zerocore-layout-metabox-section-title"><?php esc_html_e( 'Sidebar Layout', 'zerocore' ); ?></label>

					<select name="_zerocore-sidebar-layout-meta" id="zerocore-sidebar-layout">
						<option value="" <?php selected( $stored_meta['_zerocore-sidebar-layout-meta'][0], '' ); ?>><?php esc_html_e( 'Default', 'zerocore' ); ?></option>
						<option value="right-sidebar" <?php selected( $stored_meta['_zerocore-sidebar-layout-meta'][0], 'right-sidebar' ); ?>><?php esc_html_e( 'Right Sidebar', 'zerocore' ); ?></option>
						<option value="left-sidebar" <?php selected( $stored_meta['_zerocore-sidebar-layout-meta'][0], 'left-sidebar' ); ?>><?php esc_html_e( 'Left Sidebar', 'zerocore' ); ?></option>
						<option value="no-sidebar" <?php selected( $stored_meta['_zerocore-sidebar-layout-meta'][0], 'no-sidebar' ); ?>><?php esc_html_e( 'No Sidebars', 'zerocore' ); ?></option>
						<option value="both-sidebars" <?php selected( $stored_meta['_zerocore-sidebar-layout-meta'][0], 'both-sidebars' ); ?>><?php esc_html_e( 'Both Sidebars', 'zerocore' ); ?></option>
						<option value="both-left" <?php selected( $stored_meta['_zerocore-sidebar-layout-meta'][0], 'both-left' ); ?>><?php esc_html_e( 'Both Sidebars on Left', 'zerocore' ); ?></option>
						<option value="both-right" <?php selected( $stored_meta['_zerocore-sidebar-layout-meta'][0], 'both-right' ); ?>><?php esc_html_e( 'Both Sidebars on Right', 'zerocore' ); ?></option>
					</select>
				</div>
			</div>

			<div id="zerocore-layout-footer-widgets" style="display: none;">
				<div class="ZC_footer_widget">
					<label for="zerocore-footer-widget" class="zerocore-layout-metabox-section-title"><?php esc_html_e( 'Footer Widgets', 'zerocore' ); ?></label>

					<select name="_zerocore-footer-widget-meta" id="zerocore-footer-widget">
						<option value="" <?php selected( $stored_meta['_zerocore-footer-widget-meta'][0], '' ); ?>><?php esc_html_e( 'Default', 'zerocore' ); ?></option>
						<option value="0" <?php selected( $stored_meta['_zerocore-footer-widget-meta'][0], '0' ); ?>><?php esc_html_e( '0 Widgets', 'zerocore' ); ?></option>
						<option value="1" <?php selected( $stored_meta['_zerocore-footer-widget-meta'][0], '1' ); ?>><?php esc_html_e( '1 Widgets', 'zerocore' ); ?></option>
						<option value="2" <?php selected( $stored_meta['_zerocore-footer-widget-meta'][0], '2' ); ?>><?php esc_html_e( '2 Widgets', 'zerocore' ); ?></option>
						<option value="3" <?php selected( $stored_meta['_zerocore-footer-widget-meta'][0], '3' ); ?>><?php esc_html_e( '3 Widgets', 'zerocore' ); ?></option>
						<option value="4" <?php selected( $stored_meta['_zerocore-footer-widget-meta'][0], '4' ); ?>><?php esc_html_e( '4 Widgets', 'zerocore' ); ?></option>
						<option value="5" <?php selected( $stored_meta['_zerocore-footer-widget-meta'][0], '5' ); ?>><?php esc_html_e( '5 Widgets', 'zerocore' ); ?></option>
					</select>
				</div>
			</div>
			<div id="zerocore-layout-page-builder-container" style="display: none;">
				<label for="_zerocore-full-width-content" class="zerocore-layout-metabox-section-title"><?php esc_html_e( 'Content Container', 'zerocore' ); ?></label>

				<p class="page-builder-content" style="color:#666;font-size:13px;margin-top:0;">
					<?php esc_html_e( 'Choose your content container type.', 'zerocore' ); ?>
				</p>

				<select name="_zerocore-full-width-content" id="_zerocore-full-width-content">
					<option value="" <?php selected( $stored_meta['_zerocore-full-width-content'][0], '' ); ?>><?php esc_html_e( 'Default', 'zerocore' ); ?></option>
					<option value="true" <?php selected( $stored_meta['_zerocore-full-width-content'][0], 'true' ); ?>><?php esc_html_e( 'Full Width', 'zerocore' ); ?></option>
					<option value="contained" <?php selected( $stored_meta['_zerocore-full-width-content'][0], 'contained' ); ?>><?php esc_html_e( 'Contained', 'zerocore' ); ?></option>
				</select>
			</div>
			<div id="zerocore-layout-disable-elements" style="display: none;">
				<label class="zerocore-layout-metabox-section-title"><?php esc_html_e( 'Disable Elements', 'zerocore' ); ?></label>
				<?php if ( ! defined( 'ZC_DE_VERSION' ) && ! defined( 'GENERATE_DE_VERSION' ) ) : ?>
					<div class="ZC_disable_elements">
						<label for="meta-zerocore-disable-headline" style="display:block;margin: 0 0 1em;" title="<?php esc_attr_e( 'Content Title', 'zerocore' ); ?>">
							<input type="checkbox" name="_zerocore-disable-headline" id="meta-zerocore-disable-headline" value="true" <?php checked( $stored_meta['_zerocore-disable-headline'][0], 'true' ); ?>>
							<?php esc_html_e( 'Content Title', 'zerocore' ); ?>
						</label>

						<?php if ( ! defined( 'ZC_PREMIUM_VERSION' ) ) : ?>
							<span style="display:block;padding-top:1em;border-top:1px solid #EFEFEF;">
								<a href="<?php echo ZC_get_premium_url( 'https://krefstudio.com/zerocore' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in function. ?>" target="_blank"><?php esc_html_e( 'Premium module available', 'zerocore' ); ?></a>
							</span>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<?php
				do_action( 'ZC_layout_disable_elements_section', $stored_meta );
				do_action( 'generate_layout_disable_elements_section', $stored_meta );
				?>
			</div>
			<?php do_action( 'ZC_layout_meta_box_content', $stored_meta ); ?>
		</div>
	</div>
	<?php
}

add_action( 'save_post', 'ZC_save_layout_meta_data' );
/**
 * Saves the sidebar layout meta data.
 *
 * @since 2.0
 * @param int $post_id Post ID.
 */
function ZC_save_layout_meta_data( $post_id ) {
	$is_autosave = wp_is_post_autosave( $post_id );
	$is_revision = wp_is_post_revision( $post_id );
	$is_valid_nonce = ( isset( $_POST['ZC_layout_nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['ZC_layout_nonce'] ), basename( __FILE__ ) ) ) ? true : false;

	if ( $is_autosave || $is_revision || ! $is_valid_nonce ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return $post_id;
	}

	$sidebar_layout_key   = '_zerocore-sidebar-layout-meta';
	$sidebar_layout_value = isset( $_POST[ $sidebar_layout_key ] )
		? sanitize_text_field( wp_unslash( $_POST[ $sidebar_layout_key ] ) )
		: '';

	if ( $sidebar_layout_value ) {
		update_post_meta( $post_id, $sidebar_layout_key, $sidebar_layout_value );
	} else {
		delete_post_meta( $post_id, $sidebar_layout_key );
	}

	$footer_widget_key   = '_zerocore-footer-widget-meta';
	$footer_widget_value = isset( $_POST[ $footer_widget_key ] )
		? sanitize_text_field( wp_unslash( $_POST[ $footer_widget_key ] ) )
		: '';

	// Check for empty string to allow 0 as a value.
	if ( '' !== $footer_widget_value ) {
		update_post_meta( $post_id, $footer_widget_key, $footer_widget_value );
	} else {
		delete_post_meta( $post_id, $footer_widget_key );
	}

	$page_builder_container_key   = '_zerocore-full-width-content';
	$page_builder_container_value = isset( $_POST[ $page_builder_container_key ] )
		? sanitize_text_field( wp_unslash( $_POST[ $page_builder_container_key ] ) )
		: '';

	if ( $page_builder_container_value ) {
		update_post_meta( $post_id, $page_builder_container_key, $page_builder_container_value );
	} else {
		delete_post_meta( $post_id, $page_builder_container_key );
	}

	// We only need this if the Disable Elements module doesn't exist.
	if ( ! defined( 'ZC_DE_VERSION' ) && ! defined( 'GENERATE_DE_VERSION' ) ) {
		$disable_content_title_key   = '_zerocore-disable-headline';
		$disable_content_title_value = isset( $_POST[ $disable_content_title_key ] )
			? sanitize_text_field( wp_unslash( $_POST[ $disable_content_title_key ] ) )
			: '';

		if ( $disable_content_title_value ) {
			update_post_meta( $post_id, $disable_content_title_key, $disable_content_title_value );
		} else {
			delete_post_meta( $post_id, $disable_content_title_key );
		}
	}

	do_action( 'ZC_layout_meta_box_save', $post_id );
	do_action( 'generate_layout_meta_box_save', $post_id );
}
