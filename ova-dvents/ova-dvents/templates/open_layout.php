<?php

function dvents_open_layout(){

	// Open layout
	$main_layout = dvents_get_current_main_layout();
	$width_main_content = ($main_layout == 'no_sidebar' ) ? 'ovatheme_nosidebar' : dvents_width_main_content();
	if( is_404() ) $width_main_content = 'col-md-12';
	?>
		<section class="page-section ">
		    <div class="container">
		        <div class="row">
		            <div class=" <?php echo esc_attr($width_main_content); ?>" >
	<?php 

}

add_action( 'dvents_open_layout', 'dvents_open_layout' );



