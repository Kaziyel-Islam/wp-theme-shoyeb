


<?php 

if( ! defined('SHOYEB_DIR_PATH')){

    define('SHOYEB_DIR_PATH', untrailingslashit( get_template_directory() ) );
}

if( ! defined('SHOYEB_DIR_URI')){

    define('SHOYEB_DIR_URI', untrailingslashit( get_template_directory_uri() ) );
}

require_once SHOYEB_DIR_PATH . '/inc/helpers/autoloader.php';

require_once SHOYEB_DIR_PATH . '/inc/helpers/template-tags.php';



function shoyeb_get_theme_instance(){

    \SHOYEB_THEME\Inc\SHOYEB_THEME::get_instance();
}

shoyeb_get_theme_instance();






?>