<?php
/**
 * Farnaz Diet theme — functions
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'FARNAZ_VERSION', '2.0.2' );

require get_theme_file_path( 'inc/champions.php' );

/* ------------------------------------------------------------------ */
/* Theme setup                                                          */
/* ------------------------------------------------------------------ */
add_action( 'after_setup_theme', function () {
  add_theme_support( 'title-tag' );
  add_theme_support( 'post-thumbnails' );
  add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
  register_nav_menus( array( 'primary' => 'منوی اصلی' ) );
} );

/* ------------------------------------------------------------------ */
/* CSS / JS                                                             */
/* ------------------------------------------------------------------ */
add_action( 'wp_enqueue_scripts', function () {
  $css = is_page( 'service' ) ? 'service' : ( is_page( 'cook' ) ? 'cook' : 'main' );
  wp_enqueue_style( 'farnaz-main', get_theme_file_uri( "assets/css/$css.min.css" ), array(), FARNAZ_VERSION );
  wp_enqueue_script( 'farnaz-main', get_theme_file_uri( 'assets/js/script.min.js' ), array(), FARNAZ_VERSION, true );
  if ( is_page( 'cook' ) ) {
    wp_enqueue_script( 'farnaz-ring', get_theme_file_uri( 'assets/js/cooking-ring.min.js' ), array(), FARNAZ_VERSION, true );
  }
  wp_dequeue_style( 'wp-block-library' );
  wp_dequeue_style( 'global-styles' );
  wp_dequeue_style( 'classic-theme-styles' );
}, 100 );

/* Speed: preload the font, drop WordPress extras this theme does not use. */
add_action( 'wp_head', function () {
  printf( '<link rel="preload" as="font" type="font/woff2" crossorigin href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/fonts/arabic.woff2' ) ) );
}, 1 );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
add_filter( 'body_class', function ( $classes ) {
  if ( is_page( 'service' ) ) { $classes[] = 'farnaz-light-header'; }
  return $classes;
} );

/** True on /cook/ and on every recipe page. */
function farnaz_is_cook_section() {
  if ( ! is_page() ) { return false; }
  $post = get_post();
  if ( ! $post ) { return false; }
  if ( 'cook' === $post->post_name ) { return true; }
  $parent = $post->post_parent ? get_post( $post->post_parent ) : null;
  return $parent && 'cook' === $parent->post_name;
}

/** Recipe pages (children of /cook/) get the .single-recipe-page body class. */
add_filter( 'body_class', function ( $classes ) {
  if ( is_page() && farnaz_is_cook_section() && 'cook' !== get_post_field( 'post_name', get_post() ) ) {
    $classes[] = 'single-recipe-page';
  }
  return $classes;
} );

/* ------------------------------------------------------------------ */
/* Menu markup (keeps the original CSS classes)                         */
/* ------------------------------------------------------------------ */
add_filter( 'nav_menu_css_class', function ( $classes, $item, $args ) {
  if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) { return array( 'navbar-item' ); }
  return $classes;
}, 10, 3 );

add_filter( 'nav_menu_link_attributes', function ( $atts, $item, $args ) {
  if ( isset( $args->theme_location ) && 'primary' === $args->theme_location ) { $atts['class'] = 'navbar-link title-md'; }
  return $atts;
}, 10, 3 );

add_filter( 'nav_menu_item_id', '__return_empty_string' );

function farnaz_fallback_menu() {
  $items = array( '' => 'خانه', 'story/' => 'داستان ما', 'knowledge/' => 'دانستنی های تغذیه', 'cook/' => 'آشپزی سالم', 'service/' => 'خدمات' );
  echo '<ul class="navbar-list">';
  foreach ( $items as $path => $label ) {
    printf( '<li class="navbar-item"><a href="%s" class="navbar-link title-md">%s</a></li>', esc_url( home_url( '/' . $path ) ), esc_html( $label ) );
  }
  echo '</ul>';
}

/* ------------------------------------------------------------------ */
/* Footer background (only if the file really exists)                   */
/* ------------------------------------------------------------------ */
function farnaz_footer_bg() {
  if ( file_exists( get_theme_file_path( 'assets/images/footer-bg.png' ) ) ) {
    printf( ' style="background-image: url(\'%s\')"', esc_url( get_theme_file_uri( 'assets/images/footer-bg.png' ) ) );
  }
}

/* ------------------------------------------------------------------ */
/* SEO: original titles + descriptions (skipped if an SEO plugin runs)  */
/* ------------------------------------------------------------------ */
function farnaz_seo_active() {
  return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

function farnaz_seo_key() {
  if ( is_front_page() ) { return 'front'; }
  if ( is_page() ) { return get_post_field( 'post_name', get_post() ); }
  return '';
}

add_filter( 'pre_get_document_title', function ( $title ) {
  if ( farnaz_seo_active() ) { return $title; }
  $data = require get_theme_file_path( 'inc/seo-data.php' );
  $key  = farnaz_seo_key();
  return ( $key && isset( $data[ $key ] ) ) ? $data[ $key ]['title'] : $title;
} );

add_action( 'wp_head', function () {
  if ( farnaz_seo_active() ) { return; }
  $data = require get_theme_file_path( 'inc/seo-data.php' );
  $key  = farnaz_seo_key();
  if ( $key && ! empty( $data[ $key ]['description'] ) ) {
    printf( '<meta name="description" content="%s">' . "\n", esc_attr( $data[ $key ]['description'] ) );
  }
}, 2 );

/* ------------------------------------------------------------------ */
/* One-time setup on activation: pages, recipe pages, menu, homepage    */
/* ------------------------------------------------------------------ */
function farnaz_get_or_create_page( $slug, $title, $parent = 0 ) {
  $existing = get_page_by_path( $parent ? get_post_field( 'post_name', $parent ) . '/' . $slug : $slug );
  if ( $existing ) { return $existing->ID; }
  return wp_insert_post( array(
    'post_type'    => 'page',
    'post_status'  => 'publish',
    'post_title'   => $title,
    'post_name'    => $slug,
    'post_parent'  => $parent,
    'post_content' => '',
  ) );
}

add_action( 'after_switch_theme', function () {
  // pretty permalinks
  if ( ! get_option( 'permalink_structure' ) ) {
    global $wp_rewrite;
    $wp_rewrite->set_permalink_structure( '/%postname%/' );
  }

  // main pages
  $home    = farnaz_get_or_create_page( 'home', 'خانه' );
  $story   = farnaz_get_or_create_page( 'story', 'داستان ما' );
  $know    = farnaz_get_or_create_page( 'knowledge', 'دانستنی های تغذیه' );
  $cook    = farnaz_get_or_create_page( 'cook', 'آشپزی سالم' );
  $service = farnaz_get_or_create_page( 'service', 'خدمات' );

  // recipe pages as children of /cook/
  $recipes = require get_theme_file_path( 'inc/recipes-data.php' );
  foreach ( $recipes as $slug => $title ) {
    farnaz_get_or_create_page( $slug, $title, $cook );
  }

  // static front page
  update_option( 'show_on_front', 'page' );
  update_option( 'page_on_front', $home );

  // main menu
  $menu_name = 'منوی اصلی';
  $menu      = wp_get_nav_menu_object( $menu_name );
  if ( ! $menu ) {
    $menu_id = wp_create_nav_menu( $menu_name );
    $order   = array( $home, $story, $know, $cook, $service );
    foreach ( $order as $i => $page_id ) {
      wp_update_nav_menu_item( $menu_id, 0, array(
        'menu-item-object-id' => $page_id,
        'menu-item-object'    => 'page',
        'menu-item-type'      => 'post_type',
        'menu-item-status'    => 'publish',
        'menu-item-position'  => $i + 1,
        'menu-item-title'     => get_the_title( $page_id ),
      ) );
    }
    $locations            = get_theme_mod( 'nav_menu_locations', array() );
    $locations['primary'] = $menu_id;
    set_theme_mod( 'nav_menu_locations', $locations );
  }

  flush_rewrite_rules();
} );


/* ------------------------------------------------------------------ */
/* Pages exported from the Django version (folder: django/)            */
/* ------------------------------------------------------------------ */
function farnaz_django_pages() {
  static $pages = null;
  if ( null === $pages ) { $pages = json_decode( file_get_contents( get_theme_file_path( 'django/pages.json' ) ), true ); }
  return $pages;
}

function farnaz_django_key() {
  if ( ! is_page() ) { return ''; }
  $key = str_replace( '/', '--', get_page_uri( get_queried_object_id() ) );
  return isset( farnaz_django_pages()[ $key ] ) ? $key : '';
}

function farnaz_django_fill( $text ) {
  return strtr( $text, array( '{T}' => get_theme_file_uri(), '{H}' => untrailingslashit( home_url() ) ) );
}

function farnaz_django_html( $key ) {
  echo farnaz_django_fill( file_get_contents( get_theme_file_path( 'django/' . $key . '.html' ) ) );
}

add_filter( 'template_include', function ( $template ) {
  return farnaz_django_key() ? get_theme_file_path( 'django.php' ) : $template;
}, 20 );

add_filter( 'body_class', function ( $classes ) {
  $key = farnaz_django_key();
  if ( $key ) { $classes = array_merge( $classes, explode( ' ', farnaz_django_pages()[ $key ]['class'] ) ); }
  return $classes;
}, 20 );

add_filter( 'pre_get_document_title', function ( $title ) {
  $key = farnaz_django_key();
  return ( $key && ! farnaz_seo_active() ) ? farnaz_django_pages()[ $key ]['doc'] : $title;
}, 20 );

add_action( 'wp_head', function () {
  $key = farnaz_django_key();
  if ( ! $key ) { return; }
  $page = farnaz_django_pages()[ $key ];
  $seo  = require get_theme_file_path( 'inc/seo-data.php' );
  if ( ! farnaz_seo_active() && empty( $seo[ farnaz_seo_key() ]['description'] ) ) {
    printf( '<meta name="description" content="%s">' . "\n", esc_attr( $page['desc'] ) );
  }
  if ( $page['style'] ) { printf( '<style>body{%s}</style>' . "\n", wp_strip_all_tags( farnaz_django_fill( $page['style'] ) ) ); }
}, 20 );


/* Create the new pages once (also when the theme is replaced in place). */
add_action( 'init', function () {
  if ( get_option( 'farnaz_pages_version' ) === FARNAZ_VERSION ) { return; }
  $skipped = false;
  foreach ( farnaz_django_pages() as $page ) {
    $parts  = explode( '/', $page['uri'] );
    $parent = 0;
    if ( 2 === count( $parts ) ) {
      $found = get_page_by_path( $parts[0] );
      if ( ! $found ) { $skipped = true; continue; }
      $parent = $found->ID;
    }
    if ( ! get_page_by_path( $page['uri'] ) ) {
      wp_insert_post( array(
        'post_type'   => 'page',
        'post_status' => 'publish',
        'post_title'  => $page['title'],
        'post_name'   => end( $parts ),
        'post_parent' => $parent,
      ) );
    }
  }
  if ( ! $skipped ) { update_option( 'farnaz_pages_version', FARNAZ_VERSION ); }
}, 100 ); // after the theme's own activation setup

/* صفحه‌ی «قهرمانان رژیم» یک بار خودکار ساخته می‌شود (page-champions.php) */
add_action( 'init', function () {
  if ( get_option( 'farnaz_champions_page' ) ) { return; }
  if ( ! get_page_by_path( 'champions' ) ) {
    wp_insert_post( array(
      'post_type'   => 'page',
      'post_status' => 'publish',
      'post_title'  => 'قهرمانان رژیم',
      'post_name'   => 'champions',
    ) );
  }
  update_option( 'farnaz_champions_page', 1 );
}, 101 );
