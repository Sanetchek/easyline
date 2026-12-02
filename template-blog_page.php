<?php
/**
 * Template Name: Blog_page
 */
get_header();
?>
<main id="main" class="content-page" tabindex="-1">
	<div class="container">
		<div class="row">
	  <?php get_sidebar(); ?>
			<div class="col-md-10  col-xs-12">
				<div class="category shop">
					<section class="breadcrumbs">
						<ul class="list-unstyled breadcrumbs__list" itemscope="" itemtype="http://schema.org/BreadcrumbList">
							<li class="breadcrumbs__item" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
								<a href="<?php echo esc_url( home_url() ); ?>" class="breadcrumbs__link" itemscope="" itemtype="http://schema.org/Thing" itemprop="item">
									<span class="breadcrumbs__name" itemprop="name"><?php $home_title = get_the_title( get_option('page_on_front') ); echo esc_html( $home_title ); ?></span>
								</a>
								>
							</li>
							<li class="current breadcrumbs__item">
								<span><?php echo the_title(); ?></span>
							</li>
						</ul><!-- .breadcrumbs -->
					</section>
					<div class="content">
						<div class="content-top">
							<h1 class="title"><?php the_title(); ?></h1>
						</div>
						<div class="blog-wrap">
							<?php
								$page_id = get_the_ID();
								$selected_category_ids = easyline_get_blog_page_visible_category_ids($page_id);
								$blog_categories = easyline_get_blog_category_terms(array(
									'include' => $selected_category_ids,
								));

								if (!empty($blog_categories)) :
									foreach ($blog_categories as $blog_category) :
										$category_link  = get_category_link($blog_category->term_id);
										$category_field = function_exists('get_field') ? get_field('blog_category_image', 'category_' . $blog_category->term_id) : null;
										$category_id    = easyline_attachment_id($category_field);
										?>
										<section class="blog-page blog-category-page">
											<div class="blog-content blog-category-content">
												<div class="blog-title">
													<a href="<?php echo esc_url($category_link); ?>"><?php echo esc_html($blog_category->name); ?></a>
												</div>

												<a href="<?php echo esc_url($category_link); ?>" class="image-link">
													<?php
													if ( $category_id > 0 ) {
														echo easyline_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
															$category_id,
															array( 400, 0 ),
															array(
																'class'    => 'image',
																'alt'      => $blog_category->name,
																'loading'  => 'lazy',
																'decoding' => 'async',
															)
														);
													} else {
														?>
														<img src="<?php echo esc_url( easyline_get_blog_category_image_url( $blog_category->term_id, 'medium' ) ); ?>" class="image" width="400" height="300" alt="<?php echo esc_attr( $blog_category->name ); ?>" loading="lazy" decoding="async" />
														<?php
													}
													?>
												</a>
											</div>
										</section>
										<?php
									endforeach;
								else :
									?>
									<div class="blog-empty"><?php echo esc_html__('לא נמצאו קטגוריות מאמרים להצגה.', 'easyline'); ?></div>
									<?php
								endif;
							?>
						</div>
						<div class="image-big">
							<img src="<?php echo get_template_directory_uri(); ?>/img/shop.png" alt="<?php echo esc_attr__( 'Shop', 'easyline' ); ?>" />
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</main>
<?php get_footer(); ?>
