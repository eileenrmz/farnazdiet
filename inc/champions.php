<?php
/**
 * بخش «قهرمانان رژیم» در پنل وردپرس
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'init', function () {
  register_post_type( 'fz_champion', array(
    'labels' => array(
      'name'                  => 'قهرمانان رژیم',
      'singular_name'         => 'قهرمان',
      'menu_name'             => 'قهرمانان رژیم',
      'add_new'               => 'افزودن قهرمان',
      'add_new_item'          => 'افزودن قهرمان جدید',
      'edit_item'             => 'ویرایش قهرمان',
      'all_items'             => 'همه‌ی قهرمانان',
      'featured_image'        => 'عکس قهرمان',
      'set_featured_image'    => 'انتخاب عکس قهرمان',
      'remove_featured_image' => 'حذف عکس',
      'use_featured_image'    => 'استفاده از این عکس',
      'not_found'             => 'موردی پیدا نشد',
    ),
    'public'        => false,
    'show_ui'       => true,
    'menu_position' => 5,
    'menu_icon'     => 'dashicons-awards',
    'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
  ) );
} );

add_filter( 'enter_title_here', function ( $text, $post ) {
  return 'fz_champion' === $post->post_type ? 'نام شخص' : $text;
}, 10, 2 );

/* کادر وزن و سن */
add_action( 'add_meta_boxes_fz_champion', function () {
  add_meta_box( 'fz_champion_info', 'مشخصات (عکس را از کادر «عکس قهرمان» انتخاب کنید)', function ( $post ) {
    wp_nonce_field( 'fz_champion_save', 'fz_champion_nonce' );
    printf( '<p><label>کاهش وزن (کیلوگرم)<br><input type="number" name="fz_kg" min="1" max="200" value="%s"></label></p>', esc_attr( get_post_meta( $post->ID, '_fz_kg', true ) ) );
    printf( '<p><label>سن (اختیاری)<br><input type="number" name="fz_age" min="1" max="120" value="%s"></label></p>', esc_attr( get_post_meta( $post->ID, '_fz_age', true ) ) );
  }, 'fz_champion', 'normal', 'high' );
} );

add_action( 'save_post_fz_champion', function ( $id ) {
  if ( ! isset( $_POST['fz_champion_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['fz_champion_nonce'] ) ), 'fz_champion_save' ) ) { return; }
  if ( ! current_user_can( 'edit_post', $id ) ) { return; }
  update_post_meta( $id, '_fz_kg', isset( $_POST['fz_kg'] ) ? absint( $_POST['fz_kg'] ) : 0 );
  update_post_meta( $id, '_fz_age', isset( $_POST['fz_age'] ) ? absint( $_POST['fz_age'] ) : 0 );
} );

/* سه قهرمان فعلی یک بار به پنل منتقل می‌شوند */
add_action( 'init', function () {
  if ( get_option( 'farnaz_champions_seeded' ) ) { return; }
  update_option( 'farnaz_champions_seeded', 1 );
  $old = array(
    array( 'champion-3-opt.webp', 'پژمان همتی', 18, 0 ),
    array( 'champion-2-opt.webp', 'مجید جلائی مقدم', 15, 0 ),
    array( 'champion-1-opt.webp', 'ali', 17, 19 ),
  );
  foreach ( $old as $i => $c ) {
    wp_insert_post( array(
      'post_type'   => 'fz_champion',
      'post_status' => 'publish',
      'post_title'  => $c[1],
      'post_date'   => gmdate( 'Y-m-d H:i:s', time() - 100 + $i ),
      'meta_input'  => array( '_fz_file' => $c[0], '_fz_kg' => $c[2], '_fz_age' => $c[3] ),
    ) );
  }
}, 102 );
