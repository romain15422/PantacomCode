<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Images_model extends CI_Model{

    public function __construct(){
        parent::__construct();
    }

    public function addImage($reference, $referenceVariantEuropean, $urlImgEuropean, $url, $path, $idSlider, $name){
        $insert_data = array(
            'reference_fournisseur'     => $reference,
            'referenceVariantEuropean'  => $referenceVariantEuropean,
            'name'                      => $name,
            'url_image_european'        => $urlImgEuropean,
            'url'                       => $url,
            'path'                      => $path,
            'id_slider'                 => $idSlider
        );
        $this->db->insert('images_european', $insert_data);
    }

    public function getSliderImages($id_slider){
        $this->db->select('url');
        $this->db->select('name');
        $this->db->where('id_slider', $id_slider);
        $query = $this->db->get('images_european');
        $images = $query->result_array();
        return $images;
    }

    public function getSliderImagesPath($id_slider){
        $this->db->select('path');
        $this->db->select('name');
        $this->db->where('id_slider', $id_slider);
        $query = $this->db->get('images_european');
        $images = $query->result_array();
        return $images;
    }

    public function getSliderExist($reference, $referenceVariantEuropean){
        $this->db->distinct();
        $this->db->select('id_slider');
        $this->db->where('reference_fournisseur', $reference);
        $this->db->where('referenceVariantEuropean', $referenceVariantEuropean);
        $this->db->limit(1);
        $query = $this->db->get('images_european');
        $result = $query->row();
        return $result ? $result->id_slider : null;
    }

    public function getImageExist($reference, $referenceVariantEuropean, $urlImgEuropean){
        $this->db->where('reference_fournisseur', $reference);
        $this->db->where('referenceVariantEuropean', $referenceVariantEuropean);
        $this->db->where('url_image_european', $urlImgEuropean);
        $this->db->limit(1);
        $query = $this->db->get('images_european');
        $images = $query->result_array();
        return ($query->num_rows() > 0);
    }

    public function getPathImages($reference, $referenceVariantEuropean){
        $this->db->select('path');
        $this->db->where('reference_fournisseur', $reference);
        $this->db->where('referenceVariantEuropean', $referenceVariantEuropean);
        $query = $this->db->get('images_european');
        $images = $query->result_array();
        return $images;
    }

    public function deleteImages($reference, $referenceVariantEuropean, $path) {
        $this->db->where('reference_fournisseur', $reference);
        $this->db->where('referenceVariantEuropean', $referenceVariantEuropean);
        $this->db->where('path', $path);
        $this->db->delete('images_european');
        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function getImagesForProduct($reference, $referenceVariantEuropean) {
        $this->db->select('id, url_image_european, path');
        $this->db->where('reference_fournisseur', $reference);
        $this->db->where('referenceVariantEuropean', $referenceVariantEuropean);
        $query = $this->db->get('images_european');
        return $query->result_array();
    }

    public function deleteImageById($id) {
        $this->db->where('id', $id);
        $this->db->delete('images_european');
        return ($this->db->affected_rows() > 0);
    }
}