<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'rebellion' ); ?></a>
<header class="hero<?php echo is_front_page() ? ' hero-home' : ''; ?>">
	<div class="shell hero-info">
		<?php the_custom_logo(); ?>
		<?php if ( is_front_page() && is_home() ) : ?>
			<h1 class="site-name"><?php bloginfo( 'name' ); ?></h1>
		<?php else : ?>
			<p class="site-name"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a></p>
		<?php endif; ?>
		<?php if ( is_front_page() ) : ?>
			<p class="site-description" dir="auto"><?php bloginfo( 'description' ); ?></p>
			<?php
			$contact = get_page_by_path( 'contact' );
			if ( $contact && 'publish' === $contact->post_status ) :
				?>
				<a class="button" href="<?php echo esc_url( get_permalink( $contact ) ); ?>"><?php esc_html_e( 'Contact me', 'rebellion' ); ?></a>
			<?php endif; ?>
		<?php endif; ?>
	</div>
	<nav class="site-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'rebellion' ); ?>">
		<div class="shell">
			<a class="home-link" href="<?php echo esc_url( home_url( '/' ) ); ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>>
				<svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 3 2 12h3v9h5v-6h4v6h5v-9h3z"/></svg>
				<span class="screen-reader-text"><?php esc_html_e( 'Home', 'rebellion' ); ?></span>
			</a>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => has_nav_menu( 'primary' ) ? 'primary' : 'top',
					'container'      => false,
					'depth'          => 2,
				)
			);
			?>
		</div>
	</nav>
</header>
