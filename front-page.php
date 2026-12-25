<?php
/**
 * Front page template.
 *
 * @package GGArena
 */

get_header();
$featured_query = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 1,
		'post_status'         => 'publish',
		'ignore_sticky_posts' => false,
	)
);
?>
<main id="primary" class="site-main">
	<?php if ( $featured_query->have_posts() ) : ?>
		<?php while ( $featured_query->have_posts() ) : $featured_query->the_post(); ?>
			<section class="hero-section">
				<div class="container">
					<div class="hero-card">
						<div class="hero-card__media">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'gg-arena-hero', array( 'class' => 'hero-card__image' ) ); ?>
							<?php endif; ?>
						</div>
						<div class="hero-card__content">
							<span class="eyebrow"><?php esc_html_e( 'Featured story', 'gg-arena' ); ?></span>
							<?php gg_arena_post_category(); ?>
							<h1 class="hero-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
							<a class="button button--primary" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read the story', 'gg-arena' ); ?> <span aria-hidden="true">→</span></a>
						</div>
					</div>
				</div>
			</section>
		<?php endwhile; ?>
		<?php wp_reset_postdata(); ?>
	<?php else : ?>
		<section class="hero-section">
			<div class="container">
				<div class="hero-card hero-card--empty">
					<div class="hero-card__content">
						<span class="eyebrow"><?php esc_html_e( 'Welcome to GG Arena', 'gg-arena' ); ?></span>
						<h1 class="hero-card__title"><?php esc_html_e( 'Your home for gaming and esports.', 'gg-arena' ); ?></h1>
						<p><?php esc_html_e( 'Publish your first post and it will appear here as the featured story.', 'gg-arena' ); ?></p>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="section section--trending">
		<div class="container">
			<div class="section-heading">
				<div><span class="eyebrow"><?php esc_html_e( 'Stay in the game', 'gg-arena' ); ?></span><h2><?php esc_html_e( 'Latest news', 'gg-arena' ); ?></h2></div>
				<a class="text-link" href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/news/' ) ); ?>"><?php esc_html_e( 'View all news', 'gg-arena' ); ?> <span aria-hidden="true">→</span></a>
			</div>
			<div class="post-grid">
				<?php
				$latest_query = new WP_Query(
					array(
						'post_type'           => 'post',
						'posts_per_page'      => 6,
						'post_status'         => 'publish',
						'ignore_sticky_posts' => true,
						'offset'              => 1,
					)
				);
				if ( $latest_query->have_posts() ) :
					while ( $latest_query->have_posts() ) :
						$latest_query->the_post();
						get_template_part( 'template-parts/content', 'card' );
					endwhile;
					wp_reset_postdata();
				else :
					?>
					<p class="empty-state"><?php esc_html_e( 'Add more published posts to populate the news grid.', 'gg-arena' ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="community-banner">
		<div class="container community-banner__inner">
			<div><span class="eyebrow"><?php esc_html_e( 'Join the community', 'gg-arena' ); ?></span><h2><?php esc_html_e( 'Every match has a story.', 'gg-arena' ); ?></h2><p><?php esc_html_e( 'Gaming culture, competitive moments and stories worth sharing.', 'gg-arena' ); ?></p></div>
			<a class="button button--outline" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About GG Arena', 'gg-arena' ); ?></a>
		</div>
	</section>
	<section class="section section--trending">
		<div class="container">
			<div class="section-heading">
				<div><span class="eyebrow"><?php esc_html_e( 'Worth Playing', 'gg-arena' ); ?></span><h2><?php esc_html_e( 'Featured Games', 'gg-arena' ); ?></h2></div>
				<a class="text-link" href="<?php echo esc_url( home_url( '/games/' ) ); ?>"><?php esc_html_e( 'View all games', 'gg-arena' ); ?> <span aria-hidden="true">→</span></a>
			</div>
			<div class="game-grid">
				<?php
				$latest_query = new WP_Query(
					array(
						'post_type'           => 'game',
						'posts_per_page'      => 6,
						'post_status'         => 'publish',
						'ignore_sticky_posts' => true,
					)
				);
				if ( $latest_query->have_posts() ) :
					while ( $latest_query->have_posts() ) :
						$latest_query->the_post();
						get_template_part( 'template-parts/content', 'game' );
					endwhile;
					wp_reset_postdata();
				else :
					?>
					<p class="empty-state"><?php esc_html_e( 'Add more published posts to populate the game grid.', 'gg-arena' ); ?></p>
				<?php endif; ?>
			</div>
		</div>

	</section>
</main>
<?php get_footer(); ?>
