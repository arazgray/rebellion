<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <a class="sr-only sr-only-focusable" href="#rebellion-content"><?php esc_html_e( 'Skip to content', 'rebellion' ); ?></a>
    <?php $background = esc_url_raw( (string) rebellion_header_background(), array( 'http', 'https' ) ); ?>
    <div class="header<?php echo is_home() ? ' home' : ''; ?>"<?php if ( $background ) : ?> style="<?php echo esc_attr( 'background-image: url("' . str_replace( array( '"', '\\' ), array( '%22', '%5C' ), $background ) . '");' ); ?>"<?php endif; ?>>
        <div class="info container">
            <h1><?php echo esc_html( get_option( 'title' ) ?: get_bloginfo( 'name' ) ); ?></h1>
            <?php if ( is_home() ) : ?>
                <span class="description">
                    <?php echo wp_kses_post( get_option( 'description' ) ?: get_bloginfo( 'description' ) ); ?>
                </span>
                <?php if ( get_option( 'contact' ) ) : ?>
                    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn-contact"><?php esc_html_e( 'Contact Me', 'rebellion' ); ?></a>
                <?php endif; ?>
            <?php elseif ( is_single() ) : ?>
                <h2><?php esc_html_e( 'Articles', 'rebellion' ); ?></h2>
            <?php elseif ( is_search() || is_archive() ) : ?>
                <h2><?php esc_html_e( "Where there's a will, there's a way", 'rebellion' ); ?></h2>
            <?php else : ?>
                <h2 dir="auto"><?php single_post_title(); ?></h2>
            <?php endif; ?>
        </div>
    </div>
    <nav class="navbar navbar-inverse" aria-label="<?php esc_attr_e( 'Navigation Menu', 'rebellion' ); ?>">
      <div class="container container-fluid">
        <div class="navbar-header">
          <button type="button" class="navbar-toggle" aria-controls="resnavbar" aria-expanded="false" aria-label="<?php esc_attr_e( 'Menu', 'rebellion' ); ?>">
            <i class="icon-menu" aria-hidden="true"></i>
          </button>
        </div>
        <div class="collapse navbar-collapse" id="resnavbar">
          <ul class="nav navbar-nav">
            <li class="navitem first<?php echo is_home() ? ' active' : ''; ?>"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><i class="icon-home" aria-hidden="true"></i><span class="sr-only"><?php esc_html_e( 'Home', 'rebellion' ); ?></span></a></li>
            <?php foreach ( rebellion_menu_items( 'top' ) as $item ) : ?>
                <?php $active = is_singular() && (int) $item->object_id === get_queried_object_id(); ?>
                <li class="navitem<?php echo $active ? ' active' : ''; ?>">
                    <a href="<?php echo esc_url( $item->url ); ?>"<?php echo $active ? ' aria-current="page"' : ''; ?>>
                        <?php echo esc_html( $item->title ); ?> <span><?php echo esc_html( $item->description ); ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
           </ul>
        </div>
      </div>
    </nav>
      <div class="content" id="rebellion-content" tabindex="-1">
        <div class="container">
