<?php
/** Fallback template (any page without a dedicated template) */
get_header(); ?>

<main>
  <section class="section">
    <div class="container">
      <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
        <article <?php post_class(); ?>>
          <h1 class="headline-md section-title"><?php the_title(); ?></h1>
          <div class="card-text"><?php the_content(); ?></div>
        </article>
      <?php endwhile; endif; ?>
    </div>
  </section>
</main>

<?php get_footer();
