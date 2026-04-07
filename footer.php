<?php
/**
 * Footer — Lens Studio
 *
 * Dark premium footer with contact info, social links, newsletter signup.
 *
 * @package LensStudio
 */

defined('ABSPATH') || exit;
?>
</main><!-- #main-content -->

<!-- Footer -->
<footer class="wow-footer" role="contentinfo">
    <!-- Footer Top — CTA Strip -->
    <div class="wow-footer__cta-strip">
        <div class="wow-container">
            <div class="wow-footer__cta-inner">
                <p class="wow-footer__cta-text">Masz pomysł na sesję?</p>
                <a href="<?php echo esc_url(home_url('/kontakt')); ?>" class="wow-btn wow-btn--accent">
                    Porozmawiajmy
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Footer Main -->
    <div class="wow-footer__main">
        <div class="wow-container">
            <div class="wow-footer__grid">
                <!-- Column 1 — Brand -->
                <div class="wow-footer__col wow-footer__col--brand">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="wow-footer__logo">
                        <span class="wow-footer__logo-main">LENS</span>
                        <span class="wow-footer__logo-sub">STUDIO</span>
                    </a>
                    <p class="wow-footer__tagline">Fotografia artystyczna<br>i komercyjna z pasją.</p>
                    <div class="wow-footer__social">
                        <a href="https://instagram.com/" target="_blank" rel="noopener" aria-label="Instagram" class="wow-footer__social-link">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="5"/><circle cx="17.5" cy="6.5" r="1"/></svg>
                        </a>
                        <a href="https://facebook.com/" target="_blank" rel="noopener" aria-label="Facebook" class="wow-footer__social-link">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                        </a>
                        <a href="https://behance.net/" target="_blank" rel="noopener" aria-label="Behance" class="wow-footer__social-link">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M7.5 11c1.38 0 2.5-.9 2.5-2s-1.12-2-2.5-2H3v4h4.5zM3 13v4h5c1.38 0 2.5-.9 2.5-2s-1.12-2-2.5-2H3zm12-6h6v1.5h-6V7zm3 10.5c1.38 0 2.5-1.12 2.5-2.5h-5c0 1.38 1.12 2.5 2.5 2.5zM18 11c-2.49 0-4.5 2.01-4.5 4.5s2.01 4.5 4.5 4.5c1.78 0 3.37-1.06 4.11-2.62h-2.1c-.46.63-1.19 1.02-2.01 1.02-1.24 0-2.25-.87-2.44-2.03h6.99c.06-.28.09-.57.09-.87 0-2.49-2.01-4.5-4.5-4.5z"/></svg>
                        </a>
                        <a href="https://pinterest.com/" target="_blank" rel="noopener" aria-label="Pinterest" class="wow-footer__social-link">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2C6.48 2 2 6.48 2 12c0 4.25 2.63 7.88 6.35 9.36-.09-.78-.17-1.99.04-2.85l1.5-6.38s-.38-.77-.38-1.9c0-1.78 1.03-3.1 2.32-3.1 1.09 0 1.62.82 1.62 1.8 0 1.1-.7 2.74-1.06 4.27-.3 1.27.64 2.31 1.89 2.31 2.27 0 4.01-2.39 4.01-5.85 0-3.06-2.2-5.2-5.34-5.2-3.63 0-5.77 2.73-5.77 5.55 0 1.1.42 2.28.95 2.92.1.12.12.23.09.35l-.36 1.45c-.06.23-.19.28-.43.17C5.6 18.16 4 15.85 4 12c0-3.97 2.88-7.61 8.31-7.61 4.36 0 7.75 3.11 7.75 7.26 0 4.34-2.73 7.83-6.53 7.83-1.27 0-2.47-.66-2.88-1.45l-.78 2.99c-.28 1.09-1.05 2.46-1.56 3.29.96.3 1.97.46 3.03.46 5.52 0 10-4.48 10-10S17.52 2 12 2z"/></svg>
                        </a>
                    </div>
                </div>

                <!-- Column 2 — Navigation -->
                <div class="wow-footer__col">
                    <h4 class="wow-footer__heading">Nawigacja</h4>
                    <ul class="wow-footer__links">
                        <li><a href="<?php echo esc_url(home_url('/')); ?>">Strona główna</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#portfolio')); ?>">Portfolio</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#uslugi')); ?>">Usługi</a></li>
                        <li><a href="<?php echo esc_url(home_url('/#o-mnie')); ?>">O mnie</a></li>
                        <li><a href="<?php echo esc_url(home_url('/kontakt')); ?>">Kontakt</a></li>
                    </ul>
                </div>

                <!-- Column 3 — Services -->
                <div class="wow-footer__col">
                    <h4 class="wow-footer__heading">Usługi</h4>
                    <ul class="wow-footer__links">
                        <li><a href="#">Fotografia ślubna</a></li>
                        <li><a href="#">Fotografia portretowa</a></li>
                        <li><a href="#">Fotografia produktowa</a></li>
                        <li><a href="#">Fotografia eventowa</a></li>
                        <li><a href="#">Sesje komercyjne</a></li>
                    </ul>
                </div>

                <!-- Column 4 — Contact -->
                <div class="wow-footer__col">
                    <h4 class="wow-footer__heading">Kontakt</h4>
                    <ul class="wow-footer__contact">
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            ul. Artystyczna 15/3<br>00-001 Warszawa
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.81.36 1.61.69 2.36a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.75.33 1.55.56 2.36.69A2 2 0 0 1 22 16.92z"/></svg>
                            <a href="tel:+48500600700">+48 500 600 700</a>
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            <a href="mailto:kontakt@lensstudio.pl">kontakt@lensstudio.pl</a>
                        </li>
                        <li>
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            Pn-Pt: 9:00-18:00<br>Sb: 10:00-16:00
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Bottom -->
    <div class="wow-footer__bottom">
        <div class="wow-container">
            <div class="wow-footer__bottom-inner">
                <p class="wow-footer__copy">
                    &copy; <?php echo date('Y'); ?> Lens Studio. Wszelkie prawa zastrzeżone.
                </p>
                <nav class="wow-footer__legal">
                    <a href="<?php echo esc_url(home_url('/polityka-prywatnosci')); ?>">Polityka prywatności</a>
                    <span class="wow-footer__sep">·</span>
                    <a href="<?php echo esc_url(home_url('/regulamin')); ?>">Regulamin</a>
                </nav>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
