<?php if( is_active_sidebar('footer_subcriber') || is_active_sidebar('footer_first') || is_active_sidebar('footer_second') || is_active_sidebar('footer_third') || is_active_sidebar('footer_fourth') || is_active_sidebar('footer_copyright') || is_active_sidebar('footer_social') ){ ?>

<footer class="footer">
	<div class="footer__main">
		<div class="container">
			<?php if( get_theme_mod( 'logo', '' ) != '' ) { ?>
			<div class="row">
				<div class="col-xs-12">
					<div class="text-center"><a href="<?php echo esc_url(home_url('/')); ?>" class="footer__logo"><img src="<?php echo  get_theme_mod( 'logo', '' )  ?>" alt="<?php bloginfo('name');  ?>" class="img-responsive"/></a></div>
				</div>
			</div>
            <?php } ?>
			<div class="row">
				<div class="col-md-8 col-md-offset-2">
					<?php if(is_active_sidebar('footer_subcriber')){ ?>
						<?php  dynamic_sidebar('footer_subcriber'); ?>
					<?php } ?>
				</div>
			</div>
			<div class="row">
				<div class="col-md-3">
					<div class="footer-section">
						<?php if(is_active_sidebar('footer_first')){ ?>
							<?php  dynamic_sidebar('footer_first'); ?>
						<?php } ?>
					</div>
				</div>
				<div class="col-md-3">
					<section class="footer-section">
						<?php if(is_active_sidebar('footer_second')){ ?>
							<?php  dynamic_sidebar('footer_second'); ?>
						<?php } ?>
					</section>
				</div>
				<div class="col-md-3">
					<section class="footer-section">
						<?php if(is_active_sidebar('footer_third')){ ?>
							<?php  dynamic_sidebar('footer_third'); ?>
						<?php } ?>
					</section>
				</div>
				<div class="col-md-3">
					<section class="footer-section">
						<?php if(is_active_sidebar('footer_fourth')){ ?>
							<?php  dynamic_sidebar('footer_fourth'); ?>
						<?php } ?>
					</section>
				</div>
			</div>
		</div>
	</div>
	<div class="footer__bottom">
		<div class="container">
			<div class="row">
				<div class="col-xs-12">
					<?php if(is_active_sidebar('footer_copyright')){ ?>
						<?php  dynamic_sidebar('footer_copyright'); ?>
					<?php } ?>
					<ul class="social-net list-inline pull-right">
						<?php if(is_active_sidebar('footer_social')){ ?>
							<?php  dynamic_sidebar('footer_social'); ?>
						<?php } ?>
					</ul>
				</div>
			</div>
		</div>
	</div>
</footer>
<?php } ?>