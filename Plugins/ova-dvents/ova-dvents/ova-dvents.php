<?php
/**
 
* Plugin Name: Ova Dvents
 
* Plugin URI: ovathemes.com
 
* Description: A plugin to create custom post type,  shortcode...
 
* Version:  1.2.1
 
* Author: Ovatheme
 
* Author URI: ovathemes.com
 
* License:  GPL2
 
*/

include dirname( __FILE__ ) . '/custom-post-type/post-type.php';
add_filter('widget_text','do_shortcode');
add_image_size('size_90x80', 90, 80);
add_image_size('size_292x300', 292, 300);
add_image_size('size_292x390', 292, 390);
add_image_size('size_322x180', 322, 180);
add_image_size('size_380x290', 380, 290);
add_image_size('size_780x350', 780, 350);
add_image_size('size_780x400', 780, 400);



foreach (glob(dirname( __FILE__ ) . '/shortcode/*.php') as $filename)
{
	include $filename;

}
foreach (glob(dirname( __FILE__ ) . '/widget/*.php') as $filename)
{
	include $filename;

}

add_filter('dvents_content_social', 'dvents_content_social', 0);

if ( ! function_exists( 'dvents_content_social' ) ) {
 	function dvents_content_social( ) { ?>
 		<ul class="social-net list-inline clearfix">
			<li><a class="social-net__link text-primary_h" target="_blank" href="http://www.facebook.com/sharer.php?u=<?php echo get_the_permalink(); ?>"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
			<li><a class="social-net__link text-primary_h" target="_blank" href="https://twitter.com/share?url=<?php echo get_the_permalink(); ?>&amp;text=<?php echo urlencode(get_the_title()); ?>&amp;hashtags=simplesharebuttons"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
			<li><a class="social-net__link text-primary_h" target="_blank" href="http://vkontakte.ru/share.php?url=<?php echo get_the_permalink(); ?>"><i class="fa fa-vk" aria-hidden="true"></i></a></li>
			<li><a class="social-net__link text-primary_h" target="_blank" href="http://www.tumblr.com/share/link?url=<?php echo get_the_permalink(); ?>&amp;title=<?php echo urlencode(get_the_title()); ?>"><i class="fa fa-tumblr" aria-hidden="true"></i></a></li>
			
		</ul>
 	<?php }
 }




return true;