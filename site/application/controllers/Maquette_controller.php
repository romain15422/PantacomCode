<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Maquette_controller extends CI_Controller
{
    public function __construct(){
        parent::__construct();
        $this->load->model('Maquette_model');
        $this->load->model('Email_model');
        $global_data['recaptcha_status'] = true;
		if (empty($this->general_settings->recaptcha_site_key) || empty($this->general_settings->recaptcha_secret_key)) {
			$global_data['recaptcha_status'] = false;
		}
		$this->recaptcha_status = $global_data['recaptcha_status'];
    }

    public function recaptcha_verify_request()
	{
		if (!$this->recaptcha_status) {
			return true;
		}

		$this->load->library('recaptcha');
		$recaptcha = $this->input->post('g-recaptcha-response');
		if (!empty($recaptcha)) {
			$response = $this->recaptcha->verifyResponse($recaptcha);
			if (isset($response['success']) && $response['success'] === true) {
				return true;
			}
		}
		return false;
	}

    public function add_maquette(){
        try {
            $payload = [
                'status'  => 'success',
                'message' => 'Demande de maquette envoyée avec succès.',
            ];
            if (!$this->recaptcha_verify_request()) {
                echo json_encode(array('status' => 'error', 'message' => 'Échec de la vérification reCAPTCHA. Veuillez réessayer.'));
                return;
            }
            // Si le champ website est rempli, c'est probablement un bot spam, donc on ignore la requête
            if (!empty($this->input->post('website'))) {
                return $this->output
                    ->set_status_header(200)
                    ->set_content_type('application/json', 'utf-8')
                    ->set_output(json_encode($payload));
            }
            $data = array(
                'societe' => $this->input->post('societe', TRUE),
                'name' => $this->input->post('name', TRUE),
                'prenom' => $this->input->post('prenom', TRUE),
                'mail' => $this->input->post('mail', TRUE),
                'phone' => $this->input->post('phone', TRUE),
                'comment' => $this->input->post('comment', TRUE),
                'product_id' => $this->input->post('product_id', TRUE),
                'created_at' => date('Y-m-d H:i:s')
            );

            $data['societe'] = trim((string)($data['societe'] ?? ''));
            $data['name']    = trim((string)($data['name'] ?? ''));
            $data['prenom']  = trim((string)($data['prenom'] ?? ''));

            // Interdits
            $forbidden_hard = '/[\$\%\*§\?\[\]\{\}_]/u'; // $, %, *, §, ?, [, ], {, }, _
            $concat = $data['societe'].$data['name'].$data['prenom'];
            if (preg_match($forbidden_hard, $concat)) {
                return $this->output
                    ->set_status_header(200)
                    ->set_content_type('application/json', 'utf-8')
                    ->set_output(json_encode($payload));
            }

            // Interdiction URL-like tokens dans societe/name/prenom ---
            $url_like = '/(?:(?:https?:\/\/)|:\/\/|\/\/|\bhttps?\b)/i'; // http://, https://, ://, //, http, https
            foreach (['societe','name','prenom'] as $f) {
                $val = (string)($data[$f] ?? '');
                if ($val !== '' && preg_match($url_like, $val)) {
                    return $this->output
                        ->set_status_header(200)
                        ->set_content_type('application/json', 'utf-8')
                        ->set_output(json_encode($payload));
                }
            }

            // Allowlist par type de champ ---
            $re_person  = '/^[\p{L}\p{M}\'\- ]{1,80}$/u';                 // prénom/nom: lettres, espaces, apostrophe, tiret
            $re_societe = '/^[\p{L}\p{M}\p{N} \'\-\.,&()\/]{1,120}$/u';   // société: + chiffres, . , & ( ) /

            if (!preg_match($re_person, $data['name']) ||
                !preg_match($re_person, $data['prenom']) ||
                !preg_match($re_societe, $data['societe'])) {
                return $this->output
                    ->set_status_header(200)
                    ->set_content_type('application/json', 'utf-8')
                    ->set_output(json_encode($payload));
            }
            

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
                // Stocker les chemins des fichiers et les noms dans la session pour utilisation ultérieure
                $this->session->set_userdata('mds_pj', ['paths' => $file_paths, 'names' => $file_names]);
            }
    
            $maquette_id = $this->Maquette_model->add_maquette($data);
            if ($maquette_id) {
                $data['maquette_id'] = $maquette_id;
                $data['email_type'] = 'maquette';
                $data['attachments'] = $file_paths;
                $data['files_name'] = $file_names; 
                $this->send_email($data);
                echo json_encode(array('status' => 'success', 'message' => 'Demande de maquette envoyée avec succès.'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Erreur lors de l\'ajout de la maquette.'));
            }
        } catch (Exception $e) {
            echo json_encode(array('status' => 'error', 'message' => 'Erreur: ' . $e->getMessage()));
        }
    }
    

    public function send_email($dataMaquette)
	{
        $maquette_id = $dataMaquette['maquette_id'];
        $maquette_id = clean_number($maquette_id);
        $maquette_product = $this->Maquette_model->get_maquette_product($dataMaquette['product_id']);
        if (!empty($maquette_id)) {
            // Send to Pantacom
            $data = array(
                'subject' => '#M'.$maquette_id.' maquette du '.date('d/m/Y').' - '.$dataMaquette['prenom'] .' '.$dataMaquette['name'] . ' - ' . $dataMaquette['societe'],
                'maquette' => $dataMaquette,
                'maquette_products' => $maquette_product,
                'to' => 'contact@pantacom.fr',
                'cc' => 'support201463@sellsy.net',
                'template_path' => "email/email_maquette_pantacom",
                'files_name' => $dataMaquette['files_name']
            );
            $this->Email_model->send_email($data);
            //send to Client
            $data = array(
                'subject' => '#'.$maquette_id.' Votre demande de maquette du '.date('d/m/Y').' - Pantacom vous remercie !',
                'maquette' => $dataMaquette,
                'maquette_products' => $maquette_product,
                'to' => $dataMaquette['mail'],
                'template_path' => "email/email_maquette_client"
            );
            $this->Email_model->send_email($data);
        }
	}
}
