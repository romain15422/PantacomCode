<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends CI_Model
{
	//input values
	public function input_values()
	{
		$data = array(
			'name' => $this->input->post('name', true),
			'slug' => $this->input->post('slug', true),
			'title_meta_tag' => $this->input->post('title_meta_tag', true),
			'description' => $this->input->post('description', false),
			'page_description' => $this->input->post('page_description', false),
			'text_for_products' => $this->input->post('text_for_products', false),
			'keywords' => $this->input->post('keywords', true),
			'category_order' => $this->input->post('category_order', true),
			'homepage_order' => $this->input->post('homepage_order', true),
			'visibility' => $this->input->post('visibility', true),
			'show_on_homepage' => $this->input->post('show_on_homepage', true),
			'show_image_on_navigation' => $this->input->post('show_image_on_navigation', true),
			'created_at' => date('Y-m-d H:i:s')
		);

		return $data;
	}

	//add category
	public function add_category() {
		$data = $this->input_values();
		if (empty($data["slug"])) {
			$data["slug"] = str_slug($this->input->post('name_lang_' . $this->general_settings->site_lang, true));
		}
		$data["storage"] = "local";
		$this->load->model('upload_model');
		$temp_path = $this->upload_model->upload_temp_image('file');
		if (!empty($temp_path)) {
			$data["image_1"] = $this->upload_model->category_image_upload($temp_path, 420, 312);
			$data["image_2"] = $this->upload_model->category_image_upload($temp_path, 440, 541);
			$this->upload_model->delete_temp_image($temp_path);
		} else {
			$data["image_1"] = "";
			$data["image_2"] = "";
		}
		$temp_path_banniere = $this->upload_model->upload_temp_image('banniere');
		if (!empty($temp_path_banniere)) {
			$data["banniere"] = $this->upload_model->category_image_upload($temp_path_banniere, 1920, 368);
			$this->upload_model->delete_temp_image($temp_path_banniere);
		} else {
			$data["banniere"] = "";
		}
		$parent_id = $this->process_parent_id_input();
		$data["rank_category"] = $this->determine_category_rank($parent_id);
		if (!$this->db->insert('categories', $data)) {
			log_message('error', 'Erreur lors de l\'insertion dans la table categories.');
			return false;
		}
		$new_category_id = $this->db->insert_id(); 
		if (!empty($parent_id) && $parent_id[0] != 0) {
			foreach ($parent_id as $parent_id_value) {
				if ($parent_id_value != 0) {
					$relationship_data = [
						'categories_id' => $new_category_id,
						'category_parent_id' => $parent_id_value,
					];
					if (!$this->db->insert('category_relationships', $relationship_data)) {
						log_message('error', 'Erreur lors de l\'insertion dans la table category_relationships. Data : ' . json_encode($relationship_data));
					}
				}
			}
		}
		return true;
	}

	private function process_parent_id_input() {
		$parent_id = [];
		$counter = 1;
		$maxTries = 50;
		while ($counter <= $maxTries) {
			$current_parent_id = $this->input->post('parent_id' . $counter, true);
			if (!empty($current_parent_id)) {
				$parent_id[] = $current_parent_id;
			}
			$counter++;
		}
		if (empty($parent_id)) {
			$parent_id[] = 0;
		}
		return $parent_id;
	}

	private function determine_category_rank($parent_id) {
		if (empty($parent_id) || $parent_id[0] == 0) {
			return 1;
		}
		$max_rank = 1;
		$this->db->select('rank_category');
		$this->db->from('categories');
		$this->db->where_in('id', $parent_id);
		$query = $this->db->get();
		$parent_ranks = $query->result();
		foreach ($parent_ranks as $parent) {
			if ($parent->rank_category >= $max_rank) {
				$max_rank = $parent->rank_category + 1;
			}
		}
		return $max_rank;
	}

	//add category name
	public function add_category_name($category_id)
	{
		$category_id = clean_number($category_id);
		$data = array();
		foreach ($this->languages as $language) {
			$data["category_id"] = $category_id;
			$data["lang_id"] = $language->id;
			$data["name"] = $this->input->post('name_lang_' . $language->id, true);
			$this->db->insert('categories_lang', $data);
		}
	}

	//update slug
	public function update_slug($id){
		$id = clean_number($id);
		$category = $this->get_category($id);
		if (empty($category->slug) || $category->slug == "-") {
			$data = array(
				'slug' => $category->id
			);
			$this->db->where('id', $id);
			return $this->db->update('categories', $data);
		} else {
			if (!empty($this->check_category_slug($category->slug, $id))) {
				$data = array(
					'slug' => $category->slug . "-" . $category->id
				);

				$this->db->where('id', $id);
				return $this->db->update('categories', $data);
			}
		}
	}

	
	//update category
	public function update_category($id) {
		$id = clean_number($id);
		$data = $this->input_values();
		$item = $this->get_category($id);
		if (empty($data["slug"])) {
			$data["slug"] = str_slug($this->input->post('name_lang_' . $this->general_settings->site_lang, true));
		}
		$parent_id = $this->process_parent_id_input();
		$this->load->model('upload_model');
		$temp_path = $this->upload_model->upload_temp_image('file');
		if (!empty($temp_path)) {
			delete_file_from_server($item->image_1);
			delete_file_from_server($item->image_2);
			$data["image_1"] = $this->upload_model->category_image_upload($temp_path, 420, 312);
			$data["image_2"] = $this->upload_model->category_image_upload($temp_path, 440, 541);
			$this->upload_model->delete_temp_image($temp_path);
		} else {
			unset($data["image_1"]);
			unset($data["image_2"]);
		}
		$temp_path_banniere = $this->upload_model->upload_temp_image('banniere');
		if (!empty($temp_path_banniere)) {
			delete_file_from_server($item->banniere);
			$data["banniere"] = $this->upload_model->category_image_upload($temp_path_banniere, 1920, 368);
			$this->upload_model->delete_temp_image($temp_path_banniere);
		} else {
			unset($data["banniere"]);
		}
		$data["rank_category"] = $this->determine_category_rank($parent_id);
		$this->db->where('id', $id);
		if (!$this->db->update('categories', $data)) {
			log_message('error', 'Erreur lors de la mise à jour dans la table categories.');
			return false;
		}
		$this->db->where('categories_id', $id);
		$this->db->delete('category_relationships');
		if (!empty($parent_id) && $parent_id[0] != 0) {
			foreach ($parent_id as $parent_id_value) {
				if ($parent_id_value != 0) {
					$relationship_data = [
						'categories_id' => $id,
						'category_parent_id' => $parent_id_value,
					];
					if (!$this->db->insert('category_relationships', $relationship_data)) {
						log_message('error', 'Erreur lors de l\'insertion dans la table category_relationships. Data : ' . json_encode($relationship_data));
					}
				}
			}
		}
		return true;
	}

	//update category name
	public function update_category_name($category_id)
	{
		$category_id = clean_number($category_id);
		$data = array();
		foreach ($this->languages as $language) {
			$data["category_id"] = $category_id;
			$data["lang_id"] = $language->id;
			$data["name"] = $this->input->post('name_lang_' . $language->id, true);

			//check category name exists
			$this->db->where('category_id', $category_id);
			$this->db->where('lang_id', $language->id);
			$row = $this->db->get('categories_lang')->row();
			if (empty($row)) {
				$this->db->insert('categories_lang', $data);
			} else {
				$this->db->where('category_id', $category_id);
				$this->db->where('lang_id', $language->id);
				$this->db->update('categories_lang', $data);
			}
		}
	}

	//check category slug
	public function check_category_slug($slug, $id)
	{
		$id = clean_number($id);
		$this->db->where('slug', $slug);
		$this->db->where('id !=', $id);
		$query = $this->db->get('categories');
		return $query->row();
	}

	//get category
	public function get_category($id){
		$id = intval($id); // Convertit la chaîne en entier
		$this->db->where('id', $id);
		$query = $this->db->get('categories');
		return $query->row();
	}

	//get category id by slug
	public function get_category_id_by_slug($slug){
		$this->db->select('id');
		$this->db->where('slug', $slug);
		$query = $this->db->get('categories');
		return $query->row();
	}

	//get category joined c'est ici que ca dois foirer
	public function get_category_joined($id)
	{
		$id = clean_number($id);
		$this->db->join('categories_lang', 'categories_lang.category_id = categories.id');
		$this->db->select('categories.*, categories_lang.lang_id as lang_id, categories_lang.name as name, categories.parent_id as join_parent_id, (SELECT slug From categories WHERE id = join_parent_id) as parent_slug');
		$this->db->where('categories_lang.lang_id', $this->selected_lang->id);
		$this->db->where('categories.id', $id);
		$query = $this->db->get('categories');
		$row = $query->row();
		if (empty($row)) {
			$this->db->join('categories_lang', 'categories_lang.category_id = categories.id');
			$this->db->select('categories.*, categories_lang.lang_id as lang_id, categories_lang.name as name, categories.parent_id as join_parent_id, (SELECT slug From categories WHERE id = join_parent_id) as parent_slug');
			$this->db->where('categories.id', $id);
			$query = $this->db->get('categories');
			$row = $query->row();
		}
		return $row;
	}

	//get all categories
	public function get_categories_all()
	{
		$this->db->order_by('created_at', 'DESC');
		$query = $this->db->get('categories');
		return $query->result();
	}

	public function get_categories_in_Array() {
		$this->db->select('name, slug');
		$query = $this->db->get('categories');
		$categoriesArray = [];
		foreach ($query->result_array() as $row) {
			$categoriesArray[$row['name']] = $row['slug'];
		}
		return $categoriesArray;
	}
	

	//get all categories ordered by name
	public function get_categories_ordered_by_name()
	{
		$this->db->join('categories_lang', 'categories_lang.category_id = categories.id');
		$this->db->select('categories.*, categories_lang.lang_id as lang_id, categories_lang.name as name, categories.parent_id as join_parent_id, (SELECT slug From categories WHERE id = join_parent_id) as parent_slug');
		$this->db->where('categories_lang.lang_id', $this->selected_lang->id);
		$this->db->order_by('categories_lang.name');
		$query = $this->db->get('categories');
		return $query->result();
	}

	//get sitemap categories
	public function get_sitemap_categories()
	{
		$this->db->join('categories_lang', 'categories_lang.category_id = categories.id');
		$this->db->select('categories.*, categories_lang.lang_id as lang_id, categories_lang.name as name, categories.parent_id as join_parent_id, (SELECT slug From categories WHERE id = join_parent_id) as parent_slug');
		$this->db->where('categories.visibility', 1);
		$this->db->order_by('category_order');
		$query = $this->db->get('categories');
		return $query->result();
	}

	//get parent categories
	public function get_parent_categories_by_homepage_order()
	{
		$this->db->select('categories.*');
		$this->db->where('categories.visibility', 1);
		$this->db->where('category_relationships.category_parent_id IS NULL');
		$this->db->join('category_relationships', 'categories.id = category_relationships.categories_id', 'left');
		$this->db->group_by('categories.id'); // Pour éviter les doublons si une catégorie a plusieurs relations parentales
		$query = $this->db->get('categories');
		return $query->result();
	}

	//get parent categories
	public function get_parent_categories()
	{
		// Sélectionnez toutes les catégories avec une visibilité de 1 et sans parent
		$this->db->select('categories.*');
		$this->db->from('categories');
		$this->db->where('categories.visibility', 1);
		$this->db->where('category_relationships.category_parent_id IS NULL');
		$this->db->join('category_relationships', 'categories.id = category_relationships.categories_id', 'left');
		$this->db->group_by('categories.id'); // Pour éviter les doublons si une catégorie a plusieurs relations parentales
		$this->db->order_by('category_order');
		
		$query = $this->db->get();
		return $query->result();
	}

	//get all parent categories
	public function get_all_parent_categories(){
		$this->db->select('categories.*');
		$this->db->join('category_relationships', 'categories.id = category_relationships.categories_id', 'left');
		$this->db->where('category_relationships.category_parent_id IS NULL', null, false);
		$this->db->order_by('categories.category_order');
		$query = $this->db->get('categories');
		return $query->result();
	}

	public function get_all_parent_categories_id_by_id($category_id) {
		$parents = $this->get_direct_parent_categories($category_id);
		$all_parents = [];
	
		foreach ($parents as $parent_id) {
			array_unshift($all_parents, $parent_id);
			$grandparents = $this->get_all_parent_categories_id_by_id($parent_id);
			foreach ($grandparents as $grandparent_id) {
				array_unshift($all_parents, $grandparent_id);
			}
		}
	
		return array_unique($all_parents);
	}

	//get subcategories by parent id
	public function get_subcategories_by_parent_id($parent_id)
	{
		$parent_id = clean_number($parent_id);
		$this->db->select('*');
		$this->db->from('categories');
		$this->db->join('category_relationships', 'category_relationships.categories_id = categories.id');
		$this->db->where('category_relationships.category_parent_id', $parent_id);
		$this->db->order_by('category_order');
		$query = $this->db->get();
		return $query->result();
	}

	//get subcategories by parent id except one
	public function get_subcategories_by_parent_id_except_one($parent_id, $except_id)
	{
		$parent_id = clean_number($parent_id);
		$except_id = clean_number($except_id);
		$this->db->join('categories_lang', 'categories_lang.category_id = categories.id');
		$this->db->select('categories.*, categories_lang.lang_id as lang_id, categories_lang.name as name, categories.parent_id as join_parent_id, (SELECT slug From categories WHERE id = join_parent_id) as parent_slug');
		$this->db->where('categories_lang.lang_id', $this->selected_lang->id);
		$this->db->where('parent_id', $parent_id);
		$this->db->where('categories.id !=', $except_id);
		$this->db->where('categories.visibility', 1);
		$this->db->order_by('category_order');
		$query = $this->db->get('categories');
		return $query->result();
	}

	//get subcategories by parent id by lang
	public function get_subcategories_by_parent_id_by_lang($parent_id, $lang_id)
	{
		$parent_id = clean_number($parent_id);
		$lang_id = clean_number($lang_id);
		$this->db->join('categories_lang', 'categories_lang.category_id = categories.id');
		$this->db->select('categories.*, categories_lang.lang_id as lang_id, categories_lang.name as name, categories.parent_id as join_parent_id, (SELECT slug From categories WHERE id = join_parent_id) as parent_slug');
		$this->db->where('categories_lang.lang_id', $lang_id);
		$this->db->where('parent_id', $parent_id);
		$this->db->where('categories.visibility', 1);
		$this->db->order_by('category_order');
		$query = $this->db->get('categories');
		return $query->result();
	}

	//get category name by lang
	public function get_category_name_by_lang($category_id, $lang_id)
	{
		$category_id = clean_number($category_id);
		$category_name = "";
		$this->db->where('categories_lang.category_id', $category_id);
		$this->db->where('categories_lang.lang_id', $lang_id);
		$query = $this->db->get('categories_lang');
		$row = $query->row();
		if (!empty($row)) {
			$category_name = $row->name;
		} else {
			$this->db->where('categories_lang.category_id', $category_id);
			$query = $this->db->get('categories_lang');
			$row = $query->row();
			if (!empty($row)) {
				$category_name = $row->name;
			}
		}
		return $category_name;
	}

	//get category name by lang
	public function get_category_name($category_id)
	{
		$category_id = clean_number($category_id);
		$category_name = "";
		$this->db->select('name');
		$this->db->where('id', $category_id);
		$query = $this->db->get('categories');
		$row = $query->row();
		if (!empty($row)) {
			$category_name = $row->name;
		}
		echo '<pre>';
		var_dump($category_name);
		echo '</pre>';
		die();
		return $category_name;
	}

	//get category name by lang not completed
	public function get_category_name_by_lang_not_completed($category_id, $lang_id)
	{
		$category_id = clean_number($category_id);
		$category_name = "";
		$this->db->where('categories_lang.category_id', $category_id);
		$this->db->where('categories_lang.lang_id', $lang_id);
		$query = $this->db->get('categories_lang');
		$row = $query->row();
		if (!empty($row)) {
			$category_name = $row->name;
		}
		return $category_name;
	}

	//get category by slug
	public function get_category_by_slug($slug)
	{
		$this->db->select('*');
		$this->db->where('categories.slug', $slug);
		$this->db->where('categories.visibility', 1);
		$query = $this->db->get('categories');
		$row = $query->row();
		return $row;
	}

	public function get_category_by_name($name)
	{
		$this->db->select('*');
		$this->db->where('categories.name', $name);
		$query = $this->db->get('categories');
		$row = $query->row();
		return $row;
	}

	public function get_last_parent_by_category_id($category_id){
		$sql = "
			WITH RECURSIVE category_hierarchy AS (
				SELECT categories_id, category_parent_id
				FROM category_relationships
				WHERE categories_id = ?

				UNION ALL

				SELECT cr.categories_id, cr.category_parent_id
				FROM category_relationships cr
				INNER JOIN category_hierarchy ch ON cr.categories_id = ch.category_parent_id
			)

			-- Joindre la table categories pour récupérer le slug du dernier parent
			SELECT c.slug
			FROM category_hierarchy ch
			JOIN categories c ON c.id = ch.category_parent_id
			WHERE ch.category_parent_id NOT IN (SELECT categories_id FROM category_relationships)
			LIMIT 1
		";
		$query = $this->db->query($sql, array($category_id));
		$row = $query->row();

		return $row ? $row->slug : null;
	}

	//get featured categories
	public function get_featured_categories()
	{
		$this->db->join('categories_lang', 'categories_lang.category_id = categories.id');
		$this->db->select('categories.*, categories_lang.lang_id as lang_id, categories_lang.name as name, categories.parent_id as join_parent_id, (SELECT slug From categories WHERE id = join_parent_id) as parent_slug');
		$this->db->where('categories_lang.lang_id', $this->selected_lang->id);
		$this->db->where('show_on_homepage', 1);
		$this->db->where('categories.visibility', 1);
		$this->db->order_by('homepage_order');
		$query = $this->db->get('categories');
		return $query->result();
	}

	//get featured categories count
	public function get_featured_categories_count()
	{
		$this->db->join('categories_lang', 'categories_lang.category_id = categories.id');
		$this->db->select('categories.*, categories_lang.lang_id as lang_id, categories_lang.name as name, categories.parent_id as join_parent_id, (SELECT slug From categories WHERE id = join_parent_id) as parent_slug');
		$this->db->where('categories_lang.lang_id', $this->selected_lang->id);
		$this->db->where('show_on_homepage', 1);
		$this->db->where('categories.visibility', 1);
		$query = $this->db->get('categories');
		return $query->num_rows();
	}

	//get featured category
	public function get_featured_category($count)
	{
		$count = clean_number($count);
		$categories = $this->get_featured_categories();
		if (!empty($categories)) {
			$i = 1;
			foreach ($categories as $category) {
				if ($i == $count) {
					return $category;
					break;
				}
				$i++;
			}
		}
		return false;
	}

	//get categories json
	public function get_categories_json($lang_id)
	{
		$categories = $this->get_categories_all();
		$array = array();
		if (!empty($categories)) {
			foreach ($categories as $category) {
				$item = array(
					'id' => $category->id,
					'parent_id' => $category->parent_id,
					'name' => "",
				);
				$this->db->where('category_id', $category->id);
				$this->db->where('lang_id', $lang_id);
				$query = $this->db->get('categories_lang');
				$row = $query->row();
				if (empty($row)) {
					$this->db->where('category_id', $category->id);
					$this->db->where('lang_id', $this->general_settings->site_lang);
					$query = $this->db->get('categories_lang');
					$row = $query->row();
				}
				if (!empty($row)) {
					$item['name'] = $row->name;
				}
				array_push($array, $item);
			}
		}
		echo json_encode($array);
	}


	public function get_categories_parent($category_id) {
		// Initialiser le résultat final des chemins de parenté
		$final_paths = $this->explore_parent_paths($category_id, []);
		return $final_paths;
	}
	
	private function explore_parent_paths($category_id, $currentPath) {
		// Ajouter l'ID actuel au chemin
		array_unshift($currentPath, $category_id);
	
		// Obtenir les parents directs de la catégorie actuelle
		$parents = $this->get_direct_parent_categories($category_id);
	
		if (empty($parents)) {
			// Si aucun parent n'est trouvé, cela signifie que nous sommes à la racine
			return [$currentPath];
		} else {
			$allPaths = [];
			foreach ($parents as $parent_id) {
				// Pour chaque parent, explorer récursivement leurs chemins
				$parentPaths = $this->explore_parent_paths($parent_id, $currentPath);
				// Ajouter tous les chemins trouvés à la liste globale des chemins
				$allPaths = array_merge($allPaths, $parentPaths);
			}
			return $allPaths;
		}
	}
	
	private function get_direct_parent_categories($category_id) {
		$this->db->select('category_parent_id');
		$this->db->from('category_relationships');
		$this->db->where('categories_id', $category_id);
		$query = $this->db->get();
	
		$parents = [];
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				// Assurez-vous d'ajouter uniquement les identifiants valides
				if (!empty($row->category_parent_id) && $row->category_parent_id != 0) {
					$parents[] = $row->category_parent_id;
				}
			}
		}
		return $parents;
	}

	public function get_parent_categories_array_by_category_id($category_id){
		$array_categories = array();
		// Cette fonction est supposée retourner un tableau de chemins de parenté
		$categories_parent_paths = $this->get_categories_parent($category_id);

		foreach ($categories_parent_paths as $path) {
			$path_categories = [];
			foreach ($path as $parent_id) {
				$parent_category = $this->get_category($parent_id);
				if (!empty($parent_category)) {
					array_push($path_categories, $parent_category);
				}
			}
			array_push($array_categories, $path_categories);
		}

		// Ici, array_categories sera un tableau de tableaux, chaque sous-tableau contenant les objets catégorie d'un chemin de parenté unique
		return $array_categories;
	}

	//get parent categories ids array by category id
	public function get_parent_categories_ids_array_by_category_id($category_id)
	{
		$array_ids = array();
		$category = $this->get_category($category_id);
		if (!empty($category)) {
			array_push($array_ids, $category->id);
			for ($i = 0; $i < 50; $i++) {
				$parent = $this->get_category($category->parent_id);
				if (!empty($parent)) {
					array_push($array_ids, $parent->id);
					$category = $parent;
					if ($category->parent_id == 0) {
						break;
					}
				}
			}
		}
		return array_reverse($array_ids);
	}

	//get parent category tree ids string (All parent categories will be returned)
	public function get_parent_category_tree_ids_string($category_id)
	{
		$ids = $this->get_parent_categories_ids_array_by_category_id($category_id);
		if (!empty($ids)) {
			$ids = implode(", ", $ids);
			return $ids;
		}
		return false;
	}

	//get category tree ids array (All subcategories will be returned)
	public function get_category_tree_ids_array($parent_id)
	{
		$parent_id = clean_number($parent_id);
		$ids = array($parent_id);
		$query = $this->db->query("SELECT id FROM categories WHERE parent_id = " . $parent_id);
		foreach ($query->result() as $row) {
			$ids = array_merge($ids, $this->get_category_tree_ids_array($row->id));
		}
		return $ids;
	}

	//get category tree ids string (All subcategories will be returned)
	public function get_category_tree_ids_string($parent_id)
	{
		$ids = $this->get_category_tree_ids_array($parent_id);
		if (!empty($ids)) {
			$ids = implode(", ", $ids);
			return $ids;
		}
		return false;
	}

	//delete category name
	public function delete_category_name($category_id)
	{
		$category_id = clean_number($category_id);
		$this->db->where('category_id', $category_id);
		$query = $this->db->get('categories_lang');
		$results = $query->result();
		if (!empty($results)) {
			foreach ($results as $result) {
				$this->db->where('id', $result->id);
				$this->db->delete('categories_lang');
			}
		}
	}

	public function get_children_categories_by_category_id($id) {
		$this->db->select('*');
		$this->db->from('categories');
		$this->db->join('category_relationships', 'category_relationships.categories_id = categories.id');
		$this->db->where('category_relationships.category_parent_id', $id);
		$query = $this->db->get();
		return $query->result(); // Retourne toutes les lignes correspondantes
	}

	public function get_parent_categories_by_category_id($id) {
		$this->db->select('*');
		$this->db->from('categories');
		$this->db->join('category_relationships', 'category_relationships.category_parent_id = categories.id');
		$this->db->where('category_relationships.categories_id', $id);
		$query = $this->db->get();
		return $query->result(); // Retourne toutes les lignes correspondantes
	}

	public function get_category_by_id($id){
		$this->db->select('*');
		$this->db->from('categories');
		$this->db->where('id', $id);
		$query = $this->db->get();
		return $query->result();
	}
	
	//delete category
	public function delete_category($id)
	{
		$id = clean_number($id);
		$category = $this->get_category($id);

		if (!empty($category)) {
			//delete from s3
			if ($category->storage == "aws_s3") {
				$this->load->model("aws_model");
				if (!empty($category->image_1)) {
					$this->aws_model->delete_category_object($category->image_1);
				}
				if (!empty($category->image_2)) {
					$this->aws_model->delete_category_object($category->image_2);
				}
			} else {
				delete_file_from_server($category->image_1);
				delete_file_from_server($category->image_2);
			}
			//delete category name
			$this->delete_category_name($id);
			$this->db->where('id', $id);
			return $this->db->delete('categories');
		}
		return false;
	}
	
	public function get_categories_principale(){
		$this->db->select('id');
		$this->db->from('categories');
		$this->db->where('rank_category', 1);
		$query = $this->db->get();
		return array_map(function($row) {
			return $row->id;
		}, $query->result());
	}
}
