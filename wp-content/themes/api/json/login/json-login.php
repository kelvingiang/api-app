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
    global $wpdb;
    require_once get_stylesheet_directory() . '/helper/jwt.php';
    require_once(DIR_MODEL . 'model-member-function.php');

    // 取 POST 資料
    $username = sanitize_text_field($_POST['user'] ?? '');
    $password = $_POST['password'] ?? '';

    $model = new Model_Member_Function();
    $result  = $model->login($username, $password);
    // ❗一定要檢查 WP_Error
    if (is_wp_error($result)) {
        return $result;
    }
    $member_id = $result;

    // ===== 登入成功 → 發 JWT =====
    $token = jwt_encode([
        'uid'  => $member_id,          // ⚠ 測試用，沒有對應 WP user
        'role' => 'tester',   // 自訂角色
    ]);

    return [
        'status' => 'success',
        'token'  => $token,
        'user'   => [
            'name' => $username,
            'role' => 'tester',
            'hash' => $hash
        ],
    ];
}
