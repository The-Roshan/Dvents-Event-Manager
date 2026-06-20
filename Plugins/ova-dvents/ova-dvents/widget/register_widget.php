<?php
/**
 * Created by PhpStorm.
 * User: mrhoang
 * Date: 6/18/17
 * Time: 10:47 PM
 */

/* Register Widget */
add_action( 'widgets_init', 'dvents_widgets_init' );
function dvents_widgets_init() {
	$args_header_left = array(
		'name'          => esc_html__( 'Header left', 'ova-dvents' ),
		'id'            => "header_left",
		'description'   => esc_html__( 'Show contact info', 'ova-dvents' ),
		'class'         => '',
		'before_widget' => '',
		'after_widget'  => "",
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => "</h4>",
	);
	register_sidebar( $args_header_left );


	$args_header_right = array(
		'name'          => esc_html__( 'Header right', 'ova-dvents' ),
		'id'            => "header_right",
		'description'   => esc_html__( 'Show contact info', 'ova-dvents' ),
		'class'         => '',
		'before_widget' => '',
		'after_widget'  => "",
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => "</h4>",
	);
	register_sidebar( $args_header_right );

	$args_header_social = array(
		'name'          => esc_html__( 'Header social', 'ova-dvents' ),
		'id'            => "header_social",
		'description'   => esc_html__( 'Show header social', 'ova-dvents' ),
		'class'         => '',
		'before_widget' => '',
		'after_widget'  => "",
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => "</h4>",
	);
	register_sidebar( $args_header_social );

	$args_header_call_us = array(
		'name'          => esc_html__( 'Header call us', 'ova-dvents' ),
		'id'            => "header_call_us",
		'description'   => esc_html__( 'Show header call us', 'ova-dvents' ),
		'class'         => '',
		'before_widget' => '',
		'after_widget'  => "",
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => "</h4>",
	);
	register_sidebar( $args_header_call_us );


	$args_footer_subcriber = array(
		'name'          => esc_html__( 'Footer subcriber', 'ova-dvents' ),
		'id'            => "footer_subcriber",
		'description'   => esc_html__( 'Show Footer subcriber', 'ova-dvents' ),
		'class'         => '',
		'before_widget' => '',
		'after_widget'  => "",
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => "</h4>",
	);
	register_sidebar( $args_footer_subcriber );


	$args_footer_1 = array(
		'name'          => esc_html__( 'Footer first', 'ova-dvents' ),
		'id'            => "footer_first",
		'description'   => esc_html__( 'Show content footer first', 'ova-dvents' ),
		'class'         => '',
		'before_widget' => '',
		'after_widget'  => "",
		'before_title'  => '<h3 class="footer-section__title ui-title-inner"><i class="ui-decor-2 bg-primary"></i>',
		'after_title'   => "</h3>",
	);
	register_sidebar( $args_footer_1 );


	$args_footer_2 = array(
		'name'          => esc_html__( 'Footer second', 'ova-dvents' ),
		'id'            => "footer_second",
		'description'   => esc_html__( 'Show content footer first', 'ova-dvents' ),
		'class'         => '',
		'before_widget' => '',
		'after_widget'  => "",
		'before_title'  => '<h3 class="footer-section__title ui-title-inner"><i class="ui-decor-2 bg-primary"></i>',
		'after_title'   => "</h3>",
	);
	register_sidebar( $args_footer_2 );


	$args_footer_3 = array(
		'name'          => esc_html__( 'Footer third', 'ova-dvents' ),
		'id'            => "footer_third",
		'description'   => esc_html__( 'Show content footer third', 'ova-dvents' ),
		'class'         => '',
		'before_widget' => '',
		'after_widget'  => "",
		'before_title'  => '<h3 class="footer-section__title ui-title-inner"><i class="ui-decor-2 bg-primary"></i>',
		'after_title'   => "</h3>",
	);
	register_sidebar( $args_footer_3 );

	$args_footer_4 = array(
		'name'          => esc_html__( 'Footer fourth', 'ova-dvents' ),
		'id'            => "footer_fourth",
		'description'   => esc_html__( 'Show content footer fourth', 'ova-dvents' ),
		'class'         => '',
		'before_widget' => '',
		'after_widget'  => "",
		'before_title'  => '<h3 class="footer-section__title ui-title-inner"><i class="ui-decor-2 bg-primary"></i>',
		'after_title'   => "</h3>",
	);
	register_sidebar( $args_footer_4 );

	$args_footer_copyright = array(
		'name'          => esc_html__( 'Footer copyright', 'ova-dvents' ),
		'id'            => "footer_copyright",
		'description'   => esc_html__( 'Show content copyright', 'ova-dvents' ),
		'class'         => '',
		'before_widget' => '',
		'after_widget'  => "",
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => "</h4>",
	);
	register_sidebar( $args_footer_copyright );


	$args_footer_social = array(
		'name'          => esc_html__( 'Footer social', 'ova-dvents' ),
		'id'            => "footer_social",
		'description'   => esc_html__( 'Show social icon', 'ova-dvents' ),
		'class'         => '',
		'before_widget' => '',
		'after_widget'  => "",
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => "</h4>",
	);
	register_sidebar( $args_footer_social );
}