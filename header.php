<?php
/**
 * Header — Lens Studio
 *
 * Dark Cinematic navigation with auto-hide on scroll, custom cursor, preloader, grain overlay.
 *
 * @package LensStudio
 */

defined('ABSPATH') || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#0c0a09">
    <?php wp_head(); ?>
</head>
<body <?php body_class('is-loading'); ?>>
<?php wp_body_open(); ?>

<!-- Preloader -->
<div class="wow-preloader" aria-hidden="true">
    <div class="wow-preloader__inner">
        <div class="wow-preloader__ring"></div>
        <span class="wow-preloader__text">LENS STUDIO</span>
    </div>
</div>

<!-- Custom Cursor (desktop only) -->
<div class="wow-cursor" aria-hidden="true">
    <span class="wow-cursor__text">View</span>
</div>

<!-- Film Grain Overlay -->
<div class="wow-grain" aria-hidden="true"></div>

<!-- Scroll Progress Bar -->
<div class="wow-progress-bar" aria-hidden="true"></div>

<!-- Skip to Content -->
<a href="#main-content" class="wow-skip-link">Przejdź do treści</a>

<!-- Header / Navigation -->
<header class="wow-header" role="banner">
    <div class="wow-header__inner">
        <!-- Logo -->
        <a href="<?php echo esc_url(home_url('/')); ?>" class="wow-header__logo" aria-label="<?php bloginfo('name'); ?> — Strona główna">
            <?php if (has_custom_logo()) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <span class="wow-header__logo-text">
                    <span class="wow-header__logo-main">LENS</span>
                    <span class="wow-header__logo-sub">STUDIO</span>
                </span>
            <?php endif; ?>
        </a>

        <!-- Desktop Navigation -->
        <nav class="wow-header__nav" role="navigation" aria-label="Nawigacja główna">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'wow-header__menu',
                    'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
                    'depth'          => 2,
                ]);
            } else {
                ?>
                <ul class="wow-header__menu">
                    <li><a href="#portfolio">Portfolio</a></li>
                    <li><a href="#o-mnie">O mnie</a></li>
                    <li><a href="#proces">Jak pracuję</a></li>
                    <li><a href="#uslugi">Usługi</a></li>
                    <li><a href="<?php echo esc_url(home_url('/kontakt')); ?>">Kontakt</a></li>
                </ul>
                <?php
            }
            ?>
        </nav>

        <!-- CTA Button (Desktop) -->
        <a href="<?php echo esc_url(home_url('/kontakt')); ?>" class="wow-header__cta wow-btn wow-btn--accent wow-btn--sm">
            Umów sesję
        </a>

        <!-- Mobile Hamburger -->
        <button class="wow-hamburger" aria-label="Otwórz menu" aria-expanded="false" aria-controls="wow-mobile-menu">
            <span class="wow-hamburger__line"></span>
            <span class="wow-hamburger__line"></span>
            <span class="wow-hamburger__line"></span>
        </button>
    </div>
</header>

<!-- Mobile Menu Overlay -->
<div class="wow-mobile-menu" id="wow-mobile-menu" aria-hidden="true">
    <div class="wow-mobile-menu__inner">
        <nav class="wow-mobile-menu__nav" aria-label="Nawigacja mobilna">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'wow-mobile-menu__list',
                    'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
                    'depth'          => 1,
                ]);
            } else {
                ?>
                <ul class="wow-mobile-menu__list">
                    <li><a href="#portfolio">Portfolio</a></li>
                    <li><a href="#o-mnie">O mnie</a></li>
                    <li><a href="#proces">Jak pracuję</a></li>
                    <li><a href="#uslugi">Usługi</a></li>
                    <li><a href="<?php echo esc_url(home_url('/kontakt')); ?>">Kontakt</a></li>
                </ul>
                <?php
            }
            ?>
        </nav>
        <div class="wow-mobile-menu__footer">
            <a href="tel:+48500600700" class="wow-mobile-menu__phone">+48 500 600 700</a>
            <a href="mailto:kontakt@lensstudio.pl" class="wow-mobile-menu__email">kontakt@lensstudio.pl</a>
        </div>
    </div>
</div>

<main id="main-content" role="main">
