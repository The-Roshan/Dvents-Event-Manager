<?php get_header();
?>
<div class="l-main-content posts-group">
<?php
if ( have_posts() ) : while ( have_posts() ) : the_post();

	get_template_part( 'content/content', 'event' );

    if ( comments_open() || get_comments_number() ) {
    	comments_template();
    }
	
endwhile; else :
    get_template_part( 'content/content', 'none' );
endif;
?>
</div>
	<?php
get_footer(); ?>
