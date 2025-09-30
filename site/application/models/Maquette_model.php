<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Maquette_model extends CI_Model
{
    // Add demande maquette
    public function add_maquette($data){
        if ($this->db->insert('maquettes', $data)) {
            return $this->db->insert_id();
        }
        return false;
    }

    // Get all demandes
    public function get_all_maquettes(){
        $this->db->select('maquettes.*, products.x_studio_rfrence_web');
        $this->db->from('maquettes');
        $this->db->join('products', 'maquettes.product_id = products.id', 'left');
        $query = $this->db->get();
        return $query->result();
    }

    // Get demande by ID
    public function get_demande_by_id($id){
        $query = $this->db->get_where('maquettes', array('id' => $id));
        return $query->row();
    }

    // Delete demande by ID
    public function delete_demande($id){
        $this->db->where('id', $id);
        return $this->db->delete('maquettes');
    }

    public function get_maquette_product($product_id){
		$product_id = clean_number($product_id);
		$this->db->where('id', $product_id);
		$query = $this->db->get('products');
		return $query->result();
	}
}
