<!DOCTYPE html>
<html <?php language_attributes(); ?> >

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=<?php bloginfo( 'charset' ); ?>" />
    <link rel="profile" href="http://gmpg.org/xfn/11">
    <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0"/>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?> >

    <div class="ovatheme_container_<?php echo esc_attr(dvents_get_current_width_site()); ?> l-theme animated-css">
        <div class="wrapper">
    	
        <?php  $header = dvents_get_current_header(); 
			get_template_part( 'header/header', $header ); ?>

        <?php do_action('dvents_open_layout');  ?>