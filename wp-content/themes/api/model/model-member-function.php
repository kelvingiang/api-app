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
}
