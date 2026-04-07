<?php
/**
 * 404 Template — Lens Studio
 *
 * Design DNA: Dark Cinematic + Animated Typography (#1)
 * Glitch animation on oversized "404", search bar, popular links.
 *
 * @package LensStudio
 */

get_header(); ?>

<section class="wow-404" role="main">
    <div class="wow-404__inner">
        <!-- Animated 404 Visual -->
        <div class="wow-404__visual">
            <span class="wow-404__num" aria-hidden="true">404</span>
        </div>

        <h1 class="wow-404__title">Ups! Ta strona nie istnieje</h1>
        <p class="wow-404__subtitle">
            Może link się zmienił lub strona została usunięta. Nie martw się — pomożemy Ci znaleźć to, czego szukasz.
        </p>

        <!-- Actions -->
        <div class="wow-404__actions">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="wow-btn wow-btn--accent">
                Wróć na stronę główną
            </a>
            <a href="<?php echo esc_url(home_url('/kontakt')); ?>" class="wow-btn wow-btn--ghost">
                Skontaktuj się
            </a>
        </div>

        <!-- Search -->
        <div class="wow-404__search">
            <?php get_search_form(); ?>
        </div>

        <!-- Popular Pages -->
        <nav class="wow-404__popular" aria-label="Popularne strony">
            <h2>Popularne strony:</h2>
            <ul>
                <li><a href="<?php echo esc_url(home_url('/')); ?>">Strona główna</a></li>
                <li><a href="<?php echo esc_url(home_url('/#portfolio')); ?>">Portfolio</a></li>
                <li><a href="<?php echo esc_url(home_url('/#uslugi')); ?>">Usługi</a></li>
                <li><a href="<?php echo esc_url(home_url('/kontakt')); ?>">Kontakt</a></li>
            </ul>
        </nav>
    </div>
</section>

<?php get_footer(); ?>
