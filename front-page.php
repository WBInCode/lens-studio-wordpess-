<?php
/**
 * Front Page — Lens Studio
 *
 * Design DNA: Dark Cinematic (#16) + Charcoal Gold + Stacked Type Hero (O)
 * Archetyp: Dark Cinematic | Layout: Full-Bleed | Animacja: Reveal Masks + Blur-to-Sharp
 * Wyroznik: Custom Cursor + Noise Grain | Paleta: Charcoal Gold (#11)
 * Typography: Melodrama (display) + Switzer (body) + JetBrains Mono (accent)
 *
 * @package LensStudio
 */

get_header(); ?>

<!-- ═══════════════════════════════════════════════
     SECTION 1: HERO — Stacked Type (Variant O)
     Dramatic oversized typography, zero photos in hero
     ═══════════════════════════════════════════════ -->
<section class="wow-hero" aria-label="Hero">
    <div class="wow-hero__bg">
        <!-- Ambient floating shapes -->
        <div class="wow-hero__shape wow-hero__shape--1" aria-hidden="true"></div>
        <div class="wow-hero__shape wow-hero__shape--2" aria-hidden="true"></div>
    </div>

    <div class="wow-hero__content">
        <!-- Overline -->
        <span class="wow-hero__overline wow-hero__stagger" style="--i:0">
            <span class="wow-mono-tag">Fotografia artystyczna & komercyjna</span>
        </span>

        <!-- Stacked Type Lines -->
        <h1 class="wow-hero__title">
            <span class="wow-hero__line wow-hero__line--outlined wow-hero__stagger" style="--i:1" aria-label="Capturing">
                CAPTURING
            </span>
            <span class="wow-hero__line wow-hero__line--filled wow-hero__stagger" style="--i:2" aria-label="Moments">
                MOMENTS
            </span>
            <span class="wow-hero__line wow-hero__line--thin wow-hero__stagger" style="--i:3">
                <em>that last</em> <strong>FOREVER</strong>
            </span>
        </h1>

        <!-- Subtitle -->
        <p class="wow-hero__subtitle wow-hero__stagger" style="--i:4">
            Tworzymy obrazy, które opowiadają Twoją historię.<br class="wow-hide-mobile">
            Każde zdjęcie to emocja zamknięta w kadrze.
        </p>

        <!-- CTA Group -->
        <div class="wow-hero__cta wow-hero__stagger" style="--i:5">
            <a href="#portfolio" class="wow-btn wow-btn--accent wow-btn--lg">
                <span class="wow-btn__text">Zobacz portfolio</span>
                <span class="wow-btn__icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
                </span>
            </a>
            <a href="<?php echo esc_url(home_url('/kontakt')); ?>" class="wow-btn wow-btn--ghost wow-btn--lg">
                Umów sesję
            </a>
        </div>

        <!-- Trust Bar -->
        <div class="wow-hero__trust wow-hero__stagger" style="--i:6">
            <span class="wow-hero__trust-label">Zaufali nam:</span>
            <div class="wow-hero__trust-logos">
                <span class="wow-trust-logo">VOGUE</span>
                <span class="wow-trust-logo">ELLE</span>
                <span class="wow-trust-logo">HARPER'S</span>
                <span class="wow-trust-logo">Marie Claire</span>
            </div>
        </div>
    </div>

    <!-- Scroll Indicator -->
    <div class="wow-hero__scroll" aria-hidden="true">
        <span class="wow-hero__scroll-text">Scroll</span>
        <div class="wow-hero__scroll-line"></div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════
     SECTION 2: PORTFOLIO — Horizontal Scroll Gallery
     Full-bleed images, custom cursor "View", clip-path reveals
     ═══════════════════════════════════════════════ -->
<section class="wow-portfolio" id="portfolio" aria-label="Portfolio">
    <!-- Section Label (vertical) -->
    <div class="wow-section-label" aria-hidden="true">
        <span>PORTFOLIO</span>
    </div>

    <!-- Section Header -->
    <div class="wow-container">
        <div class="wow-section-header wow-section-header--left">
            <span class="wow-mono-tag wow-scroll-reveal">02 — Wybrane realizacje</span>
            <h2 class="wow-section-header__title wow-reveal-wipe-left">
                Kadry, które<br><em>zostają w pamięci</em>
            </h2>
        </div>
    </div>

    <!-- Horizontal Scroll Track -->
    <div class="wow-portfolio__track" data-cursor="view">
        <div class="wow-portfolio__scroll">
            <!-- Project 1 — Large -->
            <article class="wow-portfolio__item wow-portfolio__item--lg" data-cursor="view">
                <div class="wow-portfolio__img-wrap">
                    <img src="https://images.unsplash.com/photo-1519741497674-611481863552?w=1200&h=800&fit=crop"
                         alt="Sesja ślubna — romantyczny portret pary w złotym świetle"
                         width="1200" height="800" loading="lazy">
                </div>
                <div class="wow-portfolio__overlay">
                    <span class="wow-portfolio__cat">Ślubna</span>
                    <h3 class="wow-portfolio__name">Anna & Michał</h3>
                    <span class="wow-portfolio__year">2025</span>
                </div>
            </article>

            <!-- Project 2 — Standard -->
            <article class="wow-portfolio__item" data-cursor="view">
                <div class="wow-portfolio__img-wrap">
                    <img src="https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?w=800&h=1000&fit=crop"
                         alt="Portret kobiety w naturalnym świetle"
                         width="800" height="1000" loading="lazy">
                </div>
                <div class="wow-portfolio__overlay">
                    <span class="wow-portfolio__cat">Portret</span>
                    <h3 class="wow-portfolio__name">Natalia — Emocje</h3>
                    <span class="wow-portfolio__year">2025</span>
                </div>
            </article>

            <!-- Project 3 — Standard -->
            <article class="wow-portfolio__item" data-cursor="view">
                <div class="wow-portfolio__img-wrap">
                    <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800&h=1000&fit=crop"
                         alt="Zdjęcie produktowe — butelka perfum na marmurze"
                         width="800" height="1000" loading="lazy">
                </div>
                <div class="wow-portfolio__overlay">
                    <span class="wow-portfolio__cat">Produktowa</span>
                    <h3 class="wow-portfolio__name">Luxe Parfum</h3>
                    <span class="wow-portfolio__year">2024</span>
                </div>
            </article>

            <!-- Project 4 — Large -->
            <article class="wow-portfolio__item wow-portfolio__item--lg" data-cursor="view">
                <div class="wow-portfolio__img-wrap">
                    <img src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?w=1200&h=800&fit=crop"
                         alt="Fotografia eventowa — koncert w nastrojowym oświetleniu"
                         width="1200" height="800" loading="lazy">
                </div>
                <div class="wow-portfolio__overlay">
                    <span class="wow-portfolio__cat">Event</span>
                    <h3 class="wow-portfolio__name">Gala Artystów</h3>
                    <span class="wow-portfolio__year">2024</span>
                </div>
            </article>

            <!-- Project 5 — Standard -->
            <article class="wow-portfolio__item" data-cursor="view">
                <div class="wow-portfolio__img-wrap">
                    <img src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=800&h=1000&fit=crop"
                         alt="Sesja modowa — modelka w studiu z dramatycznym oświetleniem"
                         width="800" height="1000" loading="lazy">
                </div>
                <div class="wow-portfolio__overlay">
                    <span class="wow-portfolio__cat">Moda</span>
                    <h3 class="wow-portfolio__name">Avant-Garde SS25</h3>
                    <span class="wow-portfolio__year">2025</span>
                </div>
            </article>

            <!-- Project 6 — Standard -->
            <article class="wow-portfolio__item" data-cursor="view">
                <div class="wow-portfolio__img-wrap">
                    <img src="https://images.unsplash.com/photo-1486325212027-8081e485255e?w=800&h=1000&fit=crop"
                         alt="Fotografia architektoniczna — nowoczesny budynek"
                         width="800" height="1000" loading="lazy">
                </div>
                <div class="wow-portfolio__overlay">
                    <span class="wow-portfolio__cat">Architektura</span>
                    <h3 class="wow-portfolio__name">Forma & Światło</h3>
                    <span class="wow-portfolio__year">2024</span>
                </div>
            </article>
        </div>
    </div>

    <!-- Portfolio CTA -->
    <div class="wow-container">
        <div class="wow-portfolio__footer wow-scroll-reveal">
            <a href="#" class="wow-link-arrow">
                Zobacz pełne portfolio
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════
     SECTION 3: ABOUT — Asymmetric Split
     Photographer story, experience counter, grain texture bg
     ═══════════════════════════════════════════════ -->
<section class="wow-about" id="o-mnie" aria-label="O mnie">
    <div class="wow-container">
        <div class="wow-about__grid">
            <!-- Left — Photo (60%) -->
            <div class="wow-about__visual">
                <div class="wow-about__img-wrap wow-reveal-wipe-left">
                    <img src="https://images.unsplash.com/photo-1554048612-b6a482bc67e5?w=900&h=1200&fit=crop"
                         alt="Fotograf Marek Kowalski w studio z aparatem"
                         width="900" height="1200" loading="lazy">
                </div>
                <!-- Floating experience badge -->
                <div class="wow-about__badge wow-scroll-reveal">
                    <span class="wow-about__badge-num">15<sup>+</sup></span>
                    <span class="wow-about__badge-text">Lat<br>doświadczenia</span>
                </div>
            </div>

            <!-- Right — Text (40%) -->
            <div class="wow-about__content">
                <span class="wow-mono-tag wow-scroll-reveal">03 — O mnie</span>
                <h2 class="wow-about__title wow-blur-reveal">
                    Marek<br><em>Kowalski</em>
                </h2>
                <div class="wow-about__bio wow-scroll-reveal">
                    <p>
                        Fotografię traktuję jako rozmowę bez słów. Przez ponad 15 lat pracy z aparatem
                        nauczyłem się, że najpiękniejsze kadry powstają tam, gdzie autentyczność spotyka się ze światłem.
                    </p>
                    <p>
                        Specjalizuję się w fotografii ślubnej, portretowej i komercyjnej.
                        Moje prace publikowane były w Vogue Polska, Elle i Harper's Bazaar.
                        Każdy projekt to dla mnie nowa historia do opowiedzenia.
                    </p>
                </div>
                <!-- Signature -->
                <div class="wow-about__signature wow-scroll-reveal">
                    <span class="wow-about__sig-line"></span>
                    <span class="wow-about__sig-name">Marek Kowalski</span>
                    <span class="wow-about__sig-role">Founder & Lead Photographer</span>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════
     SECTION 4: CTA BREAK — Stats + Full-Bleed Photo
     ═══════════════════════════════════════════════ -->
<section class="wow-stats" aria-label="Statystyki">
    <div class="wow-stats__bg">
        <img src="https://images.unsplash.com/photo-1502920917128-1aa500764cbd?w=1920&h=1080&fit=crop"
             alt="" width="1920" height="1080" loading="lazy" aria-hidden="true">
    </div>
    <div class="wow-stats__overlay"></div>
    <div class="wow-container">
        <div class="wow-stats__inner">
            <p class="wow-stats__statement wow-blur-reveal">
                Każde zdjęcie opowiada<br><em>historię</em>
            </p>
            <div class="wow-stats__grid">
                <div class="wow-stats__item wow-scroll-reveal" style="--i:0">
                    <span class="wow-stats__num" data-count="500">0</span>
                    <span class="wow-stats__plus">+</span>
                    <span class="wow-stats__label">Sesji zdjęciowych</span>
                </div>
                <div class="wow-stats__item wow-scroll-reveal" style="--i:1">
                    <span class="wow-stats__num" data-count="15">0</span>
                    <span class="wow-stats__label">Lat doświadczenia</span>
                </div>
                <div class="wow-stats__item wow-scroll-reveal" style="--i:2">
                    <span class="wow-stats__num" data-count="50">0</span>
                    <span class="wow-stats__plus">+</span>
                    <span class="wow-stats__label">Nagród branżowych</span>
                </div>
                <div class="wow-stats__item wow-scroll-reveal" style="--i:3">
                    <span class="wow-stats__num" data-count="100">0</span>
                    <span class="wow-stats__plus">%</span>
                    <span class="wow-stats__label">Zadowolonych klientów</span>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════
     SECTION 5: PROCESS — How I Work
     Vertical timeline with scroll-linked progress
     ═══════════════════════════════════════════════ -->
<section class="wow-process" id="proces" aria-label="Jak pracuję">
    <div class="wow-container">
        <div class="wow-section-header wow-section-header--center">
            <span class="wow-mono-tag wow-scroll-reveal">05 — Proces</span>
            <h2 class="wow-section-header__title wow-blur-reveal">
                Jak <em>pracuję</em>
            </h2>
            <p class="wow-section-header__desc wow-scroll-reveal">
                Od pierwszej rozmowy do gotowych zdjęć — przejrzysty proces w 4 krokach.
            </p>
        </div>

        <div class="wow-process__timeline">
            <!-- Progress Line (scroll-linked) -->
            <div class="wow-process__line" aria-hidden="true">
                <div class="wow-process__line-fill"></div>
            </div>

            <!-- Step 1 -->
            <div class="wow-process__step wow-scroll-reveal" style="--i:0">
                <div class="wow-process__num-wrap">
                    <span class="wow-process__num">01</span>
                </div>
                <div class="wow-process__body">
                    <h3 class="wow-process__title">Konsultacja</h3>
                    <p class="wow-process__desc">
                        Poznajemy się, rozmawiamy o Twojej wizji, stylu i oczekiwaniach.
                        Razem planujemy koncepcję sesji dopasowaną do Twoich potrzeb.
                    </p>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="wow-process__step wow-scroll-reveal" style="--i:1">
                <div class="wow-process__num-wrap">
                    <span class="wow-process__num">02</span>
                </div>
                <div class="wow-process__body">
                    <h3 class="wow-process__title">Planowanie</h3>
                    <p class="wow-process__desc">
                        Dobieramy lokalizację, moodboard, stylizację i harmonogram dnia.
                        Wszystko jest przygotowane, abyś czuł się komfortowo.
                    </p>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="wow-process__step wow-scroll-reveal" style="--i:2">
                <div class="wow-process__num-wrap">
                    <span class="wow-process__num">03</span>
                </div>
                <div class="wow-process__body">
                    <h3 class="wow-process__title">Sesja zdjęciowa</h3>
                    <p class="wow-process__desc">
                        Dzień pełen emocji! Tworzę atmosferę, w której poczujesz się naturalnie.
                        Łapię momenty, które mówią więcej niż tysiąc słów.
                    </p>
                </div>
            </div>

            <!-- Step 4 -->
            <div class="wow-process__step wow-scroll-reveal" style="--i:3">
                <div class="wow-process__num-wrap">
                    <span class="wow-process__num">04</span>
                </div>
                <div class="wow-process__body">
                    <h3 class="wow-process__title">Dostawa zdjęć</h3>
                    <p class="wow-process__desc">
                        W ciągu 14 dni otrzymujesz galerię online z profesjonalnie obrobionymi zdjęciami.
                        Wydruki i albumy na życzenie.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════
     SECTION 6: TESTIMONIALS — Film Strip Marquee
     Infinite scrolling testimonial cards, film-strip aesthetic
     ═══════════════════════════════════════════════ -->
<section class="wow-testimonials" aria-label="Opinie klientów">
    <div class="wow-container">
        <div class="wow-section-header wow-section-header--center">
            <span class="wow-mono-tag wow-scroll-reveal">06 — Opinie</span>
            <h2 class="wow-section-header__title wow-blur-reveal">
                Co mówią<br><em>nasi klienci</em>
            </h2>
        </div>
    </div>

    <!-- Marquee Row 1 (left to right) -->
    <div class="wow-marquee wow-marquee--left" aria-label="Opinie klientów">
        <div class="wow-marquee__inner">
            <!-- Card 1 -->
            <blockquote class="wow-testimonial-card">
                <div class="wow-testimonial-card__stars">★★★★★</div>
                <p class="wow-testimonial-card__text">
                    „Marek uchwycił emocje, o których istnieniu nawet nie wiedzieliśmy. Nasze zdjęcia ślubne to prawdziwe dzieła sztuki."
                </p>
                <footer class="wow-testimonial-card__author">
                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=80&h=80&fit=crop"
                         alt="Anna Nowak" width="48" height="48" loading="lazy">
                    <div>
                        <cite class="wow-testimonial-card__name">Anna Nowak</cite>
                        <span class="wow-testimonial-card__role">Sesja ślubna</span>
                    </div>
                </footer>
            </blockquote>

            <!-- Card 2 -->
            <blockquote class="wow-testimonial-card">
                <div class="wow-testimonial-card__stars">★★★★★</div>
                <p class="wow-testimonial-card__text">
                    „Profesjonalizm na najwyższym poziomie. Zdjęcia produktowe przerosły nasze oczekiwania i znacznie zwiększyły sprzedaż."
                </p>
                <footer class="wow-testimonial-card__author">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop"
                         alt="Tomasz Wiśniewski" width="48" height="48" loading="lazy">
                    <div>
                        <cite class="wow-testimonial-card__name">Tomasz Wiśniewski</cite>
                        <span class="wow-testimonial-card__role">CEO, Luxe Brand</span>
                    </div>
                </footer>
            </blockquote>

            <!-- Card 3 -->
            <blockquote class="wow-testimonial-card">
                <div class="wow-testimonial-card__stars">★★★★★</div>
                <p class="wow-testimonial-card__text">
                    „Marek ma dar widzenia tego, co inni pomijają. Moja sesja portretowa to najlepsze zdjęcia jakie kiedykolwiek miałam."
                </p>
                <footer class="wow-testimonial-card__author">
                    <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=80&h=80&fit=crop"
                         alt="Katarzyna Zielińska" width="48" height="48" loading="lazy">
                    <div>
                        <cite class="wow-testimonial-card__name">Katarzyna Zielińska</cite>
                        <span class="wow-testimonial-card__role">Sesja portretowa</span>
                    </div>
                </footer>
            </blockquote>

            <!-- Card 4 -->
            <blockquote class="wow-testimonial-card">
                <div class="wow-testimonial-card__stars">★★★★★</div>
                <p class="wow-testimonial-card__text">
                    „Fantastyczna współpraca przy kampanii. Zdjęcia idealnie oddały charakter naszej marki i tożsamość wizualną."
                </p>
                <footer class="wow-testimonial-card__author">
                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=80&h=80&fit=crop"
                         alt="Piotr Kowalczyk" width="48" height="48" loading="lazy">
                    <div>
                        <cite class="wow-testimonial-card__name">Piotr Kowalczyk</cite>
                        <span class="wow-testimonial-card__role">Dyrektor Kreatywny</span>
                    </div>
                </footer>
            </blockquote>

            <!-- Card 5 -->
            <blockquote class="wow-testimonial-card">
                <div class="wow-testimonial-card__stars">★★★★★</div>
                <p class="wow-testimonial-card__text">
                    „Dzięki zdjęciom z gali nasz event zyskał ogromny rozgłos w mediach. Marek łapie energię momentu jak nikt inny."
                </p>
                <footer class="wow-testimonial-card__author">
                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=80&h=80&fit=crop"
                         alt="Marta Kamińska" width="48" height="48" loading="lazy">
                    <div>
                        <cite class="wow-testimonial-card__name">Marta Kamińska</cite>
                        <span class="wow-testimonial-card__role">Event Manager</span>
                    </div>
                </footer>
            </blockquote>

            <!-- Card 6 -->
            <blockquote class="wow-testimonial-card">
                <div class="wow-testimonial-card__stars">★★★★★</div>
                <p class="wow-testimonial-card__text">
                    „Trzecia sesja z Markiem i jak zawsze — perfekcja. Rozumie moją wizję zanim ją wypowiem. Polecam z całego serca!"
                </p>
                <footer class="wow-testimonial-card__author">
                    <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=80&h=80&fit=crop"
                         alt="Jakub Lewandowski" width="48" height="48" loading="lazy">
                    <div>
                        <cite class="wow-testimonial-card__name">Jakub Lewandowski</cite>
                        <span class="wow-testimonial-card__role">Influencer</span>
                    </div>
                </footer>
            </blockquote>
        </div>
        <!-- Duplicate for seamless loop -->
        <div class="wow-marquee__inner" aria-hidden="true">
            <blockquote class="wow-testimonial-card">
                <div class="wow-testimonial-card__stars">★★★★★</div>
                <p class="wow-testimonial-card__text">„Marek uchwycił emocje, o których istnieniu nawet nie wiedzieliśmy. Nasze zdjęcia ślubne to prawdziwe dzieła sztuki."</p>
                <footer class="wow-testimonial-card__author"><img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=80&h=80&fit=crop" alt="" width="48" height="48" loading="lazy"><div><cite class="wow-testimonial-card__name">Anna Nowak</cite><span class="wow-testimonial-card__role">Sesja ślubna</span></div></footer>
            </blockquote>
            <blockquote class="wow-testimonial-card">
                <div class="wow-testimonial-card__stars">★★★★★</div>
                <p class="wow-testimonial-card__text">„Profesjonalizm na najwyższym poziomie. Zdjęcia produktowe przerosły nasze oczekiwania i znacznie zwiększyły sprzedaż."</p>
                <footer class="wow-testimonial-card__author"><img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop" alt="" width="48" height="48" loading="lazy"><div><cite class="wow-testimonial-card__name">Tomasz Wiśniewski</cite><span class="wow-testimonial-card__role">CEO, Luxe Brand</span></div></footer>
            </blockquote>
            <blockquote class="wow-testimonial-card">
                <div class="wow-testimonial-card__stars">★★★★★</div>
                <p class="wow-testimonial-card__text">„Marek ma dar widzenia tego, co inni pomijają. Moja sesja portretowa to najlepsze zdjęcia jakie kiedykolwiek miałam."</p>
                <footer class="wow-testimonial-card__author"><img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=80&h=80&fit=crop" alt="" width="48" height="48" loading="lazy"><div><cite class="wow-testimonial-card__name">Katarzyna Zielińska</cite><span class="wow-testimonial-card__role">Sesja portretowa</span></div></footer>
            </blockquote>
            <blockquote class="wow-testimonial-card">
                <div class="wow-testimonial-card__stars">★★★★★</div>
                <p class="wow-testimonial-card__text">„Fantastyczna współpraca przy kampanii. Zdjęcia idealnie oddały charakter naszej marki i tożsamość wizualną."</p>
                <footer class="wow-testimonial-card__author"><img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=80&h=80&fit=crop" alt="" width="48" height="48" loading="lazy"><div><cite class="wow-testimonial-card__name">Piotr Kowalczyk</cite><span class="wow-testimonial-card__role">Dyrektor Kreatywny</span></div></footer>
            </blockquote>
            <blockquote class="wow-testimonial-card">
                <div class="wow-testimonial-card__stars">★★★★★</div>
                <p class="wow-testimonial-card__text">„Dzięki zdjęciom z gali nasz event zyskał ogromny rozgłos w mediach. Marek łapie energię momentu jak nikt inny."</p>
                <footer class="wow-testimonial-card__author"><img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=80&h=80&fit=crop" alt="" width="48" height="48" loading="lazy"><div><cite class="wow-testimonial-card__name">Marta Kamińska</cite><span class="wow-testimonial-card__role">Event Manager</span></div></footer>
            </blockquote>
            <blockquote class="wow-testimonial-card">
                <div class="wow-testimonial-card__stars">★★★★★</div>
                <p class="wow-testimonial-card__text">„Trzecia sesja z Markiem i jak zawsze — perfekcja. Rozumie moją wizję zanim ją wypowiem. Polecam z całego serca!"</p>
                <footer class="wow-testimonial-card__author"><img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=80&h=80&fit=crop" alt="" width="48" height="48" loading="lazy"><div><cite class="wow-testimonial-card__name">Jakub Lewandowski</cite><span class="wow-testimonial-card__role">Influencer</span></div></footer>
            </blockquote>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════
     SECTION 7: SERVICES — Bento Grid
     6 photography services in asymmetric layout
     ═══════════════════════════════════════════════ -->
<section class="wow-services" id="uslugi" aria-label="Usługi">
    <div class="wow-container">
        <div class="wow-section-header wow-section-header--left">
            <span class="wow-mono-tag wow-scroll-reveal">07 — Usługi</span>
            <h2 class="wow-section-header__title wow-reveal-wipe-left">
                Czym się<br><em>zajmuję</em>
            </h2>
        </div>

        <div class="wow-services__bento">
            <!-- Service 1 — Large (spans 2 cols) -->
            <article class="wow-service-card wow-service-card--lg wow-scroll-reveal" style="--i:0" data-cursor="view">
                <div class="wow-service-card__img">
                    <img src="https://images.unsplash.com/photo-1606216794074-735e91aa2c92?w=1200&h=800&fit=crop"
                         alt="Fotografia ślubna" width="1200" height="800" loading="lazy">
                </div>
                <div class="wow-service-card__content">
                    <span class="wow-service-card__num">01</span>
                    <h3 class="wow-service-card__title">Fotografia<br>ślubna</h3>
                    <p class="wow-service-card__desc">
                        Reportaż pełen emocji. Dokument Waszego najważniejszego dnia
                        w naturalny, niepowtarzalny sposób.
                    </p>
                    <span class="wow-service-card__price">od 4 500 zł</span>
                </div>
            </article>

            <!-- Service 2 -->
            <article class="wow-service-card wow-scroll-reveal" style="--i:1" data-cursor="view">
                <div class="wow-service-card__img">
                    <img src="https://images.unsplash.com/photo-1531746020798-e6953c6e8e04?w=600&h=800&fit=crop"
                         alt="Fotografia portretowa" width="600" height="800" loading="lazy">
                </div>
                <div class="wow-service-card__content">
                    <span class="wow-service-card__num">02</span>
                    <h3 class="wow-service-card__title">Portretowa</h3>
                    <p class="wow-service-card__desc">Portrety indywidualne i biznesowe, które oddają Twoją osobowość.</p>
                    <span class="wow-service-card__price">od 800 zł</span>
                </div>
            </article>

            <!-- Service 3 -->
            <article class="wow-service-card wow-scroll-reveal" style="--i:2" data-cursor="view">
                <div class="wow-service-card__img">
                    <img src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?w=600&h=800&fit=crop"
                         alt="Fotografia produktowa" width="600" height="800" loading="lazy">
                </div>
                <div class="wow-service-card__content">
                    <span class="wow-service-card__num">03</span>
                    <h3 class="wow-service-card__title">Produktowa</h3>
                    <p class="wow-service-card__desc">Zdjęcia produktowe, lookbooki i packshoty dla e-commerce i reklam.</p>
                    <span class="wow-service-card__price">od 1 200 zł</span>
                </div>
            </article>

            <!-- Service 4 -->
            <article class="wow-service-card wow-scroll-reveal" style="--i:3" data-cursor="view">
                <div class="wow-service-card__img">
                    <img src="https://images.unsplash.com/photo-1540575467063-178a50e2fd60?w=600&h=800&fit=crop"
                         alt="Fotografia eventowa" width="600" height="800" loading="lazy">
                </div>
                <div class="wow-service-card__content">
                    <span class="wow-service-card__num">04</span>
                    <h3 class="wow-service-card__title">Eventowa</h3>
                    <p class="wow-service-card__desc">Dokumentacja konferencji, gal, eventów firmowych i koncertów.</p>
                    <span class="wow-service-card__price">od 2 000 zł</span>
                </div>
            </article>

            <!-- Service 5 — Large (spans 2 cols) -->
            <article class="wow-service-card wow-service-card--lg wow-scroll-reveal" style="--i:4" data-cursor="view">
                <div class="wow-service-card__img">
                    <img src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=1200&h=800&fit=crop"
                         alt="Sesje komercyjne i modowe" width="1200" height="800" loading="lazy">
                </div>
                <div class="wow-service-card__content">
                    <span class="wow-service-card__num">05</span>
                    <h3 class="wow-service-card__title">Sesje<br>komercyjne</h3>
                    <p class="wow-service-card__desc">
                        Sesje modowe, kampanie reklamowe i content na social media.
                        Pełna produkcja od koncepcji po retusz.
                    </p>
                    <span class="wow-service-card__price">wycena indywidualna</span>
                </div>
            </article>

            <!-- Service 6 -->
            <article class="wow-service-card wow-scroll-reveal" style="--i:5" data-cursor="view">
                <div class="wow-service-card__img">
                    <img src="https://images.unsplash.com/photo-1513364776144-60967b0f800f?w=600&h=800&fit=crop"
                         alt="Fotografia artystyczna" width="600" height="800" loading="lazy">
                </div>
                <div class="wow-service-card__content">
                    <span class="wow-service-card__num">06</span>
                    <h3 class="wow-service-card__title">Artystyczna</h3>
                    <p class="wow-service-card__desc">Projekty autorskie, fine art prints, wystawy i kolekcje limitowane.</p>
                    <span class="wow-service-card__price">zapytaj o projekt</span>
                </div>
            </article>
        </div>
    </div>
</section>


<!-- ═══════════════════════════════════════════════
     SECTION 8: FINAL CTA — Minimalist Statement
     ═══════════════════════════════════════════════ -->
<section class="wow-final-cta" aria-label="Zaproszenie do kontaktu">
    <div class="wow-container">
        <div class="wow-final-cta__inner">
            <span class="wow-mono-tag wow-scroll-reveal">Gotowy?</span>
            <h2 class="wow-final-cta__title wow-blur-reveal">
                Opowiedzmy<br>Twoją <em>historię</em>
            </h2>
            <div class="wow-final-cta__line" aria-hidden="true"></div>
            <p class="wow-final-cta__text wow-scroll-reveal">
                Każda wielka sesja zaczyna się od rozmowy.<br>
                Napisz do mnie, a wspólnie stworzymy coś wyjątkowego.
            </p>
            <div class="wow-final-cta__buttons wow-scroll-reveal">
                <a href="<?php echo esc_url(home_url('/kontakt')); ?>" class="wow-btn wow-btn--accent wow-btn--lg">
                    <span class="wow-btn__text">Umów bezpłatną konsultację</span>
                    <span class="wow-btn__icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                    </span>
                </a>
                <a href="tel:+48500600700" class="wow-btn wow-btn--ghost wow-btn--lg">
                    +48 500 600 700
                </a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>
