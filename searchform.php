<form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get" id="searchform" class="searchform" role="search"
	aria-label="<?php echo esc_attr__( 'Search Form', 'easyline' ); ?>">
	<button type="submit" aria-label="<?php echo esc_attr__( 'Submit search', 'easyline' ); ?>">
		<span class="screen-reader-text"><?php esc_html_e( 'Submit search', 'easyline' ); ?></span>
		<img src="<?php echo esc_url( get_template_directory_uri() ); ?>/img/search.svg" alt="" />
	</button>
	<label class="screen-reader-text" for="s"><?php esc_html_e( 'Search', 'easyline' ); ?></label>
	<input type="search" id="s" name="s" placeholder="<?php echo esc_attr__( 'Search...', 'easyline' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>" />
</form>
