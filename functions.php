<?php
defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/functions/theme-language.php';
Araz_Gray_Theme_Language::register( 'rebellion', __DIR__, 'rebellion_header' );

foreach ( array( 'gallery', 'dropcap', 'lastupdate', 'tortl', 'status', 'rss', 'options' ) as $file ) {
    require get_template_directory() . '/functions/' . $file . '.php';
}

function rebellion_setup() {
    load_theme_textdomain( 'rebellion', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'responsive-embeds' );
    add_image_size( 'rebellion-gallery', 360, 360, true );
    register_nav_menus( array(
        'top'    => __( 'Navigation Menu', 'rebellion' ),
        'bottom' => __( 'Footer Menu', 'rebellion' ),
    ) );
}
add_action( 'after_setup_theme', 'rebellion_setup' );

function rebellion_assets() {
    $version = wp_get_theme( get_template() )->get( 'Version' );
    wp_enqueue_style( 'rebellion', get_template_directory_uri() . '/style.css', array(), $version );
    wp_enqueue_style( 'rebellion-layout', get_template_directory_uri() . '/assets/css/layout.css', array( 'rebellion' ), $version );
    if ( is_child_theme() ) {
        wp_enqueue_style( 'rebellion-child', get_stylesheet_uri(), array( 'rebellion-layout' ), wp_get_theme()->get( 'Version' ) );
    }
    wp_enqueue_script( 'rebellion-navigation', get_theme_file_uri( 'assets/js/navigation.js' ), array(), $version, true );
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'rebellion_assets' );

function rebellion_sidebar() {
    register_sidebar( array(
        'name'          => __( 'Sidebar', 'rebellion' ),
        'id'            => 'sidebar',
        'before_widget' => '<div id="%1$s" class="item %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3>',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'rebellion_sidebar' );

function rebellion_menu_items( $location ) {
    $id = get_nav_menu_locations()[ $location ] ?? 0;
    return $id ? ( wp_get_nav_menu_items( $id ) ?: array() ) : array();
}

function rebellion_header_background() {
    return get_option( 'background', get_theme_file_uri( 'assets/img/lamp.jpg' ) );
}

function rebellion_is_rtl( $text ) {
    preg_match( '/\p{L}/u', wp_strip_all_tags( $text ), $first );
    return isset( $first[0] ) && 1 === preg_match( '/[\p{Arabic}\p{Hebrew}]/u', $first[0] );
}

function rebellion_continue_label() {
    return '<span class="btn">' . esc_html__( 'Read full article', 'rebellion' ) . '</span>';
}

function rebellion_post_details( $link_date = false ) {
    $location = get_post_meta( get_the_ID(), 'Location', true );
    $locale = determine_locale();
    $date = 'fa_IR' === $locale
        ? rebellion_persian_date( get_post_time( 'l,j,m,Y' ) )
        : get_the_date( 'en_US' === $locale ? 'l, M jS, Y' : 'l, j F Y' );
    ?>
    <div class="meta">
        <span class="author"><?php echo esc_html( get_the_author() ); ?></span><br>
        <?php if ( $link_date ) : ?><a href="<?php the_permalink(); ?>"><?php endif; ?>
        <time class="date" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( $date ); ?></time>
        <?php if ( $link_date ) : ?></a><?php endif; ?>
        <?php if ( is_string( $location ) && '' !== $location ) : ?>
            <span class="location"><?php echo esc_html( $location ); ?>.</span>
        <?php endif; ?>
    </div>
    <?php
}

function rebellion_featured_image( $link = true ) {
    if ( ! has_post_thumbnail() || post_password_required() ) {
        return;
    }
    ?>
    <?php if ( $link ) : ?><a href="<?php the_permalink(); ?>" title="<?php the_title_attribute(); ?>"><?php endif; ?>
    <?php the_post_thumbnail(); ?>
    <?php if ( $link ) : ?></a><?php endif; ?>
    <?php if ( get_the_post_thumbnail_caption() ) : ?>
        <i class="caption"><?php echo esc_html( get_the_post_thumbnail_caption() ); ?></i>
    <?php endif; ?>
    <?php
}

function rebellion_comment( $comment, $args, $depth ) {
    ?>
    <div <?php comment_class( 'commentitem', $comment ); ?> id="comment-<?php comment_ID(); ?>">
        <span class="author" dir="auto"><?php echo esc_html( get_comment_author( $comment ) ); ?>:</span>
        <div dir="auto">
            <?php comment_text( $comment ); ?>
            <?php if ( '0' === $comment->comment_approved ) : ?>
                <i><?php esc_html_e( 'Your comment is awaiting moderation', 'rebellion' ); ?></i>
            <?php endif; ?>
            <?php comment_reply_link( array_merge( $args, array( 'depth' => $depth, 'max_depth' => $args['max_depth'] ) ), $comment ); ?>
        </div>
    <?php
}

function rebellion_meta() {
    if ( ! has_site_icon() ) {
        printf( '<link rel="icon" href="%s" type="image/x-icon">' . "\n", esc_url( get_theme_file_uri( 'assets/img/icon.ico' ) ) );
    }

    if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' )
        || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' ) ) {
        return;
    }
    $description = '';
    if ( is_home() || is_front_page() ) {
        $description = get_option( 'description' ) ?: get_bloginfo( 'description' );
    } elseif ( is_singular() ) {
        $post = get_queried_object();
        if ( $post instanceof WP_Post && 'publish' === $post->post_status && '' === $post->post_password ) {
            $description = get_the_excerpt( $post );
        }
    } elseif ( is_category() || is_tag() ) {
        $description = term_description();
    }
    $description = apply_filters( 'rebellion_meta_description', wp_trim_words( strip_shortcodes( $description ), 28 ) );
    if ( is_string( $description ) && '' !== trim( $description ) ) {
        printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
    }
}
add_action( 'wp_head', 'rebellion_meta', 5 );
