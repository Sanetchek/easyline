<?php
$logo    = get_field( 'logo', 'options' );
$logo_id = easyline_attachment_id( $logo );
?>
<div class="logo">
  <a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr__( 'Easyline home', 'easyline' ); ?>">
    <?php if ( $logo_id > 0 ) : ?>
      <?php
		echo easyline_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			$logo_id,
			array( 257, 0 ),
			array(
				'alt'      => __( 'Easyline logo', 'easyline' ),
				'loading'  => 'eager',
				'decoding' => 'async',
			)
		);
		?>
    <?php else : ?>
      <span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
    <?php endif; ?>
  </a>
</div>
