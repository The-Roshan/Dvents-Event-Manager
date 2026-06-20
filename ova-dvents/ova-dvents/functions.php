<?php
	if(defined('DVENTS_URL') 	== false) 	define('DVENTS_URL', get_template_directory());
	if(defined('DVENTS_URI') 	== false) 	define('DVENTS_URI', get_template_directory_uri());

	
	
	// require libraries, function
	require( DVENTS_URL.'/framework/init.php' );

	// Add js, css
	require( DVENTS_URL.'/extend/add_js_css.php' );

	// register menu, widget
	require( DVENTS_URL.'/extend/register_menu_widget.php' );
	

	// require menu
	require_once (DVENTS_URL.'/extend/ova_walker_nav_menu.php');

	require_once( DVENTS_URL.'/templates/open_layout.php' );

	require_once( DVENTS_URL.'/templates/close_layout.php' );

	// require content
	require_once (DVENTS_URL.'/content/define_blocks_content.php');
	
	// require breadcrumbs
	require( DVENTS_URL.'/extend/breadcrumbs.php' );

	
	
	// Require customize
	if( is_user_logged_in() ){
		require( DVENTS_URL.'/framework/customize_google_font/customizer_google_font.php' );
		require( DVENTS_URL.'/extend/customizer.php' );
	}

	// Require metabox
	if( is_admin() ){
		require( DVENTS_URL.'/extend/metabox.php' );
		// Require TGM
		require_once ( DVENTS_URL.'/extend/active_plugins.php' );		
	}



add_filter('nav_menu_css_class', 'dvents_menu_attributes_filter', 100, 1);
add_filter('nav_menu_item_id', 'dvents_menu_attributes_filter', 100, 1);
add_filter('page_css_class', 'dvents_menu_attributes_filter', 100, 1);
function dvents_menu_attributes_filter($var) {
	return is_array($var) ? array() : '';
}
