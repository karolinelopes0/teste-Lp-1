<?php
/**
 * Template part for displaying posts
 *
 * @package Home Money
 */

?>
<article <?php post_class( 'card card--post' ); ?>>
    <?php if ( has_post_thumbnail() ) { ?>
        <a href="<?php the_permalink(); ?>" class="card--post__thumb">
            <?php the_post_thumbnail( 'homemoney-thumb' ); ?>
        </a>
    <?php } ?>

    <div class="card--post__body">
        <h3 class="card--post__title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <div class="card--post__meta">
            <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                <?php echo esc_html( get_the_date( get_option( 'date_format' ) ) ); ?>
            </time>
            <span>·</span>
            <span class="author">
                <?php
                if ( get_the_author() ) {
                    echo esc_html( get_the_author() );
                } else {
                    esc_html_e( 'Admin', 'homemoney' );
                }
                ?>
            </span>
        </div>

        <p class="card--post__excerpt"><?php the_excerpt(); ?></p>

        <a href="<?php the_permalink(); ?>" class="btn btn--ghost btn--sm">
            <?php esc_html_e( 'Ler mais', 'homemoney' ); ?> →
        </a>
    </div>
</article>