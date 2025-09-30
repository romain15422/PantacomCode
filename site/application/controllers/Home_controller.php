<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home_controller extends Home_Core_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->comment_limit = 6;
		$this->blog_paginate_per_page = 12;
		$this->product_paginate_per_page = 24;
		$this->promoted_products_limit = $this->general_settings->index_promoted_products_count;
		$this->load->model('Tile_model');
		$this->load->model('marquage_model');
		$this->load->model('critere_eco_model');
	}



	/**
	 * Index
	 */
	public function index()
	{
		return $this->products();
		// if (get_domain() == 'pantacom.fr' || get_domain() == 'preprod.pantacom.fr') {
		// if (!auth_check()) {
	  // 	$this->output->cache(60 * 60 * 24 * 365);
		// }
		// }

		// get_method();
		// $data['title'] = "PantaCom®️ | Site en Éco-conception pour vos Goodies";
		// $data['description'] = "PantaCom, des experts en objets de Communication Responsables pour les professionnels. Nos bureaux sont près de Nantes ! Spécialisé dans l'objet personnalisé, Made in France et Europe, PantaCom vous propose plus de 25 000 références. ";
		// $data['keywords'] = trans("products") . "," . $this->app_name;
		// $data['slug'] = 'home';
		//
		// $data["slider_items"] = $this->slider_model->get_slider_items();
		//
		// $data['text_index'] = $this->page_model->get_page('text-index');
		//
		// $link = lang_base_url();
		//
		// $data['banners'] = $this->landing_model->get_banners();
		// foreach($data['banners'] as &$banner) {
		// 	$products = [];
		// 	if(strlen($banner->products) > 0){
		// 		$products_ref = explode(', ', $banner->products);
		// 		$n = 0;
		// 		foreach($products_ref as $product_ref) {
		// 			if($n > 20) break;
		// 			$n++;
		// 			$products[] = $this->product_model->get_product_by_ref($product_ref);
		// 		}
		// 	}
		// 	$banner->products = $products;
		// }
		//
		// // $pagination = $this->paginate($link, $this->product_model->get_paginated_filtered_products_count(null), 51);
		// // $this->pagination->initialize(["num_links" => 4]);
		// $data['par_page'] = $this->input->get('par_page');
		// $data['link'] = $link;
		// // $data['latest_products'] = $this->product_model->get_paginated_filtered_products(null, 0);
		// // $data["categories"] = $this->category_model->get_parent_categories();
		//
		// // Elasticsearch
		// $elastic_res = $this->product_model->get_elastic_products(null, true);
		// $data['products'] = $elastic_res['products'];
		//
		//
		// $data["site_settings"] = get_site_settings();
		//
		//
		// // $data["pagination"] = $pagination;
		//
		// $this->load->view('partials/_header', $data);
		// $this->load->view('index', $data);
		// $this->load->view('partials/_footer');
		get_best_products();
	}

	public function pantequipe(){
		$page = $this->page_model->get_page('la-team');
		$data['page'] = $page;
		$data['title'] = $page->title;
		$data['description'] = $page->description;
		$data['keywords'] = $page->keywords;
		$data['slug'] = $page->slug;
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('pantequipe/pantequipe', $data);
		$this->load->view('partials/_footer');
	}

	public function rse(){
		$page = $this->page_model->get_page('notre-demarche-rse');
		$data['page'] = $page;
		$data['title'] = $page->title;
		$data['description'] = $page->description;
		$data['keywords'] = $page->keywords;
		$data['slug'] = $page->slug;
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('rse/rse', $data);
		$this->load->view('partials/_footer');
	}

	public function eshop(){
		$data['title'] = " Votre E-Shop | Pantacom";
		$data['description'] = "Votre E-Shop | Pantacom" . " - " . $this->app_name;
		$data['keywords'] = "Votre E-Shop | Pantacom, " . $this->app_name;
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('services/eshop', $data);
		$this->load->view('partials/_footer');
	}

	public function services(){
		$data['title'] = "Nos Services | Pantacom";
		$data['description'] = "Nos Services | Pantacom" . " - " . $this->app_name;
		$data['keywords'] = "Nos Services | Pantacom, " . $this->app_name;
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('services/presentation', $data);
		$this->load->view('partials/_footer');
	}

	public function manutention(){
		$data['title'] = "Logistique | Pantacom";
		$data['description'] = "Logistique | Pantacom" . " - " . $this->app_name;
		$data['keywords'] = "Logistique | Pantacom, " . $this->app_name;
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('services/logistique', $data);
		$this->load->view('partials/_footer');
	}

	public function missions(){
		$data['title'] = "Nos missions | Pantacom";
		$data['description'] = "Nos missions | Pantacom" . " - " . $this->app_name;
		$data['keywords'] = "Nos missions | Pantacom, " . $this->app_name;
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('services/mission', $data);
		$this->load->view('partials/_footer');
	}

	public function studio_graphique(){
		$data['title'] = "Studio Graphique | Pantacom";
		$data['description'] = "Studio Graphique | Pantacom" . " - " . $this->app_name;
		$data['keywords'] = "Studio Graphique | Pantacom, " . $this->app_name;
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('services/studio', $data);
		$this->load->view('partials/_footer');
	}

	public function expertises(){
		$data['title'] = "Nos Expertises | Pantacom";
		$data['description'] = "Nos Expertises | Pantacom" . " - " . $this->app_name;
		$data['keywords'] = "Nos Expertises | Pantacom, " . $this->app_name;
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('services/expertises', $data);
		$this->load->view('partials/_footer');
	}


	/**
	 * Coup de coeur
	 */
	public function coup_de_coeur()
	{
		// if (!auth_check()) {
		// 	$this->output->cache(60 * 60 * 24 * 365);
		// }


		$emails = [
			'romain@pantacom.fr',
			'elodie@pantacom.fr',
			'communication@pantacom.fr',
			'dounia@pantacom.fr',
			'graphiste@pantacom.fr',
			'danitza@pantacom.fr',
			'emmanuelle@pantacom.fr',
			'thomas@pantacom.fr',
			'compta@pantacom.fr',
			'adeline@pantacom.fr'
		];

		$page = $this->page_model->get_page('coup-de-coeur');
		$data['page'] = $page;

		$data['title'] = $page->title;
		$data['description'] = $page->description;
		$data['keywords'] = $page->keywords;
		$data['slug'] = 'coup-de-coeur';
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$data['users'] = [];
		foreach($emails as $email) {
			$user = $this->auth_model->get_user_by_email($email);
			$favorites = $this->product_model->get_user_favorited_products($user->id, 1, 0);

			$data['users'][] = [
				'profile' => $user,
				'favorite' => array_pop($favorites)
			];
		}
		$this->load->view('partials/_header', $data);
		$this->load->view('coup_de_coeur', $data);
		$this->load->view('partials/_footer');
	}

	/**
	 * Inspiration
	 */
	public function inspiration()
	{
		if (!auth_check()) {
			$this->output->cache(60 * 60 * 24 * 365);
		}

		$page = $this->page_model->get_page('sos-inspiration');
		$data['page'] = $page;


		$data['title'] = $page->title;
		$data['description'] = $page->description;
		$data['keywords'] = $page->keywords;
		$data['slug'] = 'inspiration';

		$emails = [
			'medical@pantacom.fr',
			'immobilier@pantacom.fr',
			'planete@pantacom.fr',
			'syndicat@pantacom.fr',
			'voyage@pantacom.fr',
			'industrie@pantacom.fr',
			'association@pantacom.fr',
			'artisan@pantacom.fr',
			'comiteentreprise@pantacom.fr',
			'hotellerie@pantacom.fr',
			'enseignement@pantacom.fr',
			'banque@pantacom.fr',
			'administration@pantacom.fr',
			'transport@pantacom.fr',
			'restauration@pantacom.fr',
			'vetementdetravail@pantacom.fr',
			'tertiaire@pantacom.fr',
			'agroalimentaire@pantacom.fr'
		];

		$data['users'] = [];
		foreach($emails as $email) {
			$data['users'][] = $this->auth_model->get_user_by_email($email);
		}
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('inspiration', $data);
		$this->load->view('partials/_footer');
	}


	/**
	 * Rappel
	 */
	public function rappel()
	{
		get_method();
		$data['title'] = "On vous rappelle";
		$data['description'] = "On vous rappelle" . " - " . $this->app_name;
		$data['keywords'] = "On vous rappelle" . "," . $this->app_name;
		$data['site_settings'] = get_site_settings();
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('rappel', $data);
		$this->load->view('partials/_footer');
	}

	/**
	 * Contact
	 */
	public function contact()
	{
		get_method();
		$data['site_settings'] = get_site_settings();

		$data['page_1'] = $this->page_model->get_page('contact');
		$data['page_2'] = $this->page_model->get_page('contact-2');

		$data['title'] = $data['page_1']->title;
		$data['description'] = $data['page_1']->description;
		$data['keywords'] = $data['page_1']->keywords;
		$data['slug'] = 'contact';

		// Elasticsearch
		if(strpos($this->agent->referrer(), 'contact') === false) {
			$this->load->helper('cookie');
			log_event(get_cookie('userId'), 'Contact', 'Page affichée');
		}
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('contact', $data);
		$this->load->view('partials/_footer');
	}

	/**
	 * Plan du site
	 */
	public function plan_du_site()
	{
		// $this->output->cache(60 * 60 * 24 * 365);
		$data['title'] = 'Plan du site';
		$data['description'] = $this->app_name;
		$data['keywords'] = $this->app_name;
		$data['site_settings'] = get_site_settings();
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('plan_du_site', $data);
		$this->load->view('partials/_footer');
	}

	/**
	 * Contact Page Post
	 */
	public function contact_post()
	{
		// Si le champ website est rempli, c'est probablement un bot spam, donc on ignore la requête
		if ($this->input->post('website5') !== '') {
			return $this->output->set_status_header(200);
		}
		post_method();
		//validate inputs
		// $this->form_validation->set_rules('name', 'Nom', 'required|xss_clean|max_length[200]');
		$this->form_validation->set_rules('email', trans("email_address"), 'required|xss_clean|max_length[200]');
		$this->form_validation->set_rules('message', trans("message"), 'required|xss_clean|max_length[5000]');

		if ($this->form_validation->run() === FALSE) {
			$this->session->set_flashdata('errors', validation_errors());
			$this->session->set_flashdata('form_data', $this->contact_model->input_values());
			$ref = $this->agent->referrer();
			if ($ref && $ref !== current_url()) {
				redirect($ref);
			} else {
				redirect('contact'); // fallback sûr
			}
		} else {
			if (!$this->recaptcha_verify_request()) {
				$this->session->set_flashdata('form_data', $this->contact_model->input_values());
				$this->session->set_flashdata('error', trans("msg_recaptcha"));
				$ref = $this->agent->referrer();
				if ($ref && $ref !== current_url()) {
					redirect($ref);
				} else {
					redirect('contact'); // fallback sûr
				}
			} else {

				// Attachment
				$this->load->model('upload_model');
				$file_paths = array();
				$file_names = array();
				if (!empty($_FILES)) {
					foreach ($_FILES as $key => $file) {
						if (strpos($key, 'file') === 0 && !empty($file['name'])) {
							$temp_path = $this->upload_model->upload_temp_image($key);
							if ($temp_path) {
								$file_paths[] = $temp_path;
								$file_names[] = $file['name'];
							}
						}
					}
					// Stocker les chemins des fichiers dans la session pour utilisation ultérieure
					$this->session->set_userdata('mds_pj', ['paths' => $file_paths, 'names' => $file_names]);
				}

				if ($this->contact_model->add_contact_message()) {
					$this->session->set_flashdata('success', trans("msg_contact_success"));

					// Elasticsearch
					$this->load->helper('cookie');
					log_event(get_cookie('userId'), 'Contact', 'Demande envoyée');

					$ref = $this->agent->referrer();
					if ($ref && $ref !== current_url()) {
						redirect($ref);
					} else {
						redirect('contact'); // fallback sûr
					}
				} else {
					$this->session->set_flashdata('form_data', $this->contact_model->input_values());
					$this->session->set_flashdata('error', trans("msg_contact_error"));
					$ref = $this->agent->referrer();
					if ($ref && $ref !== current_url()) {
						redirect($ref);
					} else {
						redirect('contact'); // fallback sûr
					}
				}
			}
		}
	}

	/**
	 * Dynamic Page by Name Slug
	 */
	public function any($slug, $customfield = null){
		$this->load->helper('url');
		get_method();
		$slug = decode_slug($slug);
		
		//index page
		if (empty($slug)) {
			redirect(lang_base_url());
		}

		$data['page'] = $this->page_model->get_page($slug);
		$data['site_settings'] = get_site_settings();
		
		//if exists
		if (!empty($data['page'])) {
			if ($data['page']->visibility == 0) {
				$this->error_404();
			} else {
				$data['title'] = $data['page']->title;
				$data['description'] = $data['page']->description;
				$data['keywords'] = $data['page']->keywords;
				$data['slug'] = $data['page']->slug;
				$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
				$this->load->view('partials/_header', $data);
				$this->load->view('page', $data);
				$this->load->view('partials/_footer');
			}
		} else {
			//check category
			$category = $this->category_model->get_category_by_slug($slug);
			if (!empty($category)) {
				$this->category($category, $customfield);
			} else {
				if ($this->session->userdata('reset_breadcrumb')) {
					$this->session->unset_userdata('reset_breadcrumb');
					$previousUrl = null;
					$this->product($slug, $previousUrl);
				}else{
					$previousUrl = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : null;
					$this->product($slug, $previousUrl);
				}
			}
		}
	}

	/**
	 * Redirection des pages product qui viennent de la modal de recherche pour modifier le breadcrumb
	 */
	public function product_to_research($slug){
		$this->session->set_userdata('reset_breadcrumb', true);
		redirect(base_url($slug), 'auto', 301);
	}


	/**
	 * Landing Pages
	 */
	public function landing($slug)
	{
		get_method();
		if(empty($slug)) {
			$this->load->helper('url');
			$current_uri = uri_string();
			$slug = basename($current_uri);
		}

		$slug = decode_slug($slug);
		//index page
		$data['slug'] = $slug;
		$data['landing'] = $this->landing_model->get_landing($slug);
		if(empty($data['landing'])){
			$this->error_404();
			return;
		}
		$data['site_settings'] = get_site_settings();
		$slugOfLanding = $data['landing']->slug;
		$data['banniere'] = $this->landing_model->RandomBanniere();
		$data['logo'] = $this->landing_model->trouverImageParSlug($slug);
		
		if (!empty($data['landing'])) {
			if ($data['landing']->visibility == 0) {
				$this->error_404();
			} else {
				$data['title'] = $data['landing']->title;
				$data['description'] = $data['landing']->description;
				$data['keywords'] = $data['landing']->keywords;
				$data['products'] = $this->product_model->get_product_by_landing_id($data["landing"]->id);
				$data['products_categories'] = $this->product_model->getCategoriesByLandingId($data["landing"]->id);
				$data['categories_principal'] = $this->category_model->get_categories_principale();
				$data['show_og_tags'] = true;
				$data['og_title'] = $data['landing']->title;
				$description_text = trim(html_escape(strip_tags($data['landing']->description)));
				$data['og_description'] = character_limiter($description_text, 200, "");
				$data['og_type'] = "article";
				$data['og_url'] = lang_base_url() . 'lp/' . $data['landing']->cluster . '/' . $data['landing']->slug;
				if(count($data['products']) > 0) {
					$data['og_image'] = get_product_image($this->product_model->get_rfrence_pantacom_by_product_id($data['products'][0]), 'image_sharing');
					$data['og_published_time'] = '';
					$data['og_modified_time'] = '';
				} else {
					$data['og_image'] = '';
					$data['og_published_time'] = '';
					$data['og_modified_time'] = '';
				}
				$data['og_width'] = "750";
				$data['og_height'] = "500";
				$data['og_creator'] = "Pantacom";
				$data['og_author'] = "";
				$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
				$this->load->view('partials/_header', $data);
				$this->load->view('landing', $data);
				$this->load->view('partials/_footer');
			}
		}
	}

	public function get_more_products(){
		$productIds = $this->input->get('products');
        $products = $this->product_model->get_product_detail_by_list_id($productIds);
        $html = '';
        foreach ($products as $product) {
            $html .= '<div class="col-6 col-sm-6 col-md-4 col-lg-3 col-product">';
            $html .= $this->load->view('product/_product_item', ['product' => (object) $product, 'promoted_badge' => true], TRUE);
            $html .= '</div>';
        }
        echo $html;
    }

	/**
	 * Category
	 */
	public function category($category, $customfield = null){
		if (empty($category)) {
			redirect($this->agent->referrer());
		}
		if (!empty($customfield)) {
			$data['customfield'] = decode_slug($customfield);
		}
		if (!$this->session->userdata('nbPageCategory') || !$this->session->userdata('categoryPage') || $this->session->userdata('categoryPage') != $category->id) {
            $this->session->set_userdata('nbPageCategory', 1);
			$this->session->set_userdata('categoryPage', $category->id);
			$this->session->set_userdata('categoryPageReload', 'false');
		}else{
			$this->session->set_userdata('categoryPageReload', 'true');
		}
		$data["category"] = $category;
		$data['title'] = !empty($data["category"]->title_meta_tag) ? $data["category"]->title_meta_tag : $data["category"]->name;
		$data['description'] = $data["category"]->description;
		$data['keywords'] = $data["category"]->keywords;
		$data["parent"] = $this->category_model->get_parent_categories_array_by_category_id($category->id);
		$data["categories"] = $this->category_model->get_subcategories_by_parent_id($data["category"]->id);
		if (empty($data["categories"])) {
			$data["categories"] = $this->category_model->get_subcategories_by_parent_id($data["category"]->parent_id);
		}
		$data['children_categories'] = $this->category_model->get_children_categories_by_category_id($data["category"]->id);
		// Elasticsearch
		// $random = empty($_GET) ? true : false;
		$elastic_res = $this->product_model->get_all_elastic_products_by_category($data["category"]->id); //, $random);
		$data['products'] = $elastic_res['products'];
		$data['buckets'] = $elastic_res['buckets'];
		$data['category_buckets'] = $elastic_res['category_buckets'];
		$data["site_settings"] = get_site_settings();
		$data['show_location_filter'] = false;
		if ($data["category"]->parent_id == 0) {
			$data["parent_category"] = null;
		} else {
			$data["parent_category"] = $this->category_model->get_category_joined($data["category"]->parent_id);
		}
		$data['landings'] = $this->landing_model->get_landings_all();
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('product/products', $data);
		$this->load->view('partials/_footer');
	}


	/**
	 * Products
	 */
	public function products(){
		get_method();
		$data['title'] = 'Pantacom | Textiles & Goodies Publicitaires | Éco-responsable';
		$data['description'] = 'Vous recherchez des objets publicitaires et goodies à Nantes axé sur des produits éco-responsables ? Pantacom est votre solution ! Professionnel et soucieux d’une bonne collaboration, nous sommes là pour vous.';
		$data['keywords'] = trans("products") . "," . $this->app_name;
		$data['fabrication'] = empty($this->input->get('fabrication')) ? false : $this->input->get('fabrication');

		// From Home
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$data["slider_items"] = $this->slider_model->get_slider_items();
		$data['text_index'] = $this->page_model->get_page('text-index');
		$data['banners'] = $this->landing_model->get_banners();
		$data["topWeekProducts"] = $this->product_model->get_topWeekProducts();
		foreach($data['banners'] as &$banner) {
			$products = [];
			if(strlen($banner->products) > 0){
				$products_ref = explode(', ', $banner->products);
				$n = 0;
				foreach($products_ref as $product_ref) {
					if($n > 20) break;
					$n++;
					$products[] = $this->product_model->get_product_by_ref($product_ref);
				}
			}
			$banner->products = $products;
		}
		// End From Home

		if($data['fabrication']) {
			$page = $this->page_model->get_page($data['fabrication']);
			$data['page'] = $page;
			$data['title'] = $page->title;
			$data['description'] = $page->description;
			$data['keywords'] = $page->keywords;
		}

		// Elasticsearch
		$random = empty($this->input->get('search')) ? true : false;
		$data['elastic_res'] = $this->product_model->get_elastic_products(null, $random);
		$data['products'] = $data['elastic_res']['products'];
		$data['buckets'] = $data['elastic_res']['buckets'];
		$data["categories"] = $this->category_model->get_parent_categories();
		$data["site_settings"] = get_site_settings();
		$data['show_location_filter'] = false;
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$first_products_id = [];
		foreach ($data['elastic_res']['products'] as $product) {
			if (isset($product['_source']['product_id'])) {
				$first_products_id[] = $product['_source']['product_id'];
			}
		}
		$data['firsts_products_id'] = $first_products_id;
		$this->load->view('partials/_header', $data);
		$this->load->view('product/products', $data);
		$this->load->view('partials/_footer');
	}

	public function categories(){
		return $this->products();
	}

	public function products_scroll(){
		$product_ponderation = $this->input->get('category_ponderation', true);
		$first_products_id = $this->input->get('first_products_id', true);
		$product_ponderation = !empty($product_ponderation) ? $product_ponderation : null;
		$category_id = $this->input->get('category_id', true);
		$category_id = !empty($category_id) ? $category_id : null;
		if($category_id == 'null') {
			$elastic_res = $this->product_model->get_elastic_products($category_id, true, $product_ponderation, $first_products_id);
		} else {
			$elastic_res = $this->product_model->get_all_elastic_products_by_category($category_id);
			$nb_page = $this->session->userdata('nbPageCategory');
			$new_nb_page = $nb_page + 1;
			$this->session->set_userdata('nbPageCategory', $new_nb_page);
		}
		$data['products'] = $elastic_res['products'];
		$data['buckets'] = $elastic_res['buckets'];
		$this->load->view('product/products-scroll', $data);
	}


	/**
	 * Ajax Products
	 */
	public function products_ajax()
	{
		get_method();
		// $data['title'] = 'Catalogue des produits Pantacom';
		// $data['description'] = trans("products") . " - " . $this->app_name;
		// $data['keywords'] = trans("products") . "," . $this->app_name;
		$data['fabrication'] = empty($this->input->get('fabrication')) ? false : $this->input->get('fabrication');

		$data['landings'] = $this->landing_model->get_landings_all();



		// $data['products'] = $this->product_model->get_paginated_filtered_products(null, 20, 0);
		// $data['count'] = $this->product_model->get_paginated_filtered_products_count(null);

		// Elasticsearch
		if($this->input->get('search')) {
			$elastic_res = $this->product_model->get_elastic_products(null);
		} else {
			$elastic_res = $this->product_model->get_elastic_products(null, true);
		}

		$data['products'] = $elastic_res['products'];
		$data['buckets'] = $elastic_res['buckets'];
		$data['count'] = $elastic_res['count'];

		$data['category_suggests'] = $elastic_res['category_buckets'];

		$data["categories"] = $this->category_model->get_parent_categories();
		$data["site_settings"] = get_site_settings();
		$data['show_location_filter'] = false;

		$data['query'] = $_SERVER['REQUEST_URI'];

		$data['search'] = $this->input->get('search');

		$this->load->view('product/products_ajax', $data);

	}


	public function products_ajax_scroll()
	{
		get_method();
		$offset = $this->input->get('offset');
		$offset = (int) $offset * 51;

		// Elasticsearch
		if($this->input->get('search')) {
			$elastic_res = $this->product_model->get_elastic_products(null);
		} else {
			$elastic_res = $this->product_model->get_elastic_products(null, true);
		}
		$data['products'] = $elastic_res['products'];
		$data['buckets'] = $elastic_res['buckets'];

		// $data['products'] = $this->product_model->get_paginated_filtered_products(null, 20, $offset);
		$this->load->view('product/products_ajax_scroll', $data);
	}

	public function category_ajax_scroll()
	{
		get_method();
		$slug = $this->input->get('slug');
		$offset = $this->input->get('offset');
		$offset = (int) $offset * 20;
		$category = $this->category_model->get_category_by_slug($slug);
		$data['products'] = $this->product_model->get_paginated_filtered_products($category->id, 20, $offset);
		$this->load->view('product/products_ajax_scroll', $data);
	}



	/**
	 * Category
	 */
	public function category_ajax()
	{

		// if (empty($category)) {
		// 	redirect($this->agent->referrer());
		// }

		get_method();
		$slug = $this->input->get('slug');
		$slug = decode_slug($slug);
		//index page
		if (empty($slug)) {
			redirect(lang_base_url());
		}

		$category = $this->category_model->get_category_by_slug($slug);


		$data["category"] = $category;
		$data['title'] = !empty($data["category"]->title_meta_tag) ? $data["category"]->title_meta_tag : $data["category"]->name;
		$data['description'] = $data["category"]->description;
		$data['keywords'] = $data["category"]->keywords;

		$data["parent"] = $this->category_model->get_parent_categories_array_by_category_id($category->id);

		$data["categories"] = $this->category_model->get_subcategories_by_parent_id($data["category"]->id);
		if (empty($data["categories"])) {
			$data["categories"] = $this->category_model->get_subcategories_by_parent_id($data["category"]->parent_id);
		}


		// $data['products'] = $this->product_model->get_paginated_filtered_products($data["category"]->id, 20, 0);

		// Elasticsearch
		$elastic_res = $this->product_model->get_elastic_products($data["category"]->id);
		$data['products'] = $elastic_res['products'];
		$data['buckets'] = $elastic_res['buckets'];
		$data["site_settings"] = get_site_settings();
		$data['show_location_filter'] = false;

		if ($data["category"]->parent_id == 0) {
			$data["parent_category"] = null;
		} else {
			$data["parent_category"] = $this->category_model->get_category_joined($data["category"]->parent_id);
		}
		$data['count'] = $this->product_model->get_paginated_filtered_products_count($data["category"]->id);
		$data['query'] = $_SERVER['REQUEST_URI'];
		$data['landings'] = $this->landing_model->get_landings_all();
		$this->load->view('product/products_ajax', $data);
	}

	
	/**
	 * SubCategory
	 */
	public function subcategory($parent_slug, $slug, $customfield = null)
	{
		get_method();
		$slug = decode_slug($slug);
		$category = $this->category_model->get_category_by_slug($slug);
		if (!empty($category)) {
			$this->category($category, $customfield);
		} else {
			$this->error_404();
		}
	}

	public function extract_video_id($url) {

		// Determine the source platform of the video.
		if (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false) {
			
			// Your YouTube matching code...
			$pattern =
				'%(?:https?://)?' .    # Optional URL scheme. Either http or https.
				'(?:www\.)?' .         # Optional www subdomain.
				'(?:' .                # Group host alternatives.
				'youtube\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)?/?\?v=|v/?)|' . # http://www.youtube.com
				'youtube\.com/shorts/|' .  # http://www.youtube.com/shorts/
				'youtu\.be/)' .        # http://www.youtu.be
				'([^"&?/\s]{11})' .    # 11 characters as video id.
				'(?:\?feature=[a-z_]+)?' .   # Optional feature param followed by video id.
				'(?:\?t=[0-9]+s)?' .   # Optional time param followed by video id.
				'(?:\?t=[0-9]+)?' .    # Optional time param followed by video id.
				'%xi';
			preg_match($pattern, $url, $matches);
			return isset($matches[1]) ? $matches[1] : null;
			
		} elseif (strpos($url, 'vimeo.com') !== false) {
			
			// Your Vimeo matching code...
			$pattern = 
				'%(?:https?://)?' .    # Optional URL scheme. Either http or https.
				'(?:www\.)?' .         # Optional www subdomain.
				'(?:player\.)?' .      # Optional player subdomain.
				'vimeo\.com/(?:video/)?' .   # http://vimeo.com/ or http://player.vimeo.com/
				'(\d+)' .   # Numeric video id.
				'%xi';
			preg_match($pattern, $url, $matches);
			return isset($matches[1]) ? $matches[1] : null;
	
		} else {
			
			// URL doesn't contain either YouTube or Vimeo domain.
			return null;
		}
	}

	function extract_video_source($url) {
		// Vérifie si "youtube.com" ou "youtu.be" est dans l'URL.
		if (strpos($url, 'youtube.com') !== false || strpos($url, 'youtu.be') !== false) {
			return 'youtube';
		}
		// Vérifie si "vimeo.com" est dans l'URL.
		elseif (strpos($url, 'vimeo.com') !== false) {
			return 'vimeo';
		}
		// Si aucune correspondance n'est trouvée, retourne null.
		else {
			return null;
		}
	}
	
	/**
	 * Product
	 */
	public function product($slug, $parentCategoryUrl = null)
	{
		get_method();
		$slug = decode_slug($slug);
		$this->review_limit = 5;
		$this->comment_limit = 5;

		$data["product"] = $this->product_model->get_product_by_slug($slug);
		if (empty($data['product'])) {
			$this->error_404();
		} else {
			if ($data['product']->status == 0 || $data['product']->visibility == 0) {
				if (!auth_check()) {
					redirect(lang_base_url());
				}
				if ($data['product']->user_id != user()->id && user()->role != "admin") {
					redirect(lang_base_url());
				}
			}
			$data["criteres_eco"] = [];
			foreach (explode(';', $data["product"]->critere_eco_id) as $critere_eco_id) {
				$data["criteres_eco"][] = $this->critere_eco_model->get_critere_eco_by_id($critere_eco_id);
			}
			//images
			$data["product_images"] = $this->file_model->get_product_images($data["product"]->x_studio_rfrence_pantacom);
			$data["product_gif"] = $this->file_model->get_product_gif($data["product"]->x_studio_rfrence_pantacom);
			//marque fournisseur
			$data["marque_fournisseur"] = $this->product_model->get_marque_fournisseur_by_product_id($data["product"]->id);
			// Colors
			$data["product_colors"] = empty($data["product"]->colors) ? [] : explode(';', $data["product"]->colors);

			$data["product_colors_encre"] = empty($data["product"]->colors_encre) ? [] : explode(';', $data["product"]->colors_encre);


			//related products
			$key = "crelated_produts_" . $data["product"]->id;
			$data["related_products"] = get_cached_data($key);
			if (empty($data["related_products"])) {
				$data["related_products"] = $this->product_model->get_related_products($data["product"]);
				set_cache_data($key, $data["related_products"]);
			}
			$data["user"] = $this->auth_model->get_user($data["product"]->user_id);
			
			//user products
			$key = 'more_products_by_user_' . $data["user"]->id . 'cache';
			$data['user_products'] = get_cached_data($key);
			if (empty($data['user_products'])) {
				$data["user_products"] = $this->product_model->get_user_products($data["user"]->slug, 3, $data["product"]->id);
				set_cache_data($key, $data['user_products']);
			}

			$custom_fields = $this->field_model->get_product_custom_fields($data["product"]->id);
			$ret_custom = [];
			foreach($custom_fields as $custom) {
				$ret_custom[$custom->product_filter_key][] = $custom->field_value;
			}

			$data["custom_fields"] = $ret_custom;

			$data["half_width_product_variations"] = $this->variation_model->get_half_width_product_variations($data["product"]->id, $this->selected_lang->id);
			$data["full_width_product_variations"] = $this->variation_model->get_full_width_product_variations($data["product"]->id, $this->selected_lang->id);

			$data["video"] = $this->product_model->get_video_by_rfrence_web($data["product"]->x_studio_rfrence_web);
			if(!empty($data["video"])){
				$data['video'][1] = $this->extract_video_source($data['video'][0]->url_video);
				$data['video'][0]->url_video = $this->extract_video_id($data['video'][0]->url_video);
			}
			$data["audio"] = $this->file_model->get_product_audio($data["product"]->id);

			$data["digital_sale"] = null;
			if ($data["product"]->product_type == 'digital' && $this->auth_check) {
				$data["digital_sale"] = get_digital_sale_by_buyer_id($this->auth_user->id, $data["product"]->id);
			}

			//og tags
			$description_text = $data['product']->x_studio_seo_meta;
			$data['show_og_tags'] = true;
			$data['og_title'] = $data['product']->title;
			$description_text = trim(html_escape(strip_tags($description_text)));
			$data['og_description'] = character_limiter($description_text, 200, "");
			$data['og_type'] = "article";
			$data['og_url'] = lang_base_url() . $data['product']->slug;
			$data['og_image'] = get_product_image($data['product']->x_studio_rfrence_pantacom, 'image_sharing');
			$data['og_width'] = "750";
			$data['og_height'] = "500";
			if (!empty($data['user'])) {
				$data['og_creator'] = $data['user']->username;
				$data['og_author'] = $data['user']->username;
			} else {
				$data['og_creator'] = "";
				$data['og_author'] = "";
			}
			$data['og_published_time'] = $data['product']->created_at;
			$data['og_modified_time'] = $data['product']->created_at;

			$data['title'] = empty($data['product']->x_studio_seo_title) ? $data['product']->title : $data['product']->x_studio_seo_title;
			$data['description'] = $description_text;
			$data['keywords'] = empty($data['product']->x_studio_seo_meta) ? generate_product_keywords($data['product']->title) : $data['product']->x_studio_seo_meta;
			$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
			$data['fournisseur'] = $this->product_model->get_fournisseur_by_product_id($data["product"]->id);
			$data['certifications'] = $this->product_model->get_certification_by_product_id($data["product"]->id);
			$data['fabs'] = $this->product_model->get_product_fabs($data["product"]->id);
			$data['marquages_product'] = $this->marquage_model->get_marquages_by_product_slug($slug);
			$data['criteres_eco_category'] = $this->critere_eco_model->get_critere_eco_categories_in_Array();
			$data['criteres_eco_product'] = $this->critere_eco_model->get_criteres_eco_by_product_slug($slug);
			$allCategoryArray = $this->category_model->get_categories_in_Array();
			$allLandings = $this->landing_model->get_all_landings_in_Array();
			$data['matchingParts'] = [];
			$categoryMatches = [];
			$data['landingCluster'] = '';
			$landingMatches = [];
			$data['isLanding'] = false;
			if ($parentCategoryUrl != null) {
				$path = parse_url($parentCategoryUrl, PHP_URL_PATH);
				$path = ltrim($path, '/');
				$urlParts = explode('/', $path);
				foreach ($urlParts as $part) {
					if (in_array($part, $allCategoryArray)) {
						$categoryMatches[array_search($part, $allCategoryArray)] = $part;
					}
					else if (in_array($part, $allLandings)) {
						$landingMatches[array_search($part, $allLandings)] = $part;
						$data['isLanding'] = true;
						$landing = $this->landing_model->get_landing($part);
						$data['landingCluster'] = $landing->cluster;
					}
					else if ($part == 'lp'){
						continue;
					}
					else {
						break;
					}
				}
				if (!empty($categoryMatches)) {
					$data['matchingParts'] = $categoryMatches;
				} else if (!empty($landingMatches)) {
					$data['matchingParts'] = $landingMatches;

				} else {
					$data['matchingParts'] = null;
				}
			}
			$this->product_model->up_click_count($data["product"]->id);
			$productCategories = $this->product_model->get_categoriesId_by_productId($data["product"]->id);
			$firstCat = reset($productCategories);
			$lastCatId = intval($firstCat);
			if(!empty($categoryMatches)){
				$lastElement = end($categoryMatches);
				$category_id = $this->category_model->get_category_id_by_slug($lastElement);
				$data["category"] = $this->category_model->get_category($category_id->id);
			}
			else{
				$data["category"] = $this->category_model->get_category($lastCatId);
				$all_parent_categories_ids = $this->category_model->get_all_parent_categories_id_by_id($data["category"]->id);
				$data['parent_category'] = [];
				foreach ($all_parent_categories_ids as $parent_id) {
					$parent_category = $this->category_model->get_category($parent_id);
					if ($parent_category) {
						$data['parent_category'][] = $parent_category;
					}
				}
				$data['parent_category'][] = $data["category"];
			}
			$this->load->view('partials/_header', $data);
			$this->load->view('product/details/product', $data);
			$this->load->view('partials/_footer');
		}
	}

	/**
	 * Load More Promoted Products
	 */
	public function load_more_promoted_products()
	{
		$data["limit"] = $this->input->post("limit", true);
		$data["new_limit"] = $data["limit"] + $this->promoted_products_limit;
		$data["promoted_products"] = $this->product_model->get_promoted_products();
		$this->load->view('product/_promoted_product_item_response', $data);
	}

	/**
	 * Search
	 */
	public function search()
	{
		get_method();
		$search = trim($this->input->get('search', TRUE));
		$search_type = $this->input->get('search_type', TRUE);
		$search = remove_special_characters($search);

		if (empty($search)) {
			redirect(lang_base_url());
		}

		if ($search_type == 'product') {
			redirect(lang_base_url() . 'products?search=' . $search);
		} else {
			redirect(lang_base_url() . 'members?search=' . $search);
		}
	}

	/**
	 * Members
	 */
	public function members()
	{
		get_method();
		$search = trim($this->input->get('search', TRUE));
		$search = remove_special_characters($search);

		if (empty($search)) {
			redirect(lang_base_url());
		}

		$data["members"] = $this->profile_model->search_members($search);

		$data['title'] = $search . " - " . trans("members");
		$data['description'] = $search . " - " . trans("members") . " - " . $this->app_name;
		$data['keywords'] = $search . ", " . trans("members") . "," . $this->app_name;

		$data['filter_search'] = $this->input->get("search");
		$data['search_type'] = "member";
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('members', $data);
		$this->load->view('partials/_footer');
	}



	/*
	*-------------------------------------------------------------------------------------------------
	* BLOG PAGES
	*-------------------------------------------------------------------------------------------------
	*/

	/**
	 * Blog
	 */
	public function blog()
	{
		// $this->output->cache(60 * 60 * 24 * 365);
		get_method();
		$page = $this->page_model->get_page('blog');
		if ($page && is_object($page)) {
			$data['title'] = $page->title;
			// $data['titre'] = $page->titre;
			$data['description'] = $page->description;
			$data['keywords'] = $page->keywords;
			$data['slug'] = 'blog';

			$data["active_category"] = "all";
			$key = "blog_posts_count_lang_" . $this->selected_lang->id;
			$blog_posts_count = get_cached_data($key);
			if (empty($blog_posts_count)) {
				$blog_posts_count = $this->blog_model->get_posts_count();
				set_cache_data($key, $blog_posts_count);
			}
			$data['site_settings'] = get_site_settings();
			//set pagination
			$pagination = $this->paginate(lang_base_url() . 'blog', $blog_posts_count, $this->blog_paginate_per_page);
			$key = 'blog_posts_lang_' . $this->selected_lang->id . '_page_' . $pagination['current_page'];
			$data['posts'] = get_cached_data($key);
			if (empty($data['posts'])) {
				$data['posts'] = $this->blog_model->get_paginated_posts($pagination['per_page'], $pagination['offset']);
				set_cache_data($key, $data['posts']);
			}
			$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
			$this->load->view('partials/_header', $data);
			$this->load->view('blog/index', $data);
			$this->load->view('partials/_footer');
		}else{
			$this->error_404();
		}
	}

	/**
	 * Blog Category
	 */
	public function blog_category($slug)
	{
		get_method();
		$slug = decode_slug($slug);
		$data["category"] = $this->blog_category_model->get_category_by_slug($slug);

		if (empty($data["category"])) {
			redirect(lang_base_url() . "blog");
		}

		$data['title'] = $data["category"]->name;
		$data['description'] = $data["category"]->description;
		$data['keywords'] = $data["category"]->keywords;
		$data['slug'] = 'blog';
		$data["active_category"] = $slug;
		$data['site_settings'] = get_site_settings();
		$key = "blog_category_" . $data["category"]->id . "_posts_count_lang_" . $this->selected_lang->id;
		$blog_posts_count = get_cached_data($key);
		if (empty($blog_posts_count)) {
			$blog_posts_count = count($this->blog_model->get_posts_by_category($data["category"]->id));
			set_cache_data($key, $blog_posts_count);
		}

		//set pagination
		$pagination = $this->paginate(lang_base_url() . 'blog/' . $data["category"]->slug, $blog_posts_count, $this->blog_paginate_per_page);
		$key = 'blog_category_' . $data["category"]->id . 'posts_lang_' . $this->selected_lang->id . '_page_' . $pagination['current_page'];
		$data['posts'] = get_cached_data($key);
		if (empty($data['posts'])) {
			$data['posts'] = $this->blog_model->get_paginated_category_posts($pagination['per_page'], $pagination['offset'], $data["category"]->id);
			set_cache_data($key, $data['posts']);
		}
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('blog/index', $data);
		$this->load->view('partials/_footer');
	}

	/**
	 * Tag
	 */
	public function tag($slug)
	{
		get_method();
		$slug = decode_slug($slug);
		$data['tag'] = $this->tag_model->get_post_tag($slug);

		if (empty($data['tag'])) {
			redirect(lang_base_url() . "blog");
		}
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$data['title'] = $data['tag']->tag;
		$data['description'] = trans("tag") . ": " . $data['tag']->tag . " - " . $this->app_name;
		$data['keywords'] = trans("tag") . "," . $data['tag']->tag . "," . $this->app_name;
		$data['slug'] = 'blog';
		//get paginated posts
		$pagination = $this->paginate(lang_base_url() . 'blog/tag/' . $data['tag']->tag_slug, $this->blog_model->get_paginated_tag_posts_count($data['tag']->tag_slug), $this->blog_paginate_per_page);
		$data['posts'] = $this->blog_model->get_paginated_tag_posts($pagination['per_page'], $pagination['offset'], $data['tag']->tag_slug);
		$data['site_settings'] = get_site_settings();
		$this->load->view('partials/_header', $data);
		$this->load->view('blog/tag', $data);
		$this->load->view('partials/_footer');
	}

	/**
	 * Post
	 */
	public function post($category_slug, $slug)
	{
		get_method();
		$slug = decode_slug($slug);
		$data["post"] = $this->blog_model->get_post_by_slug($slug);

		if (empty($data["post"])) {
			redirect(lang_base_url() . "blog");
		}

		$data['title'] = $data["post"]->title;
		$data['titre'] = $data["post"]->titre;
		$data['description'] = $data["post"]->summary;
		$data['keywords'] = $data["post"]->keywords;
		$data['slug'] = 'blog';

		$data['related_posts'] = $this->blog_model->get_related_posts($data['post']->category_id, $data["post"]->id);
		$data['latest_posts'] = $this->blog_model->get_latest_posts(3);
		$data['random_tags'] = $this->tag_model->get_random_post_tags();
		$data['post_tags'] = $this->tag_model->get_post_tags($data["post"]->id);
		$data['comments'] = $this->comment_model->get_blog_comments($data["post"]->id, $this->comment_limit);
		$data['comment_limit'] = $this->comment_limit;
		$data['post_user'] = $this->auth_model->get_user($data['post']->user_id);
		$data["category"] = $this->blog_category_model->get_category($data['post']->category_id);
		//og tags
		$data['show_og_tags'] = true;
		$data['og_title'] = $data['post']->title;
		$data['og_description'] = $data['post']->summary;
		$data['og_type'] = "article";
		$data['og_url'] = lang_base_url() . "blog/" . $data['post']->category_slug . "/" . $data['post']->slug;
		$data['og_image'] = get_blog_image_url($data['post'], 'image_default');
		$data['site_settings'] = get_site_settings();
		$data['og_width'] = "750";
		$data['og_height'] = "500";
		if (!empty($data['post_user'])) {
			$data['og_creator'] = $data['post_user']->username;
			$data['og_author'] = $data['post_user']->username;
		} else {
			$data['og_creator'] = "";
			$data['og_author'] = "";
		}
		$data['og_published_time'] = $data['post']->created_at;
		$data['og_modified_time'] = $data['post']->created_at;
		$data['og_tags'] = $data['post_tags'];
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('blog/post', $data);
		$this->load->view('partials/_footer');
	}

	/**
	 * Guest Favorites
	 */
	public function guest_favorites()
	{
		$data['title'] = trans("favorites");
		$data['description'] = trans("favorites") . " - " . $this->app_name;
		$data['keywords'] = trans("favorites") . "," . $this->app_name;
		$data['favorites'] = $this->session->userdata('mds_guest_favorites');
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('guest_favorites', $data);
		$this->load->view('partials/_footer');
	}

	/**
	 * Unsubscribe
	 */
	public function unsubscribe()
	{
		$data['title'] = trans("unsubscribe");
		$data['description'] = trans("unsubscribe");
		$data['keywords'] = trans("unsubscribe");

		$token = $this->input->get("token");
		$token = remove_special_characters($token);
		$subscriber = $this->newsletter_model->get_subscriber_by_token($token);

		if (empty($subscriber)) {
			redirect(lang_base_url());
		}
		$this->newsletter_model->unsubscribe_email($subscriber->email);
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('unsubscribe');
		$this->load->view('partials/_footer');
	}

	/**
	 * Add to Subscribers
	 */
	public function add_to_subscribers()
	{
		//input values
		$email = $this->input->post('email', true);

		if ($email) {
			//check if email exists
			if (empty($this->newsletter_model->get_subscriber($email))) {
				//addd
				if ($this->newsletter_model->add_to_subscribers($email)) {
					$this->session->set_flashdata('news_success', trans("msg_newsletter_success"));
				}
			} else {
				$this->session->set_flashdata('news_error', trans("msg_newsletter_error"));
			}
		}
		redirect($this->agent->referrer() . "#newsletter");
	}

	/**
	 * Add Comment
	 */
	public function add_comment_post()
	{
		if ($this->general_settings->blog_comments != 1) {
			exit();
		}
		$post_id = $this->input->post('post_id', true);
		$limit = $this->input->post('limit', true);
		if (auth_check()) {
			$this->comment_model->add_blog_comment();
		} else {
			if ($this->recaptcha_verify_request()) {
				$this->comment_model->add_blog_comment();
			}
		}

		$data["comments"] = $this->comment_model->get_blog_comments($post_id, $limit);
		$data["comment_post_id"] = $post_id;
		$data['comment_limit'] = $limit;

		$this->load->view("blog/_blog_comments", $data);
	}

	/**
	 * Delete Comment
	 */
	public function delete_comment_post()
	{
		$comment_id = $this->input->post('comment_id', true);
		$post_id = $this->input->post('post_id', true);
		$limit = $this->input->post('limit', true);

		$comment = $this->comment_model->get_blog_comment($comment_id);
		if (auth_check() && !empty($comment)) {
			if (user()->role == "admin" || user()->id == $comment->user_id) {
				$this->comment_model->delete_blog_comment($comment_id);
			}
		}

		$data["comments"] = $this->comment_model->get_blog_comments($post_id, $limit);
		$data["comment_post_id"] = $post_id;
		$data['comment_limit'] = $limit;

		$this->load->view("blog/_blog_comments", $data);
	}

	/**
	 * Load Comment
	 */
	public function load_more_comment()
	{
		$post_id = $this->input->post('post_id', true);
		$limit = $this->input->post('limit', true);
		$new_limit = $limit + $this->comment_limit;

		$data["comments"] = $this->comment_model->get_blog_comments($post_id, $new_limit);
		$data["comment_post_id"] = $post_id;
		$data['comment_limit'] = $new_limit;

		$this->load->view("blog/_blog_comments", $data);
	}

	//set site language
	public function set_site_language()
	{
		$lang_id = $this->input->post('lang_id', true);
		$this->session->set_userdata("modesy_selected_lang", $lang_id);
	}

	public function cookies_warning()
	{
		setcookie('modesy_cookies_warning', '1', time() + (86400 * 30), "/"); //10 days
	}

	public function nocookies_warning()
	{
		setcookie('modesy_cookies_warning', '0', time() + (86400 * 30), "/"); //10 days
	}

	public function check_cookies()
	{
		if (!isset($_COOKIE["modesy_cookies_warning"]) && $this->settings->cookies_warning) {
			$this->load->view("/cookies_message");
		}
	}

	public function set_default_location()
	{
		$location_id = $this->input->post('location_id', true);
		if ($location_id == "all") {
			if (!empty($this->session->userdata('modesy_default_location'))) {
				$this->session->unset_userdata('modesy_default_location');
			}
		} else {
			$this->session->set_userdata('modesy_default_location', $location_id);
		}
	}

	public function error_404()
	{
		$data['title'] = "Error 404";
		$data['description'] = "Error 404";
		$data['keywords'] = "error,404";
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('errors/error_404');
		$this->load->view('partials/_footer');
	}

	public function faq(){
		$data['title'] = 'FAQ | Objet Publicitaire Responsable | PANTACOM';
		$data['description'] = "Une question ? Nous avons (presque) toutes les réponses sur notre page FAQ. L’objet de communication n’aura plus aucun secret pour vous !";
		$data['slug'] = 'foire-aux-questions';
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('faq', $data);
		$this->load->view('partials/_footer');
	}

	public function cgv(){
		$data['title'] = 'Conditions Générales de Vente | Objet Publicitaire | PANTACOM';
		$data['description'] = "Les conditions générales de vente (CGV) sont des informations fournies par un fournisseur à son client sur les conditions légales de vente de ses produits ou services en l'absence d'accord spécifique. Lisez ici, les conditions générales de vente de PantaCom.";
		$data['slug'] = "conditions-generales-de-vente";
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('cgv', $data);
		$this->load->view('partials/_footer');
	}

	public function get_category_url() {
        $this->load->helper('custom_helper');
        $name = $this->input->get('name');
		if ($name) {
        	$url = generate_category_url_from_name($name);
		} else {
			$url = 'pas de name';
		}	
		echo json_encode($url);
    }
}