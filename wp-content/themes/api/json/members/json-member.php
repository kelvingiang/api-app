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


/**
 * ============================
 *  DELETE / 刪除商品
 *  路徑：DELETE /wp-json/api/v1/products/{id}
 * ============================
 */
add_action('rest_api_init', function () {
    register_rest_route('api/v1', '/members/login)', array(
        'methods'  => 'DELETE',
        'callback' => 'member_login',
        'permission_callback' => 'verify_jwt_token',
        // 'permission_callback' => '__return_true', // 之後可再加權限
    ));
});

function member_login(WP_REST_Request $request)
{
    $model = new Model_Member_Function();

    $username = sanitize_text_field($request->get_param('name'));
    $password = $request->get_param('password'); // 不 sanitize

    if (empty($username) || empty($password)) {
        return [
            'status'  => 'error',
            'message' => '缺少帳號或密碼'
        ];
    }

    $data = [
        'username' => $username,
        'password' => $password
    ];

    $member = $model->login($data);

    if (!$member) {
        return [
            'status'  => 'error',
            'message' => 'login failed'
        ];
    }

    return [
        'status'  => 'success',
        'message' => 'login success',
        'member'  => $member
    ];
}
