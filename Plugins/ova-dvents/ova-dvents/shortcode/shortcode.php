<?php
/**
 * Created by PhpStorm.
 * User: mrhoang
 * Date: 6/1/17
 * Time: 4:13 PM
 */



add_shortcode('dvents_quick_link', 'dvents_quick_link');
function dvents_quick_link($atts, $content = null) {
	$atts = shortcode_atts(
		array(
			'class'	=> '',
		), $atts);
	$html = '<ul class="footer-list list list-mark-4 list-unstyled '.$atts['class'].'">
	            '.do_shortcode($content).'
	        </ul>';
	return $html;
}


add_shortcode('dvents_quick_link_item', 'dvents_quick_link_item');
function dvents_quick_link_item($atts, $content = null) {

	$atts = shortcode_atts(
		array(
			'text'	=> '',
			'link'	=> '',
		), $atts);

	$html = '<li class="footer-list__item"><a href="'.$atts['link'].'" class="footer-list__link">'.$atts['text'].'</a></li>';

	return $html;

}