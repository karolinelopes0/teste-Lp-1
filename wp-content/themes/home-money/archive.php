<?php
/**
 * The template for displaying archive pages
 *
 * @package Home Money
 */

get_header(); ?>

<main id="primary" class="site-main">
    <section class="hero section section--hero">
        <div class="container">
            <div class="hero__bg"></div>
            <div class="hero__inner">
                <h1 class="hero__title">
                    <?php
                    if ( is_category() ) {
                        single_cat_title();
                    } elseif ( is_tag() ) {
                        single_tag_title();
                    } elseif ( is_author() ) {
                        the_archive_title();
                    } else {
                        esc_html_e( 'Artigos', 'homemoney' );
                    }
                    ?>
                </h1>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="post-list">
                <?php
                if ( have_posts() ) :
                    while ( have_posts() ) :
                        the_post();
                        get_template_part( 'template-parts/content' );
                    endwhile;
                endif;
                ?>
            </div>
            <?php
            the_posts_pagination( array(
                'prev_text' => '← ' . __( 'Anteriores', 'homemoney' ),
                'next_text' => __( 'Próximos', 'homemoney' ) . ' →',
            ) );
            ?>
        </div>
    </section>
</main>

<?php get_footer();