<?php

class Model_Product_Function
{

    private $_table;

    public function __construct()
    {
        global $wpdb;
        $this->_table = $wpdb->prefix . 'products';
    }

    public function getAll($trash = '0')
    {
        global $wpdb;
        $sql = $wpdb->prepare(
            "SELECT * FROM $this->_table 
             WHERE trash = %d 
             ORDER BY ID DESC",
            $trash
        );

        $row = $wpdb->get_results($sql, ARRAY_A);
        return $row;
    }

    public function getPaging($offset  = 0, $limit = 10)
    {
        global $wpdb;
        // 計算 offset
        // $offset = ($page - 1) * $limit;

        $sql = $wpdb->prepare(
            "SELECT * FROM $this->_table 
             WHERE trash = '0'
             ORDER BY ID DESC 
             LIMIT %d OFFSET %d",
            $limit,
            $offset
        );



        $row = $wpdb->get_results($sql, ARRAY_A);
        return $row;
    }



    public function getTotal($trash = '0')
    {
        global $wpdb;

        if (empty($trash)) {
            $sql = $wpdb->prepare(
                "SELECT COUNT(*) FROM $this->_table WHERE trash = %d",
                $trash
            );
        } else {
            $sql = "SELECT COUNT(*) FROM $this->_table";
        }

        return (int) $wpdb->get_var($sql);
    }

    public function getItem($id)
    {
        global $wpdb;
        $sql = "SELECT * FROM $this->_table WHERE ID = $id";
        $row = $wpdb->get_row($sql, ARRAY_A);
        return $row;
    }

    public function Save($arrData, $option)
    {
        global $current_user;
        $img = $arrData['file-img'] == '' ? $arrData['hid-img'] : $arrData['file-img'];
        $data = array(
            'name' => $arrData['txt-name'],
            'category' => $arrData['txt-category'],
            'price' => $arrData['txt-price'],
            'description' => $arrData['txt-description'],
            'img' => $img,
        );

        $add = array(
            'create_date' => date("d-m-Y"),
            'create_by' => $current_user->user_login,
        );

        $update = array(
            'update_date' => date("d-m-Y"),
            'update_by' => $current_user->user_login,
        );

        global $wpdb;
        if ($option == 'add') {
            $addData = array_merge($data, $add);
            $wpdb->insert($this->_table, $addData);
        } elseif ($option == 'edit') {
            if (!empty($arrData['file-img'])) {
                unlink(DIR_IMAGES . 'product' . DS . $arrData['hid-img']);
            }

            $updateData = array_merge($data, $update);
            $where = array('ID' => $arrData['hid-id']);
            $wpdb->update($this->_table, $updateData, $where);
        }
    }

    // THAY DOI TRANG THAI 
    public function toTrash($arrData = array(), $options = array())
    {
        global $wpdb;
        $trash = ($options == 'trash') ? 1 : 0;
        if (!is_array($arrData['id'])) {
            $data = array('trash' => $trash);
            $where = array('ID' => absint($arrData['id']));
            $wpdb->update($this->_table, $data, $where);
        } else {
            $arrData['id'] = array_map('absint', $arrData['id']);
            $ids = join(',', $arrData['id']);
            $sql = "UPDATE $this->_table SET trash = $trash  WHERE id IN ($ids)";
            $wpdb->query($sql);
        }
    }

    // XOA DATA
    public function deleteItem($arrData = array(), $options = array())
    {
        global $wpdb;
        $this->deleteImg($arrData['id']);
        if (!is_array($arrData['id'])) {
            $where = array('ID' => absint($arrData['id']));
            $wpdb->delete($this->_table, $where);
        } else {
            $arrData['id'] = array_map('absint', $arrData['id']);
            $ids = join(',', $arrData['id']);
            $sql = "DELETE FROM $this->_table WHERE ID IN ($ids)";
            $wpdb->query($sql);
        }
    }

    private function deleteImg($arrID)
    {
        global $wpdb;
        if (!is_array($arrID)) {
            $sql = "SELECT * FROM $this->_table WHERE ID =" . $arrID;
            $row = $wpdb->get_row($sql, ARRAY_A);
            unlink(DIR_IMAGES . 'product' . DS . $row['img']);
        } else {
            foreach ($arrID as $key) {
                $sql = "SELECT * FROM $this->_table WHERE ID =" . $key;
                $row = $wpdb->get_row($sql, ARRAY_A);
                unlink(DIR_IMAGES . 'product' . DS . $row['img']);
            }
        }
    }


    // áp dụng cho API từ react js ================================================================================
    public function updateProduct($id, $data)
    {
        global $wpdb;

        return $wpdb->update(
            $this->_table,   // 你的資料表名稱
            $data,
            ['ID' => $id],
            ['%s', '%s', '%f', '%s'], // 對應 name, category, price, description 格式
            ['%d']
        );
    }

    public function insertProduct($data)
    {
        global $wpdb;
        return $wpdb->insert($this->_table, $data);
    }



    public function deleteProduct($id)
    {
        global $wpdb;

        return $wpdb->delete(
            $this->_table,     // ← 你的商品資料表名稱
            ['ID' => $id],  // where
            ['%d']          // where format
        );
    }
}
