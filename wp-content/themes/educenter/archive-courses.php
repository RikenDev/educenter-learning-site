<?php get_header(); ?>

<!-- page title -->
<section class="page-title-section overlay" data-background="<?php echo get_field('background_image','options'); ?>">
  <div class="container">
    <div class="row">
      <div class="col-md-8">
        <ul class="list-inline custom-breadcrumb mb-2">
          <li class="list-inline-item"><a class="h2 text-primary font-secondary" href="index.html">Home</a></li>
          <li class="list-inline-item text-white h3 font-secondary nasted"><?php echo get_field('course_heading','options'); ?></li>
        </ul>
        <p class="text-lighten mb-0"><?php echo get_field('course_description','options'); ?></p>
      </div>
    </div>
  </div>
</section>
<!-- /page title -->

<!-- courses -->
<section class="section">
  <div class="container">
    <!-- course list -->
    <div class="row justify-content-center">
<?php
$counter = 0; // Initialize counter

// Custom query to fetch posts
$args = array(
    'post_type' => 'courses',
    'posts_per_page' => -1 // Retrieve all posts
);
$custom_query = new WP_Query($args);

if ($custom_query->have_posts()) :
    while ($custom_query->have_posts()) : $custom_query->the_post();
        $counter++; // Increment the counter for each post

        // Check if it's time to create a new row
        if ($counter % 3 == 1) {
            echo '</div><div class="row justify-content-center">';
        }

        $terms = get_the_terms( get_the_ID(), 'course' );
		$terms = join(', ', wp_list_pluck( $terms , 'name') ); 
?>
    <!-- course item -->
    <div class="col-lg-4 col-sm-6 mb-5">
        <div class="card p-0 border-primary rounded-0 hover-shadow">
            <img class="card-img-top rounded-0" src="<?php echo get_the_post_thumbnail_url(); ?>" alt="course thumb">
            <div class="card-body">
                <ul class="list-inline mb-2">
                    <li class="list-inline-item"><i class="ti-calendar mr-1 text-color"></i><?php echo get_the_date('m-d-Y'); ?></li>
                    <li class="list-inline-item"><a class="text-color" href=""><?php echo $terms; ?></a></li>
                </ul>
                <a href="<?php the_permalink(); ?>">
                    <h4 class="card-title"><?php the_title(); ?></h4>
                </a>
                <p class="card-text mb-4"><?php the_excerpt(); ?></p>
                <a href="<?php the_permalink(); ?>" class="btn btn-primary btn-sm">Apply now</a>
            </div>
        </div>
    </div>
    <!-- /course item -->
<?php
    endwhile;
    wp_reset_postdata(); // Reset the query
endif;
?>
</div>


<!-- /course list -->
  </div>
</section>
<!-- /courses -->

<?php get_footer(); ?>



