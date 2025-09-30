<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sticker_model extends CI_Model
{
	//input values
	public function input_values()
	{
		$data = array(
			'title' => $this->input->post('title', true),
			'slug' => $this->input->post('slug', true),
			'order' => $this->input->post('order', true),
			'hex' => $this->input->post('hex', true),
			'icon_url' => $this->input->post('icon_url', true),
			'link' => $this->input->post('link', false),

		);
		return $data;
	}

	//add sticker
	public function add()
	{
		$data = $this->sticker_model->input_values();
		if (empty($data["slug"])) {
			//slug for title
			$data["slug"] = str_slug($data["title"]);
		}
		$data["created_at"] = date('Y-m-d H:i:s');

		return $this->db->insert('stickers', $data);
	}

	//update sticker
	public function update($id)
	{
		//set values
		$data = $this->sticker_model->input_values();
		if (empty($data["slug"])) {
			//slug for title
			$data["slug"] = str_slug($data["title"]);
		}
		$this->db->where('id', $id);
		return $this->db->update('stickers', $data);
	}

	//update slug
	public function update_slug($id)
	{
		$sticker = $this->get_sticker_by_id($id);
		if (empty($sticker->slug) || $sticker->slug == "-") {
			$data = array(
				'slug' => $sticker->id
			);
			$this->db->where('id', $id);
			return $this->db->update('stickers', $data);
		} else {
			if (!empty($this->check_sticker_slug($sticker->slug, $id))) {
				$data = array(
					'slug' => $sticker->slug . "-" . $sticker->id
				);

				$this->db->where('id', $id);
				return $this->db->update('stickers', $data);
			}
		}

	}

	//check sticker slug
	public function check_sticker_slug($slug, $id)
	{
		$slug = remove_special_characters($slug);
		$id = clean_number($id);
		$this->db->where('slug', $slug);
		$this->db->where('id !=', $id);
		$query = $this->db->get('stickers');
		return $query->row();
	}


	//get stickers
	public function get_stickers()
	{
		// $this->db->where('stickers.lang_id', $this->selected_lang->id);
		$this->db->order_by('order', 'ASC');
		$query = $this->db->get('stickers');
		return $query->result();
	}


	//get all stickers
	public function get_stickers_all()
	{
		$query = $this->db->get('stickers');
		return $query->result();
	}

	//get sticker
	public function get_sticker($slug)
	{
		$slug = remove_special_characters($slug);
		$this->db->where('slug', $slug);
		$query = $this->db->get('stickers');
		return $query->row();
	}

	//get sticker by id
	public function get_sticker_by_id($id)
	{
		$id = clean_number($id);
		$this->db->where('id', $id);
		$query = $this->db->get('stickers');
		return $query->row();
	}

	//delete sticker
	public function delete($id)
	{
		$id = clean_number($id);
		$sticker = $this->get_sticker_by_id($id);
		if (!empty($sticker)) {

			$this->db->where('id', $id);
			return $this->db->delete('stickers');
		}
		return false;
	}
}
