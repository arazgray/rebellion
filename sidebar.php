<aside class="sidebar" aria-label="<?php esc_attr_e( 'Sidebar', 'rebellion' ); ?>">
	<section class="subscribe">
		<h2><a href="<?php echo esc_url( get_feed_link() ); ?>"><?php esc_html_e( 'RSS feed', 'rebellion' ); ?></a></h2>
		<p><?php esc_html_e( 'Follow new posts in your feed reader.', 'rebellion' ); ?></p>
	</section>
	<?php if ( ! dynamic_sidebar( 'sidebar' ) ) : ?>
		<?php get_search_form(); ?>
	<?php endif; ?>
</aside>
