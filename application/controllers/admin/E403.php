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
class E403 extends Admin_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('backend/Mnguoidung');
		$this->data['com']='e403';
	}

	public function index(){
		$uri = strtolower(trim((string)$this->uri->uri_string(), '/'));
		$user = $this->session->userdata('sessionadmin');
		$is_explicit_403 = ($uri === 'admin/403' || strpos($uri, 'admin/e403') === 0 || (isset($user['role']) && (int)$user['role'] !== 1));

		$this->data['is_404'] = !$is_explicit_403;
		if ($this->data['is_404']) {
			$this->output->set_status_header(404);
			$this->data['title'] = 'Lỗi 404 - Không tìm thấy trang';
		} else {
			$this->output->set_status_header(403);
			$this->data['title'] = 'Lỗi 403 - Không có quyền truy cập';
		}
		$this->data['view'] = 'index';
		$this->load->view('backend/layout', $this->data);
	}

}