<?php get_header(); ?>

<!-- page title -->
<section class="page-title-section overlay" data-background="<?php echo get_field('background_image','options'); ?>">
  <div class="container">
    <div class="row">
      <div class="col-md-8">
        <ul class="list-inline custom-breadcrumb mb-2">
          <li class="list-inline-item"><a class="h2 text-primary font-secondary" href="courses.html"><?php echo get_field('course_heading','options'); ?></a></li>
          <li class="list-inline-item text-white h3 font-secondary nasted"><?php echo the_title(); ?></li>
        </ul>
        <p class="text-lighten mb-0"><?php echo get_field('course_description','options'); ?></p>
      </div>
    </div>
  </div>
</section>
<!-- /page title -->

<!-- section -->
<section class="section-sm">
  <div class="container">
    <div class="row">
      <div class="col-12 mb-4">
        <!-- course thumb -->
        <img src="<?php echo get_the_post_thumbnail_url(); ?>" class="img-fluid w-100">
      </div>
    </div>
    <!-- course info -->
    <div class="row align-items-center mb-5">
      <div class="col-xl-3 order-1 col-sm-6 mb-4 mb-xl-0">
        <h2><?php echo the_title(); ?></h2>
      </div>
      <div class="col-xl-6 order-sm-3 order-xl-2 col-12 order-2">
        <ul class="list-inline text-xl-center">
          <li class="list-inline-item mr-4 mb-3 mb-sm-0">
            <div class="d-flex align-items-center">
              <i class="ti-book text-primary icon-md mr-2"></i>
              <div class="text-left">
                <h6 class="mb-0">COURSES</h6>
                <p class="mb-0"><?php echo get_field('course_months'); ?></p>
              </div>
            </div>
          </li>
          <li class="list-inline-item mr-4 mb-3 mb-sm-0">
            <div class="d-flex align-items-center">
              <i class="ti-alarm-clock text-primary icon-md mr-2"></i>
              <div class="text-left">
                <h6 class="mb-0">DURATION</h6>
                <p class="mb-0"><?php echo get_field('course_duration'); ?></p>
              </div>
            </div>
          </li>
          <li class="list-inline-item mr-4 mb-3 mb-sm-0">
            <div class="d-flex align-items-center">
              <i class="ti-wallet text-primary icon-md mr-2"></i>
              <div class="text-left">
                <h6 class="mb-0">FEE</h6>
                <p class="mb-0">From: <?php echo get_field('course_fees'); ?></p>
              </div>
            </div>
          </li>
        </ul>
      </div>
      <div class="col-xl-3 text-sm-right text-left order-sm-2 order-3 order-xl-3 col-sm-6 mb-4 mb-xl-0">
        <a href="<?php the_permalink(); ?>" class="btn btn-primary">Apply now</a>
      </div>
      <!-- border -->
      <div class="col-12 mt-4 order-4">
        <div class="border-bottom border-primary"></div>
      </div>
    </div>
    <!-- course details -->
    <div class="row">
    <?php the_content(); ?>

    </div>
  </div>
</section>
<!-- /section -->

<!-- related course -->
<section class="section pt-0">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <h2 class="section-title">Related Course</h2>
      </div>
    </div>
    <div class="row justify-content-center">
      <!-- course item -->
      <?php
                $customTaxonomyTerms = wp_get_object_terms( $post->ID, 'course', array('fields' => 'ids') );
               
                $args = array(
                    'post_type' => 'courses',
                    'post_status' => 'publish',
                    'posts_per_page' => 3,
                    'tax_query' => array(
                        array(
                            'taxonomy' => 'course',
                            'field' => 'id',
                            'terms' => $customTaxonomyTerms
                        )
                    ),
                    'post__not_in' => array ($post->ID),
                );
                
                $relatedPosts = new WP_Query( $args );
                ?>
    <?php while ( $relatedPosts->have_posts() ) : $relatedPosts->the_post();?>
      <div class="col-lg-4 col-sm-6 mb-5">
        <div class="card p-0 border-primary rounded-0 hover-shadow">
          <img class="card-img-top rounded-0" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="course thumb">
          <div class="card-body">
            <ul class="list-inline mb-2">
              <li class="list-inline-item"><i class="ti-calendar mr-1 text-color"></i><?php echo get_the_date('m-d-Y'); ?></li>
              <li class="list-inline-item"><a class="text-color" href="course-single.html">Humanities</a></li>
            </ul>
            <a href="course-single.html">
              <h4 class="card-title"><?php the_title(); ?></h4>
            </a>
            <p class="card-text mb-4"><?php the_excerpt(); ?></p>
            <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm">Apply now</a>
          </div>
        </div>
      </div>
    <?php endwhile; wp_reset_postdata(); ?>

    </div>
  </div>
</section>
<!-- /related course -->






<?php get_footer(); ?>