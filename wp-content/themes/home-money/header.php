<?php
/**
 * The header for our theme
 *
 * @package Home Money
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header class="site-header">
        <div class="site-header__inner container">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="site-logo">
                <div class="logo-dots">
                    <span></span>
                    <span></span>
                </div>
                <span class="logo-text"><?php bloginfo( 'name' ); ?></span>
            </a>

            <button class="menu-toggle" aria-controls="primary-navigation" aria-expanded="false">
                <span class="menu-toggle__bar"></span>
                <span class="menu-toggle__bar"></span>
                <span class="menu-toggle__bar"></span>
            </button>

            <nav class="primary-navigation" id="primary-navigation">
                <?php
                wp_nav_menu( array(
                    'theme_location' => 'primary',
                    'menu_id'        => 'primary-menu',
                    'container'      => false,
                    'menu_class'     => 'primary-menu',
                    'fallback_cb'    => 'homemoney_default_menu',
                    'depth'          => 2,
                ) );
                ?>
            </nav>

            <a href="#contact" class="btn btn--cta btn--sm"><?php esc_html_e( 'Contato', 'homemoney' ); ?></a>
        </div>
    </header>

    <?php
    if ( ! function_exists( 'homemoney_default_menu' ) ) {
        function homemoney_default_menu() {
            echo '<nav class="primary-menu">';
            echo '<a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Início', 'homemoney' ) . '</a>';
            echo '<a href="' . esc_url( home_url( '/blog' ) ) . '">' . esc_html__( 'Blog', 'homemoney' ) . '</a>';
            echo '<a href="#contact">' . esc_html__( 'Contato', 'homemoney' ) . '</a>';
            echo '</nav>';
        }
    }
    ?>