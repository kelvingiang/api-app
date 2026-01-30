<?php

class Taxonomy_Main
{

    private $_taxonomy_name = 'main_taxonomy_options';
    private $_taxonomy_options = array();

    public function __construct()
    {
        $defaultOption = array(
       
        );

        $this->_taxonomy_options = get_option($this->_taxonomy_name, $defaultOption);
 
    }


    public function tags_solution()
    {
     
    }

 

    //=== FUNCTION NAY GIAI QUYET CHUYEN TRANG BI LOI 
    //    public function do_output_buffer() {
    //        ob_start();
    //    }
}
