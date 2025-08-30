<?php 
// Register Blog Post Type
function teacher_post_type() {

	$labels = array(
		'name'                  => _x( 'Teachers', 'Post Type General Name', 'Educenter' ),
		'singular_name'         => _x( 'Teacher', 'Post Type Singular Name', 'Educenter' ),
		'menu_name'             => __( 'Teachers', 'Educenter' ),
		'name_admin_bar'        => __( 'Teacher', 'Educenter' ),
		'archives'              => __( 'Item Archives', 'Educenter' ),
		'attributes'            => __( 'Item Attributes', 'Educenter' ),
		'parent_item_colon'     => __( 'Parent Item:', 'Educenter' ),
		'all_items'             => __( 'All Items', 'Educenter' ),
		'add_new_item'          => __( 'Add New Item', 'Educenter' ),
		'add_new'               => __( 'Add New', 'Educenter' ),
		'new_item'              => __( 'New Item', 'Educenter' ),
		'edit_item'             => __( 'Edit Item', 'Educenter' ),
		'update_item'           => __( 'Update Item', 'Educenter' ),
		'view_item'             => __( 'View Item', 'Educenter' ),
		'view_items'            => __( 'View Items', 'Educenter' ),
		'search_items'          => __( 'Search Item', 'Educenter' ),
		'not_found'             => __( 'Not found', 'Educenter' ),
		'not_found_in_trash'    => __( 'Not found in Trash', 'Educenter' ),
		'featured_image'        => __( 'Featured Image', 'Educenter' ),
		'set_featured_image'    => __( 'Set featured image', 'Educenter' ),
		'remove_featured_image' => __( 'Remove featured image', 'Educenter' ),
		'use_featured_image'    => __( 'Use as featured image', 'Educenter' ),
		'insert_into_item'      => __( 'Insert into item', 'Educenter' ),
		'uploaded_to_this_item' => __( 'Uploaded to this item', 'Educenter' ),
		'items_list'            => __( 'Items list', 'Educenter' ),
		'items_list_navigation' => __( 'Items list navigation', 'Educenter' ),
		'filter_items_list'     => __( 'Filter items list', 'Educenter' ),
	);
	$args = array(
		'label'                 => __( 'Teacher', 'Educenter' ),
		'description'           => __( 'Teacher Description', 'Educenter' ),
		'labels'                => $labels,
		'supports' => array('title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'author', 'comments', 'trackbacks', 'page-attributes', 'post-formats', 'custom-fields'),
		'taxonomies'            => array('blog', ),
		'hierarchical'          => false,
		'public'                => true,
		'show_ui'               => true,
		'show_in_menu'          => true,
		'menu_icon'   			=> 'dashicons-welcome-learn-more',
		'menu_position'         => 3,
		'show_in_admin_bar'     => true,
		'show_in_nav_menus'     => true,
		'can_export'            => true,
		'has_archive'           => true,
		'exclude_from_search'   => false,
		'publicly_queryable'    => true,
		'capability_type'       => 'page',
	);
	register_post_type( 'teachers', $args );

}
add_action( 'init', 'teacher_post_type', 0 );
