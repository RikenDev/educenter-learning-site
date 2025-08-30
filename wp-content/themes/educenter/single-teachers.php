<?php get_header(); ?>

<!-- page title -->
<section class="page-title-section overlay" data-background="<?php echo get_field('section_image','options'); ?>">
  <div class="container">
    <div class="row">
      <div class="col-md-8">
        <ul class="list-inline custom-breadcrumb mb-2">
          <li class="list-inline-item"><a class="h2 text-primary font-secondary" href="teacher.html"><?php echo get_field('section_heading','options'); ?></a></li>
          <li class="list-inline-item text-white h3 font-secondary nasted"><?php echo the_title(); ?></li>
        </ul>
        <p class="text-lighten mb-0"><?php echo get_field('section_description','options'); ?></p>
      </div>
    </div>
  </div>
</section>
<!-- /page title -->

<!-- teacher details -->
<section class="section">
  <div class="container">
    <div class="row">
      <div class="col-md-5 mb-5">
        <img class="img-fluid w-100" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="teacher">
      </div>
      <div class="col-md-6 mb-5">
        <h3><?php echo the_title(); ?></h3>
        <?php echo get_field('teacher_subject_detail'); ?>
        <div class="row">
        <?php the_content(); ?>
        </div>
      </div>
      <div class="col-12">
      <?php echo get_field('biography_detail'); ?>
      </div>
    </div>
    <div class="row justify-content-center">
      <div class="col-12">
        <h4 class="mb-4">COURSES</h4>
      </div>
      <!-- course item -->
      <?php
                    $args = array(  
                        'post_type' => 'courses',
                        'post_status' => 'publish',
                        'posts_per_page' => 3,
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

      <!-- course item -->
    </div>
  </div>
</section>
<!-- /teacher details -->

<?php get_footer(); ?>