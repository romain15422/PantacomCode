<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cart_controller extends Home_Core_Controller
{
	/*
	 * Payment Types
	 *
	 * 1. sale: Product purchases
	 * 2. promote: Promote purchases
	 *
	 */

	public function __construct()
	{
		parent::__construct();

		if (!is_sale_active()) {
			redirect(lang_base_url());
		}
		$this->load->model('Tile_model');
		$this->cart_model->calculate_cart_total();
	}

	/**
	 * Cart
	 */
	public function cart()
	{
		$data['title'] = trans("shopping_cart");
		$data['description'] = trans("shopping_cart") . " - " . $this->app_name;
		$data['keywords'] = trans("shopping_cart") . "," . $this->app_name;
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$data['cart_items'] = $this->cart_model->get_sess_cart_items();
		$data['cart_total'] = $this->cart_model->get_sess_cart_total();
		$data['cart_has_physical_product'] = $this->cart_model->check_cart_has_physical_product();
		$data['site_settings'] = get_site_settings();

		// Elasticsearch
		// if(strpos($this->agent->referrer(), 'contact') === false) {
			// $this->load->helper('cookie');
			// log_event(get_cookie('userId'), 'Devis', 'Page affichée');
		// }
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('cart/cart', $data);
		$this->load->view('partials/_footer');
	}

	/**
	 * Add to Cart
	 */
	public function add_to_cart()
	{
		$product_id = $this->input->post('product_id', true);
		$product = $this->product_model->get_product_by_id($product_id);
		if (!empty($product)) {

			if ($product->status != 1) {
				$this->session->set_flashdata('product_details_error', trans("msg_error_cart_unapproved_products"));
			} else {
				$this->cart_model->add_to_cart($product);
				redirect(lang_base_url() . 'cart/payment');
			}
		}
		redirect($this->agent->referrer());
	}

	/**
	 * Add to Cart qQuote
	 */
	public function add_to_cart_quote()
	{
		$quote_request_id = $this->input->post('id', true);
		if (!empty($this->cart_model->add_to_cart_quote($quote_request_id))) {
			redirect(lang_base_url() . 'cart');
		}
		redirect($this->agent->referrer());
	}

	/**
	 * Remove from Cart
	 */
	public function remove_from_cart()
	{
		$cart_item_id = $this->input->post('cart_item_id', true);
		$new_cart_content = $this->cart_model->remove_from_cart($cart_item_id);
		if($new_cart_content) {
			echo $new_cart_content;
		} else {
			// Gérer les erreurs, si nécessaire
			echo "Erreur lors de la mise à jour du panier.";
		}
		$cart_product_count = get_cart_product_count();
	}

	/**
	 * Update Cart Product Quantity
	 */
	public function update_cart_product_quantity()
	{
		$product_id = $this->input->post('product_id', true);
		$cart_item_id = $this->input->post('cart_item_id', true);
		$quantity = $this->input->post('quantity', true);
		$this->cart_model->update_cart_product_quantity($product_id, $cart_item_id, $quantity);
	}

	/**
	 * Get Popdal Cart
	 */
	public function get_cart()
	{
		$this->load->view('cart/popdal');
	}

	/**
	 * Get Popdal Cart
	 */
	public function get_cart_number()
	{
		echo count($this->cart_model->get_sess_cart_items()); die();
	}

	public function get_cart_seen()
	{
		$res = [];
		$cart_items = get_cart_items();
		foreach($cart_items as $cart_item) {
			$product = $this->product_model->get_product_by_id($cart_item->product_id);
			$res[] = $product->x_studio_rfrence_web;
		}
		echo json_encode($res); die();
	}


	/**
	 * Shipping
	 */
	public function shipping()
	{
		$data['title'] = trans("shopping_cart");
		$data['description'] = trans("shopping_cart") . " - " . $this->app_name;
		$data['keywords'] = trans("shopping_cart") . "," . $this->app_name;
		$data['site_settings'] = get_site_settings();
		$data['cart_items'] = $this->cart_model->get_sess_cart_items();
		$data['mds_payment_type'] = 'sale';

		if ($data['cart_items'] == null) {
			redirect(lang_base_url() . "cart");
		}
		//check shipping status
		if ($this->form_settings->shipping != 1) {
			redirect(lang_base_url() . "cart");
			exit();
		}
		//check guest checkout
		if (empty($this->auth_check) && $this->general_settings->guest_checkout != 1) {
			redirect(lang_base_url() . "cart");
			exit();
		}
		//check physical products
		if ($this->cart_model->check_cart_has_physical_product() == false) {
			redirect(lang_base_url() . "cart");
			exit();
		}

		$data['cart_total'] = $this->cart_model->get_sess_cart_total();
		$data["shipping_address"] = $this->cart_model->get_sess_cart_shipping_address();
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('cart/shipping', $data);
		$this->load->view('partials/_footer');
	}

	/**
	 * Shipping Post
	 */
	public function shipping_post()
	{
		$this->cart_model->set_sess_cart_shipping_address();
		$this->bank_transfer_payment_post();
		// redirect(lang_base_url() . "cart/payment-method?payment_type=sale");
	}

	/**
	 * Payment Method
	 */
	public function payment_method()
	{
		$data['title'] = trans("shopping_cart");
		$data['description'] = trans("shopping_cart") . " - " . $this->app_name;
		$data['keywords'] = trans("shopping_cart") . "," . $this->app_name;
		$data['site_settings'] = get_site_settings();
		$data['mds_payment_type'] = 'sale';

		$payment_type = $this->input->get('payment_type', true);

		if (!empty($payment_type) && $payment_type == 'promote') {
			if ($this->promoted_products_enabled != 1) {
				redirect(lang_base_url());
			}
			$data['mds_payment_type'] = 'promote';
			$data['promoted_plan'] = $this->session->userdata('modesy_selected_promoted_plan');
			if (empty($data['promoted_plan'])) {
				redirect(lang_base_url());
			}
		} else {
			$data['cart_items'] = $this->cart_model->get_sess_cart_items();
			if ($data['cart_items'] == null) {
				redirect(lang_base_url() . "cart");
			}

			//check auth for digital products
			if (!auth_check() && $this->cart_model->check_cart_has_digital_product() == true) {
				$this->session->set_flashdata('error', trans("msg_digital_product_register_error"));
				redirect(lang_base_url() . 'register');
				exit();
			}

			$data['cart_total'] = $this->cart_model->get_sess_cart_total();
			$user_id = null;
			if (auth_check()) {
				$user_id = user()->id;
			}

			$data['cart_has_physical_product'] = $this->cart_model->check_cart_has_physical_product();
			$data['cart_has_digital_product'] = $this->cart_model->check_cart_has_digital_product();
			$this->cart_model->unset_sess_cart_payment_method();
		}
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('cart/payment_method', $data);
		$this->load->view('partials/_footer');
	}

	/**
	 * Payment Method Post
	 */
	public function payment_method_post()
	{
		$this->cart_model->set_sess_cart_payment_method();

		$mds_payment_type = $this->input->post('mds_payment_type', true);
		if (!empty($mds_payment_type) && $mds_payment_type == 'promote') {
			$transaction_number = 'bank-' . generate_transaction_number();
			$this->session->set_userdata('mds_promote_bank_transaction_number', $transaction_number);
			redirect(lang_base_url() . "cart/payment?payment_type=promote");
		} else {
			redirect(lang_base_url() . "cart/payment");
		}
	}

	/**
	 * Payment
	 */
	public function mes_envies()
	{

		$page = $this->page_model->get_page('mes-envies');
		$data['page'] = $page;

		$data['title'] = $page->title;
		$data['description'] = $page->description;
		$data['keywords'] = $page->keywords;

		$data['mds_payment_type'] = 'sale';

		$page = $this->page_model->get_page('mes-envies-27');
		$data['page'] = $page;

		//check guest checkout
		if (empty($this->auth_check) && $this->general_settings->guest_checkout != 1) {
			redirect(lang_base_url() . "cart");
			exit();
		}

		// Elastic search
		$this->load->helper('cookie');
		log_event(get_cookie('userId'), 'Devis', 'Page affichée');


		$data['cart_items'] = $this->cart_model->get_sess_cart_items();
		$data['cart_total'] = $this->cart_model->get_sess_cart_total();
		$data['cart_has_physical_product'] = $this->cart_model->check_cart_has_physical_product();
		$data['site_settings'] = get_site_settings();


		//check is set cart payment method
		// $data['cart_payment_method'] = $this->cart_model->get_sess_cart_payment_method();
		// if (empty($data['cart_payment_method'])) {
		// 	redirect(lang_base_url() . "cart/payment-method");
		// }

		$payment_type = $this->input->get('payment_type', true);
		if (!empty($payment_type) && $payment_type == 'promote') {
			if ($this->promoted_products_enabled != 1) {
				redirect(lang_base_url());
			}
			$data['mds_payment_type'] = 'promote';
			$data['promoted_plan'] = $this->session->userdata('modesy_selected_promoted_plan');
			if (empty($data['promoted_plan'])) {
				redirect(lang_base_url());
			}
			//total amount
			$data['total_amount'] = $data['promoted_plan']->total_amount;
			$data['currency'] = $this->payment_settings->default_product_currency;
			$data['transaction_number'] = $this->session->userdata('mds_promote_bank_transaction_number');
			$data['cart_total'] = null;
		} else {
			$data['cart_items'] = $this->cart_model->get_sess_cart_items();
			if ($data['cart_items'] == null) {
				redirect(lang_base_url() . "cart");
			}
			$data['cart_total'] = $this->cart_model->get_sess_cart_total();
			$data["shipping_address"] = $this->cart_model->get_sess_cart_shipping_address();
			$data['cart_has_physical_product'] = $this->cart_model->check_cart_has_physical_product();
			//total amount
			$data['total_amount'] = $data['cart_total']->total;
			$data['currency'] = $this->payment_settings->default_product_currency;
		}

		//check pagseguro
		// if ($data['cart_payment_method']->payment_option == 'pagseguro') {
		// 	$this->load->library('pagseguro');
		// 	$data['session_code'] = $this->pagseguro->get_session_code();
		// }
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('cart/payment', $data);
		$this->load->view('partials/_footer');
	}

	/**
	 * Payment with Bank Transfer
	 */
	public function bank_transfer_payment_post()
	{
		// Si le champ website est rempli, c'est probablement un bot spam, donc on ignore la requête
		if ($this->input->post('website6') !== '') {
			return $this->output->set_status_header(200);
		}
		$mds_payment_type = $this->input->post('mds_payment_type', true);

		$this->cart_model->set_sess_cart_shipping_address();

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

		//add order
		$order_id = $this->order_model->add_order_offline_payment("Bank Transfer");
		$order = $this->order_model->get_order($order_id);

		$this->cart_model->clear_cart();


		if (!empty($order)) {

			//send email
			if ($this->general_settings->send_email_buyer_purchase == 1) {
				$email_data = array(
					'email_type' => 'new_order',
					'order_id' => $order_id
				);
				$this->session->set_userdata('mds_send_email_data', json_encode($email_data));
			}

			$this->load->helper('cookie');
			log_event(get_cookie('userId'), 'Devis', 'Demande envoyée');

			$this->session->set_userdata('mds_show_order_completed_page', 1);
			redirect(lang_base_url() . "order-completed/" . $order->order_number);

		}

		$this->session->set_flashdata('error', trans("msg_error"));
		redirect(lang_base_url() . "/cart/payment");

	}

	/**
	 * Payment with Bank Transfer Bk
	 */
	public function bank_transfer_payment_post_bk()
	{
		// $mds_payment_type = $this->input->post('mds_payment_type', true);

			//add order
			$order_id = $this->order_model->add_order_offline_payment("Bank Transfer");
			$order = $this->order_model->get_order($order_id);
			if (!empty($order)) {
				//decrease product quantity after sale
				// $this->order_model->decrease_product_quantity_after_sale($order);
				//send email
				if ($this->general_settings->send_email_buyer_purchase == 1) {
					$email_data = array(
						'email_type' => 'new_order',
						'order_id' => $order_id
					);
					$this->session->set_userdata('mds_send_email_data', json_encode($email_data));
				}

	      //  Create Client
				$client_datas = [
					'name' 	=> $this->input->post('shipping_first_name') . ' ' . $this->input->post('shipping_last_name'),
					'phone'	=> $this->input->post('shipping_phone_number'),
					'email' => $this->input->post('shipping_email')

				];
	      $partner_odoo = $models->execute_kw($db, $uid, $password,
	          'res.partner', 'create',
	          array($client_datas)
	      );

	      //  Create Order
	      $order_datas = [
	        'partner_id' => $partner_odoo
	      ];
	      $order_odoo = $models->execute_kw($db, $uid, $password,
	        'sale.order', 'create',
	        array($order_datas)
	      );

	      //  Create Lines
				$products = $this->order_model->get_order_products($order_id);
				foreach($products as $product_line) {
					$line_data = [
						'product_uom_qty' => (int)$product_line->product_quantity,
						'order_id' 				=> (int)$order_odoo,
						'product_id' 			=> (int)$product_line->product_id
					];

					$line_odoo = $models->execute_kw($db, $uid, $password,
		        'sale.order.line', 'create',
		        array($line_data)
		      );
				}

				if ($order->buyer_id == 0) {
					$this->session->set_userdata('mds_show_order_completed_page', 1);
					redirect(lang_base_url() . "order-completed/" . $order->order_number);
				} else {
					$this->session->set_flashdata('success', trans("msg_order_completed"));
					redirect(lang_base_url() . "order/" . $order->order_number);
				}
			// }

			$this->session->set_flashdata('error', trans("msg_error"));
			redirect(lang_base_url() . "/cart/payment");
		}
	}

	/**
	 * Cash on Delivery
	 */
	public function cash_on_delivery_payment_post()
	{
		//add order
		$order_id = $this->order_model->add_order_offline_payment("Cash On Delivery");
		$order = $this->order_model->get_order($order_id);
		if (!empty($order)) {
			//decrease product quantity after sale
			$this->order_model->decrease_product_quantity_after_sale($order);
			//send email
			if ($this->general_settings->send_email_buyer_purchase == 1) {
				$email_data = array(
					'email_type' => 'new_order',
					'order_id' => $order_id
				);
				$this->session->set_userdata('mds_send_email_data', json_encode($email_data));
			}

			if ($order->buyer_id == 0) {
				$this->session->set_userdata('mds_show_order_completed_page', 1);
				redirect(lang_base_url() . "order-completed/" . $order->order_number);
			} else {
				$this->session->set_flashdata('success', trans("msg_order_completed"));
				redirect(lang_base_url() . "order/" . $order->order_number);
			}
		}

		$this->session->set_flashdata('error', trans("msg_error"));
		redirect(lang_base_url() . "/cart/payment");

	}

	/**
	 * Execute Sale Payment
	 */
	public function execute_sale_payment($data_transaction, $redirect_type = 'json_encode')
	{
		//add order
		$order_id = $this->order_model->add_order($data_transaction);
		$order = $this->order_model->get_order($order_id);
		if (!empty($order)) {
			//decrease product quantity after sale
			$this->order_model->decrease_product_quantity_after_sale($order);
			//send email
			if ($this->general_settings->send_email_buyer_purchase == 1) {
				$email_data = array(
					'email_type' => 'new_order',
					'order_id' => $order_id
				);
				$this->session->set_userdata('mds_send_email_data', json_encode($email_data));
			}
			//return json encode response
			if ($redirect_type == 'json_encode') {
				$data = array(
					'result' => 1,
					'redirect' => lang_base_url() . "order/" . $order->order_number
				);
				if ($order->buyer_id == 0) {
					$this->session->set_userdata('mds_show_order_completed_page', 1);
					$data["redirect"] = lang_base_url() . "order-completed/" . $order->order_number;
				} else {
					$this->session->set_flashdata('success', trans("msg_order_completed"));
				}
				echo json_encode($data);
			} else {
				//return direct
				if ($order->buyer_id == 0) {
					$this->session->set_userdata('mds_show_order_completed_page', 1);
					redirect($lang_base_url . "order-completed/" . $order->order_number);
				} else {
					$this->session->set_flashdata('success', trans("msg_order_completed"));
					redirect($lang_base_url . "order/" . $order->order_number);
				}
			}
		} else {
			$this->session->set_flashdata('error', trans("msg_payment_database_error"));
			//return json encode response
			if ($redirect_type == 'json_encode') {
				$data = array(
					'status' => 0,
					'redirect' => lang_base_url() . "cart/payment/"
				);
				echo json_encode($data);
			} else {
				//return direct
				redirect($lang_base_url . "/cart/payment");
			}
		}
	}

	/**
	 * Execute Promote Payment
	 */
	public function execute_promote_payment($data_transaction, $redirect_type = 'json_encode')
	{
		$promoted_plan = $this->session->userdata('modesy_selected_promoted_plan');
		if (!empty($promoted_plan)) {
			//execute payment
			$this->promote_model->execute_promote_payment($data_transaction);
			//add to promoted products
			$this->promote_model->add_to_promoted_products($promoted_plan);

			//reset cache
			reset_cache_data_on_change();
			reset_user_cache_data(user()->id);

			//return json encode response
			if ($redirect_type == 'json_encode') {
				$data = array(
					'result' => 1,
					'redirect' => lang_base_url() . "promote-payment-completed?method=gtw&product_id=" . $promoted_plan->product_id
				);
				echo json_encode($data);
			} else {
				redirect($lang_base_url . "promote-payment-completed?method=gtw&product_id=" . $promoted_plan->product_id);
			}
		} else {
			$this->session->set_flashdata('error', trans("msg_payment_database_error"));
			//return json encode response
			if ($redirect_type == 'json_encode') {
				$data = array(
					'status' => 0,
					'redirect' => lang_base_url() . "/cart/payment?payment_type=promote"
				);
				echo json_encode($data);
			} else {
				$this->session->set_flashdata('error', trans("msg_error"));
				redirect($lang_base_url . "/cart/payment?payment_type=promote");
			}
		}
	}

	/**
	 * Order Completed
	 */
	public function order_completed($order_number)
	{
		$data['title'] = trans("msg_order_completed");
		$data['description'] = trans("msg_order_completed") . " - " . $this->app_name;
		$data['keywords'] = trans("msg_order_completed") . "," . $this->app_name;
		$data['order_number'] = $order_number;
		$data['order'] = $this->order_model->get_order_by_order_number($order_number);

		$order_products = $this->order_model->get_order_products($data['order']->id);


		$data_layer_products = [];

		foreach($order_products as $order_product) {
			$product = $this->product_model->get_product_by_slug($order_product->product_slug);

			$data_layer_products[] = [
				'name' => $order_product->product_slug,
        'id' => $product->x_studio_rfrence_pantacom,
        'price' => $order_product->product_unit_price / 100,
        'quantity' => $order_product->product_quantity
			];
		}

		$data_layer = [
			'event' => 'transaction',
			'ecommerce' => [
				'purchase' => [
					'actionField' => [
						'id' => $data['order']->order_number,
						'revenue' => $data['order']->price_total / 100
					],
					'products' => $data_layer_products
				]
			]
		];


		$data['data_layer'] = json_encode($data_layer, JSON_NUMERIC_CHECK);

		$data['order_total'] = $data['order']->price_total / 100;

		if (empty($data['order'])) {
			redirect(lang_base_url());
		}

		if (empty($this->session->userdata('mds_show_order_completed_page'))) {
			redirect(lang_base_url());
		}
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('cart/order_completed', $data);
		$this->load->view('partials/_footer');
	}

	/**
	 * Promote Payment Completed
	 */
	public function promote_payment_completed()
	{
		$data['title'] = trans("msg_payment_completed");
		$data['description'] = trans("msg_payment_completed") . " - " . $this->app_name;
		$data['keywords'] = trans("payment") . "," . $this->app_name;
		$data['promoted_plan'] = $this->session->userdata('modesy_selected_promoted_plan');
		if (empty($data['promoted_plan'])) {
			redirect(lang_base_url());
		}

		$data["method"] = $this->input->get('method');
		$data["transaction_number"] = $this->input->get('transaction_number');
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('cart/promote_payment_completed', $data);
		$this->load->view('partials/_footer');
	}

	public function updateCartItemQuantity(){
		$cartItemId = $this->input->post('cart_item_id', true);
		$newQuantity = $this->input->post('quantity', true);
		$cart = $this->session->userdata('mds_shopping_cart');
		$itemFound = false;
		foreach ($cart as &$item) {
			if ($item->cart_item_id == $cartItemId) {
				$item->quantity = $newQuantity;
				$itemFound = true;
				break;
			}
		}
		unset($item);
		if ($itemFound) {
			$this->session->set_userdata('mds_shopping_cart', $cart);
			$response = ['status' => 'success', 'message' => 'Quantité mise à jour avec succès.'];
		} else {
			$response = ['status' => 'error', 'message' => 'Article non trouvé dans le panier.'];
		}
		$this->output
         ->set_content_type('application/json')
         ->set_output(json_encode($response));
	}
}
