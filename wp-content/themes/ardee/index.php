<?php get_header(); ?>

<main class="relative z-[1] pt-[108px] px-10 pb-20 max-w-[1320px] mx-auto">
  <?php
  if (have_posts()):
    while (have_posts()): the_post(); ?>
      <article <?php post_class(); ?>>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <div class="entry-content"><?php the_excerpt(); ?></div>
      </article>
    <?php endwhile;
  else:
    echo '<p>No posts found.</p>';
  endif;
  ?>
</main>

<?php get_footer(); ?>
