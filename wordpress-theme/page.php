<?php
get_header();
?>
<main id="main">
  <div class="container">
    <div class="kicker"><?php echo esc_html(get_post_type_object(get_post_type())->labels->singular_name ?? 'Academy'); ?></div>
    <h1 class="page-title"><?php the_title(); ?></h1>
    <div class="lead"><?php the_content(); ?></div>
  </div>
</main>
<?php get_footer(); ?>
