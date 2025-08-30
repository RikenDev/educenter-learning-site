<?php
/**
* Template Name:About
*/
get_header(); ?>

<!-- page title -->
<section class="page-title-section overlay" data-background="<?php echo get_field('banner_image'); ?>">
  <div class="container">
    <div class="row">
      <div class="col-md-8">
        <ul class="list-inline custom-breadcrumb mb-2">
          <li class="list-inline-item"><a class="h2 text-primary font-secondary" href="index.html">Home</a></li>
          <li class="list-inline-item text-white h3 font-secondary nasted"><?php echo get_field('banner_heading'); ?></li>
        </ul>
        <p class="text-lighten mb-0"><?php echo get_field('banner_description'); ?></p>
      </div>
    </div>
  </div>
</section>
<!-- /page title -->

<!-- about -->
<section class="section">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <img class="img-fluid w-100 mb-4" src="<?php echo get_field('section_image'); ?>" alt="about image">
        <?php echo get_field('section_detail'); ?>
      </div>
    </div>
  </div>
</section>
<!-- /about -->

<!-- funfacts -->
<section class="section-sm bg-primary">
  <div class="container">
    <div class="row">
      <!-- funfacts item -->
      <?php if( have_rows('counter_detail') ): while( have_rows('counter_detail') ) : the_row(); ?>

      <div class="col-md-3 col-sm-6 mb-4 mb-md-0">
        <div class="text-center">
          <h2 class="count text-white" data-count="<?php echo get_sub_field('data_count'); ?>"><?php echo get_sub_field('data_count'); ?></h2>
          <h5 class="text-white"><?php echo get_sub_field('counter_heading'); ?></h5>
        </div>
      </div>
      <?php endwhile; endif; ?>

    </div>
  </div>
</section>
<!-- /funfacts -->

<!-- success story -->
<section class="section bg-cover" data-background="images/backgrounds/success-story.jpg">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 col-sm-4 position-relative success-video">
        <a class="play-btn venobox" href="https://youtu.be/nA1Aqp0sPQo" data-vbtype="video">
          <i class="ti-control-play"></i>
        </a>
      </div>
      <div class="col-lg-6 col-sm-8">
        <div class="bg-white p-5">
          <h2 class="section-title">Success Stories</h2>
          <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat.</p>
          <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris</p>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- /success story -->

<!-- teachers -->
<section class="section">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-12">
          <h2 class="section-title"><?php echo get_field('section_heading'); ?></h2>
        </div>
        <!-- teacher -->
        <?php if( have_rows('teacher_detail') ): while( have_rows('teacher_detail') ) : the_row(); ?>
        <div class="col-lg-4 col-sm-6 mb-5 mb-lg-0">
          <div class="card border-0 rounded-0 hover-shadow">
            <img class="card-img-top rounded-0" src="<?php echo get_sub_field('teacher_image'); ?>" alt="teacher">
            <div class="card-body">
              <a href="teacher-single.html">
                <h4 class="card-title"><?php echo get_sub_field('teacher_name'); ?></h4>
              </a>
              <div class="d-flex justify-content-between">
                <span><?php echo get_sub_field('teacher_tag'); ?></span>
                <ul class="list-inline">
                  <li class="list-inline-item"><a class="text-color" href="https://facebook.com/themefisher"><i class="ti-facebook"></i></a></li>
                  <li class="list-inline-item"><a class="text-color" href="https://twitter.com/themefisher"><i class="ti-twitter-alt"></i></a></li>
                  <li class="list-inline-item"><a class="text-color" href="https://github.com/themefisher"><i class="ti-google"></i></a></li>
                  <li class="list-inline-item"><a class="text-color" href="https://instagram.com/themefisher/"><i class="ti-linkedin"></i></a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <?php endwhile; endif; ?>

      </div>
    </div>
  </section>
  <!-- /teachers -->
<?php get_footer(); ?>