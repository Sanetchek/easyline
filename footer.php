  <footer class="footer">
    <div class="container">
      <div class="row">
        <div class="col-md-2"></div>
        <div class="col-md-10">
          <div class="footer-top">
            <div class="row">
              <div class="col-md-3 col-sm-3 col-xs-6">
                <form action="#" method="post" class="question" id="question"
                  aria-label="<?php echo esc_attr__( 'Inquiry and questions form', 'easyline' ); ?>">
                  <div class="question__title"><?php echo esc_html__( 'נשמח לפניות ושאלות ', 'easyline' ); ?></div>
                  <div class="input-wrap">
                    <label class="screen-reader-text" for="name_user"><?php esc_html_e( 'Full name (required)', 'easyline' ); ?></label>
                    <input type="text" name="name_user" id="name_user"
                      placeholder="<?php echo esc_attr__( 'שם מלא (שדה חובה)', 'easyline' ); ?>" required autocomplete="name" />
                  </div>
                  <div class="input-wrap">
                    <label class="screen-reader-text" for="phone_user"><?php esc_html_e( 'Phone (required)', 'easyline' ); ?></label>
                    <input type="text" name="phone_user" id="phone_user" inputmode="tel" autocomplete="tel"
                      placeholder="<?php echo esc_attr__( 'טלפון (שדה חובה)', 'easyline' ); ?>" required />
                  </div>
                  <div class="input-wrap">
                    <input type="submit" class="submit" value="<?php echo esc_attr__( 'שלח ', 'easyline' ); ?>">
                  </div>
                  <div class="thanks" role="status" aria-live="polite">
                    <?php esc_html_e( 'שלח ', 'easyline' ); ?>
                  </div>
                </form>
              </div>
              <div class="col-md-3 col-sm-3 col-xs-6">
                <nav aria-label="<?php echo esc_attr__( 'Footer menu 1', 'easyline' ); ?>">
                <?php $arg2 = array(  'echo' => false,
                  'container'  => false,
                  'theme_location' => 'primary2',
                  'menu_class' => false,
                  'items_wrap' => '<ul id="%1$s" class="footer-menu">%3$s</ul>',
                  // 'depth' => 1,
                  // 'fallback_cb' => 'fallbackmenu'
                )  ?>
                <?php echo preg_replace(array( '<ul>', '/menu-item /U'), array('ul class=footer-menu','menu-wrap-top__item '), wp_nav_menu( $arg2));  ?>
                </nav>
                <div class="social-footer">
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
              <div class="col-md-3 col-sm-3 col-xs-6">
                <nav aria-label="<?php echo esc_attr__( 'Footer menu 2', 'easyline' ); ?>">
                <ul class="footer-menu">
                  <?php $arg = array(  'echo' => false,
                    'container' => false,
                    'theme_location' => 'primary3',
                    'menu_class'=>false,
                    'items_wrap' => '%3$s',
                    // 'depth' => 1,
                    // 'fallback_cb'=> 'fallbackmenu'
                  )  ?>
                  <?php echo preg_replace(array( '<ul>', '/menu-item /U'), array('ul class=footer-menu','menu-wrap-top__item '), wp_nav_menu( $arg)); ?>
                </ul>
                </nav>
              </div>
              <div class="col-md-3 col-sm-3 col-xs-6">
                <nav aria-label="<?php echo esc_attr__( 'Footer menu 3', 'easyline' ); ?>">
                <ul class="footer-menu">
                  <?php  $arg3 = array(  'echo' => false,
                    'container'  => false ,
                    'theme_location' => 'primary4',
                    'menu_class'=>false,
                    'items_wrap' => '%3$s',
                    // 'depth'           => 1,
                    // 'fallback_cb'=> 'fallbackmenu'
                  ) ?>
                  <?php echo preg_replace(array( '<ul>', '/menu-item /U'), array('ul class=footer-menu','menu-wrap-top__item '), wp_nav_menu( $arg3)); ?>
                </ul>
                </nav>
              </div>
            </div>
          </div>
          <div class="footer-bottom">
            <ul class="phones">
              <?php
              $footer_phone = (string) get_field( 'phone', 'options' );
              $footer_mail  = (string) get_field( 'mail', 'options' );
              $footer_addr  = (string) get_field( 'adress', 'options' );
              ?>
              <li><a href="tel:<?php echo esc_attr( str_replace( '-', '', $footer_phone ) ); ?>">
                  <?php esc_html_e( 'טל ', 'easyline' ); ?> <?php echo esc_html( $footer_phone ); ?></a></li>
            </ul>
            <div class="adress"><?php echo esc_html( $footer_addr ); ?></div>
            <a href="<?php echo esc_url( 'mailto:' . $footer_mail ); ?>"
              class="mail"><?php echo esc_html( $footer_mail ); ?></a>
            <div class="privacy"><?php echo esc_html__( 'ט.ל.ח    התמונות להמחשה בלבד ', 'easyline' ); ?></div>
            <div class="copyright"><?php echo esc_html__( 'כל הזכויות שמורות לאיזיליין© ', 'easyline' ); ?></div>
            <div class="logo-footer">
              <?php
              $footer_logo    = get_field( 'logo-footer', 'options' );
              $footer_logo_id = easyline_attachment_id( $footer_logo );
              if ( ! is_front_page() ) {
                ?>
              <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                <?php } ?>
                <?php if ( $footer_logo_id > 0 ) : ?>
                <?php
				echo easyline_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					$footer_logo_id,
					array( 64, 0 ),
					array(
						'alt'      => __( 'Easyline logo', 'easyline' ),
						'loading'  => 'lazy',
						'decoding' => 'async',
					)
				);
				?>
                <?php endif; ?>
                <?php if ( ! is_front_page() ) { ?>
              </a>
              <?php } ?>
            </div>
            <div class="build">
              Built By <a href="http://webeffect.co.il/">Webeffect</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </footer>

  <div class="mfp-hide">
    <div
      class="thanks-popup"
      id="thanks"
      role="dialog"
      aria-modal="true"
      aria-labelledby="thanks-title"
    >
      <div class="thanks__title" id="thanks-title">
        <?php echo esc_html__( 'המוצר נוסף בהצלחה לעגלת הקניות ', 'easyline' ); ?>
      </div>
      <div class="btn-wrap">
        <button type="button" class="product-btn close-popup"><?php esc_html_e( 'המשך בקניות ', 'easyline' ); ?></button>
        <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'cart' ) ) ); ?>" class="product-btn">
          <?php esc_html_e( 'עבור אל סל הקניות ', 'easyline' ); ?>
        </a>
      </div>
    </div>
  </div>

  <div class="mfp-hide">
    <div
      class="thanks-popup"
      id="thanks_wishlist"
      role="dialog"
      aria-modal="true"
      aria-labelledby="thanks-wishlist-title"
    >
      <div class="thanks__title" id="thanks-wishlist-title">
        <?php esc_html_e( 'המוצר נוסף בהצלחה לרשימת המשאלות ', 'easyline' ); ?>
      </div>
      <div class="btn-wrap">
        <button type="button" class="product-btn close-popup"><?php esc_html_e( 'המשך בקניות ', 'easyline' ); ?></button>
        <a href="<?php echo esc_url( get_permalink( 125 ) ); ?>"
          class="product-btn"><?php esc_html_e( 'עבור לרשימת משאלות ', 'easyline' ); ?></a>
      </div>
    </div>
  </div>
  <!-- END out-->

  <?php wp_footer(); ?>
  </body>

  </html>