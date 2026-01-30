<?php
// function verify_jwt_token(WP_REST_Request $request)
// {
//     require_once get_stylesheet_directory() . '/helpers/jwt.php';

//     $auth = $request->get_header('authorization');
//     if (!$auth || !preg_match('/Bearer\s(\S+)/', $auth, $m)) {
//         return false;
//     }

//     $payload = jwt_decode($m[1]);
//     if (!$payload) {
//         return false;
//     }

//     // ⭐ 設定目前使用者（讓 current_user_can 可用）
//     wp_set_current_user($payload['uid']);

//     return true;
// }

// function verify_jwt_token(WP_REST_Request $request)
// {
//     require_once get_stylesheet_directory() . '/helper/jwt.php';

//     $auth = $request->get_header('authorization');
//     if (!$auth || !preg_match('/Bearer\s(\S+)/', $auth, $m)) {
//         return false;
//     }

//     $payload = jwt_decode($m[1]);
//     if (!$payload) {
//         return false;
//     }

//     // 目前是測試帳號角色
//     // if (($payload['role'] ?? '') !== 'tester') {
//     //     return false;
//     // }

//     return true;
// }

function verify_jwt_token($request)
{
    if (!$request || !($request instanceof WP_REST_Request)) {
        return new WP_Error('server_error', 'Invalid request context', ['status' => 500]);
    }

    require_once get_stylesheet_directory() . '/helper/jwt.php';

    $auth = $request->get_header('authorization');
    if (!$auth || !preg_match('/Bearer\s(\S+)/', $auth, $m)) {
        return new WP_Error('no_token', 'Missing token', ['status' => 401]);
    }

    $payload = jwt_decode($m[1]);
    if (!$payload || !is_array($payload)) {
        return new WP_Error('invalid_token', 'Invalid token', ['status' => 401]);
    }

    return true;
}
