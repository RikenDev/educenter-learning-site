<?php get_header(); ?>
<!-- page title -->
<section class="page-title-section overlay" data-background="<?php echo get_field('event_background_image','options'); ?>">
  <div class="container">
    <div class="row">
      <div class="col-md-8">
        <ul class="list-inline custom-breadcrumb mb-2">
          <li class="list-inline-item"><a class="h2 text-primary font-secondary" href="index.html">Home</a></li>
          <li class="list-inline-item text-white h3 font-secondary nasted"><?php echo get_field('event_heading','options'); ?></li>
        </ul>
        <p class="text-lighten mb-0"><?php echo get_field('event_description','options'); ?></p>
      </div>
    </div>
  </div>
</section>
<!-- /page title -->

<!-- courses -->
<section class="section">
  <div class="container">
    <div class="row">
      <!-- event -->
      <?php
    $args = array(  
        'post_type' => 'events',
        'post_status' => 'publish',
    ); 
    
    $loop = new WP_Query( $args ); 
?>
      <?php while ( $loop->have_posts() ) : $loop->the_post();?>
      <div class="col-lg-4 col-sm-6 mb-5">
        <div class="card border-0 rounded-0 hover-shadow">
          <div class="card-img position-relative">
            <img class="card-img-top rounded-0" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="event thumb">
            <?php the_content(); ?>
          </div>
          <div class="card-body">
            <!-- location -->
            <p><i class="ti-location-pin text-primary mr-2"></i>Dhanmondi Lake, Dhaka</p>
            <a href="<?php the_permalink(); ?>">
              <h4 class="card-title"><?php the_title(); ?></h4>
            </a>
          </div>
        </div>
      </div>
      <?php endwhile; wp_reset_postdata(); ?>

    </div>
  </div>
</section>
<!-- /courses -->

<?php get_footer(); ?>