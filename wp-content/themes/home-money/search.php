<?php
/**
 * The template for displaying search results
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
                    printf(
                        esc_html__( 'Resultados para: %s', 'homemoney' ),
                        '<span>' . esc_html( get_search_query() ) . '</span>'
                    );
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
                else :
                    ?>
                    <div style="grid-column: 1 / -1; text-align: center;">
                        <p><?php esc_html_e( 'Nenhum resultado encontrado.', 'homemoney' ); ?></p>
                    </div>
                <?php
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