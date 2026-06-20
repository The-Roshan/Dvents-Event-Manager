    <div class="header-search open-search">
        <div class="container">
            <div class="row">
                <div class="col-sm-8 col-sm-offset-2 col-xs-10 col-xs-offset-1">
                    <div class="navbar-search">
                        <form class="search-global" action="<?php echo esc_url( home_url( '/' ) ); ?>"  >
                            <input type="text" placeholder="<?php echo esc_html__( "Type to search", 'ova-dvents' ) ?>" autocomplete="off" name="s" value="" class="search-global__input"/>
                            <button class="search-global__btn"><i class="icon stroke icon-Search"></i></button>
                            <div class="search-global__note"><?php echo esc_html__( "Begin typing your search above and press return to search.", 'ova-dvents' ) ?></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <button type="button" class="search-close close"><i class="fa fa-times"></i></button>
    </div>

    <div data-off-canvas="mobile-slidebar left overlay">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="navbar-brand scroll">
		    <?php if( get_theme_mod( 'logo', '' ) != '' ) { ?>
                <img src="<?php  echo esc_url( get_theme_mod('logo', '') ); ?>" class="normal-logo" alt="<?php bloginfo('name');  ?>">
                <img src="<?php  echo esc_url( get_theme_mod('logo_dark', '') ); ?>" alt="<?php bloginfo('name');  ?>" class="scroll-logo hidden-xs"/>
		    <?php }else { ?> <span class="blogname"><?php bloginfo('name');  ?></span><?php } ?>
        </a>
        <?php
        wp_nav_menu( array(
            'menu'            => '',
            'theme_location'  => 'mobile',
            'depth'           => 3,
            'container'       => '',
            'container_class' => '',
            'container_id'    => '',
            'menu_class'      => 'nav navbar-nav',
            'fallback_cb'     => 'dvents_wp_bootstrap_navwalker::fallback',
            'walker'          => new dvents_wp_bootstrap_navwalker()
        ) ); ?>
    </div>

    <div class="wrap-fixed-menu" id="fixedMenu">
        <nav class="fullscreen-center-menu">
            <div class="menu-main-menu-container">
	            <?php

	            wp_nav_menu( array(
		            'menu'            => '',
		            'theme_location'  => 'fullscreen',
		            'depth'           => 3,
		            'container'       => '',
		            'container_class' => '',
		            'container_id'    => '',
	            ) ); ?>

            </div>
        </nav>
        <button type="button" class="fullmenu-close"><i class="fa fa-times"></i></button>
    </div>
<div class="header-demo">
<header class="header header-topbar-hidden header-full-width navbar-fixed-top header-color-white header-logo-white header-topbarbox-1-left header-topbarbox-2-right header-navibox-1-left header-navibox-2-right header-navibox-3-right header-navibox-4-right">
    <div class="container container-boxed-width">
        <div class="top-bar">
            <div class="container">
                <div class="header-topbarbox-1">
                    <ul>
	                    <?php if(is_active_sidebar('header_left')){ ?>
		                    <?php  dynamic_sidebar('header_left'); ?>
	                    <?php } ?>
                    </ul>
                </div>
                <div class="header-topbarbox-2">
                    <ul class="social-net list-inline">
		                <?php if(is_active_sidebar('header_right')){ ?>
			                <?php  dynamic_sidebar('header_right'); ?>
		                <?php } ?>
                    </ul>
                    <!-- end social-list-->
                </div>
            </div>
        </div>
        <nav id="nav" class="navbar">
            <div class="container">
                <div class="header-navibox-1">
                    <!-- Mobile Trigger Start-->
                    <button class="menu-mobile-button visible-xs-block js-toggle-mobile-slidebar toggle-menu-button">
                        <i class="toggle-menu-button-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                            <span></span>
                        </i>
                    </button>
                    <!-- Mobile Trigger End-->
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="navbar-brand scroll">
	                    <?php if( get_theme_mod( 'logo', '' ) != '' ) { ?>
                            <img src="<?php  echo esc_url( get_theme_mod('logo', '') ); ?>" class="normal-logo" alt="<?php bloginfo('name');  ?>">
                            <img src="<?php  echo esc_url( get_theme_mod('logo_dark', '') ); ?>" alt="<?php bloginfo('name');  ?>" class="scroll-logo hidden-xs"/>
	                    <?php }else { ?> <span class="blogname"><?php bloginfo('name');  ?></span><?php } ?>
                    </a>
                </div>

                <div class="header-navibox-3">
                    <ul class="nav navbar-nav hidden-xs clearfix vcenter">
                        <li><a href="#" class="btn_header_search"><i class="stroke icon-Search"></i></a></li>
	                    <?php if(is_active_sidebar('header_social')){ ?>
		                    <?php  dynamic_sidebar('header_social'); ?>
	                    <?php } ?>
                        <li>
                            <button class="js-toggle-screen toggle-menu-button">
                                <i class="toggle-menu-button-icon">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </i>
                            </button>
                        </li>
	                    <?php if(is_active_sidebar('header_call_us')){ ?>
		                    <?php  dynamic_sidebar('header_call_us'); ?>
	                    <?php } ?>
                    </ul>
                </div>
                <div class="header-navibox-2">
	                <?php

	                wp_nav_menu( array(
		                'menu'            => '',
		                'theme_location'  => 'primary',
		                'depth'           => 3,
		                'container'       => '',
		                'container_class' => '',
		                'container_id'    => '',
		                'menu_class'      => 'yamm main-menu nav navbar-nav',
		                'fallback_cb'     => 'dvents_wp_bootstrap_navwalker::fallback',
		                'walker'          => new dvents_wp_bootstrap_navwalker()
	                ) ); ?>

                </div>
            </div>
        </nav>
    </div>
</header>
</div>

<?php

$show_breadcrumbs = get_post_meta( get_the_id(), 'dvents_met_show_breadcrumbs', true );
$bg_header = get_post_meta( get_the_id(), 'dvents_met_bg_header', true );
?>

<?php if( $bg_header != '' || get_post_meta( get_the_id(), 'dvents_met_header_title', true ) != ''  ){ ?>
<div class="b-title-page area-bg area-bg_dark " style="background-image: url(<?php echo esc_html($bg_header) ?>)">
    <div class="area-bg__inner">
        <div class="container">
            <div class="row">
                <div class="col-xs-12">
                    <?php if(get_post_meta( get_the_id(), 'dvents_met_header_title', true )!=''){ ?>
                        <div class="ui-decor-2 ui-decor-2_vert bg-primary"></div>
                        <h1 class="b-title-page__title"><?php echo get_post_meta( get_the_id(), 'dvents_met_header_title', true )  ?></h1>
                    <?php } ?>
                    <?php if($show_breadcrumbs == 'true'){ ?>
	                <?php dvents_breadcrumbs() ?>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php } ?>