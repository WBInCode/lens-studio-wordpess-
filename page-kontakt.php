<?php
/**
 * Contact Page — Lens Studio
 *
 * Template Name: Kontakt
 * Design DNA: Dark Cinematic — Split Screen layout (variant 1)
 * Left: contact info + map | Right: form with floating labels
 *
 * @package LensStudio
 */

get_header(); ?>

<!-- Inner Page Hero -->
<section class="wow-inner-hero">
    <div class="wow-container">
        <nav class="wow-breadcrumbs" aria-label="Breadcrumb">
            <a href="<?php echo esc_url(home_url('/')); ?>">Strona główna</a>
            <span class="separator">/</span>
            <span aria-current="page">Kontakt</span>
        </nav>
        <h1 class="wow-inner-hero__title">Porozmawiajmy</h1>
        <p class="wow-inner-hero__subtitle">
            Masz pytanie? Chcesz umówić sesję? Napisz do mnie — odpowiem w ciągu 24 godzin.
        </p>
    </div>
</section>

<!-- Contact Content -->
<section class="wow-contact">
    <div class="wow-container">
        <div class="wow-contact__grid">
            <!-- Left — Contact Info -->
            <div class="wow-contact__info">
                <div class="wow-contact__info-item wow-scroll-reveal">
                    <div class="wow-contact__info-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div>
                        <p class="wow-contact__info-label">Adres</p>
                        <p class="wow-contact__info-value">
                            ul. Artystyczna 15/3<br>00-001 Warszawa
                        </p>
                    </div>
                </div>

                <div class="wow-contact__info-item wow-scroll-reveal">
                    <div class="wow-contact__info-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.81.36 1.61.69 2.36a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.75.33 1.55.56 2.36.69A2 2 0 0 1 22 16.92z"/></svg>
                    </div>
                    <div>
                        <p class="wow-contact__info-label">Telefon</p>
                        <p class="wow-contact__info-value">
                            <a href="tel:+48500600700">+48 500 600 700</a>
                        </p>
                    </div>
                </div>

                <div class="wow-contact__info-item wow-scroll-reveal">
                    <div class="wow-contact__info-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div>
                        <p class="wow-contact__info-label">Email</p>
                        <p class="wow-contact__info-value">
                            <a href="mailto:kontakt@lensstudio.pl">kontakt@lensstudio.pl</a>
                        </p>
                    </div>
                </div>

                <div class="wow-contact__info-item wow-scroll-reveal">
                    <div class="wow-contact__info-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div>
                        <p class="wow-contact__info-label">Godziny otwarcia</p>
                        <p class="wow-contact__info-value">
                            Pn-Pt: 9:00—18:00<br>
                            Sb: 10:00—16:00<br>
                            Nd: Zamknięte
                        </p>
                    </div>
                </div>

                <!-- Map -->
                <div class="wow-contact__map wow-scroll-reveal">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2443.391204137!2d21.0122!3d52.2297!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNTLCsDEzJzQ0LjkiTiAyMcKwMDAnNDMuOSJF!5e0!3m2!1spl!2spl!4v1"
                        width="600" height="300"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Mapa — Lens Studio, ul. Artystyczna 15/3, Warszawa">
                    </iframe>
                </div>
            </div>

            <!-- Right — Contact Form -->
            <div class="wow-contact__form-wrap wow-scroll-reveal">
                <h2 class="wow-contact__form-title">Napisz do mnie</h2>
                <p class="wow-contact__form-sub">Wypełnij formularz, a odezwę się najszybciej jak to możliwe.</p>

                <form class="wow-contact-form" novalidate>
                    <div class="wow-form-group">
                        <input
                            type="text"
                            id="contact-name"
                            name="name"
                            class="wow-form-group__input"
                            placeholder=" "
                            required
                            autocomplete="name"
                        >
                        <label for="contact-name" class="wow-form-group__label">Imię i nazwisko *</label>
                    </div>

                    <div class="wow-form-group">
                        <input
                            type="email"
                            id="contact-email"
                            name="email"
                            class="wow-form-group__input"
                            placeholder=" "
                            required
                            autocomplete="email"
                        >
                        <label for="contact-email" class="wow-form-group__label">Adres e-mail *</label>
                    </div>

                    <div class="wow-form-group">
                        <input
                            type="tel"
                            id="contact-phone"
                            name="phone"
                            class="wow-form-group__input"
                            placeholder=" "
                            autocomplete="tel"
                        >
                        <label for="contact-phone" class="wow-form-group__label">Numer telefonu</label>
                    </div>

                    <div class="wow-form-group">
                        <textarea
                            id="contact-message"
                            name="message"
                            class="wow-form-group__textarea"
                            placeholder=" "
                            required
                            rows="5"
                        ></textarea>
                        <label for="contact-message" class="wow-form-group__label">Wiadomość *</label>
                    </div>

                    <button type="submit" class="wow-btn wow-btn--accent wow-btn--lg" style="width: 100%;">
                        Wyślij wiadomość
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </button>

                    <div class="wow-form-status" role="alert"></div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
