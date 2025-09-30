
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Critere_eco_controller extends Admin_Core_Controller
{
    public function __construct()
	{
		parent::__construct();
		$this->load->model('critere_eco_model');
        $this->load->model('Tile_model');
	}

    /**
	* Add critere_eco Item
	*/
	public function add_critere_eco_item()
	{
		if (!is_admin()) {
			redirect(admin_url() . 'login');
		}
		$data['title'] = trans("add_critere_eco");
		$data['admin_settings'] = get_admin_settings();
        $data['critere_eco_categories'] = $this->critere_eco_model->get_critere_eco_categories();
		$this->load->view('admin/includes/_header', $data);
		$this->load->view('admin/critere_eco/add', $data);
		$this->load->view('admin/includes/_footer');
	}
    /**
	* Add critere_eco Item
	*/
	public function add_critere_eco_categorie_item()
	{
        if (!is_admin()) {
			redirect(admin_url() . 'login');
		}
		$data['title'] = trans("add_critere_eco_categorie");
		$data['admin_settings'] = get_admin_settings();
        $data['critere_eco_categories'] = $this->critere_eco_model->get_critere_eco_categories();
		$this->load->view('admin/includes/_header', $data);
		$this->load->view('admin/critere_eco/add_categorie', $data);
		$this->load->view('admin/includes/_footer');
	}

    /**
	 * Add critere_eco Item Post
	 */
	public function add_critere_eco_post()
	{
        if (!is_admin()) {
			redirect(admin_url() . 'login');
		}
		if ($this->critere_eco_model->add_critere_eco()) {
			$this->session->set_flashdata('success', trans("msg_critere_eco_added"));
			redirect($this->agent->referrer());
		} else {
			$this->session->set_flashdata('error', trans("msg_error"));
			redirect($this->agent->referrer());
		}
	}
    /**
	 * Add critere_eco Item Post
	 */
    
	public function add_critere_eco_categorie_post()
	{
		if ($this->critere_eco_model->add_critere_eco_categorie()) {
			$this->session->set_flashdata('success', trans("msg_critere_eco_categorie_added"));
			redirect($this->agent->referrer());
		} else {
			$this->session->set_flashdata('error', trans("msg_error"));
			redirect($this->agent->referrer());
		}
	}

    /**
     * Criteres_eco admin
     */
    public function criteres_eco_admin()
    {
        if (!is_admin()) {
			redirect(admin_url() . 'login');
		}
        $data['title'] = trans("criteres_eco");
        $data['criteres_eco'] = $this->critere_eco_model->get_criteres_eco();
        $data['critere_eco_categories'] = $this->critere_eco_model->get_critere_eco_categories();
        $data['admin_settings'] = get_admin_settings();
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/critere_eco/criteres_eco_admin', $data);
        $this->load->view('admin/includes/_footer');
    }
    /*
     * Criteres eco categorie
     */
    public function criteres_eco_categorie_admin()
    {
        if (!is_admin()) {
			redirect(admin_url() . 'login');
		}
        $data['title'] = trans("critere_eco_categories");
        $data['critere_eco_categories'] = $this->critere_eco_model->get_critere_eco_categories();
        $data['admin_settings'] = get_admin_settings();
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/critere_eco/criteres_eco_categorie_admin', $data);
        $this->load->view('admin/includes/_footer');
    }

    /**
     * Criteres_eco
     */
    public function criteres_eco(){
        if (!is_admin()) {
			redirect(admin_url() . 'login');
		}
        $data['title'] = '';
		$data['description'] = '';
        $data['criteres_eco'] = $this->critere_eco_model->get_criteres_eco();
        $data['tiles_items'] = $this->Tile_model->get_tile_items_all();
        $this->load->view('partials/_header', $data);
        $this->load->view('critere_eco/criteres_eco_list', $data);
        $this->load->view('partials/_footer');
    }
    /**
     * Update Critere_eco
     */
    public function update_critere_eco($id)
    {
        if (!is_admin()) {
			redirect(admin_url() . 'login');
		}
        $data['title'] = trans("update_critere_eco");
        //find critere_eco
        $data['critere_eco'] = $this->critere_eco_model->get_critere_eco_by_id($id);
        $data['critere_eco_categories'] = $this->critere_eco_model->get_critere_eco_categories();
        $data['admin_settings'] = get_admin_settings();
        //critere_eco not found
        if (empty($data['critere_eco'])) {
            redirect($this->agent->referrer());
        }
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/critere_eco/update', $data);
        $this->load->view('admin/includes/_footer');
    }
     /**
     * Update Critere_eco Post
     */
    public function update_critere_eco_post($id)
    {
        if ($this->critere_eco_model->update_critere_eco($id)) {
			$this->session->set_flashdata('success', trans("msg_critere_eco_added"));
			redirect(admin_url() . 'critere_eco_admin');
		} else {
			$this->session->set_flashdata('error', trans("msg_error"));
			redirect($this->agent->referrer());
		}
    }
     /**
     * Update Critere_eco
     */
    public function update_critere_eco_categorie($id)
    {
        if (!is_admin()) {
			redirect(admin_url() . 'login');
		}
        $data['title'] = trans("update_critere_eco");
        //find critere_eco
        $data['critere_eco_categorie'] = $this->critere_eco_model->get_critere_eco_categorie_by_id($id);
        $data['admin_settings'] = get_admin_settings();
        //critere_eco not found
        if (empty($data['critere_eco_categorie'])) {
            redirect($this->agent->referrer());
        }
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/critere_eco/update_categorie', $data);
        $this->load->view('admin/includes/_footer');
    }
     /**
     * Update Critere_eco Post
     */
    public function update_critere_eco_categorie_post($id)
    {
        if ($this->critere_eco_model->update_critere_eco_categorie($id)) {
			$this->session->set_flashdata('success', trans("msg_critere_eco_categorie_added"));
			redirect(admin_url() . 'critere_eco_categorie_admin');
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
     * get critere_eco by id
     */
    public function get_critere_eco_bySlug($slug){
        $critere_eco = $this->critere_eco_model->get_critere_eco($slug);
        $critere_eco->video = $this->extract_video_id($critere_eco->video);
        $data['title'] = $critere_eco->title;
		$data['description'] = $critere_eco->description;
        $data['critere_eco'] = $critere_eco;
        $data['slug'] = $critere_eco->slug;
        $data['tiles_items'] = $this->Tile_model->get_tile_items_all();
        $this->load->view('partials/_header', $data);
        $this->load->view('critere_eco/critere_eco', $data);
        $this->load->view('partials/_footer');
    }
    
    /**
     * Delete Critere_eco Post
     */
    public function delete_critere_eco_post()
    {
        $id = $this->input->post('id', true);

        $critere_eco = $this->critere_eco_model->get_critere_eco_by_id($id);

        if (!empty($critere_eco)) {
            if ($this->critere_eco_model->delete_critere_eco($id)) {
                $this->session->set_flashdata('success', trans("msg_critere_eco_deleted"));
            } else {
                $this->session->set_flashdata('error', trans("msg_error"));
            }
        }
    }
     /**
     * Delete Critere_eco Post
     */

    public function delete_critere_eco_categorie_post()
    {
        $id = $this->input->post('id', true);

        $critere_eco = $this->critere_eco_model->get_critere_eco_categorie_by_id($id);

        if (!empty($critere_eco)) {
            if ($this->critere_eco_model->delete_critere_eco_categorie($id)) {
                $this->session->set_flashdata('success', trans("msg_critere_eco_categorie_deleted"));
            } else {
                $this->session->set_flashdata('error', trans("msg_error"));
            }
        }
    }


}