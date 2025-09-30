<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tile_model extends CI_Model
{
	//add item
	public function add_item()
	{
		$data = array(
			'lang_id' => $this->input->post('lang_id', true),
			'link' => $this->input->post('link', true),
            'title' => $this->input->post('title', true),
			'item_order' => $this->input->post('item_order', true)
		);

		$this->load->model('upload_model');
		$temp_path = $this->upload_model->upload_temp_image('file');
		if (!empty($temp_path)) {
			$data["image"] = $this->upload_model->tile_image_upload($temp_path);
			$this->upload_model->delete_temp_image($temp_path);
		} else {
			$data["image"] = "";
		}

		$temp_path = $this->upload_model->upload_temp_image('file_small');
		if (!empty($temp_path)) {
			$data["image_small"] = $this->upload_model->tile_small_image_upload($temp_path);
			$this->upload_model->delete_temp_image($temp_path);
		} else {
			$data["image_small"] = "";
		}

		return $this->db->insert('tile', $data);
	}

	//update item
	public function update_item($id){
		$data = array(
			'lang_id' => $this->input->post('lang_id', true),
			'link' => $this->input->post('link', true),
			'title' => $this->input->post('title' , true),
			'item_order' => $this->input->post('item_order', true)
		);
		$item = $this->get_tile_item($id);
		if (!empty($item)) {
			$this->load->model('upload_model');
			// Gestion de l'image principale
			if (!empty($_FILES['file']['name'])) {
				$temp_path = $this->upload_model->upload_temp_image('file');
				if (!empty($temp_path)) {
					delete_file_from_server($item->image);
					$data["image"] = $this->upload_model->tile_image_upload($temp_path);
					$this->upload_model->delete_temp_image($temp_path);
				}
			} elseif ($this->input->post('supprimer_img_bigtile') == '1') {
				delete_file_from_server($item->image);
				$data["image"] = null;
			}
			// Gestion de la petite image
			if (!empty($_FILES['file_small']['name'])) {
				$temp_path = $this->upload_model->upload_temp_image('file_small');
				if (!empty($temp_path)) {
					delete_file_from_server($item->image_small);
					$data["image_small"] = $this->upload_model->tile_small_image_upload($temp_path);
					$this->upload_model->delete_temp_image($temp_path);
				}
			} elseif ($this->input->post('supprimer_img_smalltile') == '1') {
				delete_file_from_server($item->image_small);
				$data["image_small"] = null;
			}
			$this->db->where('id', $id);
			return $this->db->update('tile', $data);
		}
		return false;
	}


	//get tile item
	public function get_tile_item($id)
	{
		$id = clean_number($id);
		$this->db->where('id', $id);
		$query = $this->db->get('tile');
		return $query->row();
	}

	//get tile items
	public function get_tile_items()
	{
		$this->db->where('tile.lang_id', $this->selected_lang->id);
		$this->db->order_by('item_order');
		$query = $this->db->get('tile');
		return $query->result();
	}

	//get all tile items
	public function get_tile_items_all()
	{
		$this->db->order_by('item_order');
		$query = $this->db->get('tile');
		return $query->result();
	}

	//delete tile item
	public function delete_tile_item($id)
	{
		$id = clean_number($id);
		$tile_item = $this->get_tile_item($id);
		if (!empty($tile_item)) {
			//delete from s3
			if ($tile_item->storage == "aws_s3") {
				$this->load->model("aws_model");
				$this->aws_model->delete_tile_object($tile_item->image);
			} else {
				delete_file_from_server($tile_item->image);
				delete_file_from_server($tile_item->image_small);
			}
			$this->db->where('id', $id);
			return $this->db->delete('tile');
		}
		return false;
	}

}
