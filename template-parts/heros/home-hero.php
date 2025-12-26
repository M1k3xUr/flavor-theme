<section class="blog-home-hero">
    <div class="d-block a-center py-150 block-content">
        <h1>Stories, tips & insights <span>from our team</span></h1>
        <p>Discover the latest trends, tutorials, and best practices in web design, development, and digital marketing.</p>
        <?php //get_search_form(); ?>
        <div>
            <form role="search" id="searchform" class="search-form">
                <label>
                    <input type="search" class="search-field" placeholder="Search posts…" id="search-input" name="s" />
                </label>
                <button type="submit" class="search-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search absolute left-6 top-1/2 -translate-y-1/2 w-5 h-5 text-slate-400" data-source-location="components/blog/BlogHero:41:14" data-dynamic-content="false"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.3-4.3"></path></svg>
                </button>
                <!-- <button type="button" id="reset-search">Reset</button> -->
            </form>
        </div>
        <div class="extra-info">
            <div class="article-count">
                <?php
                // display total posts count
                $totalargs = array(
                    'post_type'      => 'post',
                    'posts_per_page' => -1,
                );
                $totalPostquery = new WP_Query( $totalargs );
                $total_posts = $totalPostquery->found_posts;
                echo '<div><strong>' . $total_posts . '</strong></div>';
                echo '<div><small>Articles</small> </div>';
                wp_reset_postdata();
                ?>
            </div>
            <div class="readers-count">
                <div><strong><?php echo flavor_get_post_views(get_the_ID()); ?></strong></div>
                <div><small><?php echo esc_html('Readers', 'flavor'); ?></small></div>
            </div>
        </div>
    </div>
</section>