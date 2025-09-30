<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Critere_eco_model extends CI_Model
{
	//input values
	public function input_values()
	{
		$data = array(
			'id' => $this->input->post('id',true),
			'slug' => $this->input->post('slug', true),
			'title' => $this->input->post('title', true),
			'critere_eco_content' =>$this->input->post('critere_eco_content', false),
			'badge' => $this->input->post('badge',false),
			'categorie' => $this->input->post('categorie', false),
			'resume' => $this->input->post('resume', false)
		);
		return $data;
	}
	//input values
	public function input_values_categorie()
	{
		$data = array(
			'title' => $this->input->post('title', true),
			'image_categorie' => $this->input->post('image_categorie',false)
		);
		return $data;
	}

	//add critere_eco
	public function add_critere_eco()
	{
		$data = $this->critere_eco_model->input_values();
		if (empty($data["slug"])) {
			//slug for title
			$data["slug"] = str_slug($data["title"]);
		}
		$this->load->model('upload_model');
		$temp_path = $this->upload_model->upload_temp_image('badge');
		if (!empty($temp_path)) {
			$data["badge"] = $this->upload_model->critere_eco_badge_upload($temp_path);
			$this->upload_model->delete_temp_image($temp_path);
		} else {
			$data["badge"] = "";
		}
		return $this->db->insert('criteres_eco', $data);
	}

	//update critere_eco
	public function update_critere_eco($id)
	{
		//set values
		$data = $this->critere_eco_model->input_values();

		if ($data["slug"] != "terms-conditions") {
			if (empty($data["slug"])) {
				//slug for title
				$data["slug"] = str_slug($data["title"]);
			}
		}

		$item = $this->get_critere_eco_by_id($id);
		if (!empty($item)) {
			$this->load->model('upload_model');
			$temp_path = $this->upload_model->upload_temp_image('badge');
			if (!empty($temp_path || $temp_path !== null)) {
				delete_file_from_server($item->badge);
				$data["badge"] = $this->upload_model->critere_eco_badge_upload($temp_path);
				$this->upload_model->delete_temp_image($temp_path);
			}
			else {
				unset($data["badge"]); // Remove the empty image URL from the data array
			}
			$this->db->where('id', $id);
			return $this->db->update('criteres_eco', $data);
		}
	}

	//add critere_eco
	public function add_critere_eco_categorie()
	{
		$data = $this->critere_eco_model->input_values_categorie();
		$this->load->model('upload_model');
		$temp_path = $this->upload_model->upload_temp_image('image_categorie');
		if (!empty($temp_path)) {
			$data["image_categorie"] = $this->upload_model->critere_eco_image_categorie_upload($temp_path);
			$this->upload_model->delete_temp_image($temp_path);
		} else {
			$data["image_categorie"] = "";
		}
		return $this->db->insert('criteres_eco_categorie', $data);
	}

	//update critere_eco
	public function update_critere_eco_categorie($id)
	{
		//set values
		$data = $this->critere_eco_model->input_values_categorie();

		$item = $this->get_critere_eco_categorie_by_id($id);
		if (!empty($item)) {
			$this->load->model('upload_model');
			$temp_path = $this->upload_model->upload_temp_image('image_categorie');
			if (!empty($temp_path || $temp_path !== null)) {
				delete_file_from_server($item->image_categorie);
				$data["image_categorie"] = $this->upload_model->critere_eco_image_categorie_upload($temp_path);
				$this->upload_model->delete_temp_image($temp_path);
			}
			else {
				unset($data["image_categorie"]); // Remove the empty image URL from the data array
			}
			$this->db->where('id', $id);
			return $this->db->update('criteres_eco_categorie', $data);
		}
	}

	//check critere_eco slug
	public function check_critere_eco_slug($slug, $id)
	{
		$slug = remove_special_characters($slug);
		$id = clean_number($id);
		$this->db->where('slug', $slug);
		$this->db->where('id !=', $id);
		$query = $this->db->get('criteres_eco');
		return $query->row();
	}

	//check critere_eco slug for product
	public function check_critere_eco_slug_for_product($slug)
	{
		$slug = remove_special_characters($slug);
		$this->db->where('slug', $slug);
		$query = $this->db->get('criteres_eco');
		return $query->row();
	}

	//get criteres_eco
	public function get_criteres_eco()
	{
		$this->db->order_by('id');
		$query = $this->db->get('criteres_eco');
		return $query->result();
	}

	//get criteres_eco
	public function get_critere_eco_categories()
	{
		$this->db->order_by('id');
		$query = $this->db->get('criteres_eco_categorie');
		return $query->result();
	}

	public function get_critere_eco_categories_in_Array()
	{
		$this->db->order_by('id');
		$query = $this->db->get('criteres_eco_categorie');
		$categories = [];
		foreach ($query->result() as $row) {
			$categories[$row->id] = $row;
		}
		return $categories;
	}

	//get information links
	public function get_information_links()
	{
		$this->db->where('location', "information");
		$this->db->where('visibility', 1);
		$this->db->order_by('id');
		$query = $this->db->get('criteres_eco');
		return $query->result();
	}

	//get critere_eco
	public function get_critere_eco($slug)
	{
		$slug = remove_special_characters($slug);
		$this->db->where('slug', $slug);
		// $this->db->where('visibility', 1);
		$query = $this->db->get('criteres_eco');
		return $query->row();
	}

	//get critere_eco by id
	public function get_critere_eco_by_id($id)
	{
		$id = clean_number($id);
		$this->db->where('id', $id);
		$query = $this->db->get('criteres_eco');
		return $query->row();
	}


	//get critere_eco by id
	public function get_critere_eco_categorie_by_id($id)
	{
		$id = clean_number($id);
		$this->db->where('id', $id);
		$query = $this->db->get('criteres_eco_categorie');
		return $query->row();
	}

	//delete critere_eco
	public function delete_critere_eco($id)
	{
		$id = clean_number($id);
		$critere_eco = $this->get_critere_eco_by_id($id);
		if (!empty($critere_eco)) {
			//delete from s3
			if ($critere_eco->storage == "aws_s3") {
				$this->load->model("aws_model");
				$this->aws_model->delete_critere_eco_object($critere_eco->banniere_title);
				$this->aws_model->delete_critere_eco_object($critere_eco->icone);
				$this->aws_model->delete_critere_eco_object($critere_eco->badge);
				$this->aws_model->delete_critere_eco_object($critere_eco->icone_produit_adapte);
			} else {
				delete_file_from_server($critere_eco->banniere_title);
				delete_file_from_server($critere_eco->icone);
				delete_file_from_server($critere_eco->badge);
				delete_file_from_server($critere_eco->icone_produit_adapte);
			}
			$this->db->where('id', $id);
			return $this->db->delete('criteres_eco');
		}
		return false;
	}

	public function get_criteres_eco_by_product_slug($slug){
		// Requête pour obtenir les critères liés au produit
		$this->db->select('ce.title, ce.badge, ce.resume, ce.slug, ce.categorie');
		$this->db->from('criteres_eco ce');
		$this->db->join('critere_eco_product cep', 'ce.id = cep.critere_eco_id');
		$this->db->join('products p', 'p.id = cep.product_id');
		$this->db->where('p.slug', $slug);
		$query1 = $this->db->get_compiled_select();
	
		// Requête pour obtenir les critères avec les ID 157, 158, 159
		$this->db->reset_query();
		$this->db->select('ce.title, ce.badge, ce.resume, ce.slug, ce.categorie');
		$this->db->from('criteres_eco ce');
		$this->db->where_in('ce.id', array(157, 158, 159));
		$query2 = $this->db->get_compiled_select();
	
		// Combine les deux requêtes avec UNION
		$query = $this->db->query($query1 . " UNION " . $query2);
	
		return $query->result();
	}

	//delete critere_eco
	public function delete_critere_eco_categorie($id)
	{
		$id = clean_number($id);
		$critere_eco_categorie = $this->get_critere_eco_categorie_by_id($id);
		if (!empty($critere_eco_categorie)) {
			//delete from s3
			if ($critere_eco->storage == "aws_s3") {
				$this->load->model("aws_model");
				$this->aws_model->delete_critere_eco_object($critere_eco_categorie->image_categorie);
			} else {
				delete_file_from_server($critere_eco_categorie->image_categorie);
			}
			$this->db->where('id', $id);
			return $this->db->delete('criteres_eco_categorie');
		}
		return false;
	}
}
