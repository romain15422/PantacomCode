<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Marquage_model extends CI_Model
{
	//input values
	public function input_values()
	{
		$data = array(
			'id' => $this->input->post('id',true),
			'slug' => $this->input->post('slug', true),
			'title' => $this->input->post('title', true),
			'title_tag' => $this->input->post('title_tag', true),
			'banniere_title' => $this->input->post('banniere_title', false),
			'description' => $this->input->post('description', true),
			'marquage_content' =>$this->input->post('marquage_content', false),
			'icone' => $this->input->post('icone', false),
			'badge' => $this->input->post('badge',false),
			'description_tile'=> $this->input->post('description_tile', true),
			'video' => $this->input->post('video', false),
			'atout' => $this->input->post('atout', false),
			'contrainte' => $this->input->post('contrainte', false),
			'produit_adapte' => $this->input->post('produit_adapte', false),
			'icone_produit_adapte' => $this->input->post('icone_produit_adapte', false)
		);
		return $data;
	}

	//add marquage
	public function add_marquage()
	{
		$data = $this->marquage_model->input_values();
		if (empty($data["slug"])) {
			//slug for title
			$data["slug"] = str_slug($data["title"]);
		}
		$this->load->model('upload_model');
		$temp_path = $this->upload_model->upload_temp_image('banniere_title');
		if (!empty($temp_path)) {
			$data["banniere_title"] = $this->upload_model->marquage_banniere_upload($temp_path);
			$this->upload_model->delete_temp_image($temp_path);
		} else {
			$data["banniere_title"] = "";
		}
		$temp_path = $this->upload_model->upload_temp_image('icone');
		if (!empty($temp_path)) {
			$data["icone"] = $this->upload_model->marquage_icone_upload($temp_path);
			$this->upload_model->delete_temp_image($temp_path);
		} else {
			$data["icone"] = "";
		}
		$temp_path = $this->upload_model->upload_temp_image('badge');
		if (!empty($temp_path)) {
			$data["badge"] = $this->upload_model->marquage_badge_upload($temp_path);
			$this->upload_model->delete_temp_image($temp_path);
		} else {
			$data["badge"] = "";
		}
		$temp_path = $this->upload_model->upload_temp_image('icone_produit_adapte');
		if (!empty($temp_path)) {
			$data["icone_produit_adapte"] = $this->upload_model->marquage_icone_adapte_upload($temp_path);
			$this->upload_model->delete_temp_image($temp_path);
		} else {
			$data["icone_produit_adapte"] = "";
		}
		return $this->db->insert('marquages', $data);
	}

	//update marquage
	public function update_marquage($id)
	{
		//set values
		$data = $this->marquage_model->input_values();

		if ($data["slug"] != "terms-conditions") {
			if (empty($data["slug"])) {
				//slug for title
				$data["slug"] = str_slug($data["title"]);
			}
		}

		$item = $this->get_marquage_by_id($id);
		if (!empty($item)) {
			$this->load->model('upload_model');
			$temp_path = $this->upload_model->upload_temp_image('banniere_title');
			if (!empty($temp_path) || $temp_path !== null) {
				delete_file_from_server($item->banniere_title);
				$data["banniere_title"] = $this->upload_model->marquage_banniere_upload($temp_path);
				$this->upload_model->delete_temp_image($temp_path);
			}
			else {
				unset($data["banniere_title"]); // Remove the empty image URL from the data array
			}
			$temp_path = $this->upload_model->upload_temp_image('icone');
			if (!empty($temp_path || $temp_path !== null)) {
				delete_file_from_server($item->icone);
				$data["icone"] = $this->upload_model->marquage_icone_upload($temp_path);
				$this->upload_model->delete_temp_image($temp_path);
			}
			else {
				unset($data["icone"]); // Remove the empty image URL from the data array
			}
			$temp_path = $this->upload_model->upload_temp_image('badge');
			if (!empty($temp_path || $temp_path !== null)) {
				delete_file_from_server($item->badge);
				$data["badge"] = $this->upload_model->marquage_badge_upload($temp_path);
				$this->upload_model->delete_temp_image($temp_path);
			}
			else {
				unset($data["badge"]); // Remove the empty image URL from the data array
			}
			$temp_path = $this->upload_model->upload_temp_image('icone_produit_adapte');
			if (!empty($temp_path || $temp_path !== null)) {
				delete_file_from_server($item->icone_produit_adapte);
				$data["icone_produit_adapte"] = $this->upload_model->marquage_icone_adapte_upload($temp_path);
				$this->upload_model->delete_temp_image($temp_path);
			}
			else {
				unset($data["icone_produit_adapte"]); // Remove the empty image URL from the data array
			}
			$this->db->where('id', $id);
			return $this->db->update('marquages', $data);
		}
	}

	//check marquage slug
	public function check_marquage_slug($slug, $id)
	{
		$slug = remove_special_characters($slug);
		$id = clean_number($id);
		$this->db->where('slug', $slug);
		$this->db->where('id !=', $id);
		$query = $this->db->get('marquages');
		return $query->row();
	}

	//check marquage slug for product
	public function check_marquage_slug_for_product($slug)
	{
		$slug = remove_special_characters($slug);
		$this->db->where('slug', $slug);
		$query = $this->db->get('marquages');
		return $query->row();
	}

	//get marquages
	public function get_marquages()
	{
		$this->db->order_by('id');
		$query = $this->db->get('marquages');
		return $query->result();
	}

	//get information links
	public function get_information_links()
	{
		$this->db->where('location', "information");
		$this->db->where('visibility', 1);
		$this->db->order_by('id');
		$query = $this->db->get('marquages');
		return $query->result();
	}

	//get marquage
	public function get_marquage($slug)
	{
		$slug = remove_special_characters($slug);
		$this->db->where('slug', $slug);
		// $this->db->where('visibility', 1);
		$query = $this->db->get('marquages');
		return $query->row();
	}

	//get marquage by id
	public function get_marquage_by_id($id)
	{
		$id = clean_number($id);
		$this->db->where('id', $id);
		$query = $this->db->get('marquages');
		return $query->row();
	}

	public function get_marquages_by_product_slug($slug) {
		// Requête pour obtenir les marquages liés au produit
		$this->db->select('m.id, m.title, m.badge, m.description_tile, m.slug');
		$this->db->from('marquages m');
		$this->db->join('marquage_product mp', 'm.id = mp.marquage_id');
		$this->db->join('products p', 'p.id = mp.product_id');
		$this->db->where('p.slug', $slug);
		$query1 = $this->db->get_compiled_select();
	
		// Requête pour obtenir les marquages avec les ID 111, 112, 113
		$this->db->reset_query();
		$this->db->select('m.id, m.title, m.badge, m.description_tile, m.slug');
		$this->db->from('marquages m');
		$this->db->where_in('m.id', array(111, 112, 113));
		$query2 = $this->db->get_compiled_select();
	
		// Combine les deux requêtes avec UNION
		$query = $this->db->query($query1 . " UNION " . $query2);
	
		return $query->result();
	}


	//delete marquage
	public function delete_marquage($id)
	{
		$id = clean_number($id);
		$marquage = $this->get_marquage_by_id($id);
		if (!empty($marquage)) {
			//delete from s3
			if ($marquage->storage == "aws_s3") {
				$this->load->model("aws_model");
				$this->aws_model->delete_marquage_object($marquage->banniere_title);
				$this->aws_model->delete_marquage_object($marquage->icone);
				$this->aws_model->delete_marquage_object($marquage->badge);
				$this->aws_model->delete_marquage_object($marquage->icone_produit_adapte);
			} else {
				delete_file_from_server($marquage->banniere_title);
				delete_file_from_server($marquage->icone);
				delete_file_from_server($marquage->badge);
				delete_file_from_server($marquage->icone_produit_adapte);
			}
			$this->db->where('id', $id);
			return $this->db->delete('marquages');
		}
		return false;
	}
}
