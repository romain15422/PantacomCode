<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . "../vendor/autoload.php";
use Elasticsearch\ClientBuilder;

class Ajax_controller extends Home_Core_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->review_limit = 6;
	}

	public function seen_bar()
	{

		$products = $this->input->get('products', true);
		if(!$products) return false;
		
		$products = explode('-', $products);

		$res = [];
		foreach($products as $product_ref) {
			$res[] = $this->product_model->get_product_by_ref($product_ref);
		}

		if(count($res) > 0) {
			$this->load->view('seen-bar', ['products' => $res]);
		}
	}

	public function internal_ref()
	{
		if (!auth_check()) {
			echo "{}"; die();
		}
		$products = $this->product_model->get_products();
		$ref = [];
		foreach ($products as $product) {
			$ref[$product->x_studio_rfrence_web] = $product->x_studio_rfrence_pantacom;
		}
		echo json_encode($ref); die();
	}

	public function log_event()
	{
		$user_id = $this->input->post('userId', true);
		$event_name = $this->input->post('event_name', true);
		$event_param = $this->input->post('event_param', true);
		$event_param_secondary = $this->input->post('event_param_secondary', true);

		$reponse = log_event($user_id, $event_name, $event_param, $event_param_secondary);
		// var_dump($reponse); die();
	}

	/*
	*------------------------------------------------------------------------------------------
	* ADD TO CART
	*------------------------------------------------------------------------------------------
	*/

	public function add_to_cart()
	{
		$product_id = $this->input->post('product_id', true);
		$product = $this->product_model->get_product_by_id($product_id);
		$this->cart_model->add_to_cart($product);

		// echo json_encode($cart_item_id);
	}


	/**
	 * Update Cart Product Quantity
	 */
	public function update_cart_product_quantity_ajax()
	{
		$product_id = $this->input->post('product_id', true);
		$quantity = $this->input->post('quantity', true);
		$this->cart_model->update_cart_product_quantity_ajax($product_id, $quantity);
	}

	/*
	*------------------------------------------------------------------------------------------
	* SEARCH LOCATION
	*------------------------------------------------------------------------------------------
	*/

	//search location
	public function search_location()
	{
		$input_value = $this->input->post('input_value', true);
		$input_value = remove_special_characters($input_value);
		$data = array(
			'result' => 0,
			'response' => ''
		);

		if (!empty($input_value)) {
			$response = '<ul>';
			$countries = $this->location_model->search_countries($input_value);
			if (!empty($countries)) {
				$data['result'] = 1;
				foreach ($countries as $country) {
					$response .= '<li><a href="javascript:void(0)" data-country="' . $country->id . '"><i class="icon-map-marker"></i>' . $country->name . '</a></li>';
				}
			}
			$states = $this->location_model->search_states($input_value);
			if (!empty($states)) {
				$data['result'] = 1;
				foreach ($states as $state) {
					$response .= '<li><a href="javascript:void(0)" data-country="' . $state->country_id . '" data-state="' . $state->id . '"><i class="icon-map-marker"></i>' . $state->name . ', ' . $state->country_name . '</a></li>';
				}
			}
			$cities = $this->location_model->search_cities($input_value);
			if (!empty($cities)) {
				$data['result'] = 1;
				foreach ($cities as $city) {
					$response .= '<li><a href="javascript:void(0)" data-country="' . $city->country_id . '" data-state="' . $city->state_id . '" data-city="' . $city->id . '"><i class="icon-map-marker"></i>' . $city->name . ', ' . $city->state_name . ', ' . $city->country_name . '</a></li>';
				}
			}
			$response .= '</ul>';
			$data['response'] = $response;
		}
		echo json_encode($data);
	}

	public function show_more_article()
	{
		$offset = $this->input->get('offset', true);
		$data['products'] = $this->product_model->get_paginated_filtered_products(null, 52, $offset * 52);
		$this->load->view('index-show-more', $data);
	}

	/*
	*------------------------------------------------------------------------------------------
	* AJAX SEARCH
	*------------------------------------------------------------------------------------------
	*/





	//ajax search
	// public function ajax_search()
	// {
	// 	$lang_base_url = $this->input->post('lang_base_url', true);
	// 	$search_type = $this->input->post('search_type', true);
	// 	$input_value = $this->input->post('input_value', true);
	// 	$input_value = remove_special_characters($input_value);
	//
	// 	$data = array(
	// 		'result' => 0,
	// 		'response' => ''
	// 	);
	//
	// 	if (!empty($search_type) && !empty($input_value)) {
	//
	// 		$data['result'] = 1;
	// 		$response = '<ul>';
	// 		$products = $this->product_model->search_products($input_value);
	//
	// 		if (!empty($products)) {
	// 			foreach ($products as $product) {
	// 				$response .= '<li><a href="' . $lang_base_url . $product->slug . '">' . $product->title . '</a></li>';
	// 			}
	// 		} else {
	// 			$response .= '<li><a href="' . $lang_base_url . 'products?search=' . $input_value . '">' . $input_value . '</a></li>';
	// 		}
	// 		$response .= '</ul>';
	// 		$data['response'] = $response;
	//
	// 	}
	// 	echo json_encode($data);
	// }


	/*
	*------------------------------------------------------------------------------------------
	* USER REVIEW FUNCTIONS
	*------------------------------------------------------------------------------------------
	*/

	//add user review
	public function add_user_review()
	{
		if ($this->general_settings->user_reviews != 1) {
			exit();
		}
		$seller_id = $this->input->post('seller_id', true);
		$review = $this->user_review_model->get_review_by_user($seller_id, user()->id);
		if (!empty($review)) {
			echo "voted_error";
		} else {
			$this->user_review_model->add_review();
		}
	}

	//load more review
	public function load_more_user_review()
	{
		$seller_id = $this->input->post('seller_id', true);
		$limit = $this->input->post('limit', true);
		$new_limit = $limit + $this->review_limit;
		$data["user"] = $this->auth_model->get_user($seller_id);
		$data["reviews"] = $this->user_review_model->get_limited_reviews($seller_id, $new_limit);
		$data['review_count'] = $this->user_review_model->get_review_count($seller_id);
		$data['review_limit'] = $new_limit;

		$this->load->view('profile/_user_reviews', $data);
	}

	//delete user review
	public function delete_user_review()
	{
		$id = $this->input->post('review_id', true);
		$this->user_review_model->delete_review($id);
	}

	/*
	*------------------------------------------------------------------------------------------
	* EMAIL FUNCTIONS
	*------------------------------------------------------------------------------------------
	*/

	//send email
	public function send_email()
	{
		$this->load->model("email_model");
		$email_type = $this->input->post('email_type', true);
		switch ($email_type) {
			case 'contact':
				$this->send_email_contact_message();
				break;

			case 'new_order':
				$this->send_email_new_order();
				break;

			case 'new_product':
				$this->send_email_new_product();
				break;

			case 'order_shipped':
				$this->send_email_order_shipped();
				break;

			case 'new_message':
				$this->send_email_new_message();
				break;

			case 'email_general':
				$this->send_email_general();
				break;

			default:
				log_message('error', 'Type d\'email inconnu : ' . $email_type);
				echo json_encode([
					'status' => 'error',
					'message' => 'Type d\'email invalide.'
				]);
				return;
		}
		echo json_encode(['status' => 'ok']);
	}
	//send email on vous rappelle
	public function send_email_rappel() {
		// Si le champ website est rempli, c'est probablement un bot spam, donc on ignore la requête
		if (!empty($this->input->post('website3')) || !empty($this->input->post('website4'))) {
			return $this->output->set_status_header(200);
		}
		$this->load->model("email_model");
		$this->load->model("rappel_model");

		$data = array(
			'to' => 'contact@pantacom.fr',
			'cc' => 'support201463@sellsy.net',
			'template_path' => "email/email_rappel",
			'message_prenom' => $this->input->get('prenom', true),
			'message_societe' => $this->input->get('societe', true),
			'message_telephone' => $this->input->get('telephone', true),
			'message_commentaire' => $this->input->get('commentaire', true),
			'message_preference' => $this->input->get('preference', true)
		);

		$data['message_societe'] = trim((string)($data['message_societe'] ?? ''));
		$data['message_prenom']  = trim((string)($data['message_prenom'] ?? ''));

		// Interdits
		$forbidden_hard = '/[\$\%\*§\?\[\]\{\}_]/u'; // $, %, *, §, ?, [, ], {, }, _
		$concat = $data['message_societe'].$data['message_prenom'];
		if (preg_match($forbidden_hard, $concat)) {
			return $this->output->set_status_header(200);
		}

		// Interdiction URL-like tokens dans societe/name/prenom ---
		$url_like = '/(?:(?:https?:\/\/)|:\/\/|\/\/|\bhttps?\b)/i'; // http://, https://, ://, //, http, https
		foreach (['message_societe','message_prenom'] as $f) {
			$val = (string)($data[$f] ?? '');
			if ($val !== '' && preg_match($url_like, $val)) {
				return $this->output->set_status_header(200);
			}
		}

		// Allowlist par type de champ ---
		$re_person  = '/^[\p{L}\p{M}\'\- ]{1,80}$/u';                 // prénom/nom: lettres, espaces, apostrophe, tiret
		$re_societe = '/^[\p{L}\p{M}\p{N} \'\-\.,&()\/]{1,120}$/u';   // société: + chiffres, . , & ( ) /

		if (!preg_match($re_person, $data['message_prenom']) ||
			!preg_match($re_societe, $data['message_societe'])) {
			return $this->output->set_status_header(200);
		}

		$this->rappel_model->add_rappel_message($data);

		// Add contacts to Elasticsearch
		$hosts = [
			'https://i-o-optimized-deployment-144b81.es.europe-west1.gcp.cloud.es.io:9243',
		];
		$elastic_password = getenv('ELASTIC_PASSWORD');	
		$client = ClientBuilder::create()
			->setHosts($hosts)
			->setBasicAuthentication('elastic', $elastic_password)
			->build();

		$params = [
				'index' => 'rappels',
				'body'  => $data
		];

		if($_SERVER['SERVER_NAME'] == 'pantacom.fr') {
			$client->index($params);
		}

		$params = [
			"index" => "rappels",
			"body"  => [
				"_source" => false,
				"query" => [
					'match_all' => new \stdClass()
				]
			]
		];

		$elastic_res = $client->search($params);
		$count = $elastic_res['hits']['total']['value'] + 11030;

		$data['subject'] = 'Demande de rappel #R' . $count . ' du ' . date('d/m/Y') . ' - ' . $this->input->get('prenom', true).' - '.$this->input->get('societe', true);
		$data['count'] = $count;

		$this->email_model->send_email($data);

		// Elasticsearch
		$this->load->helper('cookie');
		log_event(get_cookie('userId'), 'Rappel', 'Popup formulaire envoyé');
		die();
	}

	// //send email contact message
	// public function send_email_contact_message()
	// {
	// 	if ($this->general_settings->send_email_contact_messages == 1) {
	// 		$data = array(
	// 			'subject' => 'Formulaire de contact',
	// 			'to' => 'contact@pantacom.fr',
	// 			// 'to' => 'dufour.chri@gmail.com',
	// 			'template_path' 		=> "email/email_contact_message_pantacom",
	// 			'message_societe' 	=> $this->input->post('message_societe', true),
	// 			'message_name' 			=> $this->input->post('message_name', true),
	// 			'message_prenom' 		=> $this->input->post('message_prenom', true),
	// 			'message_telephone' => $this->input->post('message_telephone', true),
	// 			'message_objet' 		=> $this->input->post('message_objet', true),
	// 			'message_email' 		=> $this->input->post('message_email', true),
	// 			'message_message' 	=> $this->input->post('message_message', true)
	// 		);
	// 		$this->email_model->send_email($data);
	// 	}
	// }

	//send email order summary to user
	public function send_email_new_order()
	{
		if ($this->general_settings->send_email_buyer_purchase == 1) {

			$order_id = $this->input->post('order_id', true);
			$order_id = clean_number($order_id);
			$order = get_order($order_id);
			$order_products = $this->order_model->get_order_products($order_id);
			$order_shipping = get_order_shipping($order_id);
			if (!empty($order)) {


				// Send to Pantacom
				$data = array(
					'subject' => '#D'.$order->order_number.' devis du '.date('d/m/Y').' - '.$order_shipping->shipping_first_name .' '.$order_shipping->shipping_last_name . ' - ' . $order_shipping->shipping_company,
					'order' => $order,
					'order_products' => $order_products,
					'to' => 'contact@pantacom.fr',
					'cc' => 'support201463@sellsy.net',
					'template_path' => "email/email_new_order_pantacom"
				);
				$this->email_model->send_email($data);


				//send to Client
				$data = array(
					'subject' => '#'.$order->order_number.' Votre demande de devis du '.date('d/m/Y').' - Pantacom vous remercie !',
					'order' => $order,
					'order_products' => $order_products,
					'to' => $order_shipping->shipping_email,
					'template_path' => "email/email_new_order_client"
				);
				$this->email_model->send_email($data);

				// die();
				//send to Pantacom
				// if (!empty($order_products)) {
				// 	$seller_ids = array();
				// 	foreach ($order_products as $order_product) {
				// 		$seller = get_user($order_product->seller_id);
				// 		if (!empty($seller)) {
				// 			if ($seller->send_email_when_item_sold == 1 && !in_array($seller->id, $seller_ids)) {
				// 				array_push($seller_ids, $seller->id);
				// 				$seller_order_products = $this->order_model->get_seller_order_products($order_id, $seller->id);
				// 				$data = array(
				// 					'subject' => '#D'.$order_id.' devis du '.date('d/m/Y').' - '.$order_shipping->shipping_first_name .' '.$order_shipping->shipping_last_name,
				// 					'order' => $order,
				// 					'order_products' => $seller_order_products,
				// 					// 'to' => 'devis@pantacom.fr',
				// 					'to' => 'dufour.chri@gmail.com',
				// 					'template_path' => "email/email_new_order_seller"
				// 				);
				// 				$this->email_model->send_email($data);
				// 			}
				// 		}
				// 	}
				// }
			}
		}
	}

	public function send_email_echantillon()
	{
		if ($this->general_settings->send_email_buyer_purchase == 1) {

			$echantillon_id = $this->input->post('echantillon_id', true);
			$echantillon_id = clean_number($echantillon_id);
			$echantillon = get_echantillon($echantillon_id);
			$echantillon_products = $this->echantillon_model->get_echantillon_products($echantillon_id);
			$echantillon_shipping = get_echantillon_shipping($echantillon_id);
			if (!empty($echantillon)) {


				// Send to Pantacom
				$data = array(
					'subject' => '#D'.$echantillon->echantillon_number.' devis du '.date('d/m/Y').' - '.$echantillon_shipping->shipping_first_name .' '.$echantillon_shipping->shipping_last_name . ' - ' . $echantillon_shipping->shipping_company,
					'echantillon' => $echantillon,
					'echantillon_products' => $echantillon_products,
					'to' => 'contact@pantacom.fr',
					'cc' => 'support201463@sellsy.net',
					'template_path' => "email/email_echantillon_pantacom"
				);
				$this->email_model->send_email($data);


				//send to Client
				$data = array(
					'subject' => '#'.$echantillon->echantillon_number.' Votre demande de devis du '.date('d/m/Y').' - PantaCom vous remercie !',
					'echantillon' => $echantillon,
					'echantillon_products' => $echantillon_products,
					'to' => $echantillon_shipping->shipping_email,
					'template_path' => "email/email_echantillon_client"
				);
				$this->email_model->send_email($data);
			}
		}
	}

	//send email new product
	public function send_email_new_product()
	{
		if ($this->general_settings->send_email_new_product == 1) {
			$product_id = $this->input->post('product_id', true);
			$product = $this->product_model->get_product_by_id($product_id);
			if (!empty($product)) {
				$data = array(
					'subject' => trans("email_text_new_product"),
					'product_url' => lang_base_url() . $product->slug,
					'to' => $this->general_settings->mail_options_account,
					'template_path' => "email/email_new_product"
				);
				$this->email_model->send_email($data);
			}
		}
	}

	//send email new message
	public function send_email_new_message()
	{
		$sender_id = $this->input->post('sender_id', true);
		$receiver_id = $this->input->post('receiver_id', true);
		$receiver = get_user($receiver_id);
		if (!empty($receiver) && !empty($sender_id)) {
			$data = array(
				'subject' => trans("you_have_new_message"),
				'to' => $receiver->email,
				'template_path' => "email/email_new_message",
				'message_sender' => "",
				'message_subject' => $this->input->post('message_subject', true),
				'message_text' => $this->input->post('message_text', true)
			);
			$sender = get_user($sender_id);
			if (!empty($sender)) {
				$data['message_sender'] = $sender->username;
			}
			$this->email_model->send_email($data);
		}
	}

	//send email order shipped
	public function send_email_order_shipped()
	{
		if ($this->general_settings->send_email_order_shipped == 1) {
			$order_product_id = $this->input->post('order_product_id', true);
			$order_product = $this->order_model->get_order_product($order_product_id);
			if (!empty($order_product)) {
				$order = get_order($order_product->order_id);
				if (!empty($order)) {
					$to = $order->shipping_email;
					if ($order->buyer_type == "registered") {
						$user = get_user($order->buyer_id);
						$to = $user->email;
					}
					$data = array(
						'subject' => trans("your_order_shipped"),
						'to' => $to,
						'template_path' => "email/email_order_shipped",
						'order' => $order,
						'order_product' => $order_product
					);
					$this->email_model->send_email($data);
				}
			}
		}
	}

	//send email general
	public function send_email_general()
	{
		$data = array(
			'template_path' => "email/email_general",
			'to' => $this->input->post('to', true),
			'subject' => $this->input->post('subject', true),
			'email_content' => $this->input->post('email_content', true),
			'email_link' => $this->input->post('email_link', true),
			'email_button_text' => $this->input->post('email_button_text', true)
		);
		$this->email_model->send_email($data);
	}

}
