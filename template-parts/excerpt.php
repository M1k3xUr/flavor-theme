<?php
/**
 * Template part for displaying excerpt content
 *
 * @package Flavor
 */

// if ( has_excerpt() ) {
    echo '<article class="entry-excerpt rounded-3x1" style="opacity:1; transform:none;border-width:1px;">';
        echo '<a href="' . esc_url(get_permalink()) . '">';
            echo '<div class="h-full rounded-3x1 overflow-hidden bg-white border-slate-100 hover:border-slate-200 hover:shadow-xl hover:scale-2 hover:blur-10 transition-all duration-500">';
                echo '<div class="pos-relative overflow-hidden aspect-16-10">';
                    the_post_thumbnail('post-thumbnail', ['class' => 'w-full h-full object-cover transform transition-transform duration-700']);
                echo '</div>';
                echo '<div class="p-6 lg:p-8">';
                ?>  <div class="flex items-center gap-4 text-sm text-slate-500 mb-4">
                        <!-- Date, Read time, post views -->
                         <small>
                            <?php the_time( 'F jS, Y' ); ?> by <?php the_author(); ?>
                        </small>
                    </div>
                <?php
                    the_title( '<h4 class="text-2xl font-bold text-slate-900 mb-3 group-hover:text-indigo-600 transition-colors duration-300 line-clamp-2">', '</h4>' );
                    echo '<p class="text-slate-600 leading-relaxed mb-6 line-clamp-3">' . wp_trim_words( get_the_excerpt(), 20, '...' ) . '</p>';
                ?>
                    <div class="flex items-center justify-between pt-6 border-t border-slate-100">
                        <!-- author, read more -->
                    </div>
                <?php
                echo '</div>';
            echo '</div>';
        echo '</a>';
    echo '</article>';
// } else {
//     echo wp_trim_words( get_the_content(), 40, '...' );
// }
?>