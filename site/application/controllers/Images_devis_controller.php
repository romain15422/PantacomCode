<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Images_devis_controller extends Home_Core_Controller
{
    public function __construct(){
        parent::__construct();
        $this->token = getenv('SELLSY_TOKEN');
        $this->load->model('Images_model');
    }

    public function upload_images(){
        // Récupération du token depuis le header
        $headerToken = $this->input->get_request_header('x-auth-token', TRUE);

        // Vérification du token
        if (!$headerToken || $headerToken !== $this->token) {
            $response = array(
                'status'  => 'error',
                'message' => 'Accès refusé : Token invalide.'
            );
            return $this->output->set_content_type('application/json')->set_status_header(403)->set_output(json_encode($response));
        }

        //Récupérer et décoder le JSON du body
        $json_data = file_get_contents('php://input');
        $data = json_decode($json_data, true);

        //Vérifier la présence des champs requis
        if (!isset($data['reference']) || !isset($data['images']) || !is_array($data['images']) || !isset($data['referenceVariantEuropean']) || !isset($data['name']) ||!is_array($data['images_names']) || !isset($data['images_names']) || !isset($data['slider_id'])) {
            $response = array(
                'status'  => 'error',
                'message' => 'Les champs "reference", "referenceVariantEuropean", "name", "images", "images_names" et "slider_id" sont requis.'
            );
            return $this->output
                        ->set_content_type('application/json')
                        ->set_output(json_encode($response));
        }

        $reference    = $data['reference'];
        $referenceVariantEuropean = $data['referenceVariantEuropean'];
        $name         = $data['name'];
        $urls         = $data['images'];
        $images_names = $data['images_names'];
        $slider_id    = $data['slider_id'];

        //Définir le chemin d'upload
        $upload_path = FCPATH . 'uploads/imagesEuropean/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, false);
        }

        //Vérifier si le slider existe déjà sinon créer un nouvel id
        $slider_exist = $this->Images_model->getSliderExist($reference, $referenceVariantEuropean);
        if($slider_exist != null){
            $id_slider = $slider_exist;
            
            // Synchronisation : supprimer les images obsolètes
            $existingImages = $this->Images_model->getImagesForProduct($reference, $referenceVariantEuropean);
            foreach ($existingImages as $existingImage) {
                // Si l'URL existante n'est pas dans les nouvelles URLs envoyées
                if (!in_array($existingImage['url_image_european'], $urls)) {
                    // Supprimer le fichier physique
                    if (file_exists($existingImage['path'])) {
                        unlink($existingImage['path']);
                    }
                    // Supprimer de la base de données
                    $this->Images_model->deleteImageById($existingImage['id']);
                }
            }
        }else{
            $id_slider = $slider_id;
        }
        
        //Parcourir les URLs, télécharger et insérer en BDD
        foreach ($urls as $index => $url) {
            // Extraire l'extension à partir de l'URL
            $file_info = pathinfo($url);
            $extension = isset($file_info['extension']) ? $file_info['extension'] : 'jpg';
            // Générer un nom unique
            $file_name = basename($images_names[$index]).'.'.$extension;
            $save_path = $upload_path . $file_name;
            $new_url = base_url('uploads/imagesEuropean/'.$file_name);
            $imgExist = $this->Images_model->getImageExist($reference, $referenceVariantEuropean, $url);
            if($imgExist){
                continue;
            }
            try {
                // Télécharger l'image (en binaire)
                $this->download_image_with_curl($url, $save_path);
                // Insérer dans la base
                try{
                    $this->Images_model->addImage($reference, $referenceVariantEuropean, $url, $new_url, $save_path, $id_slider, $name);
                } catch (Exception $e) {
                    log_message('error', 'Erreur lors de l’insertion en base de données : ' . $e->getMessage());
                }
            } catch (Exception $e) {
                file_put_contents(APPPATH . 'logs/debug.log', 'Erreur téléchargement: ' . $e->getMessage() . "\n", FILE_APPEND);
            }
        }

        //Réponse finale
        $response = array(
            'status'  => 'success',
            'message' => 'Traitement effectué',
            'slider_url' => 'https://pantacom.fr/images-devis/'.$id_slider,
        );
        
        return $this->output->set_content_type('application/json')->set_output(json_encode($response));
        
    }

    //Endpoint pour supprimer les images d'une référence et d'un nom donné
    public function deleteUrl(){

        // Récupération du token depuis le header
        $headerToken = $this->input->get_request_header('x-auth-token', TRUE);

        // Vérification du token
        if (!$headerToken || $headerToken !== $this->token) {
            $response = array(
                'status'  => 'error',
                'message' => 'Accès refusé : Token invalide.'
            );
            return $this->output->set_content_type('application/json')->set_status_header(403)->set_output(json_encode($response));
        }

        //Récupérer et décoder le JSON du body
        $json_data = file_get_contents('php://input');
        $data = json_decode($json_data, true);

        //Vérifier la présence des champs requis
        if (!isset($data['reference']) || !isset($data['referenceVariantEuropean'])) {
            $response = array(
                'status'  => 'error',
                'message' => 'Les champs "référence" et "referenceVariantEuropean" sont requis.'
            );
            return $this->output->set_content_type('application/json')->set_output(json_encode($response));
        }

        $reference = $data['reference'];
        $referenceVariantEuropean = $data['referenceVariantEuropean'];

        //vérfier si les images existent
        $pathImages =$this->Images_model->getPathImages($reference, $referenceVariantEuropean);

        if(!empty($pathImages)){
            foreach ($pathImages as $image) {
                //Supprimer les fichiers
                try {
                    unlink($image['path']);
                    $this->Images_model->deleteImages($reference, $referenceVariantEuropean, $image['path']);
                } catch (Exception $e) {
                    $response = array(
                        'status'  => 'error',
                        'message' => 'Erreur lors de la suppression des images.',
                        "erreur" => $e->getMessage()
                    );
                    return $this->output->set_content_type('application/json')->set_output(json_encode($response));
                }
            }
            $response = array(
                'status'  => 'success',
                'message' => 'Images supprimées avec succès.'
            );
            return $this->output->set_content_type('application/json')->set_output(json_encode($response));
        }
        return;
    }

    //Fonction pour aller chercher tous les path des images du slider
    public function getImages($id_slider){
        $this->load->model('Category_model');
        $this->load->model('Tile_model');
        $data['title'] = 'Pantacom | Textiles & Goodies Publicitaires | Images du produit';
        $data['description'] = 'Vous recherchez des objets publicitaires et goodies à Nantes axé sur des produits éco-responsables ? Pantacom est votre solution ! Professionnel et soucieux d’une bonne collaboration, nous sommes là pour vous.';
        $data['images'] = $this->Images_model->getSliderImages($id_slider);
        if (empty($data['images'])) {
            $this->error_404();
        }
        $data["categories"] = $this->category_model->get_parent_categories();
		$data["site_settings"] = get_site_settings();
		$data['show_location_filter'] = false;
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
        $data['id_slider'] = $id_slider;
        $this->load->view('partials/_header', $data);
		$this->load->view('images_devis_sellsy/slider', $data);
		$this->load->view('partials/_footer');
    }

    private function download_image_with_curl($url, $save_path) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
        // Ajouter un User-Agent pour éviter les blocages
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36');
    
        //l'URL nécessite une authentification HTTP Basic
        $username = getenv('DEV_USERNAME');
        $password = getenv('DEV_PASSWORD');
        curl_setopt($ch, CURLOPT_HTTPAUTH, CURLAUTH_BASIC);
        curl_setopt($ch, CURLOPT_USERPWD, "$username:$password");
    
        $image_data = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $content_type = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        $error = curl_error($ch);
        curl_close($ch);
    
        // Vérification du code HTTP
        if ($http_code !== 200 || $image_data === false) {
            log_message('error', "Erreur lors du téléchargement de l'image ($url) - Code HTTP: $http_code - Erreur: $error");
            return false;
        }
    
        // Vérification du type MIME
        $allowed_mimes = array(
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
            'image/jp2',
            'image/avif'
        );
    
        if (!in_array($content_type, $allowed_mimes)) {
            log_message('error', "Type MIME non autorisé pour l’URL : $url. MIME: $content_type");
            return false;
        }
    
        // Vérification de l'intégrité du fichier téléchargé
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $detected_mime = $finfo->buffer($image_data);
    
        if (!in_array($detected_mime, $allowed_mimes)) {
            log_message('error', "Le contenu ne correspond pas à un fichier image valide : $url - MIME détecté : $detected_mime");
            return false;
        }
    
        // Enregistrer l'image téléchargée
        if (file_put_contents($save_path, $image_data)) {
            return true;
        } else {
            log_message('error', "Impossible d'écrire le fichier : $save_path");
            return false;
        }
    }

    public function download_images(){

        $this->load->helper('url');
        $this->load->helper('file');
    
        $id_slider = $this->input->get('id_slider');
        if (!$id_slider) {
            $this->output->set_content_type('application/json')->set_status_header(400)->set_output(json_encode(['error' => 'ID du slider manquant.']));
            return;
        }
    
        $images = $this->Images_model->getSliderImagesPath($id_slider);
    
        if (empty($images)) {
            $this->output->set_content_type('application/json')->set_status_header(404)->set_output(json_encode(['error' => 'Aucune image trouvee.']));
            return;
        }
    
        $name = isset($images[0]['name']) ? sanitize_filename($images[0]['name']) : "slider_images";
        $zip = new ZipArchive();
        $zipFileName = $name . '.zip';
        $zipFilePath = sys_get_temp_dir() . "/" . $zipFileName;
    
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
            $this->output->set_content_type('application/json')->set_status_header(500)->set_output(json_encode(['error' => 'Erreur lors de la creation du fichier ZIP.']));
            return;
        }
        $addedFiles = 0;
        foreach ($images as $image) {
            if (!isset($image['path'])) {
                continue;
            }
    
            $realPath = str_replace('\\', '', $image['path']);
            if (!file_exists($realPath)) {
                continue;
            }
    
            $imageName = basename($realPath);
            $zip->addFile($realPath, $imageName);
            $addedFiles++;
        }
    
        $zip->close();

        if ($addedFiles === 0) {
            unlink($zipFilePath);
            $this->output->set_content_type('application/json')->set_status_header(500)->set_output(json_encode(['error' => 'Aucune image valide pour creer un fichier ZIP.']));
            return;
        }
    
        if (!file_exists($zipFilePath)) {
            $this->output->set_content_type('application/json')->set_status_header(500)->set_output(json_encode(['error' => "Le fichier ZIP n'a pas été trouvé après fermeture : $zipFilePath."]));
            return;
        }
    
        // Envoi du ZIP
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $zipFileName . '"');
        header('Content-Length: ' . filesize($zipFilePath));
        readfile($zipFilePath);
        unlink($zipFilePath);
        exit;
    }
    public function error_404()
	{
		$data['title'] = "Error 404";
		$data['description'] = "Error 404";
		$data['keywords'] = "error,404";
        $this->load->model('Tile_model');
		$data['tiles_items'] = $this->Tile_model->get_tile_items_all();
		$this->load->view('partials/_header', $data);
		$this->load->view('errors/error_404_img_devis');
		$this->load->view('partials/_footer');
	}
}