<?php
if ( post_password_required() ) {
    return;
}
?>
<div id="comments">
    <?php if ( have_comments() ) : ?>
        <?php wp_list_comments( array(
            'style'       => 'div',
            'type'        => 'comment',
            'avatar_size' => 0,
            'callback'    => 'rebellion_comment',
        ) ); ?>
        <?php the_comments_pagination(); ?>
    <?php endif; ?>

    <?php
    $commenter = wp_get_current_commenter();
    $required = get_option( 'require_name_email' ) ? ' required' : '';
    comment_form( array(
        'title_reply'          => '',
        'label_submit'         => __( 'Submit Comment', 'rebellion' ),
        'comment_notes_before' => '',
        'comment_notes_after' => '',
        'class_form'          => 'comment-form leave-comment',
        'comment_field'       => sprintf(
            '<textarea required id="comment" class="textarea" name="comment" placeholder="%1$s" aria-label="%1$s" dir="auto"></textarea>',
            esc_attr__( 'What do you think about this?', 'rebellion' )
        ),
        'fields'              => array(
            'author' => sprintf(
                '<div class="inputs"><input class="textbox" id="author" name="author" type="text" value="%1$s" placeholder="%2$s" aria-label="%2$s" autocomplete="name"%3$s>',
                esc_attr( $commenter['comment_author'] ),
                esc_attr__( 'Your Name', 'rebellion' ),
                $required
            ),
            'email'  => sprintf(
                '<br><input class="textbox" type="email" id="email" name="email" value="%1$s" placeholder="%2$s" aria-label="%2$s" autocomplete="email"%3$s></div>',
                esc_attr( $commenter['comment_author_email'] ),
                esc_attr__( 'Your Email', 'rebellion' ),
                $required
            ),
        ),
    ) );
    ?>
</div>
