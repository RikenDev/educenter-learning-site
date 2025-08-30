<?php get_header(); ?>

<!-- page title -->
<section class="page-title-section overlay" data-background="images/backgrounds/page-title.jpg">
  <div class="container">
    <div class="row">
      <div class="col-md-8">
        <ul class="list-inline custom-breadcrumb mb-2">
          <li class="list-inline-item"><a class="h2 text-primary font-secondary" href="notice.html"><?php echo get_field('notice_section_title','options'); ?></a></li>
          <li class="list-inline-item text-white h3 font-secondary nasted">Notice Details</li>
        </ul>
        <p class="text-lighten mb-0"><?php echo get_field('notice_section_description','options'); ?></p>
      </div>
    </div>
  </div>
</section>
<!-- /page title -->

<!-- notice details -->
<section class="section">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <div class="d-flex">
          <div class="text-center mr-4">
          <?php the_content(); ?>
          </div>
          <!-- notice content -->
          <div>
            <h3 class="mb-4"><?php the_title(); ?></h3>
            <?php echo get_field('notice_detail'); ?>
            <a href="notice-single.html" class="btn btn-primary">Download</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- /notice details -->


<?php get_footer(); ?>