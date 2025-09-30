<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Test_model extends CI_Model
{
	//input values
	public function input_values()
	{
		$data = array(
			'badge' => $this->input->post('badge',false)
		);
		return $data;
	}

	//add test
	public function add_test()
	{
		$data = $this->test_model->input_values();
		$this->load->model('upload_model');
		
		$temp_path = $this->upload_model->upload_temp_image('badge');
		if (!empty($temp_path)) {
			$data["badge"] = $this->upload_model->test_badge_upload($temp_path);
			$this->upload_model->delete_temp_image($temp_path);
		} else {
			$data["badge"] = "";
		}
		return $this->db->insert('tests', $data);
	}

	//update test
	public function update_test($id)
	{
		//set values
		$data = $this->test_model->input_values();

		if ($data["slug"] != "terms-conditions") {
			if (empty($data["slug"])) {
				//slug for title
				$data["slug"] = str_slug($data["title"]);
			}
		}

		$item = $this->get_test_by_id($id);
		if (!empty($item)) {
			$this->load->model('upload_model');
			$temp_path = $this->upload_model->upload_temp_image('banniere_title');
			if (!empty($temp_path) || $temp_path !== null) {
				delete_file_from_server($item->banniere_title);
				$data["banniere_title"] = $this->upload_model->test_banniere_upload($temp_path);
				$this->upload_model->delete_temp_image($temp_path);
			}
			else {
				unset($data["banniere_title"]); // Remove the empty image URL from the data array
			}
			$temp_path = $this->upload_model->upload_temp_image('icone');
			if (!empty($temp_path || $temp_path !== null)) {
				delete_file_from_server($item->icone);
				$data["icone"] = $this->upload_model->test_icone_upload($temp_path);
				$this->upload_model->delete_temp_image($temp_path);
			}
			else {
				unset($data["icone"]); // Remove the empty image URL from the data array
			}
			$temp_path = $this->upload_model->upload_temp_image('badge');
			if (!empty($temp_path || $temp_path !== null)) {
				delete_file_from_server($item->badge);
				$data["badge"] = $this->upload_model->test_badge_upload($temp_path);
				$this->upload_model->delete_temp_image($temp_path);
			}
			else {
				unset($data["badge"]); // Remove the empty image URL from the data array
			}
			$temp_path = $this->upload_model->upload_temp_image('icone_produit_adapte');
			if (!empty($temp_path || $temp_path !== null)) {
				delete_file_from_server($item->icone_produit_adapte);
				$data["icone_produit_adapte"] = $this->upload_model->test_icone_adapte_upload($temp_path);
				$this->upload_model->delete_temp_image($temp_path);
			}
			else {
				unset($data["icone_produit_adapte"]); // Remove the empty image URL from the data array
			}
			$this->db->where('id', $id);
			return $this->db->update('tests', $data);
		}
	}

	//check test slug
	public function check_test_slug($slug, $id)
	{
		$slug = remove_special_characters($slug);
		$id = clean_number($id);
		$this->db->where('slug', $slug);
		$this->db->where('id !=', $id);
		$query = $this->db->get('tests');
		return $query->row();
	}

	//check test slug for product
	public function check_test_slug_for_product($slug)
	{
		$slug = remove_special_characters($slug);
		$this->db->where('slug', $slug);
		$query = $this->db->get('tests');
		return $query->row();
	}

	//get tests
	public function get_tests()
	{
		$this->db->order_by('id');
		$query = $this->db->get('tests');
		return $query->result();
	}

	//get information links
	public function get_information_links()
	{
		$this->db->where('location', "information");
		$this->db->where('visibility', 1);
		$this->db->order_by('id');
		$query = $this->db->get('tests');
		return $query->result();
	}

	//get test
	public function get_test($slug)
	{
		$slug = remove_special_characters($slug);
		$this->db->where('slug', $slug);
		// $this->db->where('visibility', 1);
		$query = $this->db->get('tests');
		return $query->row();
	}

	//get test by id
	public function get_test_by_id($id)
	{
		$id = clean_number($id);
		$this->db->where('id', $id);
		$query = $this->db->get('tests');
		return $query->row();
	}

	//delete test
	public function delete_test($id)
	{
		$id = clean_number($id);
		$test = $this->get_test_by_id($id);
		if (!empty($test)) {
			//delete from s3
			if ($test->storage == "aws_s3") {
				$this->load->model("aws_model");
				$this->aws_model->delete_test_object($test->banniere_title);
				$this->aws_model->delete_test_object($test->icone);
				$this->aws_model->delete_test_object($test->badge);
				$this->aws_model->delete_test_object($test->icone_produit_adapte);
			} else {
				delete_file_from_server($test->banniere_title);
				delete_file_from_server($test->icone);
				delete_file_from_server($test->badge);
				delete_file_from_server($test->icone_produit_adapte);
			}
			$this->db->where('id', $id);
			return $this->db->delete('tests');
		}
		return false;
	}
}
