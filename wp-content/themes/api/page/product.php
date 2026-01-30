<?php /*  Template Name: Product Page */ 
header("Access-Control-Allow-Headers: Authorization, Content-Type");
header("Access-Control-Allow-Origin: *");
header('content-type: application/json; charset=utf-8');

require_once get_template_directory() . '/helper/function-api.php';
require_once get_template_directory() . '/model/model-product-function.php';

$model =  new Model_Product_Function();
$api_function = new Function_API();


$base = $api_function->getBaseUrl();
$base = str_replace('/api', '', $base); // 去掉 api 目錄（依照你的目錄結構調整）
$data =  $model->getAll();

$arr = array();
echo '<pre>'; print_r($data); echo '</pre>';
// if (!empty($data)) {
//     foreach ($data as $val) {
//         $arrItem = array();
//         $arrItem['key'] = $val['ID'];
//         $arrItem['name'] = $val['name'];
//         $arrItem['phone'] = $val['phone'];
//         $arrItem['email'] = $val['email'];
//         // $arrItem['img'] =  $base . "/images/" . $val['img'];
//         $arr[] = $arrItem;
//     }
//     $arrMode = TRUE;
// } else {
//     $arrMode = FALSE;
// }
// $arrResult = array('data' => $arr, 'hasMore' => $arrMode);

// //$result = array_merge($arr, $arrMode);


// echo json_encode($arrResult);
