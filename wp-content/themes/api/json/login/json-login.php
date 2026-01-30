<?php
require_once get_stylesheet_directory() . '/helper/function-verify-token.php';

add_action('rest_api_init', function () {
    register_rest_route('api/v1', '/login', [
        'methods'  => 'POST',
        'callback' => 'api_login',
        'permission_callback' => '__return_true',
    ]);
});

function api_login(WP_REST_Request $request)
{
    require_once get_stylesheet_directory() . '/helper/jwt.php';

    // 取 POST 資料
    $username = sanitize_text_field($_POST['user'] ?? '');
    $password = $_POST['password'] ?? '';

    // ===== 測試帳密（寫死）=====
    if ($username !== 'abc' || $password !== '123456') {
        return new WP_Error(
            'invalid',
            'Invalid test login',
            ['status' => 401]
        );
    }

    // ===== 登入成功 → 發 JWT =====
    $token = jwt_encode([
        'uid'  => 0,          // ⚠ 測試用，沒有對應 WP user
        'role' => 'tester',   // 自訂角色
    ]);

    return [
        'status' => 'success',
        'token'  => $token,
        'user'   => [
            'name' => 'Test User',
            'role' => 'tester',
        ],
    ];
}

