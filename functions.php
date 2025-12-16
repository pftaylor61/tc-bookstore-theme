<?php
/*
 * This is the functions file for the TC-Book-Store theme - 
 * a child theme of VW-Book-Store
 */
/*
 * The VW Book Store theme loads the active stylesheet.
 * we need the active stylesheet from tc-book-store
 * and the stylersheet from the original vw-book-store theme
 */



add_action( 'wp_enqueue_scripts', 'tc_bookstore_enqueue_styles' );
function tc_bookstore_enqueue_styles() {
    $parenthandle = 'vw-book-store'; // Replace with the actual parent handle
    $theme = wp_get_theme();
    wp_enqueue_style( $parenthandle, get_template_directory_uri() . '/style.css', array(), $theme->parent()->get('Version') );
    wp_enqueue_style( $parenthandle, get_template_directory_uri().'/css/bootstrap.css' );
    wp_enqueue_style( 'tc-book-store', get_stylesheet_uri(), array( $parenthandle ), $theme->get('Version') );
    wp_enqueue_style( 'tc-book-store', get_template_directory_uri().'/css/bootstrap.css' );
}

/**
 * Change number or products per row to 6
 */
//add_filter('loop_shop_columns', 'loop_columns', 999);
//if (!function_exists('loop_columns')) {
//	function loop_columns() {
//		return 6; // 6 products per row
//	}
//}


// wp_enqueue_style( 'bootstrap-style', get_template_directory_uri().'/css/bootstrap.css' );

	if ( ! function_exists( 'tc_book_store_credit' ) ) {
		function tc_book_store_credit(){ 
		tccredit == "This is the <a href=\"https://github.com/pftaylor61\" target=\"_blank\">TC Bookstore Theme</a>. It is a child theme of <a href=\"https://www.vwthemes.com/products/free-wordpress-book-theme\" target=\"_blank\">VW Bookstore theme</a>";
                return tccredit;
             }
        }

?>
