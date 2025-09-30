<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Landing_controller extends Admin_Core_Controller
{
    public function __construct()
    {
        parent::__construct();
        //check user
        if (!is_admin()) {
            redirect(admin_url() . 'login');
        }
    }


    /**
     * Add Landing
     */
    public function add_landing()
    {
        $data['title'] = trans("add_landing");
        $data['admin_settings'] = get_admin_settings();
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/landing/add', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Add Landing Post
     */
    public function add_landing_post()
    {
        //validate inputs
        $this->form_validation->set_rules('title', trans("title"), 'required|xss_clean|max_length[500]');

        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('errors', validation_errors());
            $this->session->set_flashdata('form_data', $this->landing_model->input_values());
            redirect($this->agent->referrer());
        } else {
            if ($this->landing_model->add()) {
                //last id
                $last_id = $this->db->insert_id();
                //update slug
                $this->landing_model->update_slug($last_id);

                $this->session->set_flashdata('success', trans("msg_landing_added"));
                redirect($this->agent->referrer());
            } else {
                $this->session->set_flashdata('form_data', $this->landing_model->input_values());
                $this->session->set_flashdata('error', trans("msg_error"));
                redirect($this->agent->referrer());
            }
        }
    }


    /**
     * Landings
     */
    public function landings()
    {
        $data['title'] = trans("landings");
        $data['landings'] = $this->landing_model->get_landings_all();
        $data['lang_search_column'] = 2;
        $data['admin_settings'] = get_admin_settings();

        

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/landing/landings', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Update Landing
     */
    public function update_landing($id)
    {
        $data['title'] = trans("update_landing");

        //find landing
        $data['landing'] = $this->landing_model->get_landing_by_id($id);
        $data['admin_settings'] = get_admin_settings();
        //landing not found
        if (empty($data['landing'])) {
            redirect($this->agent->referrer());
        }

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/landing/update', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Update Landing Post
     */
    public function update_landing_post()
    {
        //validate inputs
        $this->form_validation->set_rules('title', trans("title"), 'required|xss_clean|max_length[500]');

        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('errors', validation_errors());
            $this->session->set_flashdata('form_data', $this->landing_model->input_values());
            redirect($this->agent->referrer());
        } else {
            //get id
            $id = $this->input->post('id', true);
            $redirect_url = $this->input->post('redirect_url', true);
            if ($this->landing_model->update($id)) {
                //update slug
                $this->landing_model->update_slug($id);
                $this->session->set_flashdata('success', trans("msg_updated"));
                if (!empty($redirect_url)) {
                    redirect($redirect_url);
                } else {
                    redirect(admin_url() . 'landings');
                }
            } else {
                $this->session->set_flashdata('form_data', $this->landing_model->input_values());
                $this->session->set_flashdata('error', trans("msg_error"));
                redirect($this->agent->referrer());
            }
        }
    }

    public function get_more_products_by_landing($id, $offset = 0) {
		$products = $this->product_model->get_product_by_landing_id($id, $offset);
		$html = '';
		foreach ($products as $product){
			$html .= $this->load->view('product/_product_item', ['product' => $product, 'promoted_badge' => false], TRUE);
		}
		echo $html;
	}

    public function generated_news_landings() {
        $this->load->model('product_model');
        $actualLanding = $this->landing_model->get_landings_order_by_id();
        $allLandingToGenerate = $this->landing_model->get_all_landing_to_generate();
        $actualLandingSlugs = array_column($actualLanding, 'slug');
        $landingToCreate = [
            'marque_fournisseur' => [],
            'certification' => [],
            'fabrication' => [],
            'pays_de_marquages' => []
        ];
    
        $landingToCreate['marque_fournisseur'] = array_filter(array_diff(
            array_column($allLandingToGenerate['marque_fournisseur'], 'name'),
            $actualLandingSlugs
        ), function($name) {
            return !in_array($name, ['Non renseigné', null, '']);
        });
    
        $landingToCreate['certification'] = array_filter(array_diff(
            array_column($allLandingToGenerate['certification'], 'name'),
            $actualLandingSlugs
        ), function($name) {
            return !in_array($name, ['Non renseigné', null, '']);
        });
    
        $landingToCreate['fabrication'] = array_filter(array_diff(
            array_column($allLandingToGenerate['fabrication'], 'name'),
            $actualLandingSlugs
        ), function($name) {
            return !in_array($name, ['Non renseigné', null, '']);
        });
    
        $modifiedPaysDeMarquages = array_map(function($item) {
            return 'marquage_' . $item->pays_de_marquage;
        }, $allLandingToGenerate['pays_de_marquages']);
        $landingToCreate['pays_de_marquages'] = array_filter(array_diff(
            $modifiedPaysDeMarquages,
            $actualLandingSlugs
        ), function($name) {
            return !in_array($name, ['Non renseigné', null, '']);
        });
    
        foreach($landingToCreate['marque_fournisseur'] as $marque){
            $this->landing_model->addAutoGenerateLanding($marque, 'marque');
        }
        foreach($landingToCreate['certification'] as $certif){
            $this->landing_model->addAutoGenerateLanding($certif, 'certification');
        }
        foreach($landingToCreate['fabrication'] as $fab){
            $this->landing_model->addAutoGenerateLanding($fab, 'fabrication');
        }
        foreach($landingToCreate['pays_de_marquages'] as $marquage){
            $this->landing_model->addAutoGenerateLanding($marquage, 'marquage');
        }
    
        $data['title'] = trans("landings");
        $data['landings'] = $this->landing_model->get_landings_all();
        $data['lang_search_column'] = 2;
        $data['admin_settings'] = get_admin_settings();
        echo 'ok';
    }

    public function add_products_to_landing() {
        $this->load->model('product_model');
        $data['landings'] = $this->landing_model->get_landings_all();
        $this->product_model->addProductsToLandings($data['landings']);
        echo 'ok products added';
    }

    public function update_landings_categories() {
        $data['landings'] = $this->landing_model->get_landings_all();
        $this->landing_model->update_landings_categories($data['landings']);
        echo 'ok categories added';
    }

    /**
     * Delete Landing Post
     */
    public function delete_landing_post()
    {
        $id = $this->input->post('id', true);

        $landing = $this->landing_model->get_landing_by_id($id);

        if (!empty($landing)) {
            if ($this->landing_model->delete($id)) {
                $this->session->set_flashdata('success', trans("msg_landing_deleted"));
            } else {
                $this->session->set_flashdata('error', trans("msg_error"));
            }
        }
    }


}
