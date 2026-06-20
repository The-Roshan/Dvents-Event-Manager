<?php
$src        = get_post_meta(get_the_ID(),'dvents_met_featured_image',true);
$time_start = get_post_meta( get_the_ID(), 'dvents_met_event_start_time', true );
?>

<div class="owl-item col-lg-3 col-sm-6 ">
    <section class="b-events-2 text-center">
      <div class="b-events-2__media"><img src="<?php echo esc_html($src) ?>" alt="<?php the_title() ?>" class="img-responsive image-event-2"/>
        <div class="b-events-calendar" >
          <div class="b-events-calendar__wrap" >
                <span class=""><?php echo date('F d Y , h A',$time_start); ?></span>
          </div>
        </div>
      </div>
      <div class="ui-decor-2 ui-decor-2_vert bg-primary"></div>
      <h3 class="b-events-2__title"><a href="<?php the_permalink() ?>"><?php the_title() ?></a></h3>
      <div class="b-events__details"><i class="icon icon-map"></i> <?php echo get_post_meta( get_the_ID(), 'dvents_met_event_address', true ) ?></div>
    </section>
</div>
