<?php

class Metabox_Member_Login
{

    public function __construct()
    {
        add_action('add_meta_boxes', array($this, 'create'));
        add_action('save_post', array($this, 'save'));
    }

    public function create()
    {
        $id = 'admin-metabox-login';
        $title = __('Member Login');
        $callback = array($this, 'display');
        $screens =  array('member');
        foreach ($screens as $screen) {
            add_meta_box(
                $id,
                $title,
                $callback,
                $screen
            );
        }
    }

    public function display($post)
    {
        $action = 'admin-metabox-data';
        $name = 'admin-metabox-data-nonce';
        wp_nonce_field($action, $name);
?>
        <div class="row-three-column">
            <div class="col">
                <div class="cell-title">
                    <label>User</label>
                </div>
                <div class="cell-text">
                    <input type="text"
                        name="txt-user"
                        id="txt-user"
                        class="my-input"
                        value="<?php echo get_post_meta($post->ID, '_metabox_member_user', true) ?>" />
                </div>
            </div>

            <div class="col">
                <div class="cell-title">
                    <label>Password</label>
                </div>
                <div class="cell-text">
                    <input type="password"
                        name="txt-password"
                        id="txt-password"
                        class="my-input"
                        value="password" />
                </div>
            </div>

        </div>
<?php
    }

    public function save($post_id)
    {
        // kiem thanh phan an bao mat cua wp
        // NEU HAM NAY TRA VE GIA TRI  LA TRUE THUC HIEN TIEP CAC PHAN DUOI , CON TRA VE FLASE return VE $post_id
        if (!isset($_POST['admin-metabox-data-nonce']))
            return $post_id;
        // NEU HAM NAY TRA VE GIA TRI  LA TRUE THUC HIEN TIEP CAC PHAN DUOI , CON TRA VE FLASE return VE $post_id 
        if (wp_verify_nonce('admin-metabox-data-nonce', 'admin-metabox-data'))
            return $post_id;

        if (!current_user_can('edit_post', $post_id))
            return $post_id;

        // 4 BON PHAN TREN DUNG DE BAO MAT KHI LUU METABOX TRONG WP 
        update_post_meta($post_id, '_metabox_member_user', $_POST['txt-user']);

        if (
            isset($_POST['txt-password']) &&
            trim($_POST['txt-password']) !== 'password'
        ) {
            update_post_meta(
                $post_id,
                '_metabox_member_password',
                wp_hash_password($_POST['txt-password'])
                // $_POST['txt-password']
            );
        }
    }
}
