<?php
get_header(); ?>
<main id="main" class="content-page" tabindex="-1">
	<div class="container">
		<div class="row">
			<?php get_sidebar(); ?>
			<div class="col-md-10 col-xs-12">
				<div class="category">
					<section class="breadcrumbs">
						<ul class="list-unstyled breadcrumbs__list" itemscope="" itemtype="http://schema.org/BreadcrumbList">
							<li class="breadcrumbs__item" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
								<a href="<?php echo esc_url( home_url() ); ?>" class="breadcrumbs__link" itemscope="" itemtype="http://schema.org/Thing" itemprop="item">
									<span class="breadcrumbs__name" itemprop="name"><?php $home_title = get_the_title( get_option('page_on_front') ); echo esc_html( $home_title ); ?></span>
								</a>
								>
							</li>
							<li class="current breadcrumbs__item">
								<span><?php the_title(); ?></span>
							</li>
						</ul><!-- .breadcrumbs -->
					</section>
					<div class="content content-blog">
						<div class="content-top">
							<h1 class="title full-width"><?php the_title(); ?></h1>
						</div>

						<div class="text-block">
							<?php the_post(); the_content(); ?>
						</div>

						<div class="image-block">
							<?php $image_id = (int) get_post_thumbnail_id(); ?>
							<?php if ( $image_id > 0 ) : ?>
								<?php $alt = get_post_meta( $image_id, '_wp_attachment_image_alt', true ) ?: __( 'Image', 'easyline' ); ?>
								<?php
								echo easyline_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									$image_id,
									array( 0, 391 ),
									array(
										'alt'      => $alt,
										'loading'  => 'eager',
										'decoding' => 'async',
									)
								);
								?>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</main>
<?php get_footer(); ?>
