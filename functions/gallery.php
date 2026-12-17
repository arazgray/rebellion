<?php
/**
 * Preserve the original NeoGallery markup without changing global media sizes.
 */
function rebellion_gallery( $output, $attrs ) {
    if ( '' !== $output || empty( $attrs['ids'] ) || is_feed() ) {
        return $output;
    }
    $images = get_posts( array(
        'include'        => wp_parse_id_list( $attrs['ids'] ),
        'post_type'      => 'attachment',
        'post_status'    => 'inherit',
        'post_mime_type' => 'image',
        'orderby'        => 'rand' === ( $attrs['orderby'] ?? '' ) ? 'rand' : 'post__in',
    ) );
    if ( ! $images ) {
        return $output;
    }
    ob_start();
    ?>
    <div class="gallery clearfix">
        <?php foreach ( $images as $image ) : ?>
            <a href="<?php echo esc_url( get_attachment_link( $image->ID ) ); ?>">
                <div class="gallery-item"><?php echo wp_get_attachment_image( $image->ID, 'rebellion-gallery' ); ?></div>
                <?php if ( $image->post_excerpt ) : ?>
                    <span><?php echo esc_html( $image->post_excerpt ); ?></span>
                <?php endif; ?>
            </a>
        <?php endforeach; ?>
    </div>
    <?php
    return ob_get_clean();
}
add_filter( 'post_gallery', 'rebellion_gallery', 10, 2 );
