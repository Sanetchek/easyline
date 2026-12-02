<?php
/**
 * Template Name: Contact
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
         <div class="products-page contacts-page" <?php if ( $bg_select === 'bg' && $bg_url ) { ?>style="background-image:url(<?php echo esc_url( $bg_url ); ?>);background-repeat:no-repeat;background-position:left;background-size:cover;" <?php } ?> <?php if ( $bg_select === 'color' ) { ?>style="background:<?php echo esc_attr( (string) $color_bg ); ?>;" <?php } ?>>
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
             <div class="row no-margin">
               <div class="col-sm-5 contact-form">
                 <div class="bg-contact">
                   <?php the_post(); the_content(); ?>
                 </div>
               </div>
               <div class="col-sm-7 map-wrap">
                 <div id="map" class="map" role="region" aria-label="<?php echo esc_attr__( 'Company location map', 'easyline' ); ?>"></div>
               </div>
             </div>
             <br/>
             <div class="row no-margin">
               <div class="col-sm-6 adress">
                <div class="bg-contact">
                  <h2><?php esc_html_e( 'שמרו על קשר ', 'easyline' ); ?></h2>
                  <p><strong><?php bloginfo('name') ?></strong></p>
                  <p class="marg_cont"><?php _e('טל: ', 'easyline') ?><a href="tel:046327777"><?php the_field('fax', 'options') ?></a></p>
                  <p><?php _e('דוא”ל: ', 'easyline') ?></span> <span><?php the_field('mail', 'options') ?></p>
                  <p><?php _e('כתובת: ', 'easyline') ?></span> <span><?php the_field('adress', 'options') ?></p>
                </div>
               </div>
               <div class="col-sm-6 social">
                 <div class="bg-contact">
                    <h2><?php esc_html_e( 'חפשו אותנו ברשת ', 'easyline' ); ?></h2>
                    <p><?php esc_html_e( 'נשמח אם תעקבו, תשתפו תפרגנו אנחנו תמיד זמינים בכל פלטפורמה בכל זמן ', 'easyline' ); ?></p>
                    <?php $social = get_field("social", 'options');
                      if($social){
                        foreach ($social as $key => $value) {
                          $social_alt = ! empty( $value['name'] ) ? (string) $value['name'] : ( ! empty( $value['image']['alt'] ) ? (string) $value['image']['alt'] : __( 'Social network', 'easyline' ) );
                          ?>
                          <a href="<?php echo esc_url( $value['link'] ); ?>" class="facebook" aria-label="<?php echo esc_attr( $social_alt ); ?>">
                            <?php
                            echo easyline_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                              easyline_attachment_id( $value['image'] ?? null ),
                              array( 48, 0 ),
                              array(
                                'alt'      => '',
                                'loading'  => 'lazy',
                                'decoding' => 'async',
                              )
                            );
                            ?>
                          </a>
                        <?php } ?>
                    <?php } ?>
                 </div>
               </div>
             </div>
           </div>
           <?php
           $image    = get_field( 'image', 'options' );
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
