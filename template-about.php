<?php
/**
 * Template Name: About
 */
 get_header();
 ?>
 <main id="main" class="content-page" tabindex="-1">
   <div class="container">
      <div class="row">
        <?php get_sidebar(); ?>
        <div class="col-md-10 col-xs-12">
          <?php
          $bg_select = get_field( 'bg_select', $post->ID );
          $bg        = get_field( 'bg', $post->ID );
          $bg_src    = easyline_image_src( easyline_attachment_id( $bg ), array( 1600, 0 ) );
          $bg_url    = is_array( $bg_src ) ? $bg_src[0] : '';
          $color_bg  = get_field( 'color_bg', $post->ID );
          ?>
          <div class="about-page" <?php if ( $bg_select === 'bg' && $bg_url ) { ?>style="background-image:url(<?php echo esc_url( $bg_url ); ?>);background-repeat:no-repeat;background-position:left;background-size:cover;" <?php } ?> <?php if ( $bg_select === 'color' ) { ?>style="background:<?php echo esc_attr( (string) $color_bg ); ?>;" <?php } ?>>
            <div class="row">
              <section class="breadcrumbs">
                  <ul class="list-unstyled breadcrumbs__list" itemscope="" itemtype="http://schema.org/BreadcrumbList">
                    <li class="breadcrumbs__item" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
                      <a href="<?php echo esc_url( home_url() ); ?>" class="breadcrumbs__link" itemscope="" itemtype="http://schema.org/Thing" itemprop="item">
                        <span class="breadcrumbs__name" itemprop="name"><?php echo esc_html( get_the_title(2) ); ?></span>
                      </a>
                      &gt;
                    </li>
                    <li class="current breadcrumbs__item">
                      <span><?php the_title(); ?></span>
                    </li>
                  </ul><!-- .breadcrumbs -->
            </section>
              <div class="col-md-7">
                <?php the_post(); the_content(); ?>
              </div>
            </div>
            <?php
            $image    = get_field( 'image', $post->ID );
            $image_id = easyline_attachment_id( $image );
            if ( $image_id > 0 ) {
              $image_alt = is_array( $image ) && ! empty( $image['alt'] ) ? (string) $image['alt'] : get_the_title();
              ?>
            <div>
              <?php
              echo easyline_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                $image_id,
                array( 1200, 0 ),
                array(
                  'alt'      => $image_alt,
                  'loading'  => 'lazy',
                  'decoding' => 'async',
                )
              );
              ?>
            </div>
            <?php } ?>
          </div>
        </div>
     </div>
   </div>
 </main>
<?php get_footer(); ?>
