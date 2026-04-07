<?php
/**
 * Privacy Policy Page — Lens Studio
 *
 * Template Name: Polityka Prywatności
 * Clean, readable layout with typography optimized for long-form content.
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
            <span aria-current="page">Polityka prywatności</span>
        </nav>
        <h1 class="wow-inner-hero__title">Polityka prywatności</h1>
    </div>
</section>

<!-- Privacy Content -->
<section class="wow-privacy">
    <div class="wow-container">
        <div class="wow-privacy__content">
            <p class="wow-privacy__meta">Ostatnia aktualizacja: <?php echo date('d.m.Y'); ?></p>

            <h2>1. Informacje ogólne</h2>
            <p>
                Niniejsza polityka prywatności określa zasady przetwarzania i ochrony danych osobowych
                przekazanych przez użytkowników w związku z korzystaniem ze strony internetowej
                Lens Studio (dalej „Serwis").
            </p>
            <p>
                Administratorem danych osobowych jest Lens Studio Marek Kowalski,
                ul. Artystyczna 15/3, 00-001 Warszawa, NIP: 1234567890.
            </p>

            <h2>2. Jakie dane zbieramy</h2>
            <p>
                Zbieramy dane osobowe wyłącznie w zakresie niezbędnym do świadczenia usług:
            </p>
            <ul>
                <li>Imię i nazwisko</li>
                <li>Adres e-mail</li>
                <li>Numer telefonu (opcjonalnie)</li>
                <li>Treść wiadomości przesłanej przez formularz kontaktowy</li>
                <li>Dane analityczne (adres IP, typ przeglądarki, czas wizyty) — zbierane automatycznie</li>
            </ul>

            <h2>3. Cel przetwarzania danych</h2>
            <p>Dane osobowe przetwarzane są w celu:</p>
            <ul>
                <li>Odpowiedzi na zapytania przesłane przez formularz kontaktowy</li>
                <li>Realizacji zamówionych usług fotograficznych</li>
                <li>Przesyłania informacji handlowych (wyłącznie za zgodą)</li>
                <li>Prowadzenia analityki ruchu na stronie</li>
                <li>Wystawiania faktur i rozliczeń księgowych</li>
            </ul>

            <h2>4. Podstawa prawna</h2>
            <p>
                Dane osobowe przetwarzane są na podstawie:
            </p>
            <ul>
                <li>Art. 6 ust. 1 lit. a RODO — zgoda osoby, której dane dotyczą</li>
                <li>Art. 6 ust. 1 lit. b RODO — wykonanie umowy</li>
                <li>Art. 6 ust. 1 lit. f RODO — prawnie uzasadniony interes administratora</li>
            </ul>

            <h2>5. Okres przechowywania danych</h2>
            <p>
                Dane osobowe przechowywane są przez okres niezbędny do realizacji celów,
                dla których zostały zebrane, nie dłużej niż:
            </p>
            <ul>
                <li>Dane z formularza kontaktowego: 12 miesięcy od ostatniego kontaktu</li>
                <li>Dane klientów: 5 lat od zakończenia współpracy (obowiązek podatkowy)</li>
                <li>Dane marketingowe: do czasu cofnięcia zgody</li>
            </ul>

            <h2>6. Pliki cookies</h2>
            <p>
                Serwis wykorzystuje pliki cookies w celu zapewnienia prawidłowego działania strony,
                analizy ruchu i dostosowania treści do preferencji użytkowników.
            </p>
            <p>
                Użytkownik może w każdym momencie zmienić ustawienia dotyczące plików cookies
                w swojej przeglądarce internetowej, w tym całkowicie zablokować ich obsługę.
            </p>

            <h2>7. Prawa użytkownika</h2>
            <p>Użytkownikowi przysługuje prawo do:</p>
            <ul>
                <li>Dostępu do swoich danych osobowych</li>
                <li>Sprostowania danych</li>
                <li>Usunięcia danych („prawo do bycia zapomnianym")</li>
                <li>Ograniczenia przetwarzania</li>
                <li>Przenoszenia danych</li>
                <li>Wniesienia sprzeciwu wobec przetwarzania</li>
                <li>Cofnięcia zgody w dowolnym momencie</li>
                <li>Wniesienia skargi do organu nadzorczego (UODO)</li>
            </ul>

            <h2>8. Bezpieczeństwo danych</h2>
            <p>
                Administrator stosuje odpowiednie środki techniczne i organizacyjne zapewniające
                ochronę przetwarzanych danych osobowych, w tym szyfrowanie SSL, zabezpieczenia
                serwerowe i ograniczony dostęp do danych.
            </p>

            <h2>9. Kontakt</h2>
            <p>
                W sprawach związanych z ochroną danych osobowych prosimy o kontakt:
            </p>
            <ul>
                <li>E-mail: <a href="mailto:kontakt@lensstudio.pl">kontakt@lensstudio.pl</a></li>
                <li>Telefon: <a href="tel:+48500600700">+48 500 600 700</a></li>
                <li>Adres: ul. Artystyczna 15/3, 00-001 Warszawa</li>
            </ul>
        </div>
    </div>
</section>

<?php get_footer(); ?>
