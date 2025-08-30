

<section class="section bg-primary">
  <div class="container">
    <div class="row">
      <div class="col-12 text-center">
      <?php echo get_field('contact_detail'); ?>
        <a href="<?php echo get_permalink(get_page_by_path('contact')); ?>" class="btn btn-light"><?php echo get_field('btn_text'); ?></a>
      </div>
    </div>
  </div>
</section>