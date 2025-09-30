<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Echantillon_controller extends CI_Controller
{
    public function __construct(){
        parent::__construct();
        $this->load->model('Echantillon_model');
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

    public function add_echantillon(){
        try {
            $payload = [
                'status'  => 'success',
                'message' => 'Demande d\'échantillon envoyée avec succès.',
            ];
            if (!$this->recaptcha_verify_request()) {
                echo json_encode(array('status' => 'error', 'message' => 'Échec de la vérification reCAPTCHA. Veuillez réessayer.'));
                return;
            }
            // Si le champ website est rempli, c'est probablement un bot spam, donc on ignore la requête
            if (!empty($this->input->post('website2'))) {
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
                'adresse' => $this->input->post('adresse', TRUE),
                'ville' => $this->input->post('ville', TRUE),
                'code_postal' => $this->input->post('code_postal', TRUE),
                'pays' => $this->input->post('pays', TRUE),
                'created_at' => date('Y-m-d H:i:s')
            );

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

            $echantillon_id = $this->Echantillon_model->add_echantillon($data);
            if ($echantillon_id) {
                $data['echantillon_id'] = $echantillon_id;
                $data['email_type'] = 'echantillon';
                $this->send_email($data);
                echo json_encode(array('status' => 'success', 'message' => 'Demande d\'échantillon envoyée avec succès.'));
            } else {
                echo json_encode(array('status' => 'error', 'message' => 'Erreur lors de l\'ajout de l\'échantillon.'));
            }
        } catch (Exception $e) {
            echo json_encode(array('status' => 'error', 'message' => 'Erreur: ' . $e->getMessage()));
        }
	}

    public function send_email($dataEchantillon)
	{
        $echantillon_id = $dataEchantillon['echantillon_id'];
        $echantillon_id = clean_number($echantillon_id);
        $echantillon_product = $this->Echantillon_model->get_echantillon_product($dataEchantillon['product_id']);
        if (!empty($echantillon_id)) {
            // Send to Pantacom
            $data = array(
                'subject' => '#E'.$echantillon_id.' Échantillon du '.date('d/m/Y').' - '.$dataEchantillon['prenom'] .' '.$dataEchantillon['name'] . ' - ' . $dataEchantillon['societe'],
                'echantillon' => $dataEchantillon,
                'echantillon_products' => $echantillon_product,
                'to' => 'contact@pantacom.fr',
                'cc' => 'support201463@sellsy.net',
                'template_path' => "email/email_echantillon_pantacom"
            );
            $this->Email_model->send_email($data);
            //send to Client
            $data = array(
                'subject' => '#'.$echantillon_id.' Votre demande de echantillon du '.date('d/m/Y').' - Pantacom vous remercie !',
                'echantillon' => $dataEchantillon,
                'echantillon_products' => $echantillon_product,
                'to' => $dataEchantillon['mail'],
                'template_path' => "email/email_echantillon_client"
            );
            $this->Email_model->send_email($data);
        }
	}
}
