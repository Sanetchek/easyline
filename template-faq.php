<?php
/**
 * Template Name: FAQ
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
         $faq       = get_field( 'faq_new', $post->ID );
         if ( ! is_array( $faq ) ) {
           $faq = array();
         }
         ?>
         <div class="products-page faq-page" <?php if ( $bg_select === 'bg' && $bg_url ) { ?>style="background-image:url(<?php echo esc_url( $bg_url ); ?>);background-repeat:no-repeat;background-position:left;background-size:cover;" <?php } ?> <?php if ( $bg_select === 'color' ) { ?>style="background:<?php echo esc_attr( (string) get_field( 'color_bg', $post->ID ) ); ?>;" <?php } ?>>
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
             <h1><?php the_title(); ?></h1>
              <div class="faq">
                <div class="faq-list">
                  <?php foreach ($faq as $key => $faq_value) {
                    $panel_id  = 'faq-panel-' . (int) $key;
                    $button_id = 'faq-btn-' . (int) $key;
                    ?>
                  <div class="faq-list-item">
                    <button
                      type="button"
                      class="faq-list-item__title"
                      id="<?php echo esc_attr( $button_id ); ?>"
                      aria-expanded="false"
                      aria-controls="<?php echo esc_attr( $panel_id ); ?>"
                    >
                      <span class="slide-icon" aria-hidden="true">
                        <span class="">+</span>
                        <span class="hide">-</span>
                      </span>
                      <?php echo esc_html( $faq_value['faq_new_title'] ); ?>
                    </button>
                    <div
                      id="<?php echo esc_attr( $panel_id ); ?>"
                      class="faq-list-item__content"
                      hidden
                      role="region"
                      aria-labelledby="<?php echo esc_attr( $button_id ); ?>"
                    >
                      <?php echo wp_kses_post( $faq_value['faq_new_content'] ); ?>
                    </div>
                  </div>
                  <?php } ?>
                </div>
             </div>
           </div>
           <br/>
          <?php
          $image_id = easyline_attachment_id( get_field( 'image', $post->ID ) );
          if ( $image_id > 0 ) {
            ?>
           <div>
           <?php
           echo easyline_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
             $image_id,
             array( 1200, 0 ),
             array(
               'alt'      => get_the_title(),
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
