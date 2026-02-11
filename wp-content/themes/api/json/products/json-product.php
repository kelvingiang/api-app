<?php
require_once get_stylesheet_directory() . '/helper/function-upload.php';
require_once(DIR_MODEL . 'model-product-function.php');



// 註冊 REST API route
add_action('rest_api_init', function () {
    register_rest_route('api/v1', '/products', array(
        'methods'             => 'GET',
        'callback'            => 'get_product_list',
        // 'permission_callback' => 'verify_jwt_token',
        'permission_callback' => '__return_true', // 先開放給所有人讀取
    ));
});

function get_product_list(WP_REST_Request $request)
{
    require_once(DIR_MODEL . 'model-product-function.php');

    $model = new Model_Product_Function();

    // 獲取分頁參數
    $page = $request->get_param('_page') ? (int) $request->get_param('_page') : 0;
    $limit = $request->get_param('_limit') ? (int) $request->get_param('_limit') : 4;

    // 獲取數據
    $data = $model->getAll('0', $page, $limit);
    $total = $model->getTotal('0');

    $result = [];

    if (!empty($data)) {
        foreach ($data as $val) {
            $result[] = [
                'id'          => (int) $val['ID'],
                'name'        => $val['name'],
                'description' => $val['description'],
                'img'         => PART_IMAGES . 'product/' . $val['img'],
                'category'    => $val['category'],
                'price'       => $val['price'],
            ];
        }
    }

    // 計算是否還有更多數據
    $hasMore = ($page * $limit) < $total;

    return [
        'data'    => $result,
        'hasMore' => $hasMore,
        'total'   => $total,
        'page'    => $page,
        'limit'   => $limit,
    ];
}


add_action('rest_api_init', function () {
    register_rest_route('api/v1', '/products/paging', array(
        'methods'             => 'GET',
        'callback'            => 'get_product_paging',
        // 'permission_callback' => 'verify_jwt_token',
        'permission_callback' => '__return_true', // 先開放給所有人讀取
    ));
});

function get_product_paging(WP_REST_Request $request)
{
    require_once(DIR_MODEL . 'model-product-function.php');

    $model = new Model_Product_Function();

    // 獲取分頁參數
    $offset = $request->get_param('_offset') ? (int) $request->get_param('_offset') : 0;
    $limit = $request->get_param('_limit') ? (int) $request->get_param('_limit') : 4;

    // 獲取數據
    $data = $model->getPaging($offset, $limit);
    $total = $model->getTotal('0');

    $result = [];

    if (!empty($data)) {
        foreach ($data as $val) {
            $result[] = [
                'id'          => (int) $val['ID'],
                'name'        => $val['name'],
                'description' => $val['description'],
                'img'         => PART_IMAGES . 'product/' . $val['img'],
                'category'    => $val['category'],
                'price'       => $val['price'],
            ];
        }
    }

    // 計算是否還有更多數據
    $hasMore = ($offset * $limit) < $total;

    return [
        'data'    => $result,
        'hasMore' => $hasMore,
        'total'   => $total,
        'offset'    => $offset,
        'limit'   => $limit,
    ];
}


/**
 * ============================
 *  PUT / UPDATE Product
 * ============================
 */
add_action('rest_api_init', function () {
    register_rest_route('api/v1', '/products/update/(?P<id>\d+)', array(
        'methods'  => 'POST',
        'callback' => 'update_product',
        // 'permission_callback' => '__return_true' // 先允許所有人
        'permission_callback' => 'verify_jwt_token',
    ));
});


function update_product(WP_REST_Request $request)
{
    $model = new Model_Product_Function();

    // ⭐ 嘗試上傳新圖片
    $new_image = upload_product_image('image');


    $id = intval($request->get_param('id'));
    if (!$id) {
        return ['status' => 'error', 'message' => 'Invalid ID'];
    }

    // ⭐ 用 $_POST（不是 get_json_params）
    $name        = sanitize_text_field($_POST['name'] ?? '');
    $category    = sanitize_text_field($_POST['category'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $description = sanitize_textarea_field($_POST['description'] ?? '');

    // 撈舊資料（為了舊圖）
    $product = $model->getItem($id);
    if (!$product) {
        return ['status' => 'error', 'message' => 'Product not found'];
    }
    // ⭐ 只有「真的有新圖」才動圖片
    if ($new_image !== false) {

        // 1️⃣ 先刪舊圖（如果存在）
        if (!empty($product['img'])) {
            $old_path = get_stylesheet_directory()
                . '/images/product/'
                . basename($product['img']); // 保險

            if (file_exists($old_path)) {
                unlink($old_path);
            }
        }

        // 2️⃣ 再存新圖檔名
        $data['img'] = $new_image;
    }

    $data = [
        'name'        => $name,
        'category'    => $category,
        'price'       => $price,
        'description' => $description,
        'update_by'   => 'app',
        'update_date' => date('d-m-Y')
    ];


    if ($new_image) {
        // 有新圖 → 刪舊圖
        if (!empty($product['img'])) {
            $old_path = str_replace(
                get_stylesheet_directory_uri(),
                get_stylesheet_directory(),
                $product['img']
            );
            if (file_exists($old_path)) {
                unlink($old_path);
            }
        }
        $data['img'] = $new_image;
    }
    // ❗ 沒選圖片 → 不動 img（保留舊圖）

    $result = $model->updateProduct($id, $data);

    return $result
        ? ['status' => 'success', 'message' => 'Product updated 🎉', 'data' => $data]
        : ['status' => 'error', 'message' => 'Update failed ❌'];
}


/**
 * ============================
 *  POST / 新增商品
 * ============================
 */
add_action('rest_api_init', function () {
    register_rest_route('api/v1', '/products/add', array(
        'methods'  => 'POST',
        'callback' => 'add_product',
        'permission_callback' => 'verify_jwt_token',
        // 'permission_callback' => '__return_true'
    ));
});

function add_product(WP_REST_Request $request)
{
    $model = new Model_Product_Function();

    error_log('FILES = ' . print_r($_FILES, true));

    // 文字欄位（⚠ 不用 get_json_params）
    $name        = sanitize_text_field($_POST['name'] ?? '');
    $category    = sanitize_text_field($_POST['category'] ?? '');
    $price       = floatval($_POST['price'] ?? 0);
    $description = sanitize_textarea_field($_POST['description'] ?? '');

    // ⭐ 圖片處理（存到 theme/images/product）
    if (!empty($_FILES['image'])) {
        $filename = upload_product_image('image');
    } else {
        $filename = 'no-image.jpg';
    }

    $data = [
        'name'        => $name,
        'category'    => $category,
        'price'       => $price,
        'description' => $description,
        'img'         => $filename, // ⭐ 圖片 URL 存 DB
        'create_by'   => 'app',
        'create_date' => date('d-m-Y')
    ];

    $result = $model->insertProduct($data);

    return $result
        ? [
            'status'  => 'success',
            'message' => 'Product added 🎉',
            'data'    => $data
        ]
        : [
            'status'  => 'error',
            'message' => 'Add failed ❌'
        ];
}

/**
 * ============================
 *  DELETE / 刪除商品
 *  路徑：DELETE /wp-json/api/v1/products/{id}
 * ============================
 */
add_action('rest_api_init', function () {
    register_rest_route('api/v1', '/products/(?P<id>\d+)', array(
        'methods'  => 'DELETE',
        'callback' => 'delete_product',
        'permission_callback' => 'verify_jwt_token',
        // 'permission_callback' => '__return_true', // 之後可再加權限
    ));
});

function delete_product(WP_REST_Request $request)
{
    $model = new Model_Product_Function();

    $id = (int) $request->get_param('id');

    if (!$id) {
        return [
            'status'  => 'error',
            'message' => '缺少 id'
        ];
    }

    $product = $model->getItem($id);
    if (!$product) {
        return ['status' => 'error', 'message' => 'Product not found'];
    }

    // ⭐ 刪圖片（如果存在）
    if (!empty($product['img'])) {
        error_log('IMG URL = ' . $product['img']);
        error_log('STYLE URI = ' . get_stylesheet_directory_uri());
        error_log('STYLE DIR = ' . get_stylesheet_directory());

        $image_path = get_stylesheet_directory()
            . '/images/product/'
            . $product['img'];

        if (file_exists($image_path)) {
            unlink($image_path);
        } else {
            error_log('Image not found: ' . $image_path);
        }
    }

    $result = $model->deleteProduct($id);

    if ($result) {
        return [
            'status'  => 'success',
            'message' => 'Product deleted ✔',
            'id'      => $id,
        ];
    }

    return [
        'status'  => 'error',
        'message' => 'Delete failed ❌',
    ];
}
