<?php
/**
 * The template for displaying the footer
 *
 * @package Home Money
 */

?>
    <footer class="site-footer">
        <div class="container">
            <div class="site-footer__grid">
                <div class="site-footer__col">
                    <h4><?php bloginfo( 'name' ); ?></h4>
                    <p class="site-footer__tagline"><?php bloginfo( 'description' ); ?></p>
                </div>
                <div class="site-footer__col">
                    <h4><?php esc_html_e( 'Menu', 'homemoney' ); ?></h4>
                    <?php
                    wp_nav_menu( array(
                        'theme_location' => 'footer',
                        'container'      => false,
                        'menu_class'     => 'footer-menu',
                        'depth'          => 1,
                    ) );
                    if ( ! has_nav_menu( 'footer' ) ) {
                        echo '<div class="footer-menu">';
                        echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Início', 'homemoney' ) . '</a>';
                        echo '<a href="' . esc_url( home_url( '/blog' ) ) . '">' . esc_html__( 'Blog', 'homemoney' ) . '</a>';
                        echo '<a href="#contact">' . esc_html__( 'Contato', 'homemoney' ) . '</a>';
                        echo '</div>';
                    }
                    ?>
                </div>
                <div class="site-footer__col">
                    <h4><?php esc_html_e( 'Contato', 'homemoney' ); ?></h4>
                    <div class="footer-menu">
                        <span><?php esc_html_e( 'HOME MONEY LTDA', 'homemoney' ); ?></span>
                        <span><?php esc_html_e( 'CNPJ: 00.000.000/0001-00', 'homemoney' ); ?></span>
                        <span><?php esc_html_e( 'São Paulo — SP', 'homemoney' ); ?></span>
                    </div>
                </div>
            </div>
            <div class="site-footer__bottom">
                <p>&copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'Todos os direitos reservados.', 'homemoney' ); ?></p>
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>