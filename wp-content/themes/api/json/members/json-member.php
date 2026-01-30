<?php
// 註冊 REST API route
add_action('rest_api_init', function () {
    register_rest_route('api/v1', '/members', array(
        'methods'             => 'GET',
        'callback'            => 'get_member_list',
        'permission_callback' => '__return_true', // 先開放給所有人讀取
    ));
});

function get_member_list(WP_REST_Request $request)
{
    require_once(DIR_MODEL . 'model-member-function.php');

    $model = new Model_Member_Function();
    $data  = $model->getAll();
    return [
        'data'    => $data,
        'hasMore' => count($data) > 0
    ];
}
