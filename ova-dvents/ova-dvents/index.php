<?php get_header(); ?>

					
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <?php get_template_part( 'content/content', 'post' ); ?>
<?php endwhile; ?>
    <div class="pagination-wrapper">
        <?php dvents_pagination_theme(); ?>
	</div>
<?php else : ?>
        <?php get_template_part( 'content/content', 'none' ); ?>
<?php endif; ?>
				

<?php
get_footer(); ?>