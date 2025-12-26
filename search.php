<?php get_header(); ?>

<div class="search-page">

    <header class="search-header">
        <h1 class="search-title">
            Search results for: "<?php echo esc_html( get_search_query() ); ?>"
        </h1>
    </header>

    <div class="search-results">

        <?php if ( have_posts() ) : ?>

            <?php while ( have_posts() ) : the_post(); ?>

                <article class="search-card">
                    <h2 class="search-card-title">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h2>

                    <div class="search-card-meta">
                        <span><?php echo get_the_date(); ?></span>
                        <span>•</span>
                        <span><?php echo get_the_author(); ?></span>
                    </div>

                    <div class="search-card-excerpt">
                        <?php the_excerpt(); ?>
                    </div>
                </article>

            <?php endwhile; ?>

            <div class="search-pagination">
                <?php the_posts_pagination(); ?>
            </div>

        <?php else : ?>

            <div class="no-results">
                <h2>No results found</h2>
                <p>Try searching again with different keywords.</p>

                <?php get_search_form(); ?>
            </div>

        <?php endif; ?>

    </div>

</div>

<?php get_footer(); ?>
