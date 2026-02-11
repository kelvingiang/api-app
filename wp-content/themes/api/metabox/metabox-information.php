<?php
class Metabox_Member_Information
{

    public function __construct()
    {
        add_action('add_meta_boxes', array($this, 'create'));
        add_action('save_post', array($this, 'save'));
    }

    public function create()
    {
        $id = 'admin-metabox-information';
        $title = __('Member Information');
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
                    <label>Phone</label>
                </div>
                <div class="cell-text">
                    <input type="text"
                        name="txt-phone"
                        id="txt-phone"
                        class="my-input"
                        value="<?php echo get_post_meta($post->ID, '_metabox_member_phone', true) ?>" />
                </div>
            </div>

            <div class="col">
                <div class="cell-title">
                    <label>E-mail</label>
                </div>
                <div class="cell-text">
                    <input type="text"
                        name="txt-email"
                        id="txt-email"
                        class="my-input"
                        value="<?php echo get_post_meta($post->ID, '_metabox_member_email', true) ?>"/>
                </div>
            </div>

            <div class="col">
                <div class="cell-title">
                    <label>Address</label>
                </div>
                <div class="cell-text">
                    <input type="text"
                        name="txt-address"
                        id="txt-address"
                        class="my-input"
                        value="<?php echo get_post_meta($post->ID, '_metabox_member_address', true) ?>" required />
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
        update_post_meta($post_id, '_metabox_member_phone', $_POST['txt-phone']);
        update_post_meta($post_id, '_metabox_member_email', $_POST['txt-email']);
        update_post_meta($post_id, '_metabox_member_address', $_POST['txt-address']);
    }
}
