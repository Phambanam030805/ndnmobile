<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mlienhe extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        $this->table = 'posts';
    }

    // Lấy danh sách liên hệ (hỗ trợ tìm kiếm)
    public function contact_all($limit, $first, $search = '')
    {
        $this->db->where('trash', 1);
        $this->db->where('type', 'contact');
        if(!empty($search)) {
            $this->db->group_start();
            $this->db->like('fullname', $search);
            $this->db->or_like('email', $search);
            $this->db->or_like('phone', $search);
            $this->db->or_like('title', $search);
            if(is_numeric($search)){
                $this->db->or_where('id', $search);
            }
            $this->db->group_end();
        }
        $this->db->order_by('id', 'desc');
        $query = $this->db->get($this->table, $limit, $first);
        return $query->result_array();
    }

    public function contact_count($search = '')
    {
        $this->db->where('trash', 1);
        $this->db->where('type', 'contact');
        if(!empty($search)) {
            $this->db->group_start();
            $this->db->like('fullname', $search);
            $this->db->or_like('email', $search);
            $this->db->or_like('phone', $search);
            $this->db->or_like('title', $search);
            if(is_numeric($search)){
                $this->db->or_where('id', $search);
            }
            $this->db->group_end();
        }
        $query = $this->db->get($this->table);
        return $query->num_rows();
    }

    public function contact_update($mydata, $id)
    {
        $this->db->where('id', $id);
        $this->db->update($this->table, $mydata);
    }

    // Chi tiết liên hệ (mặc định chỉ lấy thư chưa xóa vào thùng rác; truyền $trash = null để tìm cả trong thùng rác)
    public function contact_detail($id, $trash = 1)
    {
        if ($trash !== null) {
            $this->db->where('trash', (int)$trash);
        }
        $this->db->where('id', (int)$id);
        $this->db->where('type', 'contact');
        $query = $this->db->get($this->table);
        return $query->row_array();
    }

    // Đánh dấu đã xem liên hệ
    public function contact_mark_read($id)
    {
        $this->db->where('id', $id);
        $this->db->update($this->table, array('status' => 1));
    }

    // RECYCLEBIN (Thùng rác)
    public function contact_trash($limit, $first)
    {
        $this->db->where('trash', 0);
        $this->db->where('type', 'contact');
        $query = $this->db->get($this->table, $limit, $first);
        return $query->result_array();
    }

    public function contact_trash_count()
    {
        $this->db->where('trash', 0);
        $this->db->where('type', 'contact');
        $query = $this->db->get($this->table);
        return $query->num_rows();
    }

    public function contact_restore($id)
    {
        $data = array('trash' => 1);
        $this->db->where('id', $id);
        $this->db->update($this->table, $data);
    }

    // Xóa vĩnh viễn
    public function contact_delete($id)
    {
        $this->db->where('id', $id);
        $this->db->delete($this->table);
    }
}
