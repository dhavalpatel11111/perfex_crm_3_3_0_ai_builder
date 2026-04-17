<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ht_model extends App_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function add_product_type($data)
    {
        if (!empty($data)) {
            $this->db->insert(db_prefix() . 'ht_product_type', $data);
            $insert_id = $this->db->insert_id();
            if ($insert_id) {
                return $insert_id;
            }
        }

        return false;
    }

    public function get_product_types()
    {
        $this->db->select('*');
        $this->db->from(db_prefix() . 'ht_product_type');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function delete_product_type($id)
    {
        if (is_numeric($id) && $id > 0) {
            $this->db->where('id', $id);
            $this->db->delete(db_prefix() . 'ht_product_type');
            return $this->db->affected_rows() > 0;
        } else {
            return false;
        }
    }

    public function get_product_type_by_id($id)
    {
        if (is_numeric($id) && $id > 0) {
            $this->db->select('*');
            $this->db->from(db_prefix() . 'ht_product_type');
            $this->db->where('id', $id);
            $query = $this->db->get();
            return $query->row_array();
        } else {
            return false;
        }
    }

    public function update_product_type($data, $id)
    {
        if (!empty($data) && is_numeric($id) && $id > 0) {
            $this->db->where('id', $id);
            $this->db->update(db_prefix() . 'ht_product_type', $data);
        }
        return true;
    }

    public function add_product($data)
    {
        if (!empty($data)) {
            $this->db->insert(db_prefix() . 'ht_product', $data);
            $insert_id = $this->db->insert_id();
            if ($insert_id) {
                return $insert_id;
            }
        }

        return false;
    }
}
