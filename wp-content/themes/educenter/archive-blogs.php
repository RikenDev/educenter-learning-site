<?php get_header(); ?>

<!-- page title -->
<section class="page-title-section overlay" data-background="images/backgrounds/page-title.jpg">
  <div class="container">
    <div class="row">
      <div class="col-md-8">
        <ul class="list-inline custom-breadcrumb mb-2">
          <li class="list-inline-item"><a class="h2 text-primary font-secondary" href="index.html">Home</a></li>
          <li class="list-inline-item text-white h3 font-secondary nasted">Our Blog</li>
        </ul>
        <p class="text-lighten mb-0">Our courses offer a good compromise between the continuous assessment favoured by some universities and the emphasis placed on final exams by others.</p>
      </div>
    </div>
  </div>
</section>
<!-- /page title -->

<!-- blogs -->
<section class="section">
  <div class="container">
    <div class="row">
    <?php
    $args = array(  
        'post_type' => 'blogs',
        'post_status' => 'publish',
    ); 
    
    $loop = new WP_Query( $args ); 
?>
      <!-- blog post -->
      <?php while ( $loop->have_posts() ) : $loop->the_post();?>
      <article class="col-lg-4 col-sm-6 mb-5">
        <div class="card rounded-0 border-bottom border-primary border-top-0 border-left-0 border-right-0 hover-shadow">
          <img class="card-img-top rounded-0" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="Post thumb">
          <div class="card-body">
            <!-- post meta -->
            <ul class="list-inline mb-3">
              <!-- post date -->
              <li class="list-inline-item mr-3 ml-0"><?php echo get_the_date('m-d-Y'); ?></li>
              <!-- author -->
              <li class="list-inline-item mr-3 ml-0">By Somrat Sorkar</li>
            </ul>
            <a href="<?php the_permalink(); ?>">
              <h4 class="card-title"><?php echo the_title(); ?></h4>
            </a>
            <p class="card-text"><?php the_excerpt(); ?></p>
            <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm">read more</a>
          </div>
        </div>
      </article>
      <?php endwhile; wp_reset_postdata(); ?>
    </div>
  </div>
</section>
<!-- /blogs -->



<?php get_footer(); ?>