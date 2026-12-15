<?php
  
  get_header();

  while(have_posts()) {
    the_post(); ?>
    <section id="blog-wrapper">    
      <?php the_content();     ?>
    </section>

  <?php }

  get_footer();
?>