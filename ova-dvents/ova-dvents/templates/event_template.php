<?php
/** Template Name: Event Template */
get_header();
?>



<?php $show_page_heading = get_post_meta(dvents_get_current_id(), "dvents_met_page_heading", true) ? get_post_meta(dvents_get_current_id(), "dvents_met_page_heading", true):'yes'; ?>
<?php if($show_page_heading == 'yes'){ ?>
    <h2 class="post-title"><?php the_title();?> </h2>
<?php } ?>

<?php 
    $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
    $args = array(    
        'paged' => $paged,
        'post_type' => 'event',
        'orderby'   => 'date',
    );
    $blog = new WP_Query($args);
    $i = 0;
    if ( $blog->have_posts() ) : while ( $blog->have_posts() ) : $blog->the_post(); ?>
	    <?php echo ($i == 0)?'<div class="row" >':'' ?>
        <?php get_template_part( 'content/content', 'listevent' ); ?>
        <?php $i++ ?>
	    <?php if ($i == 4) {echo '</div>';$i=0;} ?>
    <?php endwhile; ?>
	    <?php if ($i != 0) echo '</div>';?>
        <div class="clearfix" ></div>
        <div class="ui-decor-1 ui-decor-1_full-width"><img src="<?php echo get_template_directory_uri() ?>/assets/media/general/ui-decor-1.png" alt="decor" class="center-block"></div>
        <div class="row">
            <div class="col-xs-12 pagination-event" >

                <?php
                    global $wp_query;

                    $big = 999999999; // need an unlikely integer
                    $pages = paginate_links(array(
                                 'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
                                 'format' => '?paged=%#%',
                                 'current' => max(1, get_query_var('paged') ),
                                 'total' => $blog->max_num_pages,
                                 'next_text'    => wp_kses( __('<i class="fa fa-chevron-right"></i>', 'ova-dvents'), true),
                                 'prev_text'    => wp_kses( __('<i class="fa fa-chevron-left"></i>', 'ova-dvents'), true),
                                 'type'         => 'array',
                             ) );

                    if( is_array( $pages ) ) {
                        echo '<div class="pagination__title bg-primary_a">';
                        esc_html_e('Pages', 'ova-dvents');
                        echo '</div>';
                        $paged = ( get_query_var('paged') == 0 ) ? 1 : get_query_var('paged');
                        echo wp_kses( __('<ul class="pagination">', 'ova-dvents'), true);
                        foreach ( $pages as $page ) {
                                echo wp_kses( __('<li>', 'ova-dvents'), true) .wp_kses($page,true). wp_kses( __('</li>', 'ova-dvents'), true);
                        }
                       echo wp_kses( __('</ul>', 'ova-dvents'), true ) ;
                    }
                ?>
            </div>
        </div>
    <?php else : ?>
            <p><?php esc_html_e('Sorry, no pages matched your criteria.', 'ova-dvents'); ?></p>
    <?php endif; wp_reset_postdata(); ?>

    
<?php
get_footer();
?>