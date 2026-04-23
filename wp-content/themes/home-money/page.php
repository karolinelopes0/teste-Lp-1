<?php
/**
 * The template for displaying pages
 *
 * @package Home Money
 */

get_header(); ?>

<main id="primary" class="site-main">
    <section class="hero section section--hero">
        <div class="container">
            <div class="hero__bg"></div>
            <div class="hero__inner">
                <h1 class="hero__title"><?php the_title(); ?></h1>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container container--narrow">
            <?php
            while ( have_posts() ) :
                the_post();
                ?>
                <div class="page__content">
                    <?php the_content(); ?>
                </div>
            <?php
            endwhile;
            ?>
        </div>
    </section>
</main>

<?php get_footer();