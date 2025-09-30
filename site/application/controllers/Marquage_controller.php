<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Marquage_controller extends Admin_Core_Controller
{
    public function __construct()
	{
		parent::__construct();
		$this->load->model('marquage_model');
        $this->load->model('Tile_model');
        $this->load->model('category_model');
	}

    /**
	* Add marquage Item
	*/
	public function add_marquage_item()
	{
        //check user
        if (!is_admin()) {
            redirect(admin_url() . 'login');
        }
		$data['title'] = trans("add_marquage");
		$data['admin_settings'] = get_admin_settings();
		$this->load->view('admin/includes/_header', $data);
		$this->load->view('admin/marquage/add_marquage', $data);
		$this->load->view('admin/includes/_footer');
	}

    /**
	 * Add marquage Item Post
	 */
	public function add_marquage_post()
	{
        //check user
        if (!is_admin()) {
            redirect(admin_url() . 'login');
        }
		if ($this->marquage_model->add_marquage()) {
			$this->session->set_flashdata('success', trans("msg_marquage_added"));
			redirect($this->agent->referrer());
		} else {
			$this->session->set_flashdata('error', trans("msg_error"));
			redirect($this->agent->referrer());
		}
	}

    /**
     * Marquages admin
     */
    public function marquages_admin()
    {
        //check user
        if (!is_admin()) {
            redirect(admin_url() . 'login');
        }
        $data['title'] = trans("marquages");
        $data['marquages'] = $this->marquage_model->get_marquages();
        $data['admin_settings'] = get_admin_settings();
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/marquage/marquages_admin', $data);
        $this->load->view('admin/includes/_footer');
    }
    /**
     * Marquages
     */
    public function marquages(){
        $data['title'] = 'Nos techniques de personnalisation | Pantacom';
		$data['description'] = 'Découvrez sur notre page dédiée l’ensemble des techniques de marquage pour nos différents objets et textiles promotionnels. Pantacom, spécialiste des objets durables et responsables. Devis et BAT gratuit.';
        $data['marquages'] = $this->marquage_model->get_marquages();
        $data['tiles_items'] = $this->Tile_model->get_tile_items_all();
        $data['parent_categories'] = $this->category_model->get_parent_categories_by_homepage_order();
        $data["site_settings"] = get_site_settings();
        $this->load->helper('url');
        $this->load->view('partials/_header', $data);
        $this->load->view('marquage/marquages_list', $data);
        $this->load->view('partials/_footer');
    }
    /**
     * Update Marquage
     */
    
    public function update_marquage($id)
    {
        //check userà
        $data['title'] = trans("update_marquage");
        //find marquage
        $data['marquage'] = $this->marquage_model->get_marquage_by_id($id);
        $data['admin_settings'] = get_admin_settings();
        //marquage not found
        if (empty($data['marquage'])) {
            redirect($this->agent->referrer());
        }
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/marquage/update_marquage', $data);
        $this->load->view('admin/includes/_footer');
    }
     /**
     * Update Marquage Post
     */
    public function update_marquage_post($id)
    {
        //check user
        if (!is_admin()) {
            redirect(admin_url() . 'login');
        }
        if ($this->marquage_model->update_marquage($id)) {
			$this->session->set_flashdata('success', trans("msg_marquage_added"));
			redirect(admin_url() . 'marquages');
		} else {
			$this->session->set_flashdata('error', trans("msg_error"));
			redirect($this->agent->referrer());
		}
    }
    /**
     * récupération de l'id de la video youtube
     */
    public function extract_video_id($url) {
        $search_string = "https://www.youtube.com/watch?v=";
        $index = strpos($url, $search_string);
        if ($index !== false) {
            return substr($url, $index + strlen($search_string));
        }
        return null; // Retourne null si le lien spécifique n'est pas trouvé
    }
    /**
     * get marquage by slug
     */
    public function get_marquage_bySlug($slug){
        $marquage = $this->marquage_model->get_marquage($slug);
        if ($marquage && is_object($marquage)) {
            $marquage->video = $this->extract_video_id($marquage->video);
            $data['title'] = $marquage->title_tag;
            $data['description'] = $marquage->description;
            $data['marquage'] = $marquage;
            $data['slug'] = $marquage->slug;
            $data['tiles_items'] = $this->Tile_model->get_tile_items_all();
            $data['parent_categories'] = $this->category_model->get_parent_categories_by_homepage_order();
            $data['products'] = $this->get_firsts_products_by_marquage_id($data['marquage']->id, 1);
            $data['total_products'] = $this->product_model->get_total_products_by_marquage_id($data['marquage']->id);
            $this->load->view('partials/_header', $data);
            $this->load->view('marquage/marquage', $data);
            $this->load->view('partials/_footer');
        } else {
            $this->error_404();
        }
    }

    public function get_firsts_products_by_marquage_id($id, $offset){
        $this->load->model('product_model');
		$products = $this->product_model->get_product_by_marquage_id($id, $offset);
        return $products;
    }

    public function get_more_products_by_marquageId($id, $offset){
        $this->load->model('product_model');
		$products = $this->product_model->get_product_by_marquage_id($id, $offset);
		$html = '';
		foreach ($products as $product) {
			// Vous pouvez utiliser la fonction de chargement de vue de CodeIgniter et passer les données nécessaires.
			// Notez que nous utilisons 'TRUE' en tant que troisième argument pour obtenir le rendu en tant que chaîne
			$html .= '<div class="col-6 col-sm-6 col-md-4 col-lg-3 col-product">';
			$html .= $this->load->view('product/_product_item', ['product' => $product, 'promoted_badge' => false], TRUE);
			$html .= '</div>';

		}
		echo $html;
	}
    
    /**
     * Delete Marquage Post
     */
   
    public function delete_marquage_post()
    {
         //check user
        if (!is_admin()) {
            redirect(admin_url() . 'login');
        }
        $id = $this->input->post('id', true);

        $marquage = $this->marquage_model->get_marquage_by_id($id);

        if (!empty($marquage)) {
            if ($this->marquage_model->delete_marquage($id)) {
                $this->session->set_flashdata('success', trans("msg_marquage_deleted"));
            } else {
                $this->session->set_flashdata('error', trans("msg_error"));
            }
        }
    }


}