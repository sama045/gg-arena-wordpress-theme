<?php
/**
 * Not found template.
 *
 * @package GGArena
 */
get_header();
?>
<main id="primary" class="site-main section">
	<div class="container container--narrow error-page">
		<span class="eyebrow">404 / <?php esc_html_e( 'Page not found', 'gg-arena' ); ?></span>
		<h1><?php esc_html_e( 'Looks like you missed the match.', 'gg-arena' ); ?></h1>
		<p><?php esc_html_e( 'The page may have moved or no longer exists. Try searching for another story.', 'gg-arena' ); ?></p>
		<?php get_search_form(); ?>
		<a class="button button--outline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'gg-arena' ); ?></a>
	</div>
</main>
<?php get_footer(); ?>
