<?php get_header(); ?>



<section class="b-404">
    <div class="container">
        <div class="row">
            <div class="">
                <h2 class="b-404__title"><?php esc_html_e( 'Sorry, the page could not be found!', 'ova-dvents' ); ?></h2>
                <p class="b-404__info"><?php esc_html_e( 'The page you are looking for is not available or might have been removed. Please try search or', 'ova-dvents' ); ?></p><a href="<?php echo esc_url( home_url( '/' ) );  ?>" class="btn btn-primary"><?php esc_html_e( 'go to home page', 'ova-dvents' ); ?></a>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>

