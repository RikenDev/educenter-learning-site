<?php get_header(); ?>

<!-- hero slider -->
<section class="hero-section overlay bg-cover" data-background="<?php echo get_field('banner_image'); ?>">
  <div class="container">
    <div class="hero-slider">
      <!-- slider item -->
      <?php if( have_rows('banner_slider') ): while( have_rows('banner_slider') ) : the_row(); ?>
      <div class="hero-slider-item">
        <div class="row">
          <div class="col-md-8">
            <h1 class="text-white" data-animation-out="fadeOutRight" data-delay-out="5" data-duration-in=".3" data-animation-in="fadeInLeft" data-delay-in=".1"><?php echo get_sub_field('slider_heading'); ?></h1>
            <p class="text-muted mb-4" data-animation-out="fadeOutRight" data-delay-out="5" data-duration-in=".3" data-animation-in="fadeInLeft" data-delay-in=".4"><?php echo get_sub_field('slider_description'); ?></p>
            <a href="<?php echo get_permalink(get_page_by_path('contact')); ?>" class="btn btn-primary" data-animation-out="fadeOutRight" data-delay-out="5" data-duration-in=".3" data-animation-in="fadeInLeft" data-delay-in=".7"><?php echo get_sub_field('btn_text'); ?></a>
          </div>
        </div>
      </div>
      <?php endwhile; endif; ?>
    </div>
  </div>
</section>
<!-- /hero slider -->

<!-- banner-feature -->
<section class="bg-gray overflow-md-hidden">
  <div class="container-fluid p-0">
    <div class="row no-gutters">
      <div class="col-xl-4 col-lg-5 align-self-end">
        <img class="img-fluid w-100" src="<?php echo get_field('banner_feature_image'); ?>" alt="banner-feature">
      </div>
      <div class="col-xl-8 col-lg-7">
        <div class="row feature-blocks bg-gray justify-content-between">
        <?php if( have_rows('scholarship_details') ): while( have_rows('scholarship_details') ) : the_row(); ?>
          <div class="col-sm-6 col-xl-5 mb-xl-5 mb-lg-3 mb-4 text-center text-sm-left">
            <i class="<?php echo get_sub_field('section_icon'); ?> mb-xl-4 mb-lg-3 mb-4 feature-icon"></i>
            <h3 class="mb-xl-4 mb-lg-3 mb-4"><?php echo get_sub_field('section_heading'); ?></h3>
            <p><?php echo get_sub_field('section_description'); ?></p>
          </div>
        <?php endwhile; endif; ?>

        </div>
      </div>
    </div>
  </div>
</section>
<!-- /banner-feature -->

<!-- about us -->
<section class="section">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6 order-2 order-md-1">
      <?php echo get_field('about_educenter_detail'); ?>
        <a href="<?php echo get_permalink(get_page_by_path('about')); ?>" class="btn btn-outline-primary"><?php echo get_field('btn_text'); ?></a>
      </div>
      <div class="col-md-6 order-1 order-md-2 mb-4 mb-md-0">
        <img class="img-fluid w-100" src="<?php echo get_field('section_image'); ?>" alt="about image">
      </div>
    </div>
  </div>
</section>
<!-- /about us -->

<!-- courses -->
<section class="section-sm">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="d-flex align-items-center section-title justify-content-between">
          <h2 class="mb-0 text-nowrap mr-3">Our Course</h2>
          <div class="border-top w-100 border-primary d-none d-sm-block"></div>
          <div>
            <a href="<?php echo get_post_type_archive_link( 'courses' ); ?>" class="btn btn-sm btn-outline-primary ml-sm-3 d-none d-sm-block">see all</a>
          </div>
        </div>
      </div>
    </div>
    <!-- course list -->
<div class="row justify-content-center">
  <!-- course item -->
  <?php
    $args = array(  
        'post_type' => 'courses',
        'post_status' => 'publish',
        'posts_per_page' => 6,
    ); 
    
    $loop = new WP_Query( $args ); 
?>
   <?php while ( $loop->have_posts() ) : $loop->the_post();?>
  <div class="col-lg-4 col-sm-6 mb-5">
    <div class="card p-0 border-primary rounded-0 hover-shadow">
      <img class="card-img-top rounded-0" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="course thumb">
      <div class="card-body">
        <ul class="list-inline mb-2">
          <li class="list-inline-item"><i class="ti-calendar mr-1 text-color"></i><?php echo get_the_date('m-d-Y'); ?></li>
          <?php
              $terms = get_the_terms( get_the_ID(), 'course' );
              $terms = join(', ', wp_list_pluck( $terms , 'name') );
          ?>
          <li class="list-inline-item"><a class="text-color" href="course-single.html"><?php echo $terms; ?></a></li>
        </ul>
        <a href="<?php the_permalink(); ?>">
          <h4 class="card-title"><?php the_title(); ?></h4>
        </a>
        <p class="card-text mb-4"><?php the_excerpt(); ?></p>
        <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm">Apply now</a>
      </div>
    </div>
  </div>
  <?php endwhile; wp_reset_postdata(); ?>
</div>
<!-- /course list -->
    <!-- mobile see all button -->
    <div class="row">
      <div class="col-12 text-center">
        <a href="<?php echo get_post_type_archive_link( 'courses' ); ?>" class="btn btn-sm btn-outline-primary d-sm-none d-inline-block">sell all</a>
      </div>
    </div>
  </div>
</section>
<!-- /courses -->

<!-- cta -->
<?php get_template_part("template-parts/cta"); ?>
<!-- /cta -->

<!-- success story -->
<section class="section bg-cover" data-background="<?php echo get_field('succes_section_image'); ?>">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 col-sm-4 position-relative success-video">
        <a class="play-btn venobox" href="<?php echo get_field('success_section_video_link'); ?>" data-vbtype="video">
          <i class="ti-control-play"></i>
        </a>
      </div>
      <div class="col-lg-6 col-sm-8">
        <div class="bg-white p-5">
        <?php echo get_field('success_section_detail'); ?>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- /success story -->

<!-- events -->
<section class="section bg-gray">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="d-flex align-items-center section-title justify-content-between">
          <h2 class="mb-0 text-nowrap mr-3">Upcoming Events</h2>
          <div class="border-top w-100 border-primary d-none d-sm-block"></div>
          <div>
            <a href="<?php echo get_post_type_archive_link( 'events' ); ?>" class="btn btn-sm btn-outline-primary ml-sm-3 d-none d-sm-block">see all</a>
          </div>
        </div>
      </div>
    </div>
    <div class="row justify-content-center">
  <!-- event -->
  <?php
    $args = array(  
        'post_type' => 'events',
        'post_status' => 'publish',
        'posts_per_page' => 3,
    ); 
    
    $loop = new WP_Query( $args ); 
?>
   <?php while ( $loop->have_posts() ) : $loop->the_post();?>
  <div class="col-lg-4 col-sm-6 mb-5 mb-lg-0">
    <div class="card border-0 rounded-0 hover-shadow">
      <div class="card-img position-relative">
        <img class="card-img-top rounded-0" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="event thumb">
        <?php the_content(); ?>
      </div>
      <div class="card-body">
        <!-- location -->
        <p><i class="ti-location-pin text-primary mr-2"></i>Dhanmondi Lake, Dhaka</p>
        <a href="<?php the_permalink(); ?>"><h4 class="card-title"><?php the_title(); ?></h4></a>
      </div>
    </div>
  </div>
  <?php endwhile; wp_reset_postdata(); ?>
</div>
    <!-- mobile see all button -->
    <div class="row">
      <div class="col-12 text-center">
        <a href="course.html" class="btn btn-sm btn-outline-primary d-sm-none d-inline-block">sell all</a>
      </div>
    </div>
  </div>
</section>
<!-- /events -->

<!-- teachers -->
<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12">
        <h2 class="section-title">Our Teachers</h2>
      </div>
      <!-- teacher -->
      <?php
                    $args = array(  
                        'post_type' => 'teachers',
                        'post_status' => 'publish',
                        'posts_per_page' => 3,
                    ); 
                    
                    $loop = new WP_Query( $args ); 
                ?>
               <?php while ( $loop->have_posts() ) : $loop->the_post();?>
      <div class="col-lg-4 col-sm-6 mb-5 mb-lg-0">
        <div class="card border-0 rounded-0 hover-shadow">
          <img class="card-img-top rounded-0" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="teacher">
          <div class="card-body">
            <a href="<?php the_permalink(); ?>">
              <h4 class="card-title"><?php echo the_title(); ?></h4>
            </a>
            <p>Teacher</p>
            <ul class="list-inline">
              <li class="list-inline-item"><a class="text-color" href="https://facebook.com/themefisher"><i class="ti-facebook"></i></a></li>
              <li class="list-inline-item"><a class="text-color" href="https://twitter.com/themefisher"><i class="ti-twitter-alt"></i></a></li>
              <li class="list-inline-item"><a class="text-color" href="https://github.com/themefisher"><i class="ti-google"></i></a></li>
              <li class="list-inline-item"><a class="text-color" href="https://instagram.com/themefisher/"><i class="ti-linkedin"></i></a></li>
            </ul>
          </div>
        </div>
      </div>
      <?php endwhile; wp_reset_postdata(); ?>
      <!-- teacher -->
    </div>
  </div>
</section>
<!-- /teachers -->

<!-- blog -->
<section class="section pt-0">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h2 class="section-title">Latest News</h2>
      </div>
    </div>
    <div class="row justify-content-center">
  <!-- blog post -->
  <?php
                    $args = array(  
                        'post_type' => 'blogs',
                        'post_status' => 'publish',
                        'posts_per_page' => 3,
                    ); 
                    
                    $loop = new WP_Query( $args ); 
                ?>
               <?php while ( $loop->have_posts() ) : $loop->the_post();?>
  <article class="col-lg-4 col-sm-6 mb-5 mb-lg-0">
    <div class="card rounded-0 border-bottom border-primary border-top-0 border-left-0 border-right-0 hover-shadow">
      <img class="card-img-top rounded-0" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="Post thumb">
      <div class="card-body">
        <!-- post meta -->
        <ul class="list-inline mb-3">
          <!-- post date -->
          <li class="list-inline-item mr-3 ml-0">August 28, 2018</li>
          <!-- author -->
          <li class="list-inline-item mr-3 ml-0">By Somrat Sorkar</li>
        </ul>
        <a href="blog-single.html">
          <h4 class="card-title">Lorem ipsum dolor amet, adipisicing eiusmod tempor.</h4>
        </a>
        <p class="card-text">Lorem ipsum dolor sit amet, consectetur adipisicin</p>
        <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm">read more</a>
      </div>
    </div>
  </article>
  <?php endwhile; wp_reset_postdata(); ?>
</div>
  </div>
</section>
<!-- /blog -->




<?php get_footer(); ?>