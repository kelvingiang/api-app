<?php

class Metabox_Main
{

    private $_controller_name = 'main_controller_options';
    private $_controller_options = array();

    public function __construct()
    {
        $defaultOption = array(
            'metabox_member_information' => TRUE,
            'metabox_member_login' => TRUE,
        );

        $this->_controller_options = get_option($this->_controller_name, $defaultOption);
        $this->metabox_member_login();
        $this->metabox_member_information();

        add_action('admin_init', array($this, 'do_output_buffer'));
    }


    public function metabox_member_information()
    {
        if ($this->_controller_options['metabox_member_information']) {
            require_once(DIR_METABOX . 'metabox-information.php');
            new Metabox_Member_Information();
        }
    }

    public function metabox_member_login()
    {
        if ($this->_controller_options['metabox_member_login']) {
            require_once(DIR_METABOX . 'metabox-login.php');
            new Metabox_Member_Login();
        }
    }



    //=== FUNCTION NAY GIAI QUYET CHUYEN TRANG BI LOI 
    public function do_output_buffer()
    {
        ob_start();
    }
}
