<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sticker_controller extends Admin_Core_Controller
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
    public function add_sticker()
    {
        $data['title'] = "Création d'un sticker";
        $data['admin_settings'] = get_admin_settings();
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/sticker/add', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Add Landing Post
     */
    public function add_sticker_post()
    {
        //validate inputs
        $this->form_validation->set_rules('title', trans("title"), 'required|xss_clean|max_length[500]');

        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('errors', validation_errors());
            $this->session->set_flashdata('form_data', $this->sticker_model->input_values());
            redirect($this->agent->referrer());
        } else {
            if ($this->sticker_model->add()) {
                //last id
                $last_id = $this->db->insert_id();
                //update slug
                $this->sticker_model->update_slug($last_id);

                $this->session->set_flashdata('success', trans("msg_sticker_added"));
                redirect($this->agent->referrer());
            } else {
                $this->session->set_flashdata('form_data', $this->sticker_model->input_values());
                $this->session->set_flashdata('error', trans("msg_error"));
                redirect($this->agent->referrer());
            }
        }
    }


    /**
     * Landings
     */
    public function stickers()
    {
        $data['title'] = trans("stickers");
        $data['stickers'] = $this->sticker_model->get_stickers_all();

        $data['admin_settings'] = get_admin_settings();



        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/sticker/stickers', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Update Landing
     */
    public function update_sticker($id)
    {
        $data['title'] = "Modification d'un sticker";

        //find sticker
        $data['sticker'] = $this->sticker_model->get_sticker_by_id($id);
        $data['admin_settings'] = get_admin_settings();
        //sticker not found
        if (empty($data['sticker'])) {
            redirect($this->agent->referrer());
        }

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/sticker/update', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Update Landing Post
     */
    public function update_sticker_post()
    {
        //validate inputs
        $this->form_validation->set_rules('title', trans("title"), 'required|xss_clean|max_length[500]');

        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('errors', validation_errors());
            $this->session->set_flashdata('form_data', $this->sticker_model->input_values());
            redirect($this->agent->referrer());
        } else {
            //get id
            $id = $this->input->post('id', true);
            $redirect_url = $this->input->post('redirect_url', true);
            if ($this->sticker_model->update($id)) {
                //update slug
                $this->sticker_model->update_slug($id);
                $this->session->set_flashdata('success', trans("msg_updated"));
                if (!empty($redirect_url)) {
                    redirect($redirect_url);
                } else {
                    redirect(admin_url() . 'stickers');
                }
            } else {
                $this->session->set_flashdata('form_data', $this->sticker_model->input_values());
                $this->session->set_flashdata('error', trans("msg_error"));
                redirect($this->agent->referrer());
            }
        }
    }


    /**
     * Delete Landing Post
     */
    public function delete_sticker_post()
    {
        $id = $this->input->post('id', true);

        $sticker = $this->sticker_model->get_sticker_by_id($id);

        if (!empty($sticker)) {
            if ($this->sticker_model->delete($id)) {
                $this->session->set_flashdata('success', trans("msg_sticker_deleted"));
            } else {
                $this->session->set_flashdata('error', trans("msg_error"));
            }
        }
    }


}
