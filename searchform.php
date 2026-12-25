<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="gg-arena-search"><?php esc_html_e( 'Search for:', 'gg-arena' ); ?></label>
	<input id="gg-arena-search" type="search" class="search-field" placeholder="<?php echo esc_attr_x( 'Search news, games...', 'placeholder', 'gg-arena' ); ?>" value="<?php echo get_search_query(); ?>" name="s">
	<button type="submit" class="button button--primary"><?php esc_html_e( 'Search', 'gg-arena' ); ?></button>
</form>
