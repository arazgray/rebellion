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
            $letters = array(
                'ا' => 'الف', 'ج' => 'جیم', 'د' => 'دال', 'ذ' => 'ذال', 'س' => 'سین',
                'ش' => 'شین', 'ص' => 'صاد', 'ض' => 'ضاد', 'ط' => 'طا', 'ظ' => 'ظا',
                'ع' => 'عین', 'غ' => 'غین', 'ف' => 'فا', 'ق' => 'قاف', 'گ' => 'گاف',
                'ل' => 'لام', 'م' => 'میم', 'ن' => 'نون', 'و' => 'واو',
            );
            $letter = $match[2];
            $rtl = rebellion_is_rtl( $letter );
            $cap = '<span class="firstletter"' . ( $rtl ? ' aria-hidden="true"' : '' ) . '>' . esc_html( $letters[ $letter ] ?? $letter ) . '</span>';
            return $rtl ? $cap . $match[0] : $cap . $match[1];
        },
        $content,
        1
    ) ?? $content;
}
add_filter( 'the_content', 'rebellion_dropcap', 20 );
