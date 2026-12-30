<?php

// $title = $args['title'] ?? 'Welcome';
// $desc  = $args['desc'] ?? '';
// $image = $args['image'] ?? 'assets/images/background-banner.jpg';

?>

<section class="page-hero" style="background-image: url('<?php echo get_the_post_thumbnail_url(); ?>')">
  <div class="container">
    <div class="page-hero__container">
      <h1 class="page-hero__title"><?php the_title(); ?></h1>
      <p><?php echo get_the_excerpt(); ?></p>
    </div>
  </div>
</section>