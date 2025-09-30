<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . "../vendor/autoload.php";
use Elasticsearch\ClientBuilder;


class Contact_model extends CI_Model
{

	//input values
	public function input_values()
	{
		$data = array(
			'name' => $this->input->post('name', true),
			'email' => $this->input->post('email', true),
			'message' => $this->input->post('message', true),
			'societe' => $this->input->post('societe', true),
			'telephone' => $this->input->post('telephone', true),
			'objet' => $this->input->post('objet', true)
		);
		return $data;
	}

	//add contact message
	public function add_contact_message()
	{
		//	Insert message
		$data = $this->input_values();
		$data['name'] = strtoupper($data['name']);
		$data["created_at"] = date('Y-m-d H:i:s');
		$res = $this->db->insert('contacts', $data);
		$id = $this->db->insert_id();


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
				'index' => 'contacts',
				'body'  => $data
		];
		if($_SERVER['SERVER_NAME'] == 'pantacom.fr') {
			$client->index($params);
		}

		$params = [
	    "index" => "contacts",
	    "body"  => [
				"_source" => false,
        "query" => [
					'match_all' => new \stdClass()
				]
			]
		];

		$elastic_res = $client->search($params);
		$count = $elastic_res['hits']['total']['value'] + 6040;

		//send email Pantacom
		$email_data = array(
			'subject' => '#C'.$count.' demande de contact du '.date('d/m/Y').' - '.$data['name'].' '. ' - ' . $data['societe'],
			'to' => 'contact@pantacom.fr',
			'cc' => 'support201463@sellsy.net',
			'template_path' 		=> "email/email_contact_message_pantacom",
			'message_id' 				=> $count,
			'message_societe' 	=> $data['societe'],
			'message_name' 			=> $data['name'],
			'message_telephone' => $data['telephone'],
			'message_objet' 		=> $data['objet'],
			'message_email' 		=> $data['email'],
			'message_message' 	=> $data['message']
		);


		$this->load->model('email_model');
		$this->email_model->send_email($email_data);

		//send email Client
		$email_data['template_path'] = "email/email_contact_message_client";
		$email_data['to'] = $data['email'];
		unset($email_data['cc']);
		$email_data['subject'] = '#'.$count.' Votre demande de contact du '.date('d/m/Y').' - PantaCom vous remercie !';
		return $this->email_model->send_email($email_data);
	}

	//get contact messages
	public function get_contact_messages()
	{
		$query = $this->db->get('contacts');
		return $query->result();
	}

	//get contact message
	public function get_contact_message($id)
	{
		$id = clean_number($id);
		$this->db->where('id', $id);
		$query = $this->db->get('contacts');
		return $query->result();
	}

	//get last contact messages
	public function get_last_contact_messages()
	{
		$this->db->limit(5);
		$query = $this->db->get('contacts');
		return $query->result();
	}

	//delete contact message
	public function delete_contact_message($id)
	{
		$id = clean_number($id);
		$contact = $this->get_contact_message($id);

		if (!empty($contact)) {
			$this->db->where('id', $id);
			return $this->db->delete('contacts');
		}
		return false;
	}
}
