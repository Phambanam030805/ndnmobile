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
class Sliders extends Admin_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('backend/Mnguoidung');
		$this->load->model('backend/Mnoidung', 'Mtrinhchieu');
		$this->data['com']='sliders';
	}

	public function index()
	{
		$this->load->library('phantrang');
		$limit=10;
		$current=$this->phantrang->PageCurrent();
		$first=$this->phantrang->PageFirst($limit, $current);
		$total=$this->Mtrinhchieu->content_count('slider');
		$this->data['strphantrang']=$this->phantrang->PagePer($total, $current, $limit, $url='admin/sliders');
		$this->data['list']=$this->Mtrinhchieu->content_all('slider', $limit,$first);
		$this->data['view']='index';
		$this->data['title']='Quản lý slider';
		$this->load->view('backend/layout', $this->data);
	}

	public function insert()
	{
		$this->_check_super_admin();
		$d=getdate();
		$today=$d['year']."/".$d['mon']."/".$d['mday']." ".$d['hours'].":".$d['minutes'].":".$d['seconds'];
		$admin_id = (int)($this->data['user']['id'] ?? $this->session->userdata('id'));
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->library('alias');
		$this->form_validation->set_rules('name', 'Tên hình ảnh', 'required|trim');
		if ($this->form_validation->run() == TRUE) 
		{
			$sliderName = trim((string)$this->input->post('name', TRUE));
			$statusVal = (int)$this->input->post('status');
			$mydata= array(
				'title'       => $sliderName,
				'link'        => $this->alias->str_alias($sliderName),
				'type'        => 'slider',
				'created_at'  => $today,
				'created_by'  => $admin_id,
				'updated_at'  => $today,
				'modified_by' => $admin_id,
				'trash'       => 1,
				'status'      => in_array($statusVal, [0, 1], true) ? $statusVal : 1
			);
			$config['upload_path']          = './public/images/banners/';
			$config['allowed_types']        = 'gif|jpg|jpeg|png|webp';
			$config['max_size']             = 5120;
			$config['encrypt_name']         = TRUE;
			$this->load->library('upload', $config);
			$this->upload->initialize($config);
			if ( $this->upload->do_upload('img'))
			{
				$data = $this->upload->data();
				$mydata['img']=$data['file_name'];
				$this->Mtrinhchieu->content_insert($mydata);
				$this->session->set_flashdata('success', 'Thêm slider thành công');
				redirect('admin/sliders/','refresh');
				return;
			}
			else
			{
				// Nếu upload thất bại, hiển thị lỗi và không lưu vào DB
				$this->session->set_flashdata('error', 'Lỗi tải ảnh: ' . $this->upload->display_errors('', ''));
				$this->data['view']='insert';
				$this->data['title']='Thêm sliders';
				$this->load->view('backend/layout', $this->data);
				return;
			}
		} 
		else 
		{
			$this->data['view']='insert';
			$this->data['title']='Thêm sliders';
			$this->load->view('backend/layout', $this->data);
		}
	}

	public function update($id = null)
	{
		$this->_check_super_admin();
		$row_old = ($id && is_numeric($id)) ? $this->Mtrinhchieu->content_detail((int)$id) : null;
		if (!$row_old || $row_old['type'] !== 'slider') {
			$this->session->set_flashdata('error', 'Banner không tồn tại hoặc đã bị xóa!');
			redirect('admin/sliders', 'refresh');
			return;
		}
		$this->data['row'] = $row_old;
		$d=getdate();
		$today=$d['year']."/".$d['mon']."/".$d['mday']." ".$d['hours'].":".$d['minutes'].":".$d['seconds'];
		$admin_id = (int)($this->data['user']['id'] ?? $this->session->userdata('id'));
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->library('alias');
		$this->form_validation->set_rules('name', 'Tên hình ảnh', 'required|trim');
		$this->form_validation->set_rules('link', 'Liên kết', 'required|trim');
		if ($this->form_validation->run() == TRUE) 
		{
			$sliderLink = trim((string)$this->input->post('link', TRUE));
			if (preg_match('/^\s*(javascript|data|vbscript):/i', $sliderLink)) {
				$sliderLink = '';
			}
			$statusVal = (int)$this->input->post('status');
			$mydata= array(
				'link'        => $sliderLink,
				'title'       => trim((string)$this->input->post('name', TRUE)),
				'updated_at'  => $today,
				'modified_by' => $admin_id,
				'status'      => in_array($statusVal, [0, 1], true) ? $statusVal : 1
			);
			if (!empty($_FILES['img']['name'])) {
				$config['upload_path']   = './public/images/banners/';
				$config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
				$config['max_size']      = 5120;
				$config['encrypt_name']  = TRUE;
				$this->load->library('upload', $config);
				$this->upload->initialize($config);
				if ($this->upload->do_upload('img')) {
					$data = $this->upload->data();
					$mydata['img'] = $data['file_name'];
					if (!empty($row_old['img']) && file_exists('./public/images/banners/' . $row_old['img'])) {
						@unlink('./public/images/banners/' . $row_old['img']);
					}
				} else {
					$this->session->set_flashdata('error', 'Lỗi tải ảnh: ' . $this->upload->display_errors('', ''));
					$this->data['view'] = 'update';
					$this->data['title'] = 'Cập nhật sliders';
					$this->load->view('backend/layout', $this->data);
					return;
				}
			}
			$this->Mtrinhchieu->content_update($mydata, $id);
			$this->session->set_flashdata('success', 'Cập nhật slider thành công');
			redirect('admin/sliders/','refresh');
			return;
		} 
		$this->data['view']='update';
		$this->data['title']='Cập nhật sliders';
		$this->load->view('backend/layout', $this->data);
	}

	public function recyclebin()
	{
		$this->load->library('phantrang');
		$limit=10;
		$current=$this->phantrang->PageCurrent();
		$first=$this->phantrang->PageFirst($limit, $current);
		$total=$this->Mtrinhchieu->content_trash_count('slider');
		$this->data['strphantrang']=$this->phantrang->PagePer($total, $current, $limit, $url='admin/sliders/recyclebin');
		$this->data['list']=$this->Mtrinhchieu->content_trash('slider', $limit, $first);
		$this->data['view']='recyclebin';
		$this->data['title']='Thùng rác sliders';
		$this->load->view('backend/layout', $this->data);
	}

	public function trash($id)
	{
		$this->_check_super_admin();
		$row = $this->Mtrinhchieu->content_detail($id);
		if (!$row || $row['type'] !== 'slider') {
			$this->session->set_flashdata('error', 'Banner không tồn tại!');
			redirect('admin/sliders', 'refresh');
			return;
		}
		$mydata= array('trash' => 0);
		$this->Mtrinhchieu->content_update($mydata, $id);
		$this->session->set_flashdata('success', 'Xóa slider vào thùng rác thành công');
		redirect('admin/sliders','refresh');
	}

	public function status($id)
	{
		$this->_check_super_admin();
		$row=$this->Mtrinhchieu->content_detail($id);
		if(!$row || $row['type'] !== 'slider') {
			$this->session->set_flashdata('error', 'Banner không tồn tại hoặc đã bị xóa!');
			redirect('admin/sliders','refresh');
			return;
		}
		$status=($row['status']==1)?0:1;
		$mydata= array('status' => $status);
		$this->Mtrinhchieu->content_update($mydata, $id);
		$status_label = ($status == 1) ? 'Hiển thị' : 'Tạm ẩn';
		$this->session->set_flashdata('success', 'Đã chuyển banner [' . $row['title'] . '] sang trạng thái ' . $status_label . ' thành công!');
		redirect('admin/sliders','refresh');
	}

	public function restore($id)
	{
		$this->_check_super_admin();
		$row = $this->Mtrinhchieu->content_detail($id);
		if (!$row || $row['type'] !== 'slider') {
			$this->session->set_flashdata('error', 'Banner không tồn tại!');
			redirect('admin/sliders/recyclebin', 'refresh');
			return;
		}
		$this->Mtrinhchieu->content_restore($id);
		$this->session->set_flashdata('success', 'Khôi phục slider thành công');
		redirect('admin/sliders/recyclebin','refresh');
	}

	public function delete($id)
	{
		$this->_check_super_admin();
		$row = $this->Mtrinhchieu->content_detail($id);
		if (!$row || $row['type'] !== 'slider') {
			$this->session->set_flashdata('error', 'Banner không tồn tại!');
			redirect('admin/sliders/recyclebin', 'refresh');
			return;
		}
		if (!empty($row['img']) && file_exists('./public/images/banners/' . $row['img'])) {
			@unlink('./public/images/banners/' . $row['img']);
		}
		$this->Mtrinhchieu->content_delete($id);
		$this->session->set_flashdata('success', 'Xóa slider thành công');
		redirect('admin/sliders/recyclebin','refresh');
	}
	
}
