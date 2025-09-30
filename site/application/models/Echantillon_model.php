<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Echantillon_model extends CI_Model
{
    // Add demande echantillon
    public function add_echantillon($data){
        if ($this->db->insert('echantillons', $data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    // Get all demandes
    public function get_all_echantillons(){
        $this->db->select('echantillons.*, products.x_studio_rfrence_web');
        $this->db->from('echantillons');
        $this->db->join('products', 'echantillons.product_id = products.id', 'left');
        $query = $this->db->get();
        return $query->result();
    }

    // Get demande by ID
    public function get_demande_by_id($id){
        $query = $this->db->get_where('echantillons', array('id' => $id));
        return $query->row();
    }

    // Delete demande by ID
    public function delete_demande($id){
        $this->db->where('id', $id);
        return $this->db->delete('echantillons');
    }

    public function get_echantillon_product($product_id){
		$product_id = clean_number($product_id);
		$this->db->where('id', $product_id);
		$query = $this->db->get('products');
		return $query->result();
	}
}
