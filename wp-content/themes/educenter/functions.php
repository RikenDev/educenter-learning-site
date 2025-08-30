<?php

function add_css()

{

   wp_register_style ('first', get_template_directory_uri() .'/assets/plugins/bootstrap/bootstrap.min.css', false,'1.1','all');

   wp_enqueue_style( 'first');


   wp_register_style('second', get_template_directory_uri() .'/assets/plugins/slick/slick.css', false,'1.1','all');

   wp_enqueue_style( 'second');


   wp_register_style('third', get_template_directory_uri() .'/assets/plugins/themify-icons/themify-icons.css', false,'1.1','all');

   wp_enqueue_style( 'third');


   wp_register_style('fourth', get_template_directory_uri() .'/assets/plugins/animate/animate.css', false,'1.1','all');

   wp_enqueue_style( 'fourth');


   wp_register_style('fifth', get_template_directory_uri() .'/assets/plugins/aos/aos.css', false,'1.1','all');

   wp_enqueue_style( 'fifth');


   wp_register_style('sixth', get_template_directory_uri() .'/assets/plugins/venobox/venobox.css', false,'1.1','all');

   wp_enqueue_style( 'sixth');


   wp_register_style('seven', get_template_directory_uri() .'/assets/css/style.css', false,'1.1','all');

   wp_enqueue_style( 'seven');


}

add_action('wp_enqueue_scripts', 'add_css');


function add_script()

{

wp_register_script('jquery', get_template_directory_uri() .'/assets/plugins/jQuery/jquery.min.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'jquery');



wp_register_script('bootstrap', get_template_directory_uri() .'/assets/plugins/bootstrap/bootstrap.min.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'bootstrap');


wp_register_script('slick', get_template_directory_uri() .'/assets/plugins/slick/slick.min.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'slick');


wp_register_script('aos', get_template_directory_uri() .'/assets/plugins/aos/aos.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'aos');


wp_register_script('venobox', get_template_directory_uri() .'/assets/plugins/venobox/venobox.min.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'venobox');


wp_register_script('filterizr', get_template_directory_uri() .'/assets/plugins/filterizr/jquery.filterizr.min.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'filterizr');


wp_register_script('googleapis', get_template_directory_uri() .'https://maps.googleapis.com/maps/api/js?key=AIzaSyCcABaamniA6OL5YvYSpB3pFMNrXwXnLwU', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'googleapis');


wp_register_script('google-map', get_template_directory_uri() .'/assets/plugins/google-map/gmap.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'google-map');


wp_register_script('script', get_template_directory_uri() .'/assets/js/script.js', array ( 'jquery' ), 1.1, true);


wp_enqueue_script( 'script');


}
add_action('wp_enqueue_scripts', 'add_script');

function my_primary_menu() {
   register_nav_menu('my-primary-menu',__( 'My Primary Menu' ));
}
add_action( 'init', 'my_primary_menu' );

function educenter_theme_setup()
{
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	// This theme uses wp_nav_menu() in one location.
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);


}
add_action('after_setup_theme', 'educenter_theme_setup');


function my_acf_op_init() {

   // Check function exists.
   if( function_exists('acf_add_options_page') ) {

       // Register options page.
       $option_page = acf_add_options_page(array(
           'page_title'    => __('Theme General Settings'),
           'menu_title'    => __('Theme Settings'),
           'menu_slug'     => 'theme-general-settings',
           'capability'    => 'edit_posts',
           'redirect'      => false
       ));
       acf_add_options_sub_page(array(
           'page_title' 	=> 'Theme Header Settings',
           'menu_title'	=> 'Header',
           'parent_slug'	=> 'theme-general-settings',
       ));
       
       acf_add_options_sub_page(array(
           'page_title' 	=> 'Theme Footer Settings',
           'menu_title'	=> 'Footer',
           'parent_slug'	=> 'theme-general-settings',
       ));
     
   }
}
add_action('acf/init', 'my_acf_op_init');


if ( function_exists( 'acf_add_options_page' ) ) {

  acf_add_options_page( array(
     'page_title'	=> 'Course Custom Field',
     'menu_title'	=> 'Course Custom Field',
     'menu_slug' 	=> 'Course Custom Field',
     'capability'	=> 'edit_posts',
     'redirect'		=> false,
     'parent_slug'    => 'edit.php?post_type=courses',
  ));

  acf_add_options_page( array(
     'page_title'	=> 'Event Custom Field',
     'menu_title'	=> 'Event Custom Field',
     'menu_slug' 	=> 'Event Custom Field',
     'capability'	=> 'edit_posts',
     'redirect'		=> false,
     'parent_slug'    => 'edit.php?post_type=events',
  ));

  acf_add_options_page( array(
     'page_title'	=> 'Teacher Custom Field',
     'menu_title'	=> 'Teacher Custom Field',
     'menu_slug' 	=> 'Teacher Custom Field',
     'capability'	=> 'edit_posts',
     'redirect'		=> false,
     'parent_slug'    => 'edit.php?post_type=teachers',
  ));

  acf_add_options_page( array(
     'page_title'	=> 'Notice Custom Field',
     'menu_title'	=> 'Notice Custom Field',
     'menu_slug' 	=> 'Notice Custom Field',
     'capability'	=> 'edit_posts',
     'redirect'		=> false,
     'parent_slug'    => 'edit.php?post_type=notices',
  ));

}
add_action('acf/init', 'my_acf_op_init');

require get_template_directory() . '/inc/post-type/course.php';
require get_template_directory() . '/inc/post-type/event.php';
require get_template_directory() . '/inc/post-type/teacher.php';
require get_template_directory() . '/inc/post-type/notice.php';
require get_template_directory() . '/inc/post-type/blog.php';

require get_template_directory() . '/inc/taxonomy/course.php';
require get_template_directory() . '/inc/taxonomy/event.php';
require get_template_directory() . '/inc/taxonomy/teacher.php';