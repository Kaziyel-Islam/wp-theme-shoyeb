<?php


namespace SHOYEB_THEME\Inc;

use SHOYEB_THEME\Inc\Traits\Singleton;

class Register_Post_Types {
    
	use Singleton;

	protected function __construct() {

		// load class.
		$this->setup_hooks();
	}

	protected function setup_hooks() {

		/**
		 * Actions.
		 */
		add_action( 'init', [ $this, 'create_movie_cpt' ], 0 );

	}

	// Register Custom Post Type Movie
	public function create_movie_cpt() {

		$labels = [
			'name'                  => _x( 'Movies', 'Post Type General Name', 'shoyeb' ),
			'singular_name'         => _x( 'Movie', 'Post Type Singular Name', 'shoyeb' ),
			'menu_name'             => _x( 'Movies', 'Admin Menu text', 'shoyeb' ),
			'name_admin_bar'        => _x( 'Movie', 'Add New on Toolbar', 'shoyeb' ),
			'archives'              => __( 'Movie Archives', 'shoyeb' ),
			'attributes'            => __( 'Movie Attributes', 'shoyeb' ),
			'parent_item_colon'     => __( 'Parent Movie:', 'shoyeb' ),
			'all_items'             => __( 'All Movies', 'shoyeb' ),
			'add_new_item'          => __( 'Add New Movie', 'shoyeb' ),
			'add_new'               => __( 'Add New', 'shoyeb' ),
			'new_item'              => __( 'New Movie', 'shoyeb' ),
			'edit_item'             => __( 'Edit Movie', 'shoyeb' ),
			'update_item'           => __( 'Update Movie', 'shoyeb' ),
			'view_item'             => __( 'View Movie', 'shoyeb' ),
			'view_items'            => __( 'View Movies', 'shoyeb' ),
			'search_items'          => __( 'Search Movie', 'shoyeb' ),
			'not_found'             => __( 'Not found', 'shoyeb' ),
			'not_found_in_trash'    => __( 'Not found in Trash', 'shoyeb' ),
			'featured_image'        => __( 'Featured Image', 'shoyeb' ),
			'set_featured_image'    => __( 'Set featured image', 'shoyeb' ),
			'remove_featured_image' => __( 'Remove featured image', 'shoyeb' ),
			'use_featured_image'    => __( 'Use as featured image', 'shoyeb' ),
			'insert_into_item'      => __( 'Insert into Movie', 'shoyeb' ),
			'uploaded_to_this_item' => __( 'Uploaded to this Movie', 'shoyeb' ),
			'items_list'            => __( 'Movies list', 'shoyeb' ),
			'items_list_navigation' => __( 'Movies list navigation', 'shoyeb' ),
			'filter_items_list'     => __( 'Filter Movies list', 'shoyeb' ),
		];
		$args   = [
			'label'               => __( 'Movie', 'shoyeb' ),
			'description'         => __( 'The movies', 'shoyeb' ),
			'labels'              => $labels,
			'menu_icon'           => 'dashicons-video-alt',
			'supports'            => [
				'title',
				'editor',
				'excerpt',
				'thumbnail',
				'revisions',
				'author',
				'comments',
				'trackbacks',
				'page-attributes',
				'custom-fields',
			],
			'taxonomies'          => [],
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'menu_position'       => 5,
			'show_in_admin_bar'   => true,
			'show_in_nav_menus'   => true,
			'can_export'          => true,
			'has_archive'         => true,
			'hierarchical'        => false,
			'exclude_from_search' => false,
			'show_in_rest'        => true,
			'publicly_queryable'  => true,
			'capability_type'     => 'post',
		];

		register_post_type( 'movies', $args );

	}


}