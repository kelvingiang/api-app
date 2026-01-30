<?php
require_once(DIR_MODEL . 'model-product-function.php');
if (!empty(getParams('id'))) {
    $model = new Model_Product_Function();
    $data = $model->getItem(getParams('id'));
    $id =  $data['ID'] ?? null;
    $name =  $data['name'] ?? null;
    $category =  $data['category'] ?? null;
    $price =  $data['price'] ?? null;
    $description =  $data['description'] ?? null;
    $img =  $data['img'] ?? null;
}
?>
<?php if (!empty(getParams('e'))) :
    $raw = urldecode(getParams('e'));
    $raw = stripslashes($raw);   // 🔑 把多餘的反斜線去掉
    $ee = json_decode($raw, true);

    if (!empty($ee)) :
?>
        <div class="notice notice-error notice-alt is-dismissible">
            <?php foreach ($ee as $val) : ?>
                <p><?php echo $val ?></p>
            <?php endforeach ?>
        </div>
<?php
    endif;
endif
?>

<form name="f1" id="f1" method="post" enctype="multipart/form-data">
    <input type="hidden" name="hid-id" id="hid-id" value="<?php echo $id ?>" />
    <input type="hidden" name="hid-img" id="hid-img" value="<?php echo $img ?>" />
    <div>
        <div class="row-three-column">
            <div class="col">
                <div class="cell-title">
                    <label>Name</label>
                </div>
                <div class="cell-text">
                    <input type="text" name="txt-name" id="txt-name" class="my-input" value="<?php echo $name ?>" required />
                </div>
            </div>

            <div class="col">
                <div class="cell-title">
                    <label>Category</label>
                </div>
                <div class="cell-text">
                    <input type="text" name="txt-category" id="txt-category" class="my-input" value="<?php echo $category ?>" required />
                </div>
            </div>

            <div class="col">
                <div class="cell-title">
                    <label>Price</label>
                </div>
                <div class="cell-text">
                    <input type="text" name="txt-price" id="txt-price" class="my-input" value="<?php echo $price ?>" required />
                </div>
            </div>
        </div>

        <div class="row-two-column">
            <div class="col">
                <div class="cell-title">
                    <label>Image</label>
                </div>
                <div class="cell-text">
                    <input type="file"
                        name="file-img"
                        id="file-img"
                        data-target="#show-img-cn"
                        accept="image/*"
                        class="my-input" />
                </div>
            </div>

            <div class="col">
                <div class="cell-title">
                    <label>Description</label>
                </div>
                <div class="cell-text">
                    <textarea name="txt-description" id="txt-description" style="height: 100px;" class="my-input"><?php echo $description ?></textarea>
                </div>
            </div>


        </div>

        <div class="button-row" style="margin-top: 2rem;">
            <button type="submit" name="btn-save" id="btn-save" class="button button-primary button-large"> 發佈</button>
        </div>
    </div>
</form>
<style type="text/css">
    .show-img {
        width: 90%;
        height: 400px;
    }

    #show-img-cn,
    #show-img-vn {
        width: 90%;
        height: 100%;
        background-repeat: no-repeat;
        background-size: contain;
    }

    #show-img-vertical-cn,
    #show-img-vertical-vn {
        width: 90%;
        height: 200px;
        background-repeat: no-repeat;
        background-size: contain;
    }
</style>
<script type="text/javascript">
    // show hinh anh truoc khi up len
    jQuery("input[type='file']").on("change", function() {
        var files = this.files || [];
        if (!files.length || !window.FileReader) return;

        if (/^image/.test(files[0].type)) {
            var target = jQuery(this).data("target"); // 找到要顯示的目標
            var reader = new FileReader();
            reader.readAsDataURL(files[0]);
            reader.onloadend = function() {
                jQuery(target).css("background-image", "url(" + this.result + ")");
            };
        }
    });
</script>