<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Ht extends AdminController
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('ht_model');
	}

	public function in()
	{
		$data['title'] = _l('in');
		$this->load->view('in', $data);
	}

	public function settings()
	{
		$data['group'] = $this->input->get('group');
		$data['title'] = _l('settings');
		$data['tab'][] = 'product_type';

		if ($data['group'] == '') {
			$data['group'] = 'product_type';
		}

		if ($data['group'] == 'product_type') {
			$data['product_type_data'] = $this->ht_model->get_product_types();
		}

		$data['tabs']['view'] = 'settings/' . $data['group'];
		// echo "<pre>";
		// print_r($data);
		// die;
		$this->load->view('settings', $data);
	}

	public function add_product_type()
	{
		$post = $this->input->post();
		$hid = $post['hid'];
		unset($post['hid']);
		if ($hid != '' && $hid > 0) {
			$is_updated = $this->ht_model->update_product_type($post, $hid);
			if ($is_updated) {
				set_alert('success', _l('updated_successfully', _l('product_type')));
				redirect(admin_url('ht/settings?group=product_type'));
			} else {
				set_alert('danger', _l('problem_updating', _l('product_type')));
				redirect(admin_url('ht/settings?group=product_type'));
			}
		} else {
			$insert_id = $this->ht_model->add_product_type($post);
			if ($insert_id) {
				set_alert('success', _l('added_successfully', _l('product_type')));
				redirect(admin_url('ht/settings?group=product_type'));
			} else {
				set_alert('danger', _l('problem_adding', _l('product_type')));
				redirect(admin_url('ht/settings?group=product_type'));
			}
		}
	}

	public function delete_product_type($id)
	{
		if (!$id) {
			redirect(admin_url('ht/settings?group=product_type'));
		}
		$response = $this->ht_model->delete_product_type($id);
		if ($response == true) {
			set_alert('success', _l('deleted', _l('product_type')));
		} else {
			set_alert('danger', _l('problem_deleting', _l('product_type')));
		}
		redirect(admin_url('ht/settings?group=product_type'));
	}

	public function get_product_type($id)
	{
		if (is_numeric($id) && $id > 0) {
			$data = $this->ht_model->get_product_type_by_id($id);
			echo json_encode($data);
			exit;
		}
	}

	public function products()
	{
		$data['title'] = _l('products');
		$this->load->view('products', $data);
	}

	public function products_table()
	{
		if ($this->input->is_ajax_request()) {
			$this->app->get_table_data(module_views_path('ht', 'tables/products_table'));
		}
	}

	public function add_product()
	{
		$data['title'] = _l('add_product');
		// $path = APP_MODULES_PATH . 'ht/uploads/products/';
		// echo "<pre>";
		// print_r($path);
		// die;
		$this->load->view('add_product', $data);
	}

	public function product_save()
	{
		if ($this->input->post()) {

			// 1. collect product data
			$data = [
				'title'            => $this->input->post('title'),
				'product_type'     => $this->input->post('product_type'),
				'description'      => $this->input->post('description'),
				'sku_code'         => $this->input->post('sku_code'),
				'purchase_date'    => $this->input->post('purchase_date'),
				'purchase_price'   => $this->input->post('purchase_price'),
				'selling_price'    => $this->input->post('selling_price'),
				'retail_price'     => $this->input->post('retail_price'),
				'purchased_stock'  => $this->input->post('purchased_stock'),
				'remain_stock'     => $this->input->post('remain_stock'),
				'renew_stock'      => $this->input->post('renew_stock'),
				'status'           => 1,
				// 'created_at'       => date('Y-m-d H:i:s')
			];

			// 2. save product
			// $this->db->insert(db_prefix() . 'ht_product', $data);

			$product_id = $this->ht_model->add_product($data);
			// $product_id = $this->db->insert_id();
			// echo "<pre>";
			// print_r($product_id);
			// die;

			// 3. upload images if product saved
			if ($product_id) {
				$this->handle_product_images($product_id);
			}

			echo json_encode([
				'success' => true,
				'product_id' => $product_id
			]);
			exit;
		}
	}

	private function handle_product_images($product_id)
	{
		if (!isset($_FILES['file'])) {
			return;
		}

		// $path = 'uploads/products/' . $product_id . '/';
		$path = APP_MODULES_PATH . 'ht/uploads/products/' . $product_id . '/';

		if (!is_dir($path)) {
			mkdir($path, 0755, true);
		}

		$files = $_FILES['file'];

		for ($i = 0; $i < count($files['name']); $i++) {

			$_FILES['product_image']['name']     = $files['name'][$i];
			$_FILES['product_image']['type']     = $files['type'][$i];
			$_FILES['product_image']['tmp_name'] = $files['tmp_name'][$i];
			$_FILES['product_image']['error']    = $files['error'][$i];
			$_FILES['product_image']['size']     = $files['size'][$i];

			$config['upload_path']   = $path;
			$config['allowed_types'] = 'jpg|jpeg|png|webp';
			$config['encrypt_name']  = true;

			$this->load->library('upload', $config);

			if ($this->upload->do_upload('product_image')) {

				$uploadData = $this->upload->data();

				// save image record
				$this->db->insert(db_prefix() . 'ht_product_files', [
					'product_id' => $product_id,
					'image'  => $uploadData['file_name']
				]);
			}
		}
	}
}
