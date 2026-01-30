<?php

/**
 * 上傳商品圖片到 /themes/api/images/product/
 * @param string $field_name  input name，例如 image
 * @return string|false       成功回傳圖片 URL，失敗回傳 false
 */
function upload_product_image($field_name = 'image')
{

    if (empty($_FILES[$field_name]) || $_FILES[$field_name]['error'] !== UPLOAD_ERR_OK) {
        return false;
    }

    $file = $_FILES[$field_name];

    // ===== 設定路徑 =====
    $upload_dir = get_stylesheet_directory() . '/images/product/';
    $upload_url = get_stylesheet_directory_uri() . '/images/product/';

    // 資料夾不存在就建立
    if (!file_exists($upload_dir)) {
        wp_mkdir_p($upload_dir);
    }

    // ===== 副檔名 =====
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ext, $allowed_ext)) {
        return false;
    }

    // ===== MIME 檢查（更安全）=====
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed_mime = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($mime, $allowed_mime)) {
        return false;
    }

    // ===== 檔案大小限制（2MB）=====
    if ($file['size'] > 2 * 1024 * 1024) {
        return false;
    }

    // ===== 產生安全檔名 =====
    $filename = uniqid('product_', true) . '.' . $ext;
    $target   = $upload_dir . $filename;

    // ===== 移動檔案 =====
    if (move_uploaded_file($file['tmp_name'], $target)) {
        return  $filename; // 回傳 URL
    }

    return false;


        // ⭐ 處理圖片上傳 
    // cách nay sẽ up file lên theo tiêu chuẩn của wordpress
    // if (!empty($_FILES['image'])) {

    //     require_once ABSPATH . 'wp-admin/includes/file.php';
    //     require_once ABSPATH . 'wp-admin/includes/media.php';
    //     require_once ABSPATH . 'wp-admin/includes/image.php';

    //     // image = 前端 FormData append 的 key
    //     $attachment_id = media_handle_upload('image', 0);

    //     if (!is_wp_error($attachment_id)) {
    //         $image_url = wp_get_attachment_url($attachment_id);
    //     }
    // }

    
}
