<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/**
 * @property CI_Session $session
 * @property CI_Loader $load
 * @property CI_Input $input
 * @property CI_DB_query_builder $db
 * @property Mlienhe $Mlienhe
 * @property Mnguoidung $Mnguoidung
 * @property Mdonhang $Mdonhang
 * @property Phantrang $phantrang
 * @property array $data
 */
class Useradmin extends Admin_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('backend/Mnguoidung');
		$this->data['com']='useradmin';
	}

	public function index(){
		$this->_check_super_admin();
		$this->load->library('phantrang');
		$limit=10;
		$current=$this->phantrang->PageCurrent();
		$first=$this->phantrang->PageFirst($limit, $current);
		$total=$this->Mnguoidung->user_count([1, 2]);
		$this->data['strphantrang']=$this->phantrang->PagePer($total, $current, $limit, $url='admin/useradmin');
		$this->data['list']=$this->Mnguoidung->user_all([1, 2], $limit, $first);
		$this->data['view']='index';
		$this->data['title']='Danh sách tài khoản';
		$this->load->view('backend/layout', $this->data);
	}

	public function insert(){
		$this->_check_super_admin();
		$d=getdate();
		$today=$d['year']."/".$d['mon']."/".$d['mday']." ".$d['hours'].":".$d['minutes'].":".$d['seconds'];
		$this->load->library('form_validation');
		$this->load->library('alias');
		$this->form_validation->set_rules('fullname', 'Họ và tên', 'required|trim|min_length[2]|max_length[100]');
		$this->form_validation->set_rules('phone', 'Số điện thoại', 'required|trim|numeric|min_length[10]|max_length[11]|is_unique[users.phone]');
		$this->form_validation->set_rules('email', 'Địa chỉ email', 'required|trim|valid_email|is_unique[users.email]');
		$this->form_validation->set_rules('address', 'Địa chỉ', 'required|trim');
		$this->form_validation->set_rules('username', 'Tên đăng nhập', 'required|trim|alpha_dash|min_length[4]|max_length[32]|is_unique[users.username]');
		$this->form_validation->set_rules('password', 'Mật khẩu', 'required|min_length[5]|max_length[32]');
		$this->form_validation->set_rules('role', 'Quyền', 'required|in_list[1,2]');
		if ($this->form_validation->run() == TRUE){
			$raw_pass = (string)$this->input->post('password');
			$status_val = (int)$this->input->post('status');
			$mydata= array(
				'fullname'   => trim((string)$this->input->post('fullname', TRUE)), 
				'phone'      => trim((string)$this->input->post('phone', TRUE)), 
				'address'    => trim((string)$this->input->post('address', TRUE)), 
				'email'      => strtolower(trim((string)$this->input->post('email', TRUE))), 
				'username'   => trim((string)$this->input->post('username', TRUE)), 
				'password'   => password_hash($raw_pass, PASSWORD_BCRYPT, ['cost' => 12]), 
				'role'       => (int)$this->input->post('role'), 
				'status'     => in_array($status_val, [0, 1], true) ? $status_val : 1,
				'created_at' => $today,
				'trash'      => 1
			);
			if (!empty($_FILES['img']['name'])) {
				$config['upload_path']   = './public/images/admin/';
				$config['encrypt_name']  = TRUE;
				$config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
				$config['max_size']      = 5120;
				$this->load->library('upload', $config);
				$this->upload->initialize($config);
				if ($this->upload->do_upload('img')) {
					$data = $this->upload->data();
					$mydata['img'] = $data['file_name'];
				} else {
					$this->session->set_flashdata('error', 'Lỗi tải ảnh đại diện: ' . $this->upload->display_errors('', ''));
					$this->data['view'] = 'insert';
					$this->data['title'] = 'Thêm mới tài khoản';
					$this->load->view('backend/layout', $this->data);
					return;
				}
			} else {
				$mydata['img'] = 'default.png';
			}
			$this->Mnguoidung->user_insert($mydata);
			$this->session->set_flashdata('success', 'Thêm tài khoản thành công');
			redirect('admin/useradmin','refresh');
			return;
		} 
		else{
			$this->data['view']='insert';
			$this->data['title']='Thêm mới tài khoản';
			$this->load->view('backend/layout', $this->data);
		}
	}

	public function update($id){
		$user_role=$this->data['user'];
		if((int)$user_role['role'] !== 1 && (int)$user_role['id'] !== (int)$id){
			redirect('admin/E403/index','refresh');
			return;
		}
		$row=$this->Mnguoidung->user_detail($id);
		if(empty($row)){
			redirect('admin','refresh');
			return;
		}
		$this->data['row']=$row;

		$this->load->library('form_validation');
		$this->form_validation->set_rules('fullname', 'Họ và tên', 'required|trim|min_length[2]|max_length[100]');
		$this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim');
		$this->form_validation->set_rules('phone', 'Số điện thoại', 'required|trim|numeric|min_length[10]|max_length[11]');

		if(!empty($this->input->post('password'))){
			$this->form_validation->set_rules('password', 'Mật khẩu mới', 'min_length[5]|max_length[32]');
		}

		if ($this->form_validation->run() == TRUE) 
		{
			$gender_val = (int)$this->input->post('gender');
			$mydata = array(
				'fullname' => trim((string)$this->input->post('fullname', TRUE)), 
				'email'    => strtolower(trim((string)$this->input->post('email', TRUE))),
				'phone'    => trim((string)$this->input->post('phone', TRUE)),
				'address'  => trim((string)$this->input->post('address', TRUE)), 
				'gender'   => in_array($gender_val, [0, 1, 2], true) ? $gender_val : 1,
			);

			// Nếu có nhập mật khẩu mới thì băm Bcrypt chuẩn bảo mật cao cấp
			$new_pass = $this->input->post('password');
			if(!empty($new_pass)){
				$mydata['password'] = password_hash($new_pass, PASSWORD_BCRYPT, ['cost' => 12]);
			}

			// Upload ảnh đại diện
			if(!empty($_FILES['image']['name'])){
				$config = array();
				$config['upload_path']   = './public/images/admin/';
				$config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
				$config['encrypt_name']  = TRUE;
				$config['max_size']      = 5120;
				$this->load->library('upload', $config);
				$this->upload->initialize($config);
				if($this->upload->do_upload('image')){
					$data = $this->upload->data();
					$mydata['img'] = $data['file_name'];
					if(!empty($row['img']) && $row['img'] != 'default.png' && file_exists('./public/images/admin/' . $row['img'])){
						@unlink('./public/images/admin/' . $row['img']);
					}
				} else {
					$this->session->set_flashdata('error', 'Lỗi tải ảnh đại diện: ' . $this->upload->display_errors('', ''));
					$this->data['view'] = 'update';
					$this->data['title'] = 'Hồ sơ quản trị viên';
					$this->load->view('backend/layout', $this->data);
					return;
				}
			}

			$this->Mnguoidung->user_update($mydata, $id);

			// Cập nhật lại session hiện tại nếu chính admin đang sửa tài khoản của mình
			$current_user = $this->session->userdata('sessionadmin');
			if($current_user['id'] == $id){
				$updated_user = $this->Mnguoidung->user_detail($id);
				$this->session->set_userdata('sessionadmin', $updated_user);
			}

			$this->session->set_flashdata('success', 'Cập nhật thông tin tài khoản thành công!');
			redirect('admin/useradmin/update/'.$id, 'refresh');
			return;
		} 
		$this->data['view']='update';
		$this->data['title']='Hồ sơ quản trị viên';
		$this->load->view('backend/layout', $this->data);
	}

	public function recyclebin()
	{
		$this->_check_super_admin();
		$this->load->library('phantrang');
		$limit=10;
		$current=$this->phantrang->PageCurrent();
		$first=$this->phantrang->PageFirst($limit, $current);
		$total=$this->Mnguoidung->user_trash_count([1, 2]);
		$this->data['strphantrang']=$this->phantrang->PagePer($total, $current, $limit, $url='admin/useradmin/recyclebin');
		$this->data['list']=$this->Mnguoidung->user_trash([1, 2], $limit, $first);
		$this->data['view']='recyclebin';
		$this->data['title']='Thùng rác tài khoản';
		$this->load->view('backend/layout', $this->data);
	}

	public function trash($id)
	{
		$this->_check_super_admin();
		$user = $this->data['user'];
		if((int)$id === (int)$user['id']){
			$this->session->set_flashdata('error', 'Không thể xóa chính tài khoản đang đăng nhập');
			redirect('admin/useradmin','refresh');
			return;
		}
		$row = $this->Mnguoidung->user_detail($id);
		if(!$row || !in_array((int)$row['role'], [1, 2], true)){
			$this->session->set_flashdata('error', 'Tài khoản không tồn tại!');
			redirect('admin/useradmin','refresh');
			return;
		}
		$mydata= array('trash' => 0);
		$this->Mnguoidung->user_update($mydata, $id);
		$this->session->set_flashdata('success', 'Xóa tài khoản vào thùng rác thành công');
		redirect('admin/useradmin','refresh');
	}

	public function status($id)
	{
		$this->_check_super_admin();
		$row=$this->Mnguoidung->user_detail($id);
		if(!$row || !in_array((int)$row['role'], [1, 2], true)){
			$this->session->set_flashdata('error', 'Tài khoản không tồn tại!');
			redirect('admin/useradmin','refresh');
			return;
		}
		$user=$this->data['user'];
		if((int)$id !== (int)$user['id']){
			$status=($row['status']==1)?0:1;
			$mydata= array('status' => $status);
			$this->Mnguoidung->user_update($mydata, $id);
			$status_label = ($status == 1) ? 'Kích hoạt' : 'Tạm khóa';
			$this->session->set_flashdata('success', 'Đã chuyển tài khoản quản trị [' . $row['fullname'] . '] sang trạng thái ' . $status_label . ' thành công!');
			redirect('admin/useradmin','refresh');
		}else{
			$this->session->set_flashdata('error', 'Không thể thao tác với chính mình');
			redirect('admin/useradmin','refresh');
		}
	}

	public function restore($id){
		$this->_check_super_admin();
		$row = $this->Mnguoidung->user_detail($id);
		if(!$row || !in_array((int)$row['role'], [1, 2], true)){
			$this->session->set_flashdata('error', 'Tài khoản không tồn tại!');
			redirect('admin/useradmin/recyclebin','refresh');
			return;
		}
		$this->Mnguoidung->user_restore($id);
		$this->session->set_flashdata('success', 'Khôi phục tài khoản thành công');
		redirect('admin/useradmin/recyclebin','refresh');
	}

	public function delete($id){
		$this->_check_super_admin();
		$user = $this->data['user'];
		if((int)$id === (int)$user['id']){
			$this->session->set_flashdata('error', 'Không thể xóa chính tài khoản đang đăng nhập!');
			redirect('admin/useradmin/recyclebin','refresh');
			return;
		}
		$row = $this->Mnguoidung->user_detail($id);
		if(!$row || !in_array((int)$row['role'], [1, 2], true)){
			$this->session->set_flashdata('error', 'Tài khoản không tồn tại!');
			redirect('admin/useradmin/recyclebin','refresh');
			return;
		}
		if(!empty($row['img']) && $row['img'] != 'default.png' && file_exists('./public/images/admin/' . $row['img'])){
			@unlink('./public/images/admin/' . $row['img']);
		}
		$this->Mnguoidung->user_delete($id);
		$this->session->set_flashdata('success', 'Xóa tài khoản thành công');
		redirect('admin/useradmin/recyclebin','refresh');
	}

	function check_password(){
        $password = (string)$this->input->post('password');
        $row = $this->data['row'];
        $stored = isset($row['password']) ? (string)$row['password'] : '';
        $valid = false;
        if (password_get_info($stored)['algo']) {
            $valid = password_verify($password, $stored);
        } elseif (strlen($stored) === 40 && ctype_xdigit($stored)) {
            $valid = hash_equals($stored, sha1($password));
        } elseif (strlen($stored) === 32 && ctype_xdigit($stored)) {
            $valid = hash_equals($stored, md5($password));
        } else {
            $valid = hash_equals($stored, $password);
        }
        if(!$valid){
            $this->form_validation->set_message(__FUNCTION__, 'Mật khẩu không chính xác');
            return FALSE;
        }
        return TRUE;
    }

}
