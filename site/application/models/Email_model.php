<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . "third_party/swiftmailer/vendor/autoload.php";
require APPPATH . "third_party/phpmailer/vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Email_model extends CI_Model
{
    //send email activation
    public function send_email_activation($user_id)
    {
        $user_id = clean_number($user_id);
        $user = $this->auth_model->get_user($user_id);
        if (!empty($user)) {
            $token = $user->token;
            //check token
            if (empty($token)) {
                $token = generate_token();
                $data = array(
                    'token' => $token
                );
                $this->db->where('id', $user->id);
                $this->db->update('users', $data);
            }

            $data = array(
                'subject' => trans("confirm_your_account"),
                'to' => $user->email,
                'template_path' => "email/email_activation",
                'token' => $token
            );

            $this->send_email($data);
        }
    }

    //send email reset password
    public function send_email_reset_password($user_id)
    {
        $user_id = clean_number($user_id);
        $user = $this->auth_model->get_user($user_id);
        if (!empty($user)) {
            $token = $user->token;
            //check token
            if (empty($token)) {
                $token = generate_token();
                $data = array(
                    'token' => $token
                );
                $this->db->where('id', $user->id);
                $this->db->update('users', $data);
            }

            $data = array(
                'subject' => trans("reset_password"),
                'to' => $user->email,
                'template_path' => "email/email_reset_password",
                'token' => $token
            );

            $this->send_email($data);
        }
    }

    //send email newsletter
    public function send_email_newsletter($subscriber, $subject, $message)
    {
        if (!empty($subscriber)) {
            if (empty($subscriber->token)) {
                $this->newsletter_model->update_subscriber_token($subscriber->email);
                $subscriber = $this->newsletter_model->get_subscriber($subscriber->email);
            }

            $data = array(
                'subject' => $subject,
                'message' => $message,
                'to' => $subscriber->email,
                'template_path' => "email/email_newsletter",
                'subscriber' => $subscriber,
            );
            return $this->send_email($data);
        }
    }

    //send email
    public function send_email($data){
        // Chargement des variables d'environnement depuis le fichier .env
        if (file_exists(__DIR__ . '/../../.env')) {
            $lines = file(__DIR__ . '/../../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos(trim($line), '#') === 0) {
                    continue;
                }
                if (strpos($line, '=') !== false) {
                    list($name, $value) = explode('=', $line, 2);
                    $name = trim($name);
                    $value = trim($value, '"\''); // Enlever les guillemets si présents
                    putenv($name . '=' . $value);
                }
            }
        }
        
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.sendgrid.net';
            $mail->SMTPAuth = true;
            $mail->Username = getenv('MAIL_USERNAME');
            $mail->Password = getenv('MAIL_PASSWORD');
            $mail->SMTPSecure = 'tls';
            $mail->CharSet = 'UTF-8';
            $mail->Port = 587; 
            //Recipients
            $mail->setFrom('contact@pantacom.fr', 'Pantacom');
            
            $mail->addAddress($data['to']);
            if(isset($data['cc'])){
                $mail->addCC($data['cc']);
            }
            //Content
            $mail->isHTML(true);
            $mail->Subject = $data['subject'];
            $mail->Body = $this->load->view($data['template_path'], $data, TRUE);

            // Attachments
            $sess = $this->session->get_userdata('mds_pj');
            if (isset($sess['mds_pj']) && isset($sess['mds_pj']['paths'])) {
                foreach ($sess['mds_pj']['paths'] as $key => $path) {
                    $name = $sess['mds_pj']['names'][$key];
                    $mail->AddAttachment($path, $name);
                }
            }
            $mail->send();

            // Remove attachment temp files
            if (isset($sess['mds_pj']) && isset($sess['mds_pj']['paths'])) {
                $this->load->model('upload_model');
                $this->upload_model->delete_temp_image($sess['mds_pj']['paths']);
                $this->session->unset_userdata('mds_pj');
            }

            return true;
        } catch (Exception $e) {
            $this->session->set_flashdata('error', $mail->ErrorInfo);
            return false;
        }
    }
}
