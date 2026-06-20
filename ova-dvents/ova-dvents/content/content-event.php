<?php $sticky_class = is_sticky()?'sticky':' b-post-1 '; ?>

<?php if( has_post_format('link') ){ ?>

	<article id="post-<?php the_ID(); ?>" <?php post_class('post-wrap '. $sticky_class); ?>  >
		
			<?php
			        $link = get_post_meta( $post->ID, 'format_link_url', true );
			        $link_description = get_post_meta( $post->ID, 'format_link_description', true );
			        
			        if ( is_single() ) {
			                printf( '<h1 class="entry-title"><a href="%1$s" target="blank">%2$s</a></h1>',
			                        $link,
			                        get_the_title()
			                );
			        } else {
			                printf( '<h2 class="entry-title"><a href="%1$s" target="blank">%2$s</a></h2>',
			                        $link,
			                        get_the_title()
			                );
			        }
			?>
			<?php
			        printf( '<a href="%1$s" target="blank">%2$s</a>',
			                $link,
			                $link_description
			        );
			?>
	</article>

<?php }elseif ( has_post_format('aside') ){ ?>

	<article id="post-<?php the_ID(); ?>" <?php post_class('post-wrap '. $sticky_class); ?>  >
			<div class="post-body">
		           <?php the_content(''); /* Display content  */ ?>
		    </div>
	</article>

<?php }else{ ?>

	<article id="post-<?php the_ID(); ?>" <?php post_class('post-wrap '. $sticky_class); ?>  >


			<?php if( has_post_format('audio') ){ ?>

				 <div class="post-media">
		        	<?php dvents_postformat_audio(); /* Display video of post */ ?>
		        </div>

			<?php }elseif(has_post_format('gallery')){ ?>

				<?php dvents_content_gallery(); /* Display gallery of post */ ?>

			<?php }elseif(has_post_format('video')){ ?>

				 <div class="post-media">
		        	<?php dvents_postformat_video(); /* Display video of post */ ?>
		        </div>

			<?php }elseif(has_post_thumbnail()){ ?>

		        <div class="post-media">
		        	<?php dvents_content_thumbnail('full'); /* Display thumbnail of post */ ?>
		        </div>

	        <?php } ?>




	        <div class="post-title">
		            <?php dvents_content_title(); /* Display title of post */ ?>
		    </div>
            <?php
            $time_start = get_post_meta(get_the_ID(),'dvents_met_event_start_time',true);
            $time_start_text = date('F d Y',$time_start);
            $hour_start = date('h A',$time_start);
            $time_end = get_post_meta(get_the_ID(),'dvents_met_event_end_time',true);
            $hour_end = date('h A',$time_end);
            ?>
	        <div class="post-meta">

		        <?php dvents_content_meta_event( $time_start, $time_end ); /* Display Date, Author, Comment */ ?>
		        <div class="b-events__details"><i class="icon icon-map text-primary"></i> <?php echo get_post_meta(get_the_ID(),'dvents_met_event_address',true) ?></div><br>

		    </div>

		    <div class="post-body">
		    	<div class="post-excerpt">
		            <?php dvents_content_body(); /* Display content of post or intro in category page */ ?>
		        </div>
		    </div>

		    <?php if(!is_single()){ ?> 
		            <?php dvents_content_readmore(); /* Display read more button in category page */ ?>
		    <?php }?>

		    <?php if(is_single()){
			    $datestart = date('Y-m-d',$time_start);
			    $dateend = date('Y-m-d',$time_end);
			    if ($datestart ==$dateend) {
				    $hourfromto = '  ,  ' . $hour_start . ' ' . esc_html__( 'to', 'ova-dvents' ) . ' ' . $hour_end;
			    }else{
				    $hourfromto = ' '.$hour_start;
			    }


		        ?>

                
                
                <br>

		    <?php dvents_content_tag(); /* Display tags, category */ ?>
		    <?php } ?>

	</article>


<?php } ?>