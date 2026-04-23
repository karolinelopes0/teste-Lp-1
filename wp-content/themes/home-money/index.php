<?php
/**
 * The main template file
 *
 * @package Home Money
 */

get_header(); ?>

<main id="primary" class="site-main">

    <?php if ( is_home() && ! is_front_page() ) { ?>
        <section class="hero section section--hero">
            <div class="container">
                <div class="hero__bg"></div>
                <div class="hero__inner">
                    <p class="eyebrow"><?php esc_html_e( 'Blog', 'homemoney' ); ?></p>
                    <h1 class="hero__title"><?php esc_html_e( 'Artigos e Insights', 'homemoney' ); ?></h1>
                    <p class="hero__lead"><?php esc_html_e( 'Dicas, tendências e conhecimento sobre saúde corporativa', 'homemoney' ); ?></p>
                </div>
            </div>
        </section>
    <?php } else { ?>
        <section class="hero section section--hero">
            <div class="container">
                <div class="hero__bg"></div>
                <div class="hero__inner">
                    <p class="eyebrow"><?php esc_html_e( 'Bem-vindo', 'homemoney' ); ?></p>
                    <h1 class="hero__title"><span class="text-gradient"><?php esc_html_e( 'Saúde Corporativa Simplificada', 'homemoney' ); ?></span></h1>
                    <p class="hero__lead"><?php esc_html_e( 'Plataforma completa para gerenciar benefícios e saúde da sua equipe', 'homemoney' ); ?></p>
                    <div class="hero__actions">
                        <a href="#" class="btn btn--primary btn--lg"><?php esc_html_e( 'Começar Agora', 'homemoney' ); ?></a>
                        <a href="#plans" class="btn btn--ghost btn--lg"><?php esc_html_e( 'Ver Planos', 'homemoney' ); ?></a>
                    </div>
                </div>
            </div>
        </section>

        <section id="benefits" class="section section--benefits">
            <div class="container">
                <div class="section__header">
                    <h2><?php esc_html_e( 'Benefícios Principais', 'homemoney' ); ?></h2>
                    <p class="section__lead"><?php esc_html_e( 'Tudo que você precisa em uma plataforma integrada', 'homemoney' ); ?></p>
                </div>
                <ul class="grid grid--3">
                    <li class="card">
                        <div class="card__icon">💊</div>
                        <h3><?php esc_html_e( 'Saúde', 'homemoney' ); ?></h3>
                        <p><?php esc_html_e( 'Cobertura completa em saúde com rede de clínicas e hospitais', 'homemoney' ); ?></p>
                    </li>
                    <li class="card">
                        <div class="card__icon">🌍</div>
                        <h3><?php esc_html_e( 'Global', 'homemoney' ); ?></h3>
                        <p><?php esc_html_e( 'Acesso internacional para equipes distribuídas', 'homemoney' ); ?></p>
                    </li>
                    <li class="card">
                        <div class="card__icon">🔒</div>
                        <h3><?php esc_html_e( 'Segurança', 'homemoney' ); ?></h3>
                        <p><?php esc_html_e( 'Dados criptografados e em conformidade com LGPD', 'homemoney' ); ?></p>
                    </li>
                </ul>
            </div>
        </section>

        <section id="how" class="section section--how">
            <div class="container">
                <div class="section__header">
                    <h2><?php esc_html_e( 'Como Funciona', 'homemoney' ); ?></h2>
                </div>
                <ol class="steps">
                    <li class="steps__item">
                        <span class="steps__num">1</span>
                        <h3><?php esc_html_e( 'Cadastro', 'homemoney' ); ?></h3>
                        <p><?php esc_html_e( 'Registre sua empresa em minutos', 'homemoney' ); ?></p>
                    </li>
                    <li class="steps__item">
                        <span class="steps__num">2</span>
                        <h3><?php esc_html_e( 'Configurar', 'homemoney' ); ?></h3>
                        <p><?php esc_html_e( 'Escolha benefícios e customize seu plano', 'homemoney' ); ?></p>
                    </li>
                    <li class="steps__item">
                        <span class="steps__num">3</span>
                        <h3><?php esc_html_e( 'Ativar', 'homemoney' ); ?></h3>
                        <p><?php esc_html_e( 'Convide colaboradores e comece agora', 'homemoney' ); ?></p>
                    </li>
                </ol>
            </div>
        </section>

        <section id="plans" class="section section--plans">
            <div class="container">
                <div class="section__header">
                    <h2><?php esc_html_e( 'Planos', 'homemoney' ); ?></h2>
                    <p class="section__lead"><?php esc_html_e( 'Escolha o plano ideal para sua empresa', 'homemoney' ); ?></p>
                </div>
                <div class="grid grid--3">
                    <article class="plan">
                        <h3><?php esc_html_e( 'Startup', 'homemoney' ); ?></h3>
                        <p class="plan__price"><strong>R$ 19</strong><span>/colaborador</span></p>
                        <ul>
                            <li>✓ <?php esc_html_e( 'Seguro saúde', 'homemoney' ); ?></li>
                            <li>✓ <?php esc_html_e( 'App mobile', 'homemoney' ); ?></li>
                            <li>✓ <?php esc_html_e( 'Suporte', 'homemoney' ); ?></li>
                        </ul>
                        <a href="#" class="btn btn--ghost"><?php esc_html_e( 'Começar', 'homemoney' ); ?></a>
                    </article>

                    <article class="plan plan--featured">
                        <div class="plan__badge"><?php esc_html_e( 'Popular', 'homemoney' ); ?></div>
                        <h3><?php esc_html_e( 'Profissional', 'homemoney' ); ?></h3>
                        <p class="plan__price"><strong>R$ 39</strong><span>/colaborador</span></p>
                        <ul>
                            <li>✓ <?php esc_html_e( 'Tudo do Startup', 'homemoney' ); ?></li>
                            <li>✓ <?php esc_html_e( 'Dental e visão', 'homemoney' ); ?></li>
                            <li>✓ <?php esc_html_e( 'Bem-estar', 'homemoney' ); ?></li>
                        </ul>
                        <a href="#" class="btn btn--primary"><?php esc_html_e( 'Começar', 'homemoney' ); ?></a>
                    </article>

                    <article class="plan">
                        <h3><?php esc_html_e( 'Empresarial', 'homemoney' ); ?></h3>
                        <p class="plan__price"><strong>R$ 79</strong><span>/colaborador</span></p>
                        <ul>
                            <li>✓ <?php esc_html_e( 'Tudo do Profissional', 'homemoney' ); ?></li>
                            <li>✓ <?php esc_html_e( 'API customizada', 'homemoney' ); ?></li>
                            <li>✓ <?php esc_html_e( 'Conta dedicada', 'homemoney' ); ?></li>
                        </ul>
                        <a href="#" class="btn btn--ghost"><?php esc_html_e( 'Contatar', 'homemoney' ); ?></a>
                    </article>
                </div>
            </div>
        </section>

        <section id="proof" class="section section--proof">
            <div class="container">
                <div class="section__header">
                    <h2><?php esc_html_e( 'Prova Social', 'homemoney' ); ?></h2>
                    <p class="section__lead"><?php esc_html_e( 'Confie em números que falam por si só', 'homemoney' ); ?></p>
                </div>
                <div class="grid grid--4">
                    <div class="stat">
                        <strong>1ª</strong>
                        <span><?php esc_html_e( 'Plataforma no Brasil', 'homemoney' ); ?></span>
                    </div>
                    <div class="stat">
                        <strong>90.000+</strong>
                        <span><?php esc_html_e( 'Colaboradores ativos', 'homemoney' ); ?></span>
                    </div>
                    <div class="stat">
                        <strong>10.000+</strong>
                        <span><?php esc_html_e( 'Empresas confiantes', 'homemoney' ); ?></span>
                    </div>
                    <div class="stat">
                        <strong>100%</strong>
                        <span><?php esc_html_e( 'Satisfação', 'homemoney' ); ?></span>
                    </div>
                </div>
            </div>
        </section>

        <section id="faq" class="section section--faq">
            <div class="container container--narrow">
                <div class="section__header">
                    <h2><?php esc_html_e( 'FAQ', 'homemoney' ); ?></h2>
                </div>
                <div class="faq">
                    <details class="faq__item">
                        <summary>
                            <?php esc_html_e( 'Quanto custa para começar?', 'homemoney' ); ?>
                            <span>+</span>
                        </summary>
                        <p><?php esc_html_e( 'Nossos planos começam em R$ 19/colaborador. Você paga apenas pelos colaboradores ativos.', 'homemoney' ); ?></p>
                    </details>
                    <details class="faq__item">
                        <summary>
                            <?php esc_html_e( 'Como funciona a ativação?', 'homemoney' ); ?>
                            <span>+</span>
                        </summary>
                        <p><?php esc_html_e( 'Após assinar, você recebe um link para convidar seus colaboradores. Eles se registram no app e estão prontos para usar.', 'homemoney' ); ?></p>
                    </details>
                    <details class="faq__item">
                        <summary>
                            <?php esc_html_e( 'Posso cancelar quando quiser?', 'homemoney' ); ?>
                            <span>+</span>
                        </summary>
                        <p><?php esc_html_e( 'Sim! Sem contratos de longa duração. Você pode cancelar a qualquer momento sem taxas adicionais.', 'homemoney' ); ?></p>
                    </details>
                    <details class="faq__item">
                        <summary>
                            <?php esc_html_e( 'Há suporte ao cliente?', 'homemoney' ); ?>
                            <span>+</span>
                        </summary>
                        <p><?php esc_html_e( 'Contamos com suporte por email e chat, disponível durante o horário comercial para todos os planos.', 'homemoney' ); ?></p>
                    </details>
                </div>
            </div>
        </section>
    <?php } ?>

    <section id="contact" class="section section--contact">
        <div class="container container--narrow">
            <div class="cta-card">
                <h2><?php esc_html_e( 'Pronto para começar?', 'homemoney' ); ?></h2>
                <p><?php esc_html_e( 'Entre em contato conosco ou comece seu teste gratuito hoje mesmo.', 'homemoney' ); ?></p>
                <form class="contact-form" method="post" action="#">
                    <div class="form-row">
                        <input type="text" placeholder="<?php esc_attr_e( 'Seu nome', 'homemoney' ); ?>" required>
                        <input type="email" placeholder="<?php esc_attr_e( 'seu@email.com', 'homemoney' ); ?>" required>
                    </div>
                    <div class="form-row">
                        <input type="text" placeholder="<?php esc_attr_e( 'Sua empresa', 'homemoney' ); ?>" required>
                        <input type="tel" placeholder="<?php esc_attr_e( '(11) 99999-9999', 'homemoney' ); ?>">
                    </div>
                    <textarea placeholder="<?php esc_attr_e( 'Sua mensagem...', 'homemoney' ); ?>" rows="4"></textarea>
                    <button type="submit" class="btn btn--primary btn--lg"><?php esc_html_e( 'Enviar', 'homemoney' ); ?></button>
                </form>
            </div>
        </div>
    </section>

</main>

<?php get_footer();