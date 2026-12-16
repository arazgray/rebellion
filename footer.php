<footer class="shell site-footer">
	<?php if ( has_nav_menu( 'bottom' ) ) : ?>
		<nav aria-label="<?php esc_attr_e( 'Footer navigation', 'rebellion' ); ?>">
			<?php wp_nav_menu( array( 'theme_location' => 'bottom', 'container' => false, 'depth' => 1 ) ); ?>
		</nav>
	<?php endif; ?>
	<p>
		<img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/nazar-amulet.png' ) ); ?>" alt="" width="36" height="36" loading="lazy">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
	</p>
</footer>
<?php wp_footer(); ?>
</body>
</html>
