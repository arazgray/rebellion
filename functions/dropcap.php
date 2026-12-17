<?php
function rebellion_dropcap( $content ) {
    $markup = new WP_HTML_Tag_Processor( $content );
    while ( $markup->next_tag( 'P' ) ) {
        if ( null === $markup->get_attribute( 'dir' ) ) {
            $markup->set_attribute( 'dir', 'auto' );
        }
    }
    $content = $markup->get_updated_html();
    if ( ! is_main_query() || ! in_the_loop() || ( ! is_single() && ! is_home() ) ) {
        return $content;
    }
    return preg_replace_callback(
        '/^(\s*<p\b[^>]*>)(\p{L}\p{M}*)/u',
        static function ( $match ) {
            // A floated initial breaks the joining and reading order of Arabic-script words.
            if ( rebellion_is_rtl( $match[2] ) ) {
                return $match[0];
            }
            return '<span class="firstletter" dir="ltr">' . esc_html( $match[2] ) . '</span>' . $match[1];
        },
        $content,
        1
    ) ?? $content;
}
add_filter( 'the_content', 'rebellion_dropcap', 20 );
