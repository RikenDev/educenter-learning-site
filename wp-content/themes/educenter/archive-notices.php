<?php get_header(); ?>

<!-- page title -->
<section class="page-title-section overlay" data-background="<?php echo get_field('notice_image','options'); ?>">
  <div class="container">
    <div class="row">
      <div class="col-md-8">
        <ul class="list-inline custom-breadcrumb mb-2">
          <li class="list-inline-item"><a class="h2 text-primary font-secondary" href="index.html">Home</a></li>
          <li class="list-inline-item text-white h3 font-secondary nasted"><?php echo get_field('notice_section_title','options'); ?></li>
        </ul>
        <p class="text-lighten mb-0"><?php echo get_field('notice_section_description','options'); ?></p>
      </div>
    </div>
  </div>
</section>
<!-- /page title -->

<!-- notice -->
<section class="section">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <ul class="list-unstyled">
          <!-- notice item -->
          <?php
    $args = array(  
        'post_type' => 'notices',
        'post_status' => 'publish',
    ); 
    
    $loop = new WP_Query( $args ); 
?>
      <?php while ( $loop->have_posts() ) : $loop->the_post();?>
          <li class="d-md-table mb-4 w-100 border-bottom hover-shadow">
          <?php the_content(); ?>
            <div class="d-md-table-cell px-4 vertical-align-middle mb-4 mb-md-0">
              <a href="<?php the_permalink(); ?>" class="h4 mb-3 d-block"><?php the_title(); ?></a>
              <p class="mb-0"><?php the_excerpt(); ?></p>
            </div>
            <div class="d-md-table-cell text-right pr-0 pr-md-4"><a href="<?php the_permalink(); ?>" class="btn btn-primary">read more</a></div>
          </li>
      <?php endwhile; wp_reset_postdata(); ?>
        </ul>
      </div>
    </div>
  </div>
</section>
<!-- /notice -->


<?php get_footer(); ?>