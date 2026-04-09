<?php 
add_theme_support( 'post-thumbnails' );
add_theme_support( 'custom-logo' );
add_theme_support('menus');
register_nav_menu('header-menu', 'Primary');
register_nav_menu('footer-menu', 'Secondary');
add_theme_support( 'title-tag' );

function themename_custom_logo_setup() {


	add_theme_support( 'custom-logo', [
		'header-text'          => [ 'site-title', 'site-description' ],
		'flex-height'          => true,
		'flex-width'           => true,
		'unlink-homepage-logo' => true, 

    ]);
}
    if( function_exists('acf_add_options_page') ) {
        acf_add_options_page(array(
            'page_title'    => 'Theme General Settings',
            'menu_title'    => 'Theme Settings',
            'menu_slug'     => 'theme-general-settings',
            'capability'    => 'edit_posts',
            'redirect'      => false
        ));
        acf_add_options_sub_page(array(
            'page_title'    => 'Theme Header Settings',
            'menu_title'    => 'Header',
            'parent_slug'   => 'theme-general-settings',
        ));
        
        acf_add_options_sub_page(array(
            'page_title'    => 'Theme Footer Settings',
            'menu_title'    => 'Footer',
            'parent_slug'   => 'theme-general-settings',
        ));
        
    }
function your_theme_customizer_setting($wp_customize) {
    // Add a setting for hover logo
    $wp_customize->add_setting('your_theme_hover_logo');
    
    // Add a control to upload the hover logo
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'your_theme_hover_logo', array(
        'label'    => 'Upload Hover Logo',
        'section'  => 'title_tagline', // Ensure this section exists
        'settings' => 'your_theme_hover_logo',
        'priority' => 8 // Show it just below the custom-logo
    )));
}

add_action('customize_register', 'your_theme_customizer_setting');
// Register Css File
function colebrothers_enqueue_stylesheet() {
   
	wp_enqueue_style( 'swiper', 'https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.css', array(), '1.0.0' );
	wp_enqueue_style( 'owl-css', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css', array(), '1.0.0' );
	wp_enqueue_style( 'owl-theme', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css', array() );
	wp_enqueue_style( 'fontawesome-all','https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css', array() );
	wp_enqueue_style( 'fontawesome-min', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/fontawesome.min.css', array(), '1.0.0' );
	wp_enqueue_style( 'all', get_stylesheet_directory_uri() . '/assets/css/all.css', array(), '1.0.0' );
	wp_enqueue_style( 'all', get_stylesheet_directory_uri() . '/assets/css/cu-animation.css', array(), '1.0.0' );
  }
  add_action( 'wp_enqueue_scripts', 'colebrothers_enqueue_stylesheet' );


//   Register Jq File
function colebrothers_enqueue_scripts() {
 
    wp_enqueue_script( 'jquery-cdn', 'https://code.jquery.com/jquery-3.7.1.min.js', array(),  true );
    wp_enqueue_script( 'swiper-js-cdn', 'https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js', array(),  true );
    wp_enqueue_script( 'owl-slider', 'https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js', array(),  true );
	wp_enqueue_script( 'appear', 'https://cdnjs.cloudflare.com/ajax/libs/jquery.appear/0.4.1/jquery.appear.min.js', array(),  true );
    wp_enqueue_script( 'custom_js', get_template_directory_uri() . '/assets/js/custom.js', array(),  true );
}
add_action( 'wp_enqueue_scripts', 'colebrothers_enqueue_scripts' );
// function create_posttype() {
// 	register_post_type( 'chicago',
//     array(
//         'labels' => array(
//             'name' => __( 'Chicago' ),
//             'singular_name' => __( 'chicago' )
//         ),
//         'public' => true,
//         'has_archive' => false,
//         'rewrite' => array('slug' => 'chicago'),
//         'supports' => array('title','thumbnail','editor','page-attributes','excerpt'),
//     )
//     );
//     register_post_type( 'lasvegas',
//     array(
//         'labels' => array(
//             'name' => __( 'Las Vegas' ),
//             'singular_name' => __( 'lasvegas' )
//         ),
//         'public' => true,
//         'has_archive' => false,
//         'rewrite' => array('slug' => 'lasvegas'),
//         'supports' => array('title','thumbnail','editor','page-attributes','excerpt'),
//     )
//     );
// }
// add_action( 'init', 'create_posttype' );
// function chicago_categories() {
//     $labels = array(
//         'name' => _x(
//             'chicago Categories', 'taxonomy general name' ),
//         'singular_name' => _x(
//             'chicago Category', 'taxonomy singular name' ),
//         'search_items' =>  __( 'Search chicago Categories' ),
//         'all_items' => __( 'All chicago Categories' ),
//         'parent_item' => __( 'Parent chicago Category' ),
//         'parent_item_colon' => __( 'Parent chicago Category:' ),
//         'edit_item' => __( 'Edit chicago Category' ),
//         'update_item' => __( 'Update chicago Category' ),
//         'add_new_item' => __( 'Add New chicago Category' ),
//         'new_item_name' => __( 'New chicago Category Name' ),
//     ); 
//     register_taxonomy('chicago-category','chicago',array(
//         'hierarchical' => true,
//         'show_admin_column' => true,
//         'labels' => $labels

//     ));

// }
// add_action( 'init', 'chicago_categories' );

// add_action( 'init', 'create_posttype' );
// function lasvegas_categories() {
//     $labels = array(
//         'name' => _x(
//             'lasvegas Categories', 'taxonomy general name' ),
//         'singular_name' => _x(
//             'lasvegas Category', 'taxonomy singular name' ),
//         'search_items' =>  __( 'Search lasvegas Categories' ),
//         'all_items' => __( 'All lasvegas Categories' ),
//         'parent_item' => __( 'Parent lasvegas Category' ),
//         'parent_item_colon' => __( 'Parent lasvegas Category:' ),
//         'edit_item' => __( 'Edit lasvegas Category' ),
//         'update_item' => __( 'Update lasvegas Category' ),
//         'add_new_item' => __( 'Add New lasvegas Category' ),
//         'new_item_name' => __( 'New lasvegas Category Name' ),
//     ); 
//     register_taxonomy('lasvegas-category','lasvegas',array(
//         'hierarchical' => true,
//         'show_admin_column' => true,
//         'labels' => $labels

//     ));

// }
// add_action( 'init', 'lasvegas_categories' );



@ini_set('upload_max_size', '64M');
@ini_set('post_max_size', '64M');
@ini_set('max_execution_time', '300');