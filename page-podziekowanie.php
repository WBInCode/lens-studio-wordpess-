<?php
/**
 * Thank You Page — Lens Studio
 *
 * Template Name: Podziękowanie
 * Shown after contact form submission. Animated checkmark, next steps, social links.
 *
 * @package LensStudio
 */

get_header(); ?>

<section class="wow-thank-you">
    <div class="wow-thank-you__inner">
        <!-- Animated Checkmark -->
        <div class="wow-thank-you__icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="stroke-dasharray: 60; stroke-dashoffset: 60;">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
        </div>

        <h1 class="wow-thank-you__title">Dziękuję za wiadomość!</h1>
        <p class="wow-thank-you__text">
            Twoja wiadomość dotarła do mnie. Odezwę się w ciągu 24 godzin
            z odpowiedzią lub propozycją terminu rozmowy.
        </p>

        <!-- Next Steps -->
        <div class="wow-thank-you__steps">
            <h3>Co dalej?</h3>
            <ol>
                <li>Przejrzę Twoje zapytanie i skontaktuję się e-mailowo lub telefonicznie.</li>
                <li>Umówimy krótką rozmowę, aby poznać Twoją wizję sesji.</li>
                <li>Przygotujemy szczegółowy plan i ustalimy datę sesji.</li>
            </ol>
        </div>

        <!-- Actions -->
        <div class="wow-final-cta__buttons">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="wow-btn wow-btn--accent">
                Wróć na stronę główną
            </a>
            <a href="<?php echo esc_url(home_url('/#portfolio')); ?>" class="wow-btn wow-btn--ghost">
                Zobacz portfolio
            </a>
        </div>

        <!-- Social -->
        <div style="margin-top: 40px;">
            <p style="font-family: var(--font-mono); font-size: 0.7rem; color: var(--text-muted); letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 16px;">
                Śledź mnie w social media
            </p>
            <div style="display: flex; gap: 12px; justify-content: center;">
                <a href="https://instagram.com/" target="_blank" rel="noopener" class="wow-footer__social-link" aria-label="Instagram">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="5"/><circle cx="17.5" cy="6.5" r="1"/></svg>
                </a>
                <a href="https://facebook.com/" target="_blank" rel="noopener" class="wow-footer__social-link" aria-label="Facebook">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                </a>
                <a href="https://behance.net/" target="_blank" rel="noopener" class="wow-footer__social-link" aria-label="Behance">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M7.5 11c1.38 0 2.5-.9 2.5-2s-1.12-2-2.5-2H3v4h4.5zM3 13v4h5c1.38 0 2.5-.9 2.5-2s-1.12-2-2.5-2H3zm12-6h6v1.5h-6V7z"/></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
