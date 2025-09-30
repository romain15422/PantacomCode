<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Landing_model extends CI_Model
{
	//input values
	public function input_values()
	{
		$data = array(
			'id' => $this->input->post('id', true),
			'lang_id' => $this->input->post('lang_id', true),
			'title' => $this->input->post('title', true),
			'slug' => $this->input->post('slug', true),
			'description' => $this->input->post('description', true),
			'keywords' => $this->input->post('keywords', true),
			// 'products' => $this->input->post('products', true),
			'cluster' => $this->input->post('cluster', true),
			'landing_content' => $this->input->post('landing_content', false),
			'landing_order' => $this->input->post('landing_order', true),
			'visibility' => $this->input->post('visibility', true),
			'visibility_search' => $this->input->post('visibility_search', true),
			'search_title' => $this->input->post('search_title', true),
			'landing_order' => $this->input->post('landing_order', true),
			'title_active' => $this->input->post('title_active', true),
			'banner_active' => $this->input->post('banner_active', true),
			'location' => $this->input->post('location', true)
		);
		return $data;
	}

	//add landing
	public function add()
	{
		$data = $this->landing_model->input_values();
		if (empty($data["slug"])) {  
			//slug for title
			$data["slug"] = str_slug($data["title"]);
		}
		$this->load->model('upload_model');
		$temp_path = $this->upload_model->upload_temp_image('icone_landing');
		if (!empty($temp_path)) {
			$data["icone_landing"] = $this->upload_model->icone_landing_upload($temp_path);
			$this->upload_model->delete_temp_image($temp_path);
		} else {
			$data["icone_landing"] = "";
		}
		$data["created_at"] = date('Y-m-d H:i:s');

		return $this->db->insert('landings', $data);
	}

	public function addAutoGenerateLanding($slug, $landingType){
		$data = [];
		$this->db->select_max('id');
		$query = $this->db->get('landings');
		$result = $query->row();
		$maxId = $result->id;
		if($maxId < 1000){
			$data['id'] = 1000;
		} else{
			$data['id'] = $maxId + 1;
		}
		$data["slug"] = $slug;
		$data['cluster'] = $slug;
		$data["created_at"] = date('Y-m-d H:i:s');
		$data['landing_content'] = '';
		$data['	visibility_search'] = 1 ;
		$data['banner_active'] = 0;
		$data['landing_type'] = $landingType;
		return $this->db->insert('landings', $data);
	}

	//update landing
	public function update($id){
		// Set values
		$data = $this->landing_model->input_values();
		if ($data["slug"] != "terms-conditions") {
			if (empty($data["slug"])) {
				// Slug for title
				$data["slug"] = str_slug($data["title"]);
			}
		}
		$landing = $this->get_landing_by_id($id);
		if (!empty($landing)) {
			$this->load->model('upload_model');

			// Vérifiez si l'utilisateur souhaite supprimer l'image
			if (!empty($_FILES['icone_landing']['name'])) {
				$temp_path = $this->upload_model->upload_temp_image('icone_landing');
				if (!empty($temp_path)) {
					delete_file_from_server($landing->icone_landing);
					$data["icone_landing"] = $this->upload_model->icone_landing_upload($temp_path);
					$this->upload_model->delete_temp_image($temp_path);
				}
			} elseif ($this->input->post('supprimer_icone_landing') == '1') {
				delete_file_from_server($landing->icone_landing);
				$data["icone_landing"] = null;
			}
		}
		$this->db->where('id', $id);
		return $this->db->update('landings', $data);
	}


	//update slug
	public function update_slug($id)
	{
		$landing = $this->get_landing_by_id($id);
		if ($landing->slug != "terms-conditions") {
			if (empty($landing->slug) || $landing->slug == "-") {
				$data = array(
					'slug' => $landing->id
				);
				$this->db->where('id', $id);
				return $this->db->update('landings', $data);
			} else {
				if (!empty($this->check_landing_slug($landing->slug, $id))) {
					$data = array(
						'slug' => $landing->slug . "-" . $landing->id
					);

					$this->db->where('id', $id);
					return $this->db->update('landings', $data);
				}
			}
		}
	}

	//check landing slug
	public function check_landing_slug($slug, $id)
	{
		$slug = remove_special_characters($slug);
		$id = clean_number($id);
		$this->db->where('slug', $slug);
		$this->db->where('id !=', $id);
		$query = $this->db->get('landings');
		return $query->row();
	}

	//check landing slug for product
	public function check_landing_slug_for_product($slug)
	{
		$slug = remove_special_characters($slug);
		$this->db->where('slug', $slug);
		$query = $this->db->get('landings');
		return $query->row();
	}

	//get landings
	public function get_landings()
	{
		// $this->db->where('landings.lang_id', $this->selected_lang->id);
		$this->db->order_by('landing_order');
		$query = $this->db->get('landings');
		return $query->result();
	}

	public function get_landings_order_by_id(){
		$this->db->order_by('id');
		$query = $this->db->get('landings');
		return $query->result();
	}

	public function get_all_landing_to_generate() {
		// Créer des tableaux pour stocker les résultats
		$results = [
			'marque_fournisseur' => [],
			'certification' => [],
			'fabrication' => [],
			'pays_de_marquages' => []
		];
	
		// Récupérer toutes les lignes de la table marque_fournisseur
		$query = $this->db->get('marque_fournisseur');
		$results['marque_fournisseur'] = $query->result();
	
		// Récupérer toutes les lignes de la table certification
		$query = $this->db->get('certification');
		$results['certification'] = $query->result();
	
		// Récupérer toutes les lignes de la table fabrication
		$query = $this->db->get('fabrication');
		$results['fabrication'] = $query->result();
	
		// Récupérer les différentes valeurs de la colonne pays_de_marquage de la table products
		$this->db->select('pays_de_marquage');
		$this->db->distinct();
		$this->db->where('pays_de_marquage IS NOT NULL');
		$this->db->where('pays_de_marquage !=', 'Non renseigné');
		$query = $this->db->get('products');
		
		$results['pays_de_marquages'] = $query->result();
	
		return $results;
	}
	

	//get landings
	public function get_banners()
	{
		$this->db->where('landings.banner_active', 1);
		$this->db->order_by('landing_order');
		$query = $this->db->get('landings');
		return $query->result();
	}

	//get all landings
	public function get_landings_all()
	{
		$this->db->order_by('landing_order');
		$query = $this->db->get('landings');
		return $query->result();
	}

	public function get_all_landings_in_Array(){
		$this->db->select('title, slug');
		$query = $this->db->get('landings');
		$landingsArray = [];
		foreach ($query->result_array() as $row) {
			$landingsArray[$row['title']] = $row['slug'];
		}
		return $landingsArray;
    }

	//get quick links
	public function get_quick_links()
	{
		$this->db->where('location', "quick_links");
		$this->db->where('visibility', 1);
		$this->db->where('landings.lang_id', $this->selected_lang->id);
		$this->db->order_by('landing_order');
		$query = $this->db->get('landings');
		return $query->result();
	}

	//get information links
	public function get_information_links()
	{
		$this->db->where('location', "information");
		$this->db->where('visibility', 1);
		$this->db->where('landings.lang_id', $this->selected_lang->id);
		$this->db->order_by('landing_order');
		$query = $this->db->get('landings');
		return $query->result();
	}

	//get landing
	public function get_landing($slug)
	{
		$slug = remove_special_characters($slug);
		$this->db->where('slug', $slug);
		$this->db->where('visibility', 1);
		// $this->db->where('landings.lang_id', $this->selected_lang->id);
		$query = $this->db->get('landings');
		return $query->row();
	}

	//get landing id by slug
	public function get_landing_id_by_slug($slug){
		$slug = remove_special_characters($slug);
		$this->db->where('slug', $slug);
		$query = $this->db->get('landings');
		$result = $query->row();
		if (!empty($result)) {
			return $result->id;
		}
		return null;
	}

	//get landing by id
	public function get_landing_by_id($id)
	{
		$id = clean_number($id);
		$this->db->where('id', $id);
		$query = $this->db->get('landings');
		return $query->row();
	}

	public function RandomBanniere() {
        $cheminDossier = '/opt/bitnami/apache/htdocs/uploads/category';
        $motif = 'category_1920-368*.*';

        $fichiers = glob($cheminDossier . '/' . $motif);
        $nomsFichiers = array_map('basename', $fichiers);

        if (count($nomsFichiers) > 0) {
            $imageAleatoire = $nomsFichiers[array_rand($nomsFichiers)];
            return $imageAleatoire;
        } else {
            return null; // ou retourner un chemin d'image par défaut
        }
    }

	public function trouverImageParSlug($slug) {
        // Chemins des dossiers à vérifier
		if($slug == 'marquage_france'){
			$slug = 'marquage-france';
		}
		if($slug == 'marquage_europe'){
			$slug = 'marquage-europe';
		}
        $dossiers = [
            '/opt/bitnami/apache/htdocs/assets/img/' => ['svg', 'png', 'jpg'],
            '/opt/bitnami/apache/htdocs/uploads/logo-marque-fournisseur/' => ['svg', 'png', 'jpg'],
            '/opt/bitnami/apache/htdocs/uploads/logo-certification/' => ['svg', 'png', 'jpg'],

        ];
        // Parcourir chaque dossier
        foreach ($dossiers as $chemin => $extensions) {
            foreach ($extensions as $extension) {
                $cheminComplet = $chemin . $slug . '.' . $extension;
                if (file_exists($cheminComplet)) {
					$cheminRelatif = str_replace('/opt/bitnami/apache/htdocs/', '', $cheminComplet);
                    return $cheminRelatif; // Retourner le chemin si l'image est trouvée
                }
            }
        }
        return null; // Retourner null si aucune image n'est trouvée
    }

	//delete landing
	public function delete($id)
	{
		$id = clean_number($id);
		$landing = $this->get_landing_by_id($id);
		if (!empty($landing)) {

			$this->db->where('id', $id);
			return $this->db->delete('landings');
		}
		return false;
	}
	
	public function update_landings_categories($landings) {
		// Vider la table landings_categories
		$this->db->truncate('landings_categories');
	
		foreach ($landings as $landing) {
			// Récupérer les produits associés à la landing
			$product_ids = $this->get_product_ids_by_landing($landing->id);
			if (empty($product_ids)) {
				continue;
			}
	
			// Récupérer les catégories associées à ces produits
			$category_counts = $this->get_category_counts_by_products($product_ids);
			if (empty($category_counts)) {
				continue;
			}
	
			// Insérer les catégories et leurs produits dans landings_categories
			$this->insert_landing_categories($landing->id, $category_counts);
	
			// Traiter les catégories parentes et grands-parents
			$this->process_parent_categories($landing->id, $category_counts);
		}
	}
	
	private function get_product_ids_by_landing($landing_id) {
		$result = $this->db->select('product_id')
						   ->from('landings_products')
						   ->where('landing_id', $landing_id)
						   ->get()
						   ->result_array();
	
		return array_column($result, 'product_id');
	}
	
	private function get_category_counts_by_products($product_ids) {
		return $this->db->select('pc.category_id, COUNT(pc.product_id) as product_count')
						->from('product_categories pc')
						->where_in('pc.product_id', $product_ids)
						->group_by('pc.category_id')
						->get()
						->result_array();
	}
	
	private function insert_landing_categories($landing_id, $category_counts) {
		foreach ($category_counts as $category_count) {
			$data = [
				'landing_id' => $landing_id,
				'category_id' => $category_count['category_id'],
				'nb_products' => $category_count['product_count']
			];
			$this->db->replace('landings_categories', $data);
		}
	}
	
	private function process_parent_categories($landing_id, $category_counts) {
		$current_level_ids = array_column($category_counts, 'category_id');
		$all_product_sets = [];
	
		foreach ($category_counts as $category_count) {
			$all_product_sets[$category_count['category_id']] = $category_count['product_count'];
		}
	
		while (!empty($current_level_ids)) {
			$parent_categories = $this->db->select('cr.category_parent_id, cr.categories_id')
										  ->from('category_relationships cr')
										  ->where_in('cr.categories_id', $current_level_ids)
										  ->get()
										  ->result_array();
	
			$new_parent_product_sets = [];
	
			foreach ($parent_categories as $relation) {
				if (!isset($new_parent_product_sets[$relation['category_parent_id']])) {
					$new_parent_product_sets[$relation['category_parent_id']] = 0;
				}
				if (isset($all_product_sets[$relation['categories_id']])) {
					$new_parent_product_sets[$relation['category_parent_id']] += $all_product_sets[$relation['categories_id']];
				}
			}
	
			foreach ($new_parent_product_sets as $parent_id => $product_count) {
				$all_product_sets[$parent_id] = $product_count;
	
				$data = [
					'landing_id' => $landing_id,
					'category_id' => $parent_id,
					'nb_products' => $product_count
				];
				$this->db->replace('landings_categories', $data);
			}
	
			$current_level_ids = array_keys($new_parent_product_sets);
		}
	
		// Attribuer les rangs en fonction du nombre de produits
		$this->rank_landing_categories($landing_id);
	}
	
	private function rank_landing_categories($landing_id) {
		$categories = $this->db->select('category_id, nb_products')
							   ->from('landings_categories')
							   ->where('landing_id', $landing_id)
							   ->order_by('nb_products', 'DESC')
							   ->get()
							   ->result_array();
	
		if (!empty($categories)) {
			$rank = 1;
			foreach ($categories as $category) {
				$this->db->where('landing_id', $landing_id)
						 ->where('category_id', $category['category_id'])
						 ->update('landings_categories', ['rank_category_in_landing' => $rank++]);
			}
		}
	}	
}
