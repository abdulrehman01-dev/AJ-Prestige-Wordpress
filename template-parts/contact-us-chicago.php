
<?php /*Template Name: Contact-Us-sub */ get_header(); ?>
    <main id="main">
        <section class="mainn-banner" style="background-image: url(<?php the_field('banner_bg_image'); ?>);">
            <div class="container">
                <h1><?php the_field('banner_title'); ?></h1>
            </div>
        </section>
        <section class="contact2-send-message">
            <div class="container">
                <h2 class="animation-custom"><?php the_field('contact_form_title'); ?></h2>
                <div class="contact2-inner-send-message">

                    <div class="contact2-send-message-right">
                        <h2 class="animation-custom"><?php the_field('contact_form_heading','option'); ?></h2>
                       <?php echo do_shortcode( '[contact-form-7 id="06ffd70" title="contact us form"]' ); ?>
                    </div>
                </div>
            </div>
        </section>
                                    <section class="contact-map">
  <div class="container">
    <div class="inner-contct-map">
      <div class="contct-map-left">
        <h3><?php the_field('banner_title'); ?></h3>
        <div class="contct-map-left-list">
          <ul>
            <?php if ( have_rows( 'contact_map_repeater' ) ) : ?>
<?php while ( have_rows( 'contact_map_repeater' ) ) :
		the_row(); ?>
            <li><a href="<?php the_sub_field('contct_list_link'); ?>"><img src="<?php the_sub_field('contct_list_icon'); ?>"><?php the_sub_field('contct_list_text'); ?></a></li>
            <?php endwhile; ?>
<?php endif; ?>
          </ul>
        </div>
        <div class="bussness-hourss">
          <h3><?php the_field('bussines_hour_text'); ?></h3>
          <span><?php the_field('business_hour_day'); ?></span>
          <p><?php the_field('business_hour_time'); ?></p>
          <a href="<?php the_field('get_direction_link'); ?>">Get Directions</a>
        </div>
      </div>
      <div class="contct-map-right">
        
            <iframe src="<?php the_field('map_address'); ?>" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      </div>
    </div>
  </div>
</section>
        
    </main>

    <?php get_footer(); ?>