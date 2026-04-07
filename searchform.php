<?php
/**
 * Custom Search Form — Lens Studio
 *
 * @package LensStudio
 */
?>
<form role="search" method="get" class="wow-search-form" action="<?php echo esc_url(home_url('/')); ?>">
    <label class="wow-search-form__label" for="wow-search-input">
        <span class="screen-reader-text"><?php esc_html_e('Szukaj:', 'lens-studio'); ?></span>
    </label>
    <input
        type="search"
        id="wow-search-input"
        class="wow-search-form__input"
        placeholder="Czego szukasz?"
        value="<?php echo esc_attr(get_search_query()); ?>"
        name="s"
        autocomplete="off"
    />
    <button type="submit" class="wow-search-form__btn" aria-label="<?php esc_attr_e('Szukaj', 'lens-studio'); ?>">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"/>
            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
    </button>
</form>
