<?php
/**
 * Generic page.
 * Recipe pages (children of /cook/) load their content from template-parts/recipes/{slug}.php
 */
get_header();

$slug = get_post_field( 'post_name', get_post() );
$file = get_theme_file_path( 'template-parts/recipes/' . $slug . '.php' );

if ( file_exists( $file ) ) {
  get_template_part( 'template-parts/recipes/' . $slug );
} else { ?>
  <main>
    <section class="section">
      <div class="container">
        <?php while ( have_posts() ) : the_post(); ?>
          <h1 class="headline-md section-title"><?php the_title(); ?></h1>
          <div class="card-text"><?php the_content(); ?></div>
        <?php endwhile; ?>
      </div>
    </section>
  </main>
<?php }

get_footer();
