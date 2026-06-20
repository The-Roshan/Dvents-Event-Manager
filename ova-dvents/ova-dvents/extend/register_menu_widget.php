<?php
/* Register Menu */
add_action( 'init', 'dvents_register_menus' );
function dvents_register_menus() {
	register_nav_menus(
		array(
			'primary'    => esc_html__( 'Primary Menu', 'ova-dvents' ),
			'fullscreen' => esc_html__( 'Full screen Menu', 'ova-dvents' ),
			'mobile'     => esc_html__( 'Menu mobile', 'ova-dvents' ),
		)
	);
}


/* Register Widget */
add_action( 'widgets_init', 'dvents_second_widgets_init' );
function dvents_second_widgets_init() {

	$args_blog = array(
		'name'          => esc_html__( 'Main Sidebar', 'ova-dvents' ),
		'id'            => "main-sidebar",
		'description'   => esc_html__( 'Main Sidebar', 'ova-dvents' ),
		'class'         => '',
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => "</div>",
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => "</h4>",
	);
	register_sidebar( $args_blog );

}

