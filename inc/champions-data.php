<?php
/** فهرست قهرمانان از پنل وردپرس (تازه‌ترین‌ها اول) */
if ( ! defined( 'ABSPATH' ) ) { exit; }

$list  = array();
$posts = get_posts( array(
  'post_type'   => 'fz_champion',
  'numberposts' => -1,
  'orderby'     => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
) );
foreach ( $posts as $p ) {
  $url  = get_the_post_thumbnail_url( $p, 'large' );
  $file = get_post_meta( $p->ID, '_fz_file', true );
  if ( ! $url && $file ) { $url = get_theme_file_uri( 'assets/images/' . $file ); }
  if ( ! $url ) { continue; } // بدون عکس نمایش داده نمی‌شود
  $list[] = array(
    'url'  => $url,
    'name' => get_the_title( $p ),
    'kg'   => (int) get_post_meta( $p->ID, '_fz_kg', true ),
    'age'  => (int) get_post_meta( $p->ID, '_fz_age', true ),
  );
}
return $list;
