<?php
require_once(DIR_JSON . './login/json-login.php');
require_once(DIR_JSON . './products/json-product.php');
require_once(DIR_JSON . './members/json-member.php');

add_action('rest_api_init', function () {
    remove_filter('rest_pre_serve_request', 'rest_send_cors_headers');

    add_filter('rest_pre_serve_request', function ($value) {
        // 簡單版本：全部放行
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Authorization, Content-Type');
        header('Access-Control-Allow-Credentials: true');

        // ⭐ 關鍵：處理 OPTIONS
        if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            status_header(200);
            exit;
        }

        return $value;
    });
});
