<?php
/**
 * The template for displaying comments
 *
 * @package Home Money
 */

if ( post_password_required() ) {
    return;
}
?>

<div class="comments-area">
    <?php
    if ( have_comments() ) {
        ?>
        <h2 class="comments-title">
            <?php
            $comment_count = get_comments_number();
            if ( 1 === $comment_count ) {
                echo esc_html_e( '1 comentário', 'homemoney' );
            } else {
                printf( esc_html__( '%s comentários', 'homemoney' ), number_format_i18n( $comment_count ) );
            }
            ?>
        </h2>

        <ol class="comment-list">
            <?php
            wp_list_comments( array(
                'type'              => 'all',
                'style'             => 'ol',
                'short_ping'        => true,
                'avatar_size'       => 48,
                'callback'          => 'homemoney_comment_callback',
            ) );
            ?>
        </ol>

        <?php
        the_comments_pagination( array(
            'prev_text' => '← ' . __( 'Comentários anteriores', 'homemoney' ),
            'next_text' => __( 'Próximos comentários', 'homemoney' ) . ' →',
        ) );
    }

    if ( comments_open() ) {
        comment_form( array(
            'class_form'         => 'comment-form',
            'title_reply_before' => '<h3 id="reply-title" class="comment-reply-title">',
            'title_reply_after'  => '</h3>',
            'label_submit'       => __( 'Publicar comentário', 'homemoney' ),
            'class_submit'       => 'btn btn--primary',
            'comment_notes_before' => '',
        ) );
    }
    ?>
</div>

<?php
if ( ! function_exists( 'homemoney_comment_callback' ) ) {
    function homemoney_comment_callback( $comment, $args, $depth ) {
        ?>
        <li id="comment-<?php comment_ID(); ?>" <?php comment_class( 'comment-body' ); ?>>
            <article>
                <div class="comment-author">
                    <?php echo get_avatar( $comment, 48 ); ?>
                    <div>
                        <strong><?php comment_author(); ?></strong>
                    </div>
                </div>
                <div class="comment-meta">
                    <a href="<?php echo esc_url( get_comment_link( $comment->comment_ID ) ); ?>">
                        <?php echo esc_html( get_comment_date( get_option( 'date_format' ) ) ); ?>
                    </a>
                </div>
                <div class="comment-text">
                    <?php comment_text(); ?>
                </div>
                <?php
                comment_reply_link( array_merge( $args, array(
                    'depth'      => $depth,
                    'max_depth'  => $args['max_depth'],
                    'reply_text' => __( 'Responder', 'homemoney' ),
                ) ) );
                ?>
            </article>
        <?php
    }
}