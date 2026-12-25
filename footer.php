<footer class="site-footer">
	<div class="container site-footer__inner">
		<div>
			<a class="site-branding__text site-branding__text--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo get_template_directory_uri(); ?>/assets/images/gg-arena-logo.png" width="240" alt="GG Arena Logo">
			</a>
			<p class="site-footer__description"><?php esc_html_e( 'Gaming news, esports coverage and guides for the gaming community.', 'gg-arena' ); ?></p>
		</div>
		<div class="site-footer__links">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'footer',
					'container'      => false,
					'menu_class'     => 'footer-menu',
					'fallback_cb'    => false,
				)
			);
			?>
		</div>
	</div>
	<div class="container site-footer__bottom">
		<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> GG ARENA. <?php esc_html_e( 'Demo portfolio project.', 'gg-arena' ); ?></p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
