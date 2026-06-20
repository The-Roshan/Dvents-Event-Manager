<?php get_header(); ?>

<div class="l-main-content posts-group">

<!-- Get content -->
<header class="page-header">
	<h2 class="page-title">
		<?php esc_html_e('Search Results for: ','ova-dvents'); printf( '<span>%s</span>', get_search_query() ); ?>
	</h2>
</header>

<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <?php get_template_part( 'content/content', 'search' ); ?>
<?php endwhile; ?>
    <div class="pagination-wrapper">
        <?php dvents_pagination_theme(); ?>
	</div>
<?php else : ?>
        <?php get_template_part( 'content/content', 'none' ); ?>
<?php endif; ?>

</div>

<?php get_footer(); ?>