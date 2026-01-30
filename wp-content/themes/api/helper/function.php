<?php
// sắp xếp lại trình tự các input trong phần comment ==========
add_filter('comment_form_fields', function ($fields) {
    // 把 author 和 email 欄位放前面，comment 欄位放最後
    $comment_field = $fields['comment'];
    unset($fields['comment']);
    $fields['comment'] = $comment_field;
    return $fields;
});

//==== GET PARAM TREN URL============================================
function getParams($name = null)
{
    if ($name == null || empty($name)) {
        return $_REQUEST; // TRA VE GIA TRI REQUEST
    } else {
        // TRUONG HOP name DC CHUYEN VAO 
        // KIEM TRA name CO TON TAI TRA VE name NGUOI ''
        $val = (isset($_REQUEST[$name])) ? $_REQUEST[$name] : ' ';
        return $val;
    }
}

function custom_redirect($location)
{
    global $post_type;
    $location = admin_url('edit.php?post_type=' . $post_type);
    return $location;
}

//============= KIEM DU LIEU CHUYEN QUA BANG PHUONG POST HAY GET======================
function isPost()
{
    $flag = ($_SERVER['REQUEST_METHOD'] == 'POST') ? TRUE : FALSE;
    return $flag;
}

//==== FUNCTION SHOW SUB CONTENT============================================
function mySubContent($data)
{
    $str = explode('<!--more-->', $data);
    return $str[0] . '....';
}

function getImage($name = '')
{
    return PART_IMAGES . $name;
}

//===============FUNCTION =================
function createRandom($length)
{
    //$characters = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
    $characters = "0123456789";
    $charsLength = strlen($characters) - 1;
    $string = "";
    for ($i = 0; $i < $length; $i++) {
        $randNum = mt_rand(0, $charsLength);
        $string .= $characters[$randNum];
    }
    return $string;
}

function toBack($num)
{
    $paged = isset($_GET['paged']) ? max(1, intval($_GET['paged'])) : 1;
    $page = isset($_REQUEST['page']) ? sanitize_key($_REQUEST['page']) : '';
    $url = admin_url('admin.php?page=' . $page . '&paged=' . $paged . '&msg=' . intval($num));
    wp_redirect($url);
    exit;;
}

//======= THAY DOI LOGO DANG NHAP O ADMIN =====================================================


