<?php
/**
* Template Name:Contact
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

<!-- contact -->
<section class="section bg-gray">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <h2 class="section-title"> <?php echo get_field('contact_heding'); ?></h2>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-7 mb-4 mb-lg-0">
         <?php echo get_field('contact_form'); ?>
      </div>
      <div class="col-lg-5">
        <?php echo get_field('contact_form_detail'); ?>
      </div>
    </div>
  </div>
</section>
<!-- /contact -->

<!-- gmap -->
<section class="section pt-0">
  <!-- Google Map -->
  <div id="map_canvas" data-latitude="51.507351" data-longitude="-0.127758"></div>
</section>

<?php get_footer(); ?>