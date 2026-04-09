<?php /*Template Name: reservation */ get_header(); ?>
    
    <section class="banner">
        <div class="main-banner">
            <div class="banner-swiper">
                <div class="swiper-slide">
                    <div class="slider-bg" style="background-image: url(<?php the_field('home_banner_bg'); ?>);">
                        
                        <div class="slider-frame">
                            <?php if ( $home_banner_iframe = get_field( 'home_banner_iframe' ) ) : ?>
	<?php echo $home_banner_iframe; ?>
<?php endif; ?>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </section>
   

<?php get_footer(); ?>