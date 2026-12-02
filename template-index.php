<?php
/**
 * Template Name: Index
 */
get_header(); ?>
<main id="main" class="content-page" tabindex="-1">
	<div class="container">
		<div class="row">
			<?php get_sidebar(); ?>

			<div class="col-md-10 col-xs-12">
				<h1 class="screen-reader-text"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h1>
				<?php // echo do_shortcode('[rev_slider alias="home"]'); ?>
				<div class="home-banner-slider">
					<?php
					$slider_big = get_field( 'slider_big' );

					if ( is_array( $slider_big ) ) {
						foreach ( $slider_big as $key => $slides ) {
							$link           = ! empty( $slides['link'] ) ? (string) $slides['link'] : '';
							$desktop_id     = easyline_attachment_id( $slides['image'] ?? null );
							$mobile_id      = easyline_attachment_id( $slides['mobile_image'] ?? null );
							$banner_label   = ! empty( $slides['title'] ) ? (string) $slides['title'] : sprintf(
								/* translators: %d: banner slide number */
								__( 'Banner slide %d', 'easyline' ),
								(int) $key + 1
							);
							$is_first_slide = (int) $key === 0;
							$img_attrs      = array(
								'alt'     => $banner_label,
								'class'   => 'home-banner__media',
								'loading' => $is_first_slide ? 'eager' : 'lazy',
							);
							if ( $is_first_slide ) {
								$img_attrs['fetchpriority'] = 'high';
							}

							$banner_html = easyline_image(
								$desktop_id,
								array( 1024, 0 ),
								$img_attrs,
								$mobile_id > 0 ? $mobile_id : null,
								array(
									'max' => array(
										'767' => array( 768, 0 ),
									),
								)
							);
							?>
						<div class="home-banner">
							<?php echo $banner_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- liteimage/wp_get_attachment_image ?>
							<?php if ( $link ) : ?>
								<a href="<?php echo esc_url( $link ); ?>" class="home-banner__link"><span class="screen-reader-text"><?php echo esc_html( $banner_label ); ?></span></a>
							<?php endif; ?>
						</div>
							<?php
						}
					}
					?>
				</div>

				<div class="category shop category-shop-slider visible-xs-block">
					<div class="content">
						<div class="products">
							<?php
							$categories = get_categories( array(
								'type'         => 'product',
								'child_of'     => '',
								'parent'       => '',
								'orderby' 		 => 'date',
								'order' 			 => 'DESC',
								'exclude'      => '',
								'include'      => '',
								'number'       => 10,
								'taxonomy'     => 'product_cat',
								'pad_counts'   => false,
								// полный список параметров смотрите в описании функции http://wp-kama.ru/function/get_terms
							) );
							if( $categories ){
								foreach( $categories as $cat ){ ?>
									<div class="product-item product-item-shop">
										<div class="product-item-image">
											<div class="product-item-shop__title">
												<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>"><?php echo esc_html( $cat->name ); ?></a>
											</div>
										 <?php
										 $thumbnail_id = (int) get_term_meta( $cat->term_id, 'thumbnail_id', true );
										 ?>
											<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="image-link"><?php
												echo easyline_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
													$thumbnail_id,
													array( 400, 0 ),
													array(
														'class'    => 'image',
														'alt'      => $cat->name,
														'loading'  => 'lazy',
														'decoding' => 'async',
													)
												);
											?></a>
											<div class="product-item-shop__more-wrap">
												<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="more"><?php esc_html_e( 'לפרטים נוספים ', 'easyline' ); ?>></a>
											</div>
										</div>
									</div>
									<?php
								}
							}
							?>
						</div>
					</div>
				</div>
				<section class="slider-wrap">
					<div class="col-md-5">
						<div class="row">
							<div class="slide__image slider-image">
								<img src="<?php echo esc_url( home_url( '/wp-content/uploads/2018/06/slider.png' ) ); ?>" alt="" aria-hidden="true" />
							</div>
						</div>
					</div>
					<div class="slider">
						<?php $slider = get_field("slider");
						foreach ($slider as $key => $slide) { ?>
						<div class="slide">
							<div class="row">
								<div class="col-sm-11">
									<div class="desc"><?php echo wp_kses_post( $slide['text'] ); ?></div>
								</div>

							</div>
						</div>
						<?php } ?>
					</div>
				</section>
			</div>
		</div>
	</div>
</main>
<?php get_footer(); ?>
