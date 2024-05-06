<?php
//Custom post type photos
function custom_post_photos() {
  $labels = array(
    'name'               => _x( 'Photos', 'post type general name' ),
    'singular_name'      => _x( 'Photo', 'post type singular name' ),
    'add_new'            => _x( 'Add New', 'Photo gallery' ),
    'add_new_item'       => __( 'Add New Photo gallery' ),
    'edit_item'          => __( 'Edit Photo gallery' ),
    'new_item'           => __( 'New Photo gallery' ),
    'all_items'          => __( 'All Photos' ),
    'view_item'          => __( 'View Photos' ),
    'search_items'       => __( 'Search Photos' ),
    'not_found'          => __( 'No item found' ),
    'not_found_in_trash' => __( 'No item found in the Trash' ), 
    'parent_item_colon'  => '',
    'menu_name'          => 'Photo Gallery'
  );
  $args = array(
    'labels'        => $labels,
    'description'   => 'Add the gallery description',
    'public'        => true,
    'menu_position' => 5,
	'menu_icon'     => 'dashicons-format-gallery',
    'supports'      => array( 'title','editor','thumbnail'),
    'has_archive'   => false,
	'taxonomies'	=> array('category','post_tag' ),
  );
  register_post_type( 'photos', $args ); 
}
add_action( 'init', 'custom_post_photos' );

//Custom post type photos
function custom_post_videos() {
  $labels = array(
    'name'               => _x( 'Videos', 'post type general name' ),
    'singular_name'      => _x( 'Video', 'post type singular name' ),
    'add_new'            => _x( 'Add New', 'Video gallery' ),
    'add_new_item'       => __( 'Add New Video gallery' ),
    'edit_item'          => __( 'Edit Video gallery' ),
    'new_item'           => __( 'New Video gallery' ),
    'all_items'          => __( 'All Videos' ),
    'view_item'          => __( 'View Videos' ),
    'search_items'       => __( 'Search Videos' ),
    'not_found'          => __( 'No item found' ),
    'not_found_in_trash' => __( 'No item found in the Trash' ),
    'parent_item_colon'  => '',
    'menu_name'          => 'Video Gallery'
  );
  $args = array(
    'labels'        => $labels,
    'description'   => 'Add the gallery description',
    'public'        => true,
    'menu_position' => 5,
	'menu_icon'     => 'dashicons-playlist-video',
    'supports'      => array( 'title','editor','thumbnail'),
    'has_archive'   => false,
	'taxonomies'	=> array('category','post_tag' ),
	'post-formats'   => array('video','aside'),
  );
  register_post_type( 'videos', $args );
  add_post_type_support( 'videos', 'post-formats', array( 'aside', 'video' ) );
}
add_action( 'init', 'custom_post_videos' );


//Custom post type ampstories
function custom_post_ampstories() {
    $labels = array(
        'name'               => _x( 'AMP Stories', 'post type general name' ),
        'singular_name'      => _x( 'AMP Story', 'post type singular name' ),
        'add_new'            => _x( 'Add New', 'AMP Story' ),
        'add_new_item'       => __( 'Add New AMP Story' ),
        'edit_item'          => __( 'Edit AMP Story' ),
        'new_item'           => __( 'New AMP Story' ),
        'all_items'          => __( 'All Stories' ),
        'view_item'          => __( 'View Story' ),
        'search_items'       => __( 'Search Stories' ),
        'not_found'          => __( 'No story found' ),
        'not_found_in_trash' => __( 'No story found in the Trash' ),
        'parent_item_colon'  => '',
        'menu_name'          => 'AMP Stories'
    );
    $args = array(
        'labels'        => $labels,
        'description'   => 'Add the story description',
        'public'        => true,
        'menu_position' => 5,
        'menu_icon'     => 'dashicons-images-alt2',
        'supports'      => array( 'title','editor','thumbnail'),
        'has_archive'   => false,
        'taxonomies'	=> array('category','post_tag' ),

    );
    register_post_type( 'ampstories', $args );
}
add_action( 'init', 'custom_post_ampstories' );

function custom_post_authors() {
    $labels = array(
        'name'               => _x( 'Authors', 'post type general name' ),
        'singular_name'      => _x( 'Author', 'post type singular name' ),
        'add_new'            => _x( 'Add New', 'Author/Writer' ),
        'add_new_item'       => __( 'Add Author/Writer' ),
        'edit_item'          => __( 'Edit Author/Writer' ),
        'new_item'           => __( 'New Author/Writer' ),
        'all_items'          => __( 'All Authors/Writers' ),
        'view_item'          => __( 'View Author/Writer' ),
        'search_items'       => __( 'Search Authors/Writers' ),
        'not_found'          => __( 'No author found' ),
        'not_found_in_trash' => __( 'No author found in the Trash' ),
        'parent_item_colon'  => '',
        'menu_name'          => 'NN Authors'
    );
    $args = array(
        'labels'        => $labels,
        'description'   => 'Add the writer/author description',
        'public'        => true,
        'menu_position' => 5,
        'menu_icon'     => 'dashicons-edit',
        'supports'      => array( 'title','editor','thumbnail'),
        'has_archive'   => false,
        //'taxonomies'	=> array('category','post_tag' ),
        //'post-formats'   => array('video','aside'),
    );
    register_post_type( 'authors', $args );
    //add_post_type_support( 'authors', 'post-formats', array( 'aside', 'video' ) );
}
add_action( 'init', 'custom_post_authors' );

