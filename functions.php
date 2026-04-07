<?php
/**
 * Lens Studio — Theme Functions
 *
 * Design DNA: Dark Cinematic (#16) + Charcoal Gold + Melodrama/Switzer
 *
 * @package LensStudio
 */

defined('ABSPATH') || exit;

/* ─── Constants ─── */
define('LENS_VERSION', '1.0.0');
define('LENS_DIR', get_template_directory());
define('LENS_URI', get_template_directory_uri());

/* ─── Theme Support ─── */
function lens_setup(): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('custom-logo', [
        'height'      => 60,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ]);
    add_theme_support('editor-styles');
    add_theme_support('responsive-embeds');
    add_theme_support('wp-block-styles');

    register_nav_menus([
        'primary'  => __('Primary Navigation', 'lens-studio'),
        'footer'   => __('Footer Navigation', 'lens-studio'),
    ]);

    add_image_size('lens-portfolio', 800, 1000, true);
    add_image_size('lens-portfolio-lg', 1200, 800, true);
    add_image_size('lens-hero', 1920, 1080, true);
}
add_action('after_setup_theme', 'lens_setup');

/* ─── Enqueue Assets ─── */
function lens_enqueue_assets(): void {
    /* Fonts — Melodrama & Switzer from Fontshare, JetBrains Mono from Google */
    wp_enqueue_style(
        'lens-fonts-fontshare',
        'https://api.fontshare.com/v2/css?f[]=melodrama@300,400,500,600,700&f[]=switzer@300,400,500,600,700&display=swap',
        [],
        null
    );
    wp_enqueue_style(
        'lens-fonts-google',
        'https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&display=swap',
        [],
        null
    );

    /* Main Stylesheet */
    wp_enqueue_style('lens-main', LENS_URI . '/assets/css/main.css', [], LENS_VERSION);

    /* Main Script */
    wp_enqueue_script('lens-main', LENS_URI . '/assets/js/main.js', [], LENS_VERSION, true);

    /* Localize for AJAX if needed */
    wp_localize_script('lens-main', 'lensData', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('lens_nonce'),
        'homeUrl' => home_url('/'),
    ]);
}
add_action('wp_enqueue_scripts', 'lens_enqueue_assets');

/* ─── Preload Critical Fonts ─── */
function lens_preload_fonts(): void {
    echo '<link rel="preconnect" href="https://api.fontshare.com" crossorigin>' . "\n";
    echo '<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}
add_action('wp_head', 'lens_preload_fonts', 1);

/* ─── Custom Excerpt Length ─── */
function lens_excerpt_length($length): int {
    return 25;
}
add_filter('excerpt_length', 'lens_excerpt_length');

/* ─── Widget Areas ─── */
function lens_widgets(): void {
    register_sidebar([
        'name'          => __('Footer Widget 1', 'lens-studio'),
        'id'            => 'footer-1',
        'before_widget' => '<div class="wow-footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="wow-footer-widget__title">',
        'after_title'   => '</h4>',
    ]);
}
add_action('widgets_init', 'lens_widgets');

/* ─── Contact Form Handler (AJAX) ─── */
function lens_handle_contact(): void {
    check_ajax_referer('lens_nonce', 'nonce');

    $name    = sanitize_text_field($_POST['name'] ?? '');
    $email   = sanitize_email($_POST['email'] ?? '');
    $phone   = sanitize_text_field($_POST['phone'] ?? '');
    $message = sanitize_textarea_field($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        wp_send_json_error(['message' => 'Wypełnij wszystkie wymagane pola.']);
    }

    if (!is_email($email)) {
        wp_send_json_error(['message' => 'Podaj poprawny adres e-mail.']);
    }

    $to      = get_option('admin_email');
    $subject = sprintf('[Lens Studio] Wiadomość od %s', $name);
    $body    = sprintf(
        "Imię: %s\nEmail: %s\nTelefon: %s\n\nWiadomość:\n%s",
        $name, $email, $phone, $message
    );
    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        sprintf('Reply-To: %s <%s>', $name, $email),
    ];

    $sent = wp_mail($to, $subject, $body, $headers);

    if ($sent) {
        wp_send_json_success(['message' => 'Dziękujemy! Wiadomość została wysłana.']);
    } else {
        wp_send_json_error(['message' => 'Wystąpił błąd. Spróbuj ponownie.']);
    }
}
add_action('wp_ajax_lens_contact', 'lens_handle_contact');
add_action('wp_ajax_nopriv_lens_contact', 'lens_handle_contact');

/* ─── Schema: LocalBusiness (JSON-LD) ─── */
function lens_schema_jsonld(): void {
    if (!is_front_page()) return;
    ?>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ProfessionalService",
        "name": "Lens Studio — Fotografia Profesjonalna",
        "image": "<?php echo esc_url(LENS_URI . '/assets/img/og-image.jpg'); ?>",
        "description": "Profesjonalne studio fotograficzne specjalizujące się w fotografii ślubnej, portretowej i komercyjnej.",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "ul. Artystyczna 15/3",
            "addressLocality": "Warszawa",
            "postalCode": "00-001",
            "addressCountry": "PL"
        },
        "telephone": "+48 500 600 700",
        "email": "kontakt@lensstudio.pl",
        "url": "<?php echo esc_url(home_url('/')); ?>",
        "priceRange": "$$",
        "openingHours": ["Mo-Fr 09:00-18:00", "Sa 10:00-16:00"]
    }
    </script>
    <?php
}
add_action('wp_head', 'lens_schema_jsonld');

/* ─── Disable Emoji Scripts (Performance) ─── */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

/* ─── Add Preloader Inline Styles (Critical CSS — avoid FOUC) ─── */
function lens_critical_inline_css(): void {
    ?>
    <style id="lens-critical">
        .wow-preloader{position:fixed;inset:0;z-index:99999;background:#0c0a09;display:grid;place-items:center;transition:opacity .6s,visibility .6s}
        .wow-preloader.is-loaded{opacity:0;visibility:hidden;pointer-events:none}
        .wow-preloader__ring{width:48px;height:48px;border:2px solid rgba(234,179,8,.15);border-top-color:#eab308;border-radius:50%;animation:l-spin .8s linear infinite}
        @keyframes l-spin{to{transform:rotate(360deg)}}
        body.is-loading{overflow:hidden}
    </style>
    <?php
}
add_action('wp_head', 'lens_critical_inline_css', 5);
