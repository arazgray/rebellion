<?php
function rebellion_word_count() {
    $stats = get_transient( 'rebellion_word_count' );
    if ( false === $stats ) {
        $posts = get_posts( array(
            'numberposts'            => -1,
            'orderby'                => 'date',
            'order'                  => 'ASC',
            'has_password'           => false,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ) );
        $stats = array( 'words' => 0, 'since' => $posts ? get_the_date( 'Y', $posts[0] ) : '' );
        foreach ( $posts as $post ) {
            $content = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
            $stats['words'] += preg_match_all( '/[\p{L}\p{N}][\p{L}\p{M}\p{N}\x{200C}’\x{27}-]*/u', $content );
        }
        set_transient( 'rebellion_word_count', $stats, DAY_IN_SECONDS );
    }
    if ( '' === $stats['since'] ) {
        return '';
    }
    /* translators: 1: Number of words, 2: Year of the first post. */
    return sprintf( _n( '%1$s word since %2$s.', '%1$s words since %2$s.', $stats['words'], 'rebellion' ), number_format_i18n( $stats['words'] ), $stats['since'] );
}

function rebellion_clear_word_count() {
    delete_transient( 'rebellion_word_count' );
}
add_action( 'save_post_post', 'rebellion_clear_word_count' );
add_action( 'deleted_post', 'rebellion_clear_word_count' );
