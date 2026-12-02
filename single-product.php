<?php

get_header();

$slug = get_queried_object();
$cat_id = get_the_terms( $post->ID, 'product_cat');
$_product = wc_get_product( $post->ID );
$post_current = $post->ID;
$attachment_ids = $_product->get_gallery_attachment_ids();
// variable usage
global $product;
$show_wishlist_btn = false;
$image_below_description     = get_field( 'image_below_description', $post->ID );
$image_below_description_big = get_field( 'image_below_description_big', $post->ID );
$image_below_id              = easyline_attachment_id( $image_below_description );
$image_below_big_id          = easyline_attachment_id( $image_below_description_big );
$image_below_src             = $image_below_id > 0 ? easyline_image_src( $image_below_id, array( 400, 0 ) ) : null;
$image_below_big_src         = $image_below_big_id > 0 ? easyline_image_src( $image_below_big_id, 'full' ) : null;
$image_below_description_url = is_array( $image_below_src ) ? $image_below_src[0] : '';
$image_below_description_big_url = is_array( $image_below_big_src ) ? $image_below_big_src[0] : '';
?>

<main id="main" class="content-page" tabindex="-1">
  <div class="container">
    <div class="row">
      <?php get_sidebar(); ?>
      <div class="col-md-10  col-xs-12">
        <div class="category product">
          <section class="breadcrumbs">
                <ul class="list-unstyled breadcrumbs__list" itemscope="" itemtype="http://schema.org/BreadcrumbList">
                  <li class="breadcrumbs__item" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
                    <a href="<?php echo esc_url( home_url() ); ?>" class="breadcrumbs__link" itemscope="" itemtype="http://schema.org/Thing" itemprop="item">
                      <span class="breadcrumbs__name" itemprop="name"><?php $home_title = get_the_title( get_option('page_on_front') ); echo esc_html( $home_title ); ?></span>
                    </a> >
                  </li>
                  <li class="breadcrumbs__item" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
                    <a href="<?php echo esc_url( get_the_permalink(42) ); ?>" class="breadcrumbs__link" itemscope="" itemtype="http://schema.org/Thing" itemprop="item">
                      <span class="breadcrumbs__name" itemprop="name"><?php echo esc_html( get_the_title(42) ); ?></span>
                    </a> >
                  </li>
                  <li class="breadcrumbs__item" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
                    <a href="<?php echo esc_url( get_term_link($cat_id[0]->term_id) ); ?>" class="breadcrumbs__link" itemscope="" itemtype="http://schema.org/Thing" itemprop="item">
                      <span class="breadcrumbs__name" itemprop="name"><?php echo esc_html( $cat_id[0]->name ); ?></span>
                    </a> >
                  </li>
                  <li class="current breadcrumbs__item">
                    <span><?php the_title(); ?></span>
                  </li>
                </ul><!-- .breadcrumbs -->
          </section>
          <div class="content">
            <div class="content-top">
              <h1 class="title-big"><?php echo esc_html( get_the_title($post->ID) ); ?></h1>
              <div class="row content-product">
                <div class="col-md-5 col-sm-12">
                  <div class="product-slider-one">
                    <div class="slide">
                      <?php if($product->is_on_sale()) : ?>
                        <span class="sale_message"><?php echo __('מבצע ', 'easyline'); ?></span>
                      <?php endif; ?>

                      <?php
                      $product_thumb_id  = (int) get_post_thumbnail_id( $post->ID );
                      $product_full_src  = $product_thumb_id > 0 ? easyline_image_src( $product_thumb_id, 'full' ) : null;
                      $product_full_url  = is_array( $product_full_src ) ? $product_full_src[0] : '';
                      ?>
                      <a href="<?php echo esc_url( $product_full_url ); ?>" class="product_img">
                        <?php
                        echo easyline_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                          $product_thumb_id,
                          array( 300, 0 ),
                          array(
                            'alt'      => get_the_title( $post->ID ),
                            'loading'  => 'eager',
                            'decoding' => 'async',
                          )
                        );
                        ?>
                      </a>
                    </div>
                  </div>
                </div>

                <div class="col-md-7 col-sm-12">
                  <div class="desc">
                    <?php $content_post = get_post($post->ID);
                			$content = $content_post->post_content;
                			$content = apply_filters('the_content', $content);
                			$content = str_replace(']]>', ']]&gt;', $content);
                			echo $content; ?>
                  </div>

                  <div class="info-product">
                    <?php if ( $image_below_id > 0 ) { ?>
                    <div class="image">
                      <a href="<?php echo esc_url( $image_below_description_big_url ?: $image_below_description_url ); ?>" class="popup">
                        <?php
                        echo easyline_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                          $image_below_id,
                          array( 400, 0 ),
                          array(
                            'alt'      => get_the_title(),
                            'loading'  => 'lazy',
                            'decoding' => 'async',
                          )
                        );
                        ?>
                      </a>
                    </div>
                  <?php } ?>

                    <div class="info-product-content">
                      <div class="select-wrap">
                        <div class="arrow-select">
                          <select name="product_var" id="product_var">
                            <option value=""><?php _e('בחר אפשרות: ', 'easyline') ?></option>
                          </select>
                        </div>
                      </div>
                      <div class="top-line">
                        <?php
                        $product = wc_get_product();
                        $product_attr = $product->get_attribute('pa_נפח');
                        if ($product_attr) { ?>
                          <div class="kg"><?php echo esc_html( $product_attr ); ?></div>
                        <?php } ?>

                        <?php if ($product->is_on_sale()) : ?>
                          <div class="price"><del><?php echo esc_html( $product->get_regular_price() ); ?> ₪</del></div>
                          <span class="price"><?php echo esc_html( $product->get_sale_price() ); ?> ₪</span>
                        <?php else : ?>
                          <div class="price"><?php echo esc_html( $product->get_regular_price() ); ?> ₪</div>
                        <?php endif; ?>

                        <?php show_add_to_cart_form($post->ID, $product->is_in_stock()); ?>

                        <?php if ($show_wishlist_btn) : ?>
                          <div class="two-button">
                            <a href="<?php echo esc_url(add_query_arg('add_to_wishlist', $post->ID)) ?>"
                              rel="nofollow"
                              data-product-id="<?php echo esc_attr( (string) $post->ID ); ?>"
                              data-product-type="<?php echo esc_attr( $product_type ); ?>"
                              class="<?php echo esc_attr( $link_classes ); ?>">
                                <i class="fa fa-star" aria-hidden="true"></i>
                            </a>
                          </div>
                        <?php endif ?>
                      </div>


                      <?php if ($_product->get_sku()){ ?>
                      <div class="sku">
                        <?php _e('מק"ט: ', 'easyline') ?> <?php echo esc_html( $_product->get_sku() ); ?>
                      </div>
                    <?php } ?>
                      <div class="bottom-line">
                        <div class="shiping">
                        <?php echo wp_kses_post( (string) get_field( 'text', $post->ID ) ); ?>
                        </div>
                        <div class="price red">
                          <?php
                            if($_product->stock_status=="outofstock"){
                              echo __('אזל מהמלאי', 'easyline');
                            } else {
                              echo '';
                            }?>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <?php
                $slug = $cat_id[0]->slug;

                $cache_key = 'easyline_related_products_' . md5( $slug . '_' . $post_current );
                $recent_post_ids = get_transient( $cache_key );

                if ( false === $recent_post_ids ) {
                  $params = array(
                    'post_type'              => 'product',
                    'posts_per_page'         => 12,
                    'post__not_in'           => array( $post_current ),
                    'orderby'                => 'menu_order',
                    'order'                  => 'ASC',
                    'fields'                 => 'ids',
                    'no_found_rows'          => true,
                    'update_post_meta_cache' => false,
                    'update_post_term_cache' => false,
                    'tax_query'              => array(
                      array(
                        'taxonomy' => 'product_cat',
                        'field'    => 'slug',
                        'terms'    => $slug
                      )
                    )
                  );
                  $recent_post_ids = get_posts( $params );
                  set_transient( $cache_key, $recent_post_ids, HOUR_IN_SECONDS );
                }

                if ( $recent_post_ids ) {
              ?>

              <div class="content-top">
                  <div class="title-big"><?php _e('מוצרים שיענינו אתכם ', 'easyline') ?></div>
                <div class="slider-shop products">
                  <?php foreach ( $recent_post_ids as $related_product_id ) {
                      $_product = wc_get_product( $related_product_id );
                      if ( ! $_product ) {
                        continue;
                      }
                    ?>
                    <div class="product-item">
                      <a href="<?php echo get_the_permalink( $related_product_id ); ?>" class="product-item-image">
                        <span class="title"><?php echo get_the_title( $related_product_id ); ?><br/>
                          <span class="price-hide"><?php echo $_product->get_regular_price(); ?> ₪</span>
                        </span>
                        <?php
                        echo easyline_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                          (int) get_post_thumbnail_id( $related_product_id ),
                          array( 300, 0 ),
                          array(
                            'alt'      => get_the_title( $related_product_id ),
                            'loading'  => 'lazy',
                            'decoding' => 'async',
                          )
                        );
                        ?>
                      </a>
                      <div class="button-wrap">
                        <a href="<?php echo esc_url( get_the_permalink( $related_product_id ) ); ?>" class="product-btn"><?php echo esc_html__('לפרטים>', 'easyline'); ?></a>

                        <?php $show_wishlist_btn = false; ?>
                        <?php if ($show_wishlist_btn) : ?>
                          <div class="two-button">
                            <a href="<?php echo esc_url( add_query_arg( 'add_to_wishlist', $related_product_id ) )?>" rel="nofollow" data-product-id="<?php echo $related_product_id ?>" data-product-type="<?php echo $product_type?>" class="<?php echo $link_classes ?>" >
                              <i class="fa fa-star" aria-hidden="true"></i>
                            </a>
                          </div>
                        <?php endif ?>

                        <?php show_add_to_cart_form( $related_product_id, $_product->is_in_stock() ); ?>
                      </div>
                    </div>
                  <?php } ?>
                </div>
              </div>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>

<?php get_footer(); ?>

