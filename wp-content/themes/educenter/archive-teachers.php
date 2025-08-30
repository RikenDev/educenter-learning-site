<?php get_header(); ?>

<!-- page title -->
<section class="page-title-section overlay" data-background="<?php echo get_field('section_image','options'); ?>">
  <div class="container">
    <div class="row">
      <div class="col-md-8">
        <ul class="list-inline custom-breadcrumb mb-2">
          <li class="list-inline-item"><a class="h2 text-primary font-secondary" href="index.html">Home</a></li>
          <li class="list-inline-item text-white h3 font-secondary nasted"><?php echo get_field('section_heading','options'); ?></li>
        </ul>
        <p class="text-lighten mb-0"><?php echo get_field('section_description','options'); ?></p>
      </div>
    </div>
  </div>
</section>
<!-- /page title -->

<!-- teachers -->
<section class="section">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <!-- teacher category list -->
        <ul class="list-inline text-center filter-controls mb-5">
          <li class="list-inline-item m-3 text-uppercase active" data-filter="all">All</li>
          <?php $terms = get_terms( array(
                                    'taxonomy' => 'teacher',
                                    'hide_empty' => false,
                                    ));
                            // var_dump($terms);?>
                        <?php  if ( ! empty( $terms )):?>
                        <?php foreach ( $terms as $term ): ?>
          <li class="list-inline-item m-3 text-uppercase" data-filter="<?php echo $term->slug; ?>"><?php echo $term->name; ?></li>
          <?php endforeach; endif; ?>
        </ul>
      </div>
    </div>
    <!-- teacher list -->
    <div class="row filtr-container">
      <!-- teacher -->
      <?php
                    $args = array(  
                        'post_type' => 'teachers',
                        'post_status' => 'publish',

                    ); 
                    
                    $loop = new WP_Query( $args ); 
                ?>
      <?php while ( $loop->have_posts() ) : $loop->the_post();
      $terms = get_the_terms(get_the_ID(), 'teacher');
      $term_names = array();
      if ($terms) {
          foreach ($terms as $term) {
            $term_names[] = $term->slug; // Build class string for filtering
          }
      }
      ?>
      <div data-category="<?php echo implode(', ', $term_names); ?>" class="col-lg-4 col-sm-6 mb-5 filtr-item">
        <div class="card border-0 rounded-0 hover-shadow">
          <img class="card-img-top rounded-0" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="teacher">
          <div class="card-body">
            <a href="<?php the_permalink(); ?>">
              <h4 class="card-title"><?php echo the_title(); ?></h4>
            </a>
            <p><?php the_excerpt(); ?></p>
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
    </div>
  </div>
</section>
<!-- /teachers -->


<?php get_footer(); ?>