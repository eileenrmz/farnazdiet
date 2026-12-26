<?php
/** Page: champions — همه‌ی قهرمانان رژیم */
get_header();
$champions = require get_theme_file_path( 'inc/champions-data.php' );
?>
<main>
  <section class="section success-stories" style="padding-top:150px">
    <div class="container">
      <h1 class="section-title headline-md text-center" style="color:#fff;text-shadow:none;margin-bottom:45px">قهرمانان رژیم</h1>
      <ul class="success-grid">
        <?php foreach ( $champions as $person ) { get_template_part( 'template-parts/champion-card', null, $person ); } ?>
      </ul>
      <div class="success-cta">
        <p class="success-cta__text">حالا نوبت <span>شماست</span> که قهرمان بعدی این مجموعه باشید</p>
        <a href="tel:04533274041" class="btn has-before title-md">همین حالا وقت بگیر</a>
      </div>
    </div>
  </section>
</main>
<?php get_footer();
