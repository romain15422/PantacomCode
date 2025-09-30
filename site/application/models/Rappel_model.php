<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rappel_model extends CI_Model
{
	//add rappel message
	public function add_rappel_message($data)
	{
		if (isset($data['message_prenom'])) {
            $data['name'] = ucfirst($data['message_prenom']);
            unset($data['message_prenom']);
        }
        if (isset($data['message_societe'])) {
            $data['societe'] = strtoupper($data['message_societe']);
            unset($data['message_societe']);
        }
        if (isset($data['message_telephone'])) {
            $data['phone'] = $data['message_telephone'];
            unset($data['message_telephone']);
        }
        if (isset($data['message_commentaire'])) {
            $data['comment'] = $data['message_commentaire'];
            unset($data['message_commentaire']);
        }
        if (isset($data['message_preference'])) {
            $data['preferency'] = strtolower($data['message_preference']);unset($data['message_preference']);
        }
        unset($data['template_path']);
        unset($data['cc']);
        unset($data['to']);
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('rappel', $data);
	}

	//get rappel messages
	public function get_all_rappels()
	{
		$query = $this->db->get('rappel');
		return $query->result();
	}

	//get rappel message
	public function get_rappel_message($id)
	{
		$id = clean_number($id);
		$this->db->where('id', $id);
		$query = $this->db->get('rappel');
		return $query->result();
	}

	//get last rappel messages
	public function get_last_rappel_messages()
	{
		$this->db->limit(5);
		$query = $this->db->get('rappel');
		return $query->result();
	}

	//delete rappel message
	public function delete_rappel_message($id)
	{
		$id = clean_number($id);
		$rappel = $this->get_rappel_message($id);

		if (!empty($rappel)) {
			$this->db->where('id', $id);
			return $this->db->delete('rappel');
		}
		return false;
	}
}
