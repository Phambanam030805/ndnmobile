<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

/**
 * @property CI_Session $session
 * @property CI_Loader $load
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property Mdanhmuc $Mdanhmuc
 * @property Mnguoidung $Mnguoidung
 * @property Msanpham $Msanpham
 * @property Mdonhang $Mdonhang
 * @property Phantrang $phantrang
 * @property CI_Form_validation $form_validation
 * @property Alias $alias
 * @property array $data
 */

class Category extends Admin_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('backend/Mdanhmuc');
        $this->load->model('backend/Mnguoidung');
        $this->load->model('backend/Msanpham');
        $this->data['com'] = 'category';
    }

    /**
     * Hiển thị danh sách danh mục
     * @return void
     */
    public function index(): void
    {
        $this->load->library('phantrang');
        $this->load->library('alias');

        $search = $this->input->get('search', TRUE);
        $search = trim($search ? $search : '');

        $limit   = 20;
        $current = $this->phantrang->PageCurrent();
        $first   = $this->phantrang->PageFirst($limit, $current);
        $total   = $this->Mdanhmuc->category_count($search);

        $url = 'admin/category';
        if (!empty($search)) {
            $url .= '?search=' . urlencode($search);
        }

        $this->data['strphantrang'] = $this->phantrang->PagePer($total, $current, $limit, $url);
        $this->data['list']         = $this->Mdanhmuc->category_all($limit, $first, $search);
        $this->data['search']       = $search;
        $this->data['total']        = $total;
        $this->data['view']         = 'index';
        $this->data['title']        = 'Loại sản phẩm';
        $this->load->view('backend/layout', $this->data);
    }

    /**
     * Thêm danh mục mới
     * @return void
     */
    public function insert(): void
    {
        $this->_check_super_admin();

        $d = getdate();
        $this->load->library('alias');
        $this->load->library('form_validation');
        $today = $d['year'] . "/" . $d['mon'] . "/" . $d['mday'] . " " . $d['hours'] . ":" . $d['minutes'] . ":" . $d['seconds'];
        $admin_id = (int)($this->data['user']['id'] ?? $this->session->userdata('id'));

        $this->form_validation->set_rules('name', 'Loại sản phẩm', 'required|is_unique[categories.name]|max_length[25]');

        if ($this->form_validation->run() == TRUE) {
            $name = trim((string)$this->input->post('name', TRUE));
            $mydata = [
                'name'       => $name,
                'link'       => $this->alias->str_alias($name),
                'status'     => (int)$this->input->post('status'),
                'created_at' => $today,
                'created_by' => $admin_id,
                'updated_at' => $today,
                'updated_by' => $admin_id,
                'trash'      => 1
            ];

            $id = (int)$this->input->post('parentid');
            if ($id <= 0) {
                $mydata['level'] = 1;
                $mydata['parentid'] = null;
            } else {
                $row = $this->Mdanhmuc->category_detail($id);
                if ($row) {
                    $mydata['level'] = (int)$row['level'] + 1;
                    $mydata['parentid'] = $id;
                } else {
                    $mydata['level'] = 1;
                    $mydata['parentid'] = null;
                }
            }
            $orders_input = $this->input->post('orders');
            if ($orders_input !== null && $orders_input !== '' && is_numeric($orders_input)) {
                $mydata['orders'] = (int)$orders_input;
            } else {
                $row_max = $this->db->select_max('orders')->get('categories')->row();
                $mydata['orders'] = (isset($row_max->orders)) ? (int)$row_max->orders + 1 : 1;
            }
            $this->Mdanhmuc->category_insert($mydata);

            $this->session->set_flashdata('success', 'Thêm danh mục thành công');
            redirect('admin/category', 'refresh');
        } else {
            $this->data['view']  = 'insert';
            $this->data['title'] = 'Thêm danh mục mới';
            $this->load->view('backend/layout', $this->data);
        }
    }

    /**
     * Cập nhật danh mục
     * @param int $id
     * @return void
     */
    public function update(int $id): void
    {
        $this->_check_super_admin();

        // Bảo vệ danh mục gốc hệ thống "Điện thoại" (ID: 3)
        if ($id == 3) {
            $this->session->set_flashdata('error', 'Danh mục gốc mặc định của hệ thống được bảo vệ, không thể chỉnh sửa!');
            redirect('admin/category', 'refresh');
            return;
        }

        $this->data['row'] = $this->Mdanhmuc->category_detail($id);
        if (!$this->data['row']) {
            $this->session->set_flashdata('error', 'Loại sản phẩm không tồn tại hoặc đã bị xóa!');
            redirect('admin/category', 'refresh');
            return;
        }

        $d = getdate();
        $today = $d['year'] . "/" . $d['mon'] . "/" . $d['mday'] . " " . $d['hours'] . ":" . $d['minutes'] . ":" . $d['seconds'];
        $admin_id = (int)($this->data['user']['id'] ?? $this->session->userdata('id'));
        $this->load->library('alias');
        $this->load->library('form_validation');
        $this->form_validation->set_rules('name', 'Tên danh mục', 'required|max_length[25]');

        if ($this->form_validation->run() == TRUE) {
            $idtmp = (int)$this->input->post('parentid');
            if ($idtmp === (int)$id) {
                $this->session->set_flashdata('error', 'Danh mục cha không được trùng với chính danh mục đang chỉnh sửa!');
                redirect('admin/category/update/' . $id, 'refresh');
                return;
            }

            $name = trim((string)$this->input->post('name', TRUE));
            $orders_post = $this->input->post('orders');
            $mydata = [
                'name'       => $name,
                'link'       => $this->alias->str_alias($name),
                'status'     => (int)$this->input->post('status'),
                'orders'     => ($orders_post !== null && $orders_post !== '') ? (int)$orders_post : (int)$this->data['row']['orders'],
                'updated_at' => $today,
                'updated_by' => $admin_id
            ];

            if ($idtmp <= 0) {
                $mydata['level'] = 1;
                $mydata['parentid'] = null;
            } else {
                $row = $this->Mdanhmuc->category_detail($idtmp);
                if ($row) {
                    $mydata['level'] = (int)$row['level'] + 1;
                    $mydata['parentid'] = $idtmp;
                } else {
                    $mydata['level'] = 1;
                    $mydata['parentid'] = null;
                }
            }

            $this->Mdanhmuc->category_update($mydata, $id);
            $this->session->set_flashdata('success', 'Cập nhật danh mục thành công');
            redirect('admin/category', 'refresh');
            return;
        }

        $this->data['view']  = 'update';
        $this->data['title'] = 'Cập nhật danh mục';
        $this->load->view('backend/layout', $this->data);
    }

    /**
     * Thay đổi trạng thái danh mục
     * @param int $id
     * @return void
     */
    public function status(int $id): void
    {
        $this->_check_super_admin();

        // Bảo vệ danh mục gốc hệ thống "Điện thoại" (ID: 3)
        if ($id == 3) {
            $this->session->set_flashdata('error', 'Danh mục gốc mặc định của hệ thống luôn luôn ở trạng thái hoạt động!');
            redirect('admin/category', 'refresh');
            return;
        }

        $row = $this->Mdanhmuc->category_detail($id);
        if (!$row) {
            $this->session->set_flashdata('error', 'Loại sản phẩm không tồn tại hoặc đã bị xóa!');
            redirect('admin/category', 'refresh');
            return;
        }
        $status = ($row['status'] == 1) ? 0 : 1;
        $mydata = ['status' => $status];
        $this->Mdanhmuc->category_update($mydata, $id);
        $status_label = ($status == 1) ? 'Kích hoạt hoạt động' : 'Tạm ẩn';
        $this->session->set_flashdata('success', 'Đã chuyển loại sản phẩm [' . $row['name'] . '] sang trạng thái ' . $status_label . ' thành công!');
        redirect('admin/category', 'refresh');
    }

    /**
     * Chuyển danh mục vào thùng rác
     * @param int $id
     * @return void
     */
    public function trash(int $id): void
    {
        $this->_check_super_admin();

        // Bảo vệ danh mục gốc hệ thống "Điện thoại" (ID: 3)
        if ($id == 3) {
            $this->session->set_flashdata('error', 'Danh mục gốc mặc định của hệ thống không thể xóa vào thùng rác!');
            redirect('admin/category', 'refresh');
            return;
        }

        $row = $this->Mdanhmuc->category_detail($id);
        if (!$row) {
            $this->session->set_flashdata('error', 'Loại sản phẩm không tồn tại hoặc đã bị xóa!');
            redirect('admin/category', 'refresh');
            return;
        }

        $count_product = $this->Msanpham->product_count_parentid($row['id']);
        $count_category = $this->Mdanhmuc->category_count_parentid($row['id']);

        if ($count_product > 0) {
            $this->session->set_flashdata('error', 'Danh mục này còn sản phẩm bên trong! Hãy xóa sản phẩm trước!');
            redirect('admin/category', 'refresh');
        } elseif ($count_category > 0) {
            $this->session->set_flashdata('error', 'Danh mục này còn danh mục con bên trong! Không thể thực hiện!');
            redirect('admin/category', 'refresh');
        } else {
            $mydata = ['trash' => 0];
            $this->Mdanhmuc->category_update($mydata, $id);

            // Đánh lại thứ tự
            $this->Mdanhmuc->reorder_sort_order();

            $this->session->set_flashdata('success', 'Xóa loại sản phẩm vào thùng rác thành công');
            redirect('admin/category', 'refresh');
        }
    }

    /**
     * Hiển thị danh mục trong thùng rác
     * @return void
     */
    public function recyclebin(): void
    {
        $this->load->library('phantrang');
        $limit = 10;
        $current = $this->phantrang->PageCurrent();
        $first = $this->phantrang->PageFirst($limit, $current);
        $total = $this->Mdanhmuc->category_trash_count();

        $this->data['strphantrang'] = $this->phantrang->PagePer($total, $current, $limit, $url = 'admin/category/recyclebin');
        $this->data['list'] = $this->Mdanhmuc->category_trash($limit, $first);
        $this->data['view'] = 'recyclebin';
        $this->data['title'] = 'Thùng rác loại sản phẩm';
        $this->load->view('backend/layout', $this->data);
    }

    /**
     * Khôi phục danh mục
     * @param int $id
     * @return void
     */
    public function restore(int $id): void
    {
        $this->_check_super_admin();
        $row = $this->db->where('id', $id)->get('categories')->row_array();
        if (!$row) {
            $this->session->set_flashdata('error', 'Loại sản phẩm không tồn tại!');
            redirect('admin/category/recyclebin', 'refresh');
            return;
        }
        $this->Mdanhmuc->category_restore($id);
        $this->session->set_flashdata('success', 'Khôi phục loại sản phẩm thành công');
        redirect('admin/category/recyclebin', 'refresh');
    }

    /**
     * Xóa danh mục vĩnh viễn
     * @param int $id
     * @return void
     */
    public function delete(int $id): void
    {
        $this->_check_super_admin();

        // Bảo vệ danh mục gốc hệ thống "Điện thoại" (ID: 3)
        if ($id == 3) {
            $this->session->set_flashdata('error', 'Danh mục gốc mặc định của hệ thống không thể xóa!');
            redirect('admin/category/recyclebin', 'refresh');
            return;
        }

        $row = $this->db->where('id', $id)->get('categories')->row_array();
        if (!$row) {
            $this->session->set_flashdata('error', 'Loại sản phẩm không tồn tại!');
            redirect('admin/category/recyclebin', 'refresh');
            return;
        }

        $prod_refs = $this->db->where('catid', $id)->count_all_results('products');
        $child_refs = $this->db->where('parentid', $id)->count_all_results('categories');
        if ($prod_refs > 0 || $child_refs > 0) {
            $this->session->set_flashdata('error', 'Không thể xóa vĩnh viễn vì vẫn còn sản phẩm hoặc danh mục con liên kết!');
            redirect('admin/category/recyclebin', 'refresh');
            return;
        }

        $this->Mdanhmuc->category_delete($id);
        $this->session->set_flashdata('success', 'Xóa loại sản phẩm thành công');
        redirect('admin/category/recyclebin', 'refresh');
    }
}
