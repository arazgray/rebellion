<?php


function rebellion_feed_thumbnail( $content ) {
    if ( has_post_thumbnail() && ! post_password_required() ) {
        $content .= '<div>' . get_the_post_thumbnail( get_the_ID(), 'medium', array( 'style' => 'margin-bottom: 15px;' ) ) . '</div>';
    }
    return $content;
}
add_filter( 'the_excerpt_rss', 'rebellion_feed_thumbnail' );
add_filter( 'the_content_feed', 'rebellion_feed_thumbnail' );
