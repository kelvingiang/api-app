<?php
class Controller_Member
{
    public function __construct()
    {
        add_action('init', array($this, 'create'));
        add_action('manage_edit-member_columns', array($this, 'manage_columns'));
        add_action('manage_member_posts_custom_column', array($this, 'render_columns'));

        add_filter('manage_edit-member_sortable_columns', array($this, 'sortable_views_column'));
        add_filter('request', array($this, 'sort_views_column'));
    }

    public function create()
    {
        $labels = array(
            'name' => __('Member'),
            'singular_name' => __('Member'),
            'add_new' => __('Add New'),
            'add_new_item' => __('Add Item'),
            'edit_item' => __('Edit'),
            'new_item' => __('Add Item'),
            'all_items' => __('All Item'),
            'view_item' => __('View Item'),
            'search_items' => __('Search'),
            'not_found' => __('No slides found.'),
            'not_found_in_trash' => __('No found in Trash.'),
            'parent_item_colon' => '',
            'menu_name' => __('Member')
        );
        $args = array(
            'labels' => $labels,
            'public' => true,
            'exclude_from_search' => true,
            'publicly_queryable' => true,
            'show_ui' => true,
            'show_in_menu' => TRUE,
            // 'menu_icon' => PART_ICON . 'icon-link.png',
            'query_var' => true,
            'rewrite' => true,
            'capability_type' => 'post',
            'has_archive' => true,
            'hierarchical' => false,
            'menu_position' => 6,
            'supports' => array('thumbnail', 'editor', 'title'),
        );
        register_post_type('member', $args);
    }

    //==== QUAN LY COT HIEN THI TRON BANG
    public function manage_columns($columns)
    {
        //==== THEM COT VA BAN
        unset($columns['date']);

        // $columns['img'] = __('Img');
        $columns['user'] = __('user');
        $columns['password'] = __('Password');
        $columns['phone'] = __('Phone');
        $columns['email'] = __('E-mail');
        $columns['address'] = __('Address');
        $columns['create_date'] = __('Create Date');
        return $columns;
    }

    //==== HIEN THI NOI DUNG TRONG COT
    public function render_columns($columns)
    {
        global $post;
        switch ($columns) {
            case 'user':
                echo get_post_meta($post->ID, '_metabox_member_user', true);
                break;
            case 'password':
                echo get_post_meta($post->ID, '_metabox_member_password', true);
                break;
            case 'phone':
                echo get_post_meta($post->ID, '_metabox_member_phone', true);
                break;
            case 'email':
                echo get_post_meta($post->ID, '_metabox_member_email', true);
                break;
            case 'address':
                echo get_post_meta($post->ID, '_metabox_member_address', true);
                break;
            case 'create_date':
                echo get_the_date('d/m/Y');
                break;
        }
    }

    //====== SAP SEP THEO TRINH TU
    public function sortable_views_column($columns)
    {
        $columns['order'] = 'order';
        $columns['create-date'] = 'create-date';
        return $columns;
    }

    public function sort_views_column($vars)
    {
        if (isset($vars['orderby']) && 'order' == $vars['orderby']) {
            $vars = array_merge(
                $vars,
                array(
                    'meta_key' => '_metabox_order', //Custom field key
                    'orderby' => '_metabox_order' //Custom field value (number)
                )
            );
        }
        return $vars;
    }
}
