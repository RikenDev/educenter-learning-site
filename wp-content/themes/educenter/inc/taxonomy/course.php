<?php
function course_taxonomy_Educenter() {
	$args = [
		'label'  => esc_html__( 'Courses', 'Educenter' ),
		'labels' => [
			'menu_name'                  => esc_html__( 'Courses', 'Educenter' ),
			'all_items'                  => esc_html__( 'All Courses', 'Educenter' ),
			'edit_item'                  => esc_html__( 'Edit Course', 'Educenter' ),
			'view_item'                  => esc_html__( 'View Course', 'Educenter' ),
			'update_item'                => esc_html__( 'Update Course', 'Educenter' ),
			'add_new_item'               => esc_html__( 'Add new Course', 'Educenter' ),
			'new_item'                   => esc_html__( 'New Course', 'Educenter' ),
			'parent_item'                => esc_html__( 'Parent Course', 'Educenter' ),
			'parent_item_colon'          => esc_html__( 'Parent Course', 'Educenter' ),
			'search_items'               => esc_html__( 'Search Courses', 'Educenter' ),
			'popular_items'              => esc_html__( 'Popular Courses', 'Educenter' ),
			'separate_items_with_commas' => esc_html__( 'Separate Courses with commas', 'Educenter' ),
			'add_or_remove_items'        => esc_html__( 'Add or remove Courses', 'Educenter' ),
			'choose_from_most_used'      => esc_html__( 'Choose most used Courses', 'Educenter' ),
			'not_found'                  => esc_html__( 'No Blogs found', 'Educenter' ),
			'name'                       => esc_html__( 'Courses', 'Educenter' ),
			'singular_name'              => esc_html__( 'Course', 'Educenter' ),
		],
		'public'               => true,
		'publicly_queryable'   => true,
		'show_ui'              => true,
		'show_in_menu'         => true,
		'show_in_nav_menus'    => true,
		'show_tagcloud'        => true,
		'show_in_quick_edit'   => true,
		'show_admin_column'    => true,
		'show_in_rest'         => true,
		'hierarchical'         => true,
		'query_var'            => true,
		'sort'                 => false,
		'rewrite_no_front'     => false,
		'rewrite_hierarchical' => false,
		'rewrite' => true
	];
	register_taxonomy( 'course', [ 'courses' ], $args );
}
add_action( 'init', 'course_taxonomy_Educenter' );
