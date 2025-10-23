<?php


namespace SHOYEB_THEME\Inc;

use SHOYEB_THEME\Inc\Traits\Singleton;

class Assets{
    use Singleton;

    protected function __construct()
    {
        
        // load class

         $this-> set_up_hooks();
    }

    protected function set_up_hooks(){

            add_action('wp_enqueue_scripts', [$this, 'register_styles']);

            add_action('wp_enqueue_scripts', [$this, 'register_scripts']);
    }

    public function register_styles(){

        wp_enqueue_style('sho-style', get_stylesheet_uri());

        wp_enqueue_style('custom', SHOYEB_DIR_URI. '/inc/css/custom.css', array(), '1.0.0', 'all');

        wp_enqueue_style('bootstrap-style', SHOYEB_DIR_URI. '/inc/bootstrap/bootCss/bootstrap.min.css', array(), false, 'all');

        wp_enqueue_style('slick-theme.css', SHOYEB_DIR_URI. '/inc/css/slick-theme.css', array(), '1.0.0', 'all');

        wp_enqueue_style('slick.css', SHOYEB_DIR_URI. '/inc/css/slick.css', array(), '1.0.0', 'all');

    }

    public function register_scripts(){

        //  wp_enqueue_script('jquery');

        wp_enqueue_script('bootstrap-js', SHOYEB_DIR_URI. '/inc/bootstrap/bootJs/bootstrap.bundle.min.js', array(), false, true);
        wp_enqueue_script('bootstrap-js', SHOYEB_DIR_URI. '/inc/bootstrap/bootJs/bootstrap.min.js', array(), false, true);

        
        wp_enqueue_script('jquery');

        wp_enqueue_script('slick-min-js', SHOYEB_DIR_URI. '/inc/js/carousel/slick.min.js', array('jquery'), '1.0.0', true);

        wp_enqueue_script('loadmore-js', SHOYEB_DIR_URI. '/inc/js/loadmore/loadmore.js', array('jquery'), '1.0.0', true);
       
        wp_enqueue_script('main-js', SHOYEB_DIR_URI. '/inc/js/main.js', array(), '1.0.0', true);

       
        wp_localize_script( 'loadmore-js', 'siteConfig', [
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'ajax_nonce' => wp_create_nonce( 'loadmore_post_nonce' ),
		] );
    }
}

