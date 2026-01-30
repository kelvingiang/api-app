<?php

class Controller_Main
{

    private $_controller_name = 'main_controller_options';
    private $_controller_options = array();

    public function __construct()
    {

        $defaultOption = array(
            'controller_product' => true,
            'controller_member' => true,
        );

        $this->_controller_options = get_option($this->_controller_name, $defaultOption);
        $this->page_product();

        $this->post_member();

        add_action('admin_init', array($this, 'do_output_buffer'));
    }

    public function page_product()
    {
        if ($this->_controller_options['controller_product']) {
            require_once(DIR_CONTROLLER . 'controller-product.php');
            new Controller_Product();
        }
    }


    public function post_member()
    {
        if ($this->_controller_options['controller_member']) {
            require_once(DIR_CONTROLLER . 'controller-member.php');
            new Controller_Member();
        }
    }
    
    //=== FUNCTION NAY GIAI QUYET CHUYEN TRANG BI LOI 
    public function do_output_buffer()
    {
        ob_start();
    }
}
