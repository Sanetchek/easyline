<?php
$logo = get_field( 'logo', 'options' );
$logo_url = is_array( $logo ) && ! empty( $logo['url'] ) ? $logo['url'] : '';
?>
<div class="logo">
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr__( 'Easyline home', 'easyline' ); ?>">
    <?php if ( $logo_url ) : ?>
      <img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr__( 'Easyline logo', 'easyline' ); ?>" />
    <?php else : ?>
      <span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
    <?php endif; ?>
  </a>
</div>