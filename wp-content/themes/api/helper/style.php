<?php

// QUAN LY CAC PHAN CSS VA JS CHO ADMIN VA CLINET
// PHAN BIET ADD VO PHAN ADMIN HAY CLIENT
function style_header_scripts()
{
        if ($GLOBALS['pagenow'] != 'wp-login.php' && !is_admin()) {
                //==== PHAN CLIENT================================================================ 

        } else {

                //====PHAN ADMIN=========================================================
                wp_register_style('admin-style', get_template_directory_uri() . '/style/admin/admin.css', array(), '1.0', 'all');
                wp_enqueue_style('admin-style');
        }

        // ==ADD CHO CA ADMIN VA CLIENT=========================================================

        wp_register_script('jquery-ui-js', get_template_directory_uri() . '/js/jquery-ui.min.js', array('jquery'), '1.0.0'); // Custom scripts
        wp_enqueue_script('jquery-ui-js');

        wp_register_style('jquery-ui-css', get_template_directory_uri() . '/style/jquery-ui.min.css', array(), '1.0', 'all');
        wp_enqueue_style('jquery-ui-css');

        wp_register_script('jquery-custom-js', get_template_directory_uri() . '/js/custom.js', array('jquery'), '1.0.0'); // Custom scripts
        wp_enqueue_script('jquery-custom-js');
}

add_action('init', 'style_header_scripts');


// them cac file js và css vao phan footer
function style_footer_scripts()
{
        wp_enqueue_script(
                'my-footer-js',
                get_template_directory_uri() . '/js/footer.js',
                array('jquery'),
                time(),
                true   // <--- Footer
        );
}
add_action('wp_enqueue_scripts', 'style_footer_scripts');
