<?php

class Model_Member_Function
{

    private $_postType = 'member';

    public function getAll()
    {
        $args = array(
            'post_type'      => $this->_postType,
            'posts_per_page' => -1,
        );

        $wp_query = new WP_Query($args);
        $result = [];

        if ($wp_query->have_posts()) :
            while ($wp_query->have_posts()) : $wp_query->the_post();

                $id    = get_the_ID();
                $title = get_the_title();
                $content = apply_filters('the_content', get_the_content());

                $img = has_post_thumbnail($id)
                    ? get_the_post_thumbnail_url($id, 'full')
                    : PART_IMAGES . 'no-image.jpg';

                // 取所有 Post Meta
                $meta = get_post_meta($id);

                // 🚀 組成你要輸出的 JSON
                $result[] = [
                    'id'      => $id,
                    'title'   => $title,
                    'content' => wp_strip_all_tags($content), // 若要純文字
                    'img' => $img,
                    'meta'    => $meta, // 所有自訂欄位
                ];

            endwhile;
            wp_reset_postdata();
        endif;

        return $result;
    }

    public function login($username, $password)
    {
        // ===== 測試帳密（寫死）=====
        if (empty($username) || empty($password)) {
            return new WP_Error(
                'invalid',
                'Invalid test login',
                ['status' => 401]
            );
        }
        
        global $wpdb;
        $member_id = $wpdb->get_var($wpdb->prepare("
        SELECT p.ID
        FROM {$wpdb->posts} p
        INNER JOIN {$wpdb->postmeta} pm
            ON p.ID = pm.post_id
        WHERE p.post_type = 'member'
          AND p.post_status = 'publish'
          AND pm.meta_key = '_metabox_member_user'
          AND pm.meta_value = %s
        LIMIT 1
    ", $username));

        if (!$member_id) {
            return new WP_Error('invalid_login', 'Invalid username or password', ['status' => 401]);
        }

        $hash = get_post_meta($member_id, '_metabox_member_password', true);

        if (!$hash || !wp_check_password($password, $hash)) {
            // if (!$hash  == $password ) {
            return new WP_Error('invalid_login', 'Invalid username or password', ['status' => 401]);
        }
        return (int) $member_id;
    }
}
