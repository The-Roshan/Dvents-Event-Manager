<?php 

function dvents_close_layout(){
	
	// Close layout
	wp_reset_postdata();
	$main_layout = dvents_get_current_main_layout();
	$width_sidebar = dvents_width_sidebar();

	?>
		</div>


	<?php if( ( $main_layout == "right_sidebar" || $main_layout == "left_sidebar" ) && !is_404() ){ ?>
	    <div class="<?php echo esc_attr($width_sidebar); ?>">
	       <?php get_sidebar(); ?>
	    </div>
	<?php } ?>


	</div></div></section>

	<?php 

}

add_action( 'dvents_close_layout', 'dvents_close_layout' );










