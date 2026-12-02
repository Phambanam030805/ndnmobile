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
class Content extends Admin_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('backend/Mnoidung');
		$this->load->model('backend/Mnguoidung');
		$this->data['com']='content';
	}

	public function index()
	{
		$this->load->library('phantrang');
		$limit=10;
		$current=$this->phantrang->PageCurrent();
		$first=$this->phantrang->PageFirst($limit, $current);
		$total=$this->Mnoidung->content_count();
		$this->data['strphantrang']=$this->phantrang->PagePer($total, $current, $limit, $url='admin/content');
		$this->data['list']=$this->Mnoidung->content_all('news', $limit, $first);
		$this->data['view']='index';
		$this->data['title']='Danh sách bài viết';
		$this->load->view('backend/layout', $this->data);
	}

	public function sync_news()
	{
		$this->_check_super_admin();
		$this->load->library('tech_news_crawler');
		$added = $this->tech_news_crawler->crawl_latest_news(6);
		$this->tech_news_crawler->touch_crawl_marker();
		if($added > 0) {
			$this->session->set_flashdata('success', "Đã quét và tự động cập nhật thêm {$added} bài viết công nghệ mới nhất!");
		} else {
			$this->session->set_flashdata('success', "Tin tức hiện tại đã là mới nhất từ các nguồn báo!");
		}
		redirect('admin/content', 'refresh');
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
		$this->form_validation->set_rules('name', 'Tên bài viết', 'required|trim|is_unique[posts.title]');
		if ($this->form_validation->run() == TRUE) 
		{
			$postTitle = trim((string)$this->input->post('name', TRUE));
			$statusVal = (int)$this->input->post('status');
			$mydata= array(
				'title'       => $postTitle, 
				'type'        => 'news',
				'alias'       => $this->alias->str_alias($postTitle),
				'fulltext'    => (string)$this->input->post('fulltext', TRUE), 
				'introtext'   => (string)$this->input->post('introtext', TRUE),
				'created_at'  => $today,
				'created_by'  => $admin_id,
				'updated_at'  => $today,
				'modified_by' => $admin_id,
				'trash'       => 1,
				'status'      => in_array($statusVal, [0, 1], true) ? $statusVal : 1
			);
			if (!empty($_FILES['img']['name'])) {
				$config['upload_path']   = './public/images/posts/';
				$config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
				$config['max_size']      = 5120;
				$config['encrypt_name']  = TRUE;
				$this->load->library('upload', $config);
				$this->upload->initialize($config);
				if ($this->upload->do_upload('img')) {
					$data = $this->upload->data();
					$mydata['img'] = $data['file_name'];
				} else {
					$this->session->set_flashdata('error', 'Lỗi tải ảnh: ' . $this->upload->display_errors('', ''));
					$this->data['view'] = 'insert';
					$this->data['title'] = 'Thêm bài viết mới';
					$this->load->view('backend/layout', $this->data);
					return;
				}
			} else {
				$mydata['img'] = 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=600&auto=format&fit=crop&q=80';
			}

			$this->Mnoidung->content_insert($mydata);
			$this->session->set_flashdata('success', 'Thêm bài viết thành công');
			redirect('admin/content','refresh');
			return;
		} 
		else 
		{
			$this->data['view']='insert';
			$this->data['title']='Thêm bài viết mới';
        	$this->load->view('backend/layout', $this->data);
		}
	}

	public function update($id)
	{
		$this->_check_super_admin();
		$row_old = $this->Mnoidung->content_detail($id);
		if (!$row_old || $row_old['type'] !== 'news') {
			$this->session->set_flashdata('error', 'Bài viết không tồn tại hoặc đã bị xóa!');
			redirect('admin/content', 'refresh');
			return;
		}
		$this->data['row'] = $row_old;
		$d=getdate();
		$today=$d['year']."/".$d['mon']."/".$d['mday']." ".$d['hours'].":".$d['minutes'].":".$d['seconds'];
		$admin_id = (int)($this->data['user']['id'] ?? $this->session->userdata('id'));
		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->library('alias');
		$this->form_validation->set_rules('name', 'Tên bài viết', 'required|trim');
		if ($this->form_validation->run() == TRUE) 
		{
			$postTitle = trim((string)$this->input->post('name', TRUE));
			$statusVal = (int)$this->input->post('status');
			$mydata= array(
				'title'       => $postTitle, 
				'type'        => 'news',
				'alias'       => $this->alias->str_alias($postTitle),
				'fulltext'    => (string)$this->input->post('fulltext', TRUE), 
				'introtext'   => (string)$this->input->post('introtext', TRUE),
				'updated_at'  => $today,
				'modified_by' => $admin_id,
				'status'      => in_array($statusVal, [0, 1], true) ? $statusVal : 1
			);
			if (!empty($_FILES['img']['name'])) {
				$config['upload_path']   = './public/images/posts/';
				$config['allowed_types'] = 'gif|jpg|jpeg|png|webp';
				$config['max_size']      = 5120;
				$config['encrypt_name']  = TRUE;
				$this->load->library('upload', $config);
				$this->upload->initialize($config);
				if ($this->upload->do_upload('img')) {
					$data = $this->upload->data();
					if (strlen($data['file_name']) != 0) {
						$mydata['img'] = $data['file_name'];
						if (!empty($row_old['img']) && strpos($row_old['img'], 'http') !== 0 && file_exists('./public/images/posts/' . $row_old['img'])) {
							@unlink('./public/images/posts/' . $row_old['img']);
						}
					}
				} else {
					$this->session->set_flashdata('error', 'Lỗi tải ảnh: ' . $this->upload->display_errors('', ''));
					$this->data['view'] = 'update';
					$this->data['title'] = 'Cập nhật bài viết';
					$this->load->view('backend/layout', $this->data);
					return;
				}
			}

			$this->Mnoidung->content_update($mydata, $id);
			$this->session->set_flashdata('success', 'Cập nhật bài viết thành công');
			redirect('admin/content/','refresh');
			return;
		} 
		$this->data['view']='update';
		$this->data['title']='Cập nhật bài viết';
		$this->load->view('backend/layout', $this->data);
	}

	public function status($id)
	{
		$this->_check_super_admin();
		$row=$this->Mnoidung->content_detail($id);
		if(!$row || $row['type'] !== 'news') {
			$this->session->set_flashdata('error', 'Bài viết không tồn tại hoặc đã bị xóa!');
			redirect('admin/content/','refresh');
			return;
		}
		$status=($row['status']==1)?0:1;
		$mydata= array('status' => $status);
		$this->Mnoidung->content_update($mydata, $id);
		$status_label = ($status == 1) ? 'Hiển thị' : 'Tạm ẩn';
		$this->session->set_flashdata('success', 'Đã chuyển bài viết [' . $row['title'] . '] sang trạng thái ' . $status_label . ' thành công!');
		redirect('admin/content/','refresh');
	}

	public function trash($id)
	{
		$this->_check_super_admin();
		$row = $this->Mnoidung->content_detail($id);
		if(!$row || $row['type'] !== 'news') {
			$this->session->set_flashdata('error', 'Bài viết không tồn tại!');
			redirect('admin/content','refresh');
			return;
		}
		$mydata= array('trash' => 0);
		$this->Mnoidung->content_update($mydata, $id);
		$this->session->set_flashdata('success', 'Xóa bài viết vào thùng rác thành công');
		redirect('admin/content','refresh');
	}

	public function recyclebin()
	{
		$this->load->library('phantrang');
		$limit=10;
		$current=$this->phantrang->PageCurrent();
		$first=$this->phantrang->PageFirst($limit, $current);
		$total=$this->Mnoidung->content_trash_count();
		$this->data['strphantrang']=$this->phantrang->PagePer($total, $current, $limit, $url='admin/content/recyclebin');
		$this->data['list']=$this->Mnoidung->content_trash('news', $limit, $first);
		$this->data['view']='recyclebin';
		$this->data['title']='Thùng rác bài viết';
		$this->load->view('backend/layout', $this->data);
	}

	public function restore($id)
	{
		$this->_check_super_admin();
		$row = $this->Mnoidung->content_detail($id);
		if(!$row || $row['type'] !== 'news') {
			$this->session->set_flashdata('error', 'Bài viết không tồn tại!');
			redirect('admin/content/recyclebin','refresh');
			return;
		}
		$this->Mnoidung->content_restore($id);
		$this->session->set_flashdata('success', 'Khôi phục bài viết thành công');
		redirect('admin/content/recyclebin','refresh');
	}
	public function delete($id)
	{
		$this->_check_super_admin();
		$row = $this->Mnoidung->content_detail($id);
		if(!$row || $row['type'] !== 'news') {
			$this->session->set_flashdata('error', 'Bài viết không tồn tại!');
			redirect('admin/content/recyclebin','refresh');
			return;
		}
		if (!empty($row['img']) && strpos($row['img'], 'http') !== 0 && file_exists('./public/images/posts/' . $row['img'])) {
			@unlink('./public/images/posts/' . $row['img']);
		}
		$this->Mnoidung->content_delete($id);
		$this->session->set_flashdata('success', 'Xóa bài viết thành công');
		redirect('admin/content/recyclebin','refresh');
	}

}
