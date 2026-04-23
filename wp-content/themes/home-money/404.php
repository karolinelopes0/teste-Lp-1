<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Home Money
 */

get_header(); ?>

<main id="primary" class="site-main">
    <section class="section section--404">
        <div class="container">
            <div style="max-width: 600px; margin: 0 auto; text-align: center;">
                <h1 class="error-404__title">404</h1>
                <h2><?php esc_html_e( 'Página não encontrada', 'homemoney' ); ?></h2>
                <p class="error-404__lead"><?php esc_html_e( 'Desculpe, a página que você procura não existe.', 'homemoney' ); ?></p>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary btn--lg"><?php esc_html_e( 'Voltar ao início', 'homemoney' ); ?> →</a>
            </div>
        </div>
    </section>
</main>

<?php get_footer();