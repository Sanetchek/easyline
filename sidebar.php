<div class="col-md-2 col-xs-12 sidebar">
	<nav class="right-menu" aria-label="<?php echo esc_attr__( 'Primary sidebar menu', 'easyline' ); ?>">
		<ul id="primary-menu">
			<?php  $arg2 = array( 'echo' => false,
				'container'  => false ,
				'theme_location' => 'primary',
				'menu_class' => false,
					'items_wrap' => '%3$s',
				// 'depth'           => 1,
				// 'fallback_cb'=> 'fallbackmenu'
			)   ?>
			<?php echo preg_replace(array( '<ul>', '/menu-item /U'), array('ul class=menu-wrap-top','menu-wrap-top__item '), wp_nav_menu( $arg2)); ?>
		</ul>
	</nav>

	<?php if (!is_user_logged_in()) : ?>
		<a href="<?php echo esc_url( get_permalink( get_option( 'woocommerce_myaccount_page_id' ) ) ); ?>" class="btn-cart">
			<img class="icon" src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/cart-black.png" alt="" aria-hidden="true" />
			<span class="text"><?php esc_html_e( 'לקוח חדש? ', 'easyline' ); ?> <br/><?php esc_html_e( 'לחץ כאן ', 'easyline' ); ?></span>
		</a>
	<?php endif; ?>

	<?php $show_mini_cart = false; ?>
	<?php if ($show_mini_cart) : ?>
		<div class="basket-right">
			<div class="widget_shopping_cart_content">
			<?php woocommerce_mini_cart(); ?>
			</div>
		</div>
	<?php endif ?>

	<?php $banners = get_field("banners", 'options'); ?>

	<?php if ($banners) : ?>
		<div class="banners">
			<?php foreach ($banners as $key => $value) { ?>
				<?php if ($value["link"]) : ?>
					<?php
					$banner_alt = ! empty( $value['banner']['alt'] ) ? (string) $value['banner']['alt'] : __( 'Promotional banner', 'easyline' );
					$banner_id  = easyline_attachment_id( $value['banner'] ?? null );
					?>
					<a href="<?php echo esc_url( $value['link'] ); ?>" class="banner-right" aria-label="<?php echo esc_attr( $banner_alt ); ?>">
						<?php
						echo easyline_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							$banner_id,
							array( 400, 0 ),
							array(
								'alt'      => $banner_alt,
								'loading'  => 'lazy',
								'decoding' => 'async',
							)
						);
						?>
					</a>
				<?php endif ?>
			<?php } ?>
		</div>
	<?php endif ?>
</div>
