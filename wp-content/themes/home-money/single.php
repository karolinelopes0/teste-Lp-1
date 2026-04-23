<?php
/**
 * The template for displaying single posts
 *
 * @package Home Money
 */

get_header(); ?>

<main id="primary" class="site-main">
    <article <?php post_class(); ?>>
        <section class="single-post__header">
            <div class="container container--narrow">
                <div class="breadcrumbs">
                    <a href="<?php echo esc_url( home_url( '/blog' ) ); ?>"><?php esc_html_e( 'Blog', 'homemoney' ); ?></a>
                    <span>&nbsp;/&nbsp;</span>
                    <span><?php the_title(); ?></span>
                </div>
                <h1 class="single-post__title"><?php the_title(); ?></h1>
                <div class="single-post__meta">
                    <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                        <?php echo esc_html( get_the_date( get_option( 'date_format' ) ) ); ?>
                    </time>
                    <span>&nbsp;·&nbsp;</span>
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
            </div>
        </section>

        <?php if ( has_post_thumbnail() ) { ?>
            <figure class="single-post__thumb">
                <?php the_post_thumbnail( 'homemoney-wide' ); ?>
            </figure>
        <?php } ?>

        <div class="container container--narrow">
            <div class="single-post__content">
                <?php the_content(); ?>
            </div>

            <div class="single-post__footer">
                <div class="tags">
                    <?php the_tags( '', ' ', '' ); ?>
                </div>
            </div>
        </div>
    </article>

    <?php
    if ( comments_open() || get_comments_number() ) {
        comments_template();
    }
    ?>
</main>

<?php get_footer();