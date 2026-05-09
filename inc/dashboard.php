<?php
/**
 * Builds our admin page.
 *
 * @package zerocore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( ! function_exists( 'ZC_create_menu' ) ) {
	add_action( 'admin_menu', 'ZC_create_menu' );
	/**
	 * Adds our "zerocore" dashboard menu item
	 *
	 * @since 0.1
	 */
	function ZC_create_menu() {
		$ZC_page = add_theme_page( esc_html__( 'zerocore', 'zerocore' ), esc_html__( 'zerocore', 'zerocore' ), apply_filters( 'ZC_dashboard_page_capability', 'edit_theme_options' ), 'zerocore-options', 'ZC_settings_page' );
		add_action( "admin_print_styles-$ZC_page", 'ZC_options_styles' );
	}
}

if ( ! function_exists( 'ZC_options_styles' ) ) {
	/**
	 * Adds any necessary scripts to the GP dashboard page
	 *
	 * @since 0.1
	 */
	function ZC_options_styles() {
		wp_enqueue_style( 'zerocore-options', get_template_directory_uri() . '/assets/css/admin/style.css', array(), ZC_VERSION );
	}
}

if ( ! function_exists( 'ZC_settings_page' ) ) {
	/**
	 * Builds the content of our GP dashboard page
	 *
	 * @since 0.1
	 */
	function ZC_settings_page() {
		?>
		<div class="wrap">
			<div class="metabox-holder">
				<div class="gp-masthead clearfix">
					<div class="gp-container">
						<div class="gp-title">
							<a href="<?php echo ZC_get_premium_url( 'https://zerocore.com' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in function. ?>" target="_blank">zerocore</a> <span class="gp-version"><?php echo esc_html( ZC_VERSION ); ?></span>
						</div>
						<div class="gp-masthead-links">
							<?php if ( ! defined( 'ZC_PREMIUM_VERSION' ) ) : ?>
								<a style="font-weight: bold;" href="<?php echo ZC_get_premium_url( 'https://zerocore.com/premium/' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in function. ?>" target="_blank"><?php esc_html_e( 'Premium', 'zerocore' ); ?></a>
							<?php endif; ?>
							<a href="<?php echo esc_url( 'https://zerocore.com/support' ); ?>" target="_blank"><?php esc_html_e( 'Support', 'zerocore' ); ?></a>
							<a href="<?php echo esc_url( 'https://docs.zerocore.com' ); ?>" target="_blank"><?php esc_html_e( 'Documentation', 'zerocore' ); ?></a>
						</div>
					</div>
				</div>

				<?php
				/**
				 * ZC_dashboard_after_header hook.
				 *
				 * @since 2.0
				 */
				do_action( 'ZC_dashboard_after_header' );
				?>

				<div class="gp-container">
					<div class="postbox-container clearfix" style="float: none;">
						<div class="grid-container grid-parent">

							<?php
							/**
							 * ZC_dashboard_inside_container hook.
							 *
							 * @since 2.0
							 */
							do_action( 'ZC_dashboard_inside_container' );
							?>

							<div class="form-metabox grid-70" style="padding-left: 0;">
								<h2 style="height:0;margin:0;"><!-- admin notices below this element --></h2>
								<form method="post" action="options.php">
									<?php settings_fields( 'zerocore-settings-group' ); ?>
									<?php do_settings_sections( 'zerocore-settings-group' ); ?>
									<div class="customize-button hide-on-desktop">
										<?php
										printf(
											'<a id="ZC_customize_button" class="button button-primary" href="%1$s">%2$s</a>',
											esc_url( admin_url( 'customize.php' ) ),
											esc_html__( 'Customize', 'zerocore' )
										);
										?>
									</div>

									<?php
									/**
									 * ZC_inside_options_form hook.
									 *
									 * @since 0.1
									 */
									do_action( 'ZC_inside_options_form' );
									?>
								</form>

								<?php
								$modules = array(
									'Backgrounds' => array(
										'url' => ZC_get_premium_url( 'https://zerocore.com/premium/#backgrounds', false ),
									),
									'Blog' => array(
										'url' => ZC_get_premium_url( 'https://zerocore.com/premium/#blog', false ),
									),
									'Colors' => array(
										'url' => ZC_get_premium_url( 'https://zerocore.com/premium/#colors', false ),
									),
									'Copyright' => array(
										'url' => ZC_get_premium_url( 'https://zerocore.com/premium/#copyright', false ),
									),
									'Disable Elements' => array(
										'url' => ZC_get_premium_url( 'https://zerocore.com/premium/#disable-elements', false ),
									),
									'Elements' => array(
										'url' => ZC_get_premium_url( 'https://zerocore.com/premium/#elements', false ),
									),
									'Import / Export' => array(
										'url' => ZC_get_premium_url( 'https://zerocore.com/premium/#import-export', false ),
									),
									'Menu Plus' => array(
										'url' => ZC_get_premium_url( 'https://zerocore.com/premium/#menu-plus', false ),
									),
									'Secondary Nav' => array(
										'url' => ZC_get_premium_url( 'https://zerocore.com/premium/#secondary-nav', false ),
									),
									'Sections' => array(
										'url' => ZC_get_premium_url( 'https://zerocore.com/premium/#sections', false ),
									),
									'Site Library' => array(
										'url' => ZC_get_premium_url( 'https://zerocore.com/site-library', false ),
									),
									'Spacing' => array(
										'url' => ZC_get_premium_url( 'https://zerocore.com/premium/#spacing', false ),
									),
									'Typography' => array(
										'url' => ZC_get_premium_url( 'https://zerocore.com/premium/#typography', false ),
									),
									'WooCommerce' => array(
										'url' => ZC_get_premium_url( 'https://zerocore.com/premium/#woocommerce', false ),
									),
								);

								if ( ! defined( 'ZC_PREMIUM_VERSION' ) ) :
									?>
									<div class="postbox zerocore-metabox">
										<h3 class="hndle"><?php esc_html_e( 'Premium Modules', 'zerocore' ); ?></h3>
										<div class="inside" style="margin:0;padding:0;">
											<div class="premium-addons">
												<?php
												foreach ( $modules as $module => $info ) {
													?>
													<div class="add-on activated gp-clear addon-container grid-parent">
														<div class="addon-name column-addon-name" style="">
															<a href="<?php echo esc_url( $info['url'] ); ?>" target="_blank"><?php echo esc_html( $module ); ?></a>
														</div>
														<div class="addon-action addon-addon-action" style="text-align:right;">
															<a href="<?php echo esc_url( $info['url'] ); ?>" target="_blank"><?php esc_html_e( 'Learn more', 'zerocore' ); ?></a>
														</div>
													</div>
													<div class="gp-clear"></div>
												<?php } ?>
											</div>
										</div>
									</div>
									<?php
								endif;

								/**
								 * ZC_options_items hook.
								 *
								 * @since 0.1
								 */
								do_action( 'ZC_options_items' );

								$typography_section = 'customize.php?autofocus[section]=font_section';
								$colors_section = 'customize.php?autofocus[section]=body_section';

								if ( function_exists( 'zerocore_is_module_active' ) ) {
									if ( zerocore_is_module_active( 'ZC_package_typography', 'ZC_TYPOGRAPHY' ) ) {
										$typography_section = 'customize.php?autofocus[panel]=ZC_typography_panel';
									}

									if ( zerocore_is_module_active( 'ZC_package_colors', 'ZC_COLORS' ) ) {
										$colors_section = 'customize.php?autofocus[panel]=ZC_colors_panel';
									}
								}

								$quick_settings = array(
									'logo' => array(
										'title' => __( 'Upload Logo', 'zerocore' ),
										'icon' => 'dashicons-format-image',
										'url' => admin_url( 'customize.php?autofocus[control]=custom_logo' ),
									),
									'typography' => array(
										'title' => __( 'Customize Fonts', 'zerocore' ),
										'icon' => 'dashicons-editor-textcolor',
										'url' => admin_url( $typography_section ),
									),
									'colors' => array(
										'title' => __( 'Customize Colors', 'zerocore' ),
										'icon' => 'dashicons-admin-customizer',
										'url' => admin_url( $colors_section ),
									),
									'layout' => array(
										'title' => __( 'Layout Options', 'zerocore' ),
										'icon' => 'dashicons-layout',
										'url' => admin_url( 'customize.php?autofocus[panel]=ZC_layout_panel' ),
									),
									'all' => array(
										'title' => __( 'All Options', 'zerocore' ),
										'icon' => 'dashicons-admin-generic',
										'url' => admin_url( 'customize.php' ),
									),
								);
								?>
							</div>

							<div class="zerocore-right-sidebar grid-30" style="padding-right: 0;">
								<div class="postbox zerocore-metabox start-customizing">
									<h3 class="hndle"><?php esc_html_e( 'Start Customizing', 'zerocore' ); ?></h3>
									<div class="inside">
										<ul>
											<?php
											foreach ( $quick_settings as $key => $data ) {
												printf(
													'<li><span class="dashicons %1$s"></span> <a href="%2$s">%3$s</a></li>',
													esc_attr( $data['icon'] ),
													esc_url( $data['url'] ),
													esc_html( $data['title'] )
												);
											}
											?>
										</ul>

										<p><?php esc_html_e( 'Want to learn more about the theme? Check out our extensive documentation.', 'zerocore' ); ?></p>
										<a href="https://docs.zerocore.com"><?php esc_html_e( 'Visit documentation &rarr;', 'zerocore' ); ?></a>
									</div>
								</div>

								<?php
								/**
								 * ZC_admin_right_panel hook.
								 *
								 * @since 0.1
								 */
								do_action( 'ZC_admin_right_panel' );
								?>

								<div class="postbox zerocore-metabox" id="gen-delete">
									<h3 class="hndle"><?php esc_html_e( 'Reset Settings', 'zerocore' ); ?></h3>
									<div class="inside">
										<p><?php esc_html_e( 'Deleting your settings can not be undone.', 'zerocore' ); ?></p>
										<form method="post">
											<p><input type="hidden" name="ZC_reset_customizer" value="ZC_reset_customizer_settings" /></p>
											<p>
												<?php
												$warning = 'return confirm("' . esc_html__( 'Warning: This will delete your settings.', 'zerocore' ) . '")';
												wp_nonce_field( 'ZC_reset_customizer_nonce', 'ZC_reset_customizer_nonce' );

												submit_button(
													esc_attr__( 'Reset', 'zerocore' ),
													'button-primary',
													'submit',
													false,
													array(
														'onclick' => esc_js( $warning ),
													)
												);
												?>
											</p>

										</form>
										<?php
										/**
										 * ZC_delete_settings_form hook.
										 *
										 * @since 0.1
										 */
										do_action( 'ZC_delete_settings_form' );
										?>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="gp-options-footer">
						<span>
							<?php
							printf(
								/* translators: %s: Heart icon */
								_x( 'Made with %s by Tom Usborne', 'made with love', 'zerocore' ),
								'<span style="color:#D04848" class="dashicons dashicons-heart"></span>'
							);
							?>
						</span>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}

if ( ! function_exists( 'ZC_reset_customizer_settings' ) ) {
	add_action( 'admin_init', 'ZC_reset_customizer_settings' );
	/**
	 * Reset customizer settings
	 *
	 * @since 0.1
	 */
	function ZC_reset_customizer_settings() {
		if ( empty( $_POST['ZC_reset_customizer'] ) || 'ZC_reset_customizer_settings' !== $_POST['ZC_reset_customizer'] ) {
			return;
		}

		$nonce = isset( $_POST['ZC_reset_customizer_nonce'] ) ? sanitize_key( $_POST['ZC_reset_customizer_nonce'] ) : '';

		if ( ! wp_verify_nonce( $nonce, 'ZC_reset_customizer_nonce' ) ) {
			return;
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		delete_option( 'ZC_settings' );
		delete_option( 'ZC_dynamic_css_output' );
		delete_option( 'ZC_dynamic_css_cached_version' );
		remove_theme_mod( 'font_body_variants' );
		remove_theme_mod( 'font_body_category' );

		wp_safe_redirect( admin_url( 'themes.php?page=zerocore-options&status=reset' ) );
		exit;
	}
}

if ( ! function_exists( 'ZC_admin_errors' ) ) {
	add_action( 'admin_notices', 'ZC_admin_errors' );
	/**
	 * Add our admin notices
	 *
	 * @since 0.1
	 */
	function ZC_admin_errors() {
		$screen = get_current_screen();

		if ( 'appearance_page_zerocore-options' !== $screen->base ) {
			return;
		}

		if ( isset( $_GET['settings-updated'] ) && 'true' === $_GET['settings-updated'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only checking. False positive.
			add_settings_error( 'zerocore-notices', 'true', esc_html__( 'Settings saved.', 'zerocore' ), 'updated' );
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only checking. False positive.
		if ( isset( $_GET['status'] ) && 'imported' === $_GET['status'] ) {
			add_settings_error( 'zerocore-notices', 'imported', esc_html__( 'Import successful.', 'zerocore' ), 'updated' );
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only checking. False positive.
		if ( isset( $_GET['status'] ) && 'reset' === $_GET['status'] ) {
			add_settings_error( 'zerocore-notices', 'reset', esc_html__( 'Settings removed.', 'zerocore' ), 'updated' );
		}

		settings_errors( 'zerocore-notices' );
	}
}
