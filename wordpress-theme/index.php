<?php
get_header();
?>
<main id="main">
  <div class="container">
    <div class="kicker">National Law Academy Center</div>
    <h1 class="page-title"><?php echo is_search() ? 'Search results' : 'Latest reports'; ?></h1>
    <div class="video-grid">
      <?php if (have_posts()): while (have_posts()): the_post(); ?>
        <article>
          <h2 class="video-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
          <div class="video-meta"><?php echo esc_html(get_the_date()); ?></div>
          <div class="video-desc"><?php the_excerpt(); ?></div>
        </article>
      <?php endwhile; else: ?>
        <p>No reports found.</p>
      <?php endif; ?>
    </div>
  </div>
</main>
<?php get_footer(); ?>
