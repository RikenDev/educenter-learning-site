<?php
function teacher_taxonomy_Educenter() {
	$args = [
		'label'  => esc_html__( 'Teachers', 'Educenter' ),
		'labels' => [
			'menu_name'                  => esc_html__( 'Teachers', 'Educenter' ),
			'all_items'                  => esc_html__( 'All Teachers', 'Educenter' ),
			'edit_item'                  => esc_html__( 'Edit Teacher', 'Educenter' ),
			'view_item'                  => esc_html__( 'View Teacher', 'Educenter' ),
			'update_item'                => esc_html__( 'Update Teacher', 'Educenter' ),
			'add_new_item'               => esc_html__( 'Add new Teacher', 'Educenter' ),
			'new_item'                   => esc_html__( 'New Teacher', 'Educenter' ),
			'parent_item'                => esc_html__( 'Parent Teacher', 'Educenter' ),
			'parent_item_colon'          => esc_html__( 'Parent Teacher', 'Educenter' ),
			'search_items'               => esc_html__( 'Search Teachers', 'Educenter' ),
			'popular_items'              => esc_html__( 'Popular Teachers', 'Educenter' ),
			'separate_items_with_commas' => esc_html__( 'Separate Teachers with commas', 'Educenter' ),
			'add_or_remove_items'        => esc_html__( 'Add or remove Teachers', 'Educenter' ),
			'choose_from_most_used'      => esc_html__( 'Choose most used Courses', 'Educenter' ),
			'not_found'                  => esc_html__( 'No Blogs found', 'Educenter' ),
			'name'                       => esc_html__( 'Teachers', 'Educenter' ),
			'singular_name'              => esc_html__( 'Teacher', 'Educenter' ),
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
	register_taxonomy( 'teacher', [ 'teachers' ], $args );
}
add_action( 'init', 'teacher_taxonomy_Educenter' );
