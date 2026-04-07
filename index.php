<?php
/**
 * Fallback template — Lens Studio
 *
 * @package LensStudio
 */

get_header(); ?>

<main class="wow-main" role="main">
    <section class="wow-inner-hero">
        <div class="wow-container">
            <h1 class="wow-inner-hero__title wow-load-reveal">
                <?php
                if (is_home()) {
                    echo 'Blog';
                } elseif (is_archive()) {
                    the_archive_title();
                } elseif (is_search()) {
                    printf('Wyniki wyszukiwania: „%s"', get_search_query());
                } else {
                    the_title();
                }
                ?>
            </h1>
        </div>
    </section>

    <section class="wow-section wow-section--light" style="--section-pad: 100px;">
        <div class="wow-container">
            <?php if (have_posts()) : ?>
                <div class="wow-posts-grid">
                    <?php while (have_posts()) : the_post(); ?>
                        <article class="wow-post-card wow-scroll-reveal">
                            <?php if (has_post_thumbnail()) : ?>
                                <a href="<?php the_permalink(); ?>" class="wow-post-card__thumb">
                                    <?php the_post_thumbnail('lens-portfolio'); ?>
                                </a>
                            <?php endif; ?>
                            <div class="wow-post-card__body">
                                <h2 class="wow-post-card__title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                                <p class="wow-post-card__excerpt"><?php the_excerpt(); ?></p>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
                <div class="wow-pagination">
                    <?php the_posts_pagination(['mid_size' => 2]); ?>
                </div>
            <?php else : ?>
                <p class="wow-no-results">Nie znaleziono treści.</p>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
