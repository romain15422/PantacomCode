<?php
ini_set('memory_limit', '2048M');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$envPath = realpath(__DIR__ . '/../.env');
if ($envPath && file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($name, $value) = explode('=', $line, 2);
        putenv(trim($name) . '=' . trim($value));
    }
}
$hostname = getenv('DB_HOST');
$username = getenv('DB_USER');
$password = getenv('DB_PASSWORD');
$database = getenv('DB_NAME');
$db_handle = mysqli_connect($hostname, $username, $password, $database);

mysqli_set_charset($db_handle, "utf8");

/* Elastic Search Connexion */
use Elasticsearch\ClientBuilder;
require '../vendor/autoload.php';
$hosts = [
  'https://i-o-optimized-deployment-144b81.es.europe-west1.gcp.cloud.es.io:9243',
];
$elastic_password = getenv('ELASTIC_PASSWORD');
$client = ClientBuilder::create()
  ->setHosts($hosts)
  ->setBasicAuthentication('elastic', $elastic_password)
  ->build();
$elastic_docs = ['body' => []];
$elastic_doc_refCat = [];
$elastic_doc_refInterne = [];

function doesExistInExistingRefs($elastic_doc_refCat, $existingRefsCategories) {
  foreach ($existingRefsCategories as $existingRefCategory) {
      if ($existingRefCategory['ref'] == $elastic_doc_refCat['ref'] && $existingRefCategory['category'] == $elastic_doc_refCat['category']) {
          return 1; // Existe dans $existingRefsCategories
      }
  }
  return 0; // N'existe pas dans $existingRefsCategories
}

function getDocumentIdByRefAndCategory($client, $ref, $category, $indexName) {
  $params = [
    'index' => $indexName,
    'body' => [
      'query' => [
        'bool' => [
          'must' => [
            ['term' => ['ref.keyword' => $ref]],
            ['term' => ['category.keyword' => $category]]
          ]
        ]
      ]
    ],
    'size' => 1
  ];
  $response = $client->search($params);
  if ($response['hits']['total']['value'] > 0) {
    return $response['hits']['hits'][0]['_id'];
  }
  return null;
}

function extractDateFromReference($reference) {
  preg_match('/[a-zA-Z]+(\d{3})(\d{2})/', $reference, $matches);
  if (!empty($matches) && count($matches) === 3) {
      $dayOfYear = (int)$matches[1];
      $year = 2000 + (int)$matches[2];
      $date = new DateTime("{$year}-01-01");
      if($dayOfYear < 1 || $dayOfYear == 1) {
        return $date->format('Y-m-d');
      }
      $date->add(new DateInterval('P' . ($dayOfYear - 1) . 'D'));
      return $date->format('Y-m-d');
  }
  return null;
}



mysqli_query($db_handle, "UPDATE landings SET products = ''");


require_once(__DIR__.'/../application/third_party/simplexlsx/src/SimpleXLSX.php');

$directory = __DIR__.'/../import';
$scanned_directory = array_diff(scandir($directory), array('..', '.', '.DS_Store', 'Couleurs.xlsx', 'Couleurs_encre.xlsx', 'Custom_file.xlsx', 'liste_fournisseur_url.xlsx'));

$all_products_xls = [];
$landings = [];
$controls = [];
$landing_for_control = [];
$categories_for_control = [];

print("Entrez le nom d'un fournisseur (nom du dossier dans import) ou appuyer sur ENTRER pour selectionné tous les fournisseurs.");
$selectedFournisseur = readline("Quel fournisseur? ");

// $landings_in_db = $this->landing_model->get_landings_all();
$landings_in_db = mysqli_query($db_handle, 'SELECT * FROM landings');
foreach($landings_in_db as $landing_in_db) {
  $landing_for_control[] = $landing_in_db['id'];
}

$categories_in_db = mysqli_query($db_handle, 'SELECT * FROM categories');
// $categories_in_db = $this->category_model->get_categories_all();
foreach($categories_in_db as $category_in_db) {
  $categories_for_control[] = $category_in_db['id'];
}


$customs_in_db = [];
$customs_categories_in_db = [];
$customs = [];

/** Custom Field **/
$url_custom = __DIR__.'/../import/Custom_file.xlsx';
if ($xlsx_custom = SimpleXLSX::parse($url_custom)) {
  $header_values = $cutoms = [];
  $stop = false;
  foreach ( $xlsx_custom->rows() as $k => $r ) {
    if ( $k === 0 ) {
      $header_values = $r;
      continue;
    }
    $customId = $r[1]; // Assumons que l'identifiant unique est dans la deuxième colonne
    if (isset($customs[$customId])) {
      echo "Erreur : L'ID type custom '{$customId}' est en doublon.\n";
      $stop = true;
    }
    $customs[$customId] = array_combine( $header_values, $r );
  }
} else {
  echo SimpleXLSX::parseError();
}

if($stop) {
  die();
}

$field_order = 0;
$n = 1;
$encountered_ids = [];

foreach($customs as $custom) {
  $n += 1;
  if(empty($custom['famille custome file'])) break;

  $custom_name = $custom['famille custome file'];
  $customId = $custom['ID type custom'];

  $encountered_ids[$customId] = [
    'type' => $custom['type de custome file'],
    'line' => $n
  ];

  $field_id = null;

  if(in_array($custom_name, $customs_in_db)) {
    $field_id = array_search($custom_name, $customs_in_db);
  } else {
    $field_order++;
    $custom_field_datas = [
      'field_type' => 'checkbox',
      'is_required' => 0,
      'status' => 1,
      'field_order' => $field_order,
      'is_product_filter' => 1,
      'product_filter_key' => $custom_name,
    ];

    $sql = create_insert_query('custom_fields', $custom_field_datas);
    $result = mysqli_query($db_handle, $sql);
    $sql = "SELECT id FROM custom_fields WHERE product_filter_key = '$custom_name'";
    $result = mysqli_query($db_handle, $sql);
    $row = mysqli_fetch_assoc($result);
    $field_id = $row['id'];

    $custom_fields_lang_datas = [
      "field_id" => $field_id,
      "lang_id"  => 2,
      "name" => $custom_name
    ];

    $sql = create_insert_query('custom_fields_lang', $custom_fields_lang_datas);
    $result = mysqli_query($db_handle, $sql);


    $customs_in_db[$field_id] = $custom_name;
    $customs_categories_in_db[$field_id] = $custom['Catégorie site internet'];
  }

  if($field_id) {

    $option_name = $custom['type de custome file'];
    $option_id = $custom['ID type custom'];
    $common_id = generate_short_unique_id();

    $option_datas = [
      "id"       => $option_id,
      "field_id" => $field_id,
      "lang_id"  => 2,
			"field_option" => trim($option_name),
			"common_id" => $common_id
    ];
    if(!empty($option_datas["field_option"])){
      $sql = create_insert_query('custom_fields_options', $option_datas);
      $result = mysqli_query($db_handle, $sql);
    }
    else{
      die('error Custum_file.xlsx à la ligne : ' . $n);
    }
  } else {
    die('error $field_id : ' . $field_id);
  }
}

$existing_option_ids = [];
$query = "SELECT id FROM custom_fields_options";
$result = mysqli_query($db_handle, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $existing_option_ids[] = $row['id'];
}

$encountered_ids_list = array_keys($encountered_ids);

$ids_to_delete = array_diff($existing_option_ids, $encountered_ids_list);

if (!empty($ids_to_delete)) {
    $ids_to_delete_str = implode(',', $ids_to_delete);
    $delete_query = "DELETE FROM custom_fields_options WHERE id IN ($ids_to_delete_str)";
    $delete_result = mysqli_query($db_handle, $delete_query);
    
    if ($delete_result) {
        echo "Les ids suivants ont été supprimés de custom_fields_options : " . $ids_to_delete_str . PHP_EOL;
    } else {
        echo "Erreur lors de la suppression : " . mysqli_error($db_handle) . PHP_EOL;
    }
}



// Create custom_fields_category
foreach($customs_categories_in_db as $field_id => $customs_category_in_db) {

  $category_ids = explode(';', $customs_category_in_db);
  foreach($category_ids as $category_id) {
    $field_category_datas = array(
			'field_id' => $field_id,
			'category_id' => $category_id
		);
		// $this->db->insert('custom_fields_category', $field_category_datas);
    // Vérifier si la ligne existe déjà
    $sql = "SELECT COUNT(*) AS count FROM custom_fields_category WHERE category_id = $category_id AND field_id = $field_id";
    $result = mysqli_query($db_handle, $sql);

    if ($result) {
      $row = mysqli_fetch_assoc($result);
      $count = $row['count'];
      if ($count > 0) {
        // La ligne existe déjà
      } else {
        // Insérer la nouvelle ligne
        $insertSql = "INSERT INTO custom_fields_category (category_id, field_id) VALUES ($category_id, $field_id)";
        $insertResult = mysqli_query($db_handle, $insertSql);

        if ($insertResult) {
          // L'insertion a réussi
          print("Ligne custom_fields_category insérée avec succès.". PHP_EOL);
        } else {
          // Erreur lors de l'insertion
          print("Erreur lors de l'insertion custom_fields_category: " . mysqli_error($db_handle). PHP_EOL);
        }
      }
    } else {
      // Erreur lors de la vérification
      print("Erreur lors de la vérification : " . mysqli_error($db_handle). PHP_EOL);
    }
    $sql = create_insert_query('custom_fields_category', $field_category_datas);
    $result = mysqli_query($db_handle, $sql);
  }
}


$all_customs_categories_in_db = [];
$query = mysqli_query($db_handle, 'SELECT id FROM custom_fields_options');
foreach($query as $row) {
  $all_customs_categories_in_db[] = $row['id'];
}




/** COLORS **/
$url_color = __DIR__.'/../import/Couleurs.xlsx';
if ($xlsx_color = SimpleXLSX::parse($url_color)) {
  $header_values = $colors = [];
  foreach ( $xlsx_color->rows() as $k => $r ) {
    if ( $k === 0 ) {
      $header_values = $r;
      continue;
    }
    $colors[$r[1]] = array_combine( $header_values, $r );
  }
} else {
  echo SimpleXLSX::parseError();
}


$product_colors_grey = [];
$product_colors_unique = [];
$product_colors_drapeau = [];
$product_colors_chromatique = [];

foreach($colors as $color) {
  $color_datas = [
    'family' => $color['famille'],
    'name' => $color['couleur'],
    'hex' => $color['hex code'],
  ];

  $rgb = hexToRgb($color_datas['hex']);

  if($color['famille'] == 'pantone' || $color['famille'] == 'sur-mesure') {
    $product_colors_chromatique[] = ['hex' => $color['hex code'], 'name' => $color['couleur'], 'family' => $color['famille']];
  } else if($color['famille'] == 'drapeaux') {
    $product_colors_drapeau[] = ['hex' => $color['hex code'], 'name' => $color['couleur'], 'family' => $color['famille']];
  } else if($rgb[0] == $rgb[1] && $rgb[1] == $rgb[2]) {
    $product_colors_grey[] = ['hex' => $color['hex code'], 'name' => $color['couleur'], 'family' => $color['famille']];
  } else {
    $product_colors_unique[] = ['hex' => $color['hex code'], 'name' => $color['couleur'], 'family' => $color['famille']];
  }

}

// Sort grey
sort($product_colors_grey);

// Sort colors
$colors = $product_colors_unique;
foreach ($colors as &$color) {
  $color['hsl'] = hexToHsl($color['hex']);
}
usort($colors, function ($a, $b) {
    //Compare the hue when they are in the same "range"
    if(!huesAreinSameInterval($a['hsl']['h'],$b['hsl']['h'])){
       if ($a['hsl']['h'] < $b['hsl']['h'])
           return -1;
       if ($a['hsl']['h'] > $b['hsl']['h'])
           return 1;
    }
    if ($a['hsl']['l'] < $b['hsl']['l'])
        return 1;
    if ($a['hsl']['l'] > $b['hsl']['l'])
        return -1;
    if ($a['hsl']['s'] < $b['hsl']['s'])
         return -1;
    if ($a['hsl']['s'] > $b['hsl']['s'])
          return 1;
    return 0;
 });
$product_colors_unique = array_reverse($colors);

$product_color_all = array_merge(
  $product_colors_unique,
  $product_colors_grey,
  $product_colors_drapeau,
  $product_colors_chromatique
);

foreach($product_color_all as $color) {
  $color_datas = [
    'family' => $color['family'],
    'name' => $color['name'],
    'hex' => $color['hex'],
  ];
  // $this->db->insert('product_colors', $color_datas);
  $sql = create_insert_query('product_colors', $color_datas);
  mysqli_query($db_handle, $sql);
}

$colors_ref = [];
// $query = $this->db->get('product_colors');
$query = mysqli_query($db_handle, 'SELECT * FROM product_colors');
foreach ($query as $row) {
  $colors_ref[] = $row;
}


function _get_color_datas($name, $colors_ref) {
  $res = false;
  foreach($colors_ref as $color_ref) {
    if($color_ref['name'] == $name) {
      $res = $color_ref;
    }
  }
  return $res;
}  

// COLORS ENCRE
$color_families_for_search = ["rouge", "violet", "bleu", "vert", "jaune", "marron", "orange", "rose", "gris", "naturel", "blanc", "transparent", "noir", "pantone", "sur-mesure"];

$url_color = __DIR__.'/../import/Couleurs_encre.xlsx';
if ($xlsx_color = SimpleXLSX::parse($url_color)) {
  $header_values = $colors = [];
  foreach ( $xlsx_color->rows() as $k => $r ) {
    if ( $k === 0 ) {
      $header_values = $r;
      continue;
    }
    $colors[$r[1]] = array_combine( $header_values, $r );
  }
} else {
  echo SimpleXLSX::parseError();
}

foreach($colors as $color) {
  $color_datas = [
    'family' => $color['famille'],
    'name' => $color['couleur'],
    'hex' => $color['hex code'],
  ];
  // $this->db->insert('product_colors_encre', $color_datas);
  $sql = create_insert_query('product_colors_encre', $color_datas);
  mysqli_query($db_handle, $sql);
}


$encres_ref = [];
// $query = $this->db->get('product_colors_encre');
$query = mysqli_query($db_handle, 'SELECT * FROM product_colors_encre');

foreach ($query as $row) {
  $encres_ref[] = $row;
}

function _get_encre_datas($name, $encres_ref) {
  $res = false;
  foreach($encres_ref as $encre_ref) {
    if($encre_ref['name'] == $name) {
      $res = $encre_ref;
    }
  }
  return $res;
}

$marquagesBdd = [];
$sql = "SELECT id, slug FROM marquages";
$result = mysqli_query($db_handle, $sql);
while ($row = mysqli_fetch_assoc($result)) {
  $marquagesBdd[$row['id']] = $row['slug'];
}

if(!empty($selectedFournisseur)){
  $sql = 'SELECT elastic_index_name FROM general_settings WHERE id = 1';
  $result = mysqli_query($db_handle, $sql);
  $row = mysqli_fetch_assoc($result);
  $indexName = $row['elastic_index_name'];
  $indexSettings = [
    'index' => $indexName,
    'body' => [
        'settings' => [
            'max_result_window' => 25000
        ]
    ]
  ];
  
  $client->indices()->putSettings($indexSettings);
  
  // 1. Récupérez les produits existants dans Elasticsearch avec leur catégorie
  $existingRefsCategories = [];
  
  $params = [
      'index' => $indexName,
      'body' => [
          '_source' => ['ref', 'category'],
          'query' => [
              'match_all' => new \stdClass()
          ],
          'size' => 25000 // Limite augmentée à 25 000
      ]
  ];
  
  $response = $client->search($params);
  
  foreach ($response['hits']['hits'] as $hit) {
    // Vérifiez si 'ref' et 'category' existent et sont non vides.
    if (isset($hit['_source']['ref']) && !empty($hit['_source']['ref']) && isset($hit['_source']['category']) && !empty($hit['_source']['category'])) {
      $ref = $hit['_source']['ref']; // 'ref' est une chaîne de caractères
      $firstCategory = $hit['_source']['category'][0]; // Prendre le premier élément du tableau 'category'
  
      $existingRefsCategories[] = [
        'ref' => $ref,
        'category' => $firstCategory
      ];
    }
  }
  $fournisseur = $selectedFournisseur;

  // Échappez le nom du fournisseur pour éviter les injections SQL
  $fournisseur = mysqli_real_escape_string($db_handle, $fournisseur);
  
  // Vérifiez si le fournisseur existe déjà dans la base de données
  $sql = "SELECT fournisseur_id FROM fournisseur WHERE name = '$fournisseur'";
  $result = mysqli_query($db_handle, $sql);
  $row = mysqli_fetch_assoc($result);
  
  // Si le fournisseur existe déjà, récupérez son ID
  if ($row) {
      $fournisseur_id = $row['fournisseur_id'];
  } else {
      // Si le fournisseur n'existe pas, vérifiez si le fichier correspondant existe
      $url = __DIR__ . '/../import/' . $fournisseur . '/bdd.xlsx';
      if (file_exists($url)) {
          // Si le fichier existe, ajoutez le fournisseur à la base de données
          $arrayFournisseur = ['name' => $fournisseur];
          $sql = create_insert_query('fournisseur', $arrayFournisseur);
          $result = mysqli_query($db_handle, $sql);
  
          // Récupérez l'ID du fournisseur nouvellement créé
          $fournisseur_id = mysqli_insert_id($db_handle);
      } else {
          // Gérez l'erreur: le fichier n'existe pas
          echo "Le fichier $url n'existe pas.";
      }
  }

  $url = __DIR__.'/../import/'.$fournisseur.'/bdd.xlsx';

  if ($xlsx = SimpleXLSX::parse($url)) {
    $header_values = $products = [];
    foreach ( $xlsx->rows() as $k => $r ) {
      if ( $k === 0 ) {
        $header_values = $r;
        continue;
      }
      $products[] = array_combine( $header_values, $r );
    }
  } else {
    echo SimpleXLSX::parseError();
  }
  $VideosFinal = [];
  $productsArrayComplete = [];
  $datasProductCateFinal = [];
  $n = 0;

  // Initialisation du tableau videos final
  foreach($products as $product) {
    $n++;
    if($n < 3) continue;

    if($product['x_studio_en_ligne'] == 0) continue;

    $marque_fournisseur = trim($product['marque_fournisseur']); // Supprime les espaces avant et après la chaîne
    if(!empty($marque_fournisseur) && strtolower($marque_fournisseur) != 'marque fournisseur' && strtolower($marque_fournisseur) != 'non renseigné'){
      //check si marque fournisseur est dans la table marque_fournisseur
      $marque_fournisseur_escaped = mysqli_real_escape_string($db_handle, $marque_fournisseur);
      $sql = "SELECT id FROM marque_fournisseur WHERE name = '$marque_fournisseur_escaped'";
      $result = mysqli_query($db_handle, $sql);
      $row = mysqli_fetch_assoc($result);
      //si elle y est je récupérer l'id
      if($result->num_rows > 0){
        $marque_fournisseur_id = $row['id'];
      }
      //si elle n'y est pas la créer dans la table et je récupère l'id
      else{
        $sql = create_insert_query('marque_fournisseur', ['name' => $marque_fournisseur_escaped]);
        $result = mysqli_query($db_handle, $sql);
        if ($result) {
          $marque_fournisseur_id = mysqli_insert_id($db_handle);
        }
      }
    }
    else{
      $marque_fournisseur_id = null;
    }

    $will_insert = true;

    // echo "\r\n" . 'Product : ' . $fournisseur . ' - ' .$product['x_studio_rfrence_pantacom'];
    // if($product['x_studio_rfrence_pantacom'] != 'CA.840') continue;


    $public_categ_ids = explode(';', $product['public_categ_ids']);

    $controls[$product['x_studio_rfrence_pantacom']] = [];

    /*- Conrol -*/
    if(empty($product['x_studio_seo_meta'])) {
      $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur x_studio_seo_meta vide';
    }

    if(empty($product['x_studio_seo_title'])) {
      $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur x_studio_seo_title vide';
    }

    if(empty($product['website_description'])) {
      $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur website_description vide';
    }


    if(!empty($product['pays_de_marquage']) && !in_array($product['pays_de_marquage'], ['Non renseigné', 'france', 'europe'])){
      $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur pays_de_marquage : ' . $product['pays_de_marquage'];
      print("Erreur sur la colonne pays_de_marquages, vérifié que la variable est egal à Non renseigné ou france ou europe");
      $will_insert = false;
    }

    if($product['x_studio_qts_minimales_de_commandes'] != 'Non renseigné' && !is_int($product['x_studio_qts_minimales_de_commandes'])) {
      $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur x_studio_qts_minimales_de_commandes non numérique';
    }


    if($product['x_studio_qts_minimales_de_commandes'] != 'Non renseigné') {
      $x_studio_qts_minimales_de_commandes = (int) $product['x_studio_qts_minimales_de_commandes'];
    } else {
      $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur x_studio_qts_minimales_de_commandes non numérique';
      $x_studio_qts_minimales_de_commandes = 1;
    }

    //  Vignettes
    $fabs = [
      'eco' => false,
      'fab_france' => false,
      'fab_europe' => false,
      'assemble_france' => false,
      'assemble_europe' => false
    ];

    $vignettes = explode(';', $product['x_studio_vignette']);
    
    foreach($vignettes as $vignette) {
      /*- CONTROL -*/
      if($vignette != 'Non renseigné' && $vignette != null) {
        // Si $vignette est une clé dans $fabs, mettez sa valeur à true.
        if(array_key_exists($vignette, $fabs)) {
          $fabs[$vignette] = true;
        } else {
          // S'il n'existe pas, enregistrez une erreur.
          $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur x_studio_vignette : ' . $vignette;
        }
      }
    }

    $price = 0;
    if(in_array($product['x_studio_prix_site'], ['Non renseigné', 'Sur devis'])) {
      $price = 0;
    } else {
      $price = (float) $product['x_studio_prix_site'] * 100;
    }
    $datas = [
      'title'                             => $product['name'],
      'slug'                              => str_slug($product['name']),
      'fournisseur_id'                    => $fournisseur_id,
      'product_type'                      => 'physical',
      'listing_type'                      => 'sell_on_site',
      'price'                             => $price,
      'quantity'                          => 1000000,
      'status'                            => 1,
      'currency'                          => 'EUR',
      'description'                       => $product['website_description'],
      'user_id'                           => 1,
      'visibility'                        => 1,
      'is_sold'                           => 0,
      'is_deleted'                        => 0,
      'is_draft'                          => 0,

      'x_studio_image_title'              => $product['x_studio_image_title'],
      'landing'                           => $product['landing'],

      'x_studio_en_ligne'                 => $product['x_studio_en_ligne'],
      'x_studio_rfrence_fournisseur'      => $product['x_studio_rfrence_fournisseur'],
      'url_produit_fournisseur'           => $product['url_produit_fournisseur'],
      'x_studio_rfrence_web'              => $product['x_studio_rfrence_web'],
      'x_studio_rfrence_pantacom'         => $product['x_studio_rfrence_pantacom'],

      'x_studio_seo_title'                => $product['x_studio_seo_title'],
      'x_studio_seo_meta'                 => $product['x_studio_seo_meta'],

      'marque_fournisseur_id'             => $marque_fournisseur_id,
      'x_studio_couleurs'                 => $product['x_studio_couleurs'],
      'x_studio_matiere_principale'       => $product['x_studio_matiere_principale'],
      'x_studio_dimension'                => $product['x_studio_dimension'],
      'weight'                            => $product['weight'],
      'x_studio_couleur_de_lencre'        => $product['x_studio_couleur_de_lencre'],

      'x_studio_prix_site'                => $price,
      'x_studio_prix_indicatifs_site'     => $product['x_studio_prix_indicatifs_site'],

      'x_studio_qts_minimales_de_commandes'=> $x_studio_qts_minimales_de_commandes,

      'x_studio_garantie_du_produit'      => $product['x_studio_garantie_du_produit'],

      'pays_de_marquage'                  => $product['pays_de_marquage'],
      'lieu_personnalisation'             => $product['lieu_personnalisation'],
      'pays_origin'                       => $product['pays_origin'],

      'external_link'                     => isset($product['external_link']) ? $product['external_link'] : ''
    ];

    $created_at_rfr_fournisseur = extractDateFromReference($product['x_studio_rfrence_web']);

    /** COLORS **/
    $elastic_doc_colors = [];
    if(!empty($product['x_studio_couleurs']) && $product['x_studio_couleurs'] != 'Non renseigné') {
      //$product['x_studio_couleurs'] = str_replace($color_ref->name, $color_ref->id, $product['x_studio_couleurs']);

      $product_colors = [];
      $product_colors_multi = [];
      $product_colors_chromatique = [];

      foreach(explode(';', $product['x_studio_couleurs']) as $colors_list) {

        $colors = explode('/', $colors_list);

        if(count($colors) > 1) {
          // COLOR MULTI
          $ids = [];
          foreach($colors as $color) {
            $color_datas = _get_color_datas($color, $colors_ref);
            if(!$color_datas) {
              print("\r\nProblème pour la couleur multi de l'article : " . $product['x_studio_rfrence_pantacom'] . "  (" . $product['name'] . ") - ");
              print("\r\nCouleurs : " . $color);
            } else {
              $ids[] = $color_datas['id'];

              // index color for search
              // if(in_array($color_datas['family'], $color_families_for_search)) {
              //   $datas['color_'.str_replace("sur-", "", $color_datas['family'])] = 1;
              // }

              // Color for Elasticsearch
              $elastic_doc_colors[] = $color_datas['family'];
            }
          }
          $product_colors_multi[] = implode('/', $ids);
        } else {
          // COLOR UNIQUE
          $color_datas = _get_color_datas($colors[0], $colors_ref);
          if(!$color_datas) {
            print("\r\nProblème pour la couleur de l'article : " . $product['x_studio_rfrence_pantacom'] . "  (" . $product['name'] . ") - ");
            print("\r\nCouleurs : " . $colors[0]);
          } else {
            if($color_datas['family'] == "pantone") {
              $product_colors_chromatique[] = $color_datas['id'];
            } else {
              $product_colors[] = $color_datas['id'];
            }
            // Color for Elasticsearch
            $elastic_doc_colors[] = $color_datas['family'];
          }
        }
      }
      sort($product_colors);
      sort($product_colors_multi);
      $x_studio_couleurs = array_merge($product_colors, $product_colors_multi, $product_colors_chromatique);
      $datas['colors'] = implode(';', $x_studio_couleurs);
    }
    /** Colors Encre **/

    if(!empty($product['x_studio_couleur_de_lencre']) && $product['x_studio_couleur_de_lencre'] != 'Non renseigné') {
      $product_colors = [];
      $product_colors_multi = [];

      foreach(explode(';', $product['x_studio_couleur_de_lencre']) as $color) {
        $colors = explode('/', $color);

        if(count($colors) > 1) {

          $ids = [];
          foreach($colors as $color) {
            $color_datas = _get_encre_datas($color, $encres_ref);

            if(!$color_datas) {
              print("\r\n\r\nProblème pour l'encre multi de l'article : " . $product['x_studio_rfrence_pantacom'] . "  (" . $product['name'] . ") - ");
              print('Encre : ' . $color);
            } else {
              $ids[] = $color_datas['id'];
            }
          }
          $product_colors_multi[] = implode('/', $ids);
        } else {

          $color_datas = _get_encre_datas($color, $encres_ref);

          if($color_datas) {
            $product_colors[] = $color_datas['id'];
          } else {
              print("\r\n\r\nProblème pour l'encre de l'article : " . $product['x_studio_rfrence_pantacom'] . "  (" . $product['name'] . ") - ");
              ptint('Encre : ' . $color);
          }
        }
      }
      $product_colors = array_merge($product_colors, $product_colors_multi);
      $datas['colors_encre'] = implode(';', $product_colors);

    }

    /** End Colors **/
    $all_products_xls[$product['x_studio_rfrence_pantacom']] = $datas;

    if($will_insert) {
      $sql = create_insert_query('products', $datas);
      $result = mysqli_query($db_handle, $sql);
      $sql = "SELECT id FROM products WHERE x_studio_rfrence_web = '$product[x_studio_rfrence_web]'";
      $result = mysqli_query($db_handle, $sql);
      $row = mysqli_fetch_assoc($result);
      $product_id = $row['id'];
      array_push($productsArrayComplete, $product['x_studio_rfrence_web']);
    }
    
    // Récupération de tous les fabrication_id associés au produit dans la base de données
    $sql = "SELECT fabrication_id FROM product_fabrications WHERE product_id = $product_id";
    $result = mysqli_query($db_handle, $sql);
    $current_fabrications = [];
    while ($row = mysqli_fetch_assoc($result)) {
      $current_fabrications[] = $row['fabrication_id'];
    }

    // Parcours du tableau $vignettes et construction d'un tableau des nouveaux fabrication_id
    $new_fabrications = [];
    foreach ($vignettes as $vignette) {
      $vignette = trim($vignette);
      if ($vignette !== "" && strtolower($vignette) !== "non renseigné" && strtolower($vignette) !== "null") {
        $vignette = mysqli_real_escape_string($db_handle, $vignette);
        $sql = "SELECT id FROM fabrication WHERE name = '$vignette'";
        $result = mysqli_query($db_handle, $sql);
        $row = mysqli_fetch_assoc($result);
        if ($row) {
          $fabrication_id = $row['id'];
          $new_fabrications[] = $fabrication_id;

          $check_sql = "SELECT * FROM product_fabrications WHERE product_id = $product_id AND fabrication_id = $fabrication_id";
          $check_result = mysqli_query($db_handle, $check_sql);
          if (mysqli_num_rows($check_result) == 0) {
            $sql = "INSERT INTO product_fabrications (product_id, fabrication_id) VALUES ($product_id, $fabrication_id)";
            $insert_result = mysqli_query($db_handle, $sql);
            if (!$insert_result) {
              echo "Erreur lors de l'insertion pour la vignette $vignette: " . mysqli_error($db_handle) . "\n\r";
            }
          }
        }
      }
    }

    // Trouver les fabrications à supprimer
    $to_delete = array_diff($current_fabrications, $new_fabrications);

    // Supprimer les fabrications non présentes dans $vignettes
    foreach ($to_delete as $delete_id) {
      $sql = "DELETE FROM product_fabrications WHERE product_id = $product_id AND fabrication_id = $delete_id";
      $delete_result = mysqli_query($db_handle, $sql);
      if (!$delete_result) {
        echo "Erreur lors de la suppression de la fabrication avec l'ID $delete_id pour le produit $product_id: " . mysqli_error($db_handle) . "\n\r";
      }
    }

    //ajout des liste des marquages pour chaque produit
    $techniques_marquage = explode(';', $product['x_studio_technique_possible_de_marquage']);
    foreach($techniques_marquage as $technique_marquage) {
      if($technique_marquage != 'Non renseigné') {
        // Vérifiez si l'entrée existe déjà
        $check_sql = "SELECT * FROM marquage_product WHERE marquage_id = '$technique_marquage' AND product_id = '$product_id'";
        $check_result = mysqli_query($db_handle, $check_sql);

        // Si aucune entrée n'existe, effectuez l'insertion
        if (mysqli_num_rows($check_result) == 0) {
          $data_marquage_product = ['marquage_id' => $technique_marquage, 'product_id' => $product_id];
          $sql = create_insert_query('marquage_product', $data_marquage_product);
          $result = mysqli_query($db_handle, $sql);
          
          if (!$result) {
            echo "Erreur lors de l'insertion : " . mysqli_error($db_handle). " -->  product: " . $product['x_studio_rfrence_pantacom'];
          }
        }
      }
    }
    //suppression des duo marquage product qui sont présente en bdd mais pas sur excel
    // Construisez la liste des marquage_id à conserver
    $ids_to_keep = [];
    foreach($techniques_marquage as $technique_marquage) {
      if($technique_marquage != 'Non renseigné') {
        $ids_to_keep[] = "'" . mysqli_real_escape_string($db_handle, $technique_marquage) . "'";
      }
    }
    $ids_to_keep_string = implode(',', $ids_to_keep);

    // Supprimez les entrées qui ne sont pas dans cette liste
    if (!empty($ids_to_keep_string)) {
      $delete_sql = "DELETE FROM marquage_product WHERE product_id = '$product_id' AND marquage_id NOT IN ($ids_to_keep_string)";
      $delete_result = mysqli_query($db_handle, $delete_sql);
      if (!$delete_result) {
        echo "Erreur lors de la suppression : " . mysqli_error($db_handle);
      }
    }


    //ajout des duo de critere eco/product et suppression de celle existante en bdd mais non présente dans l'excel
    $criteres_eco = explode(';', $product['critere_eco_id']);
    foreach($criteres_eco as $critere_eco) {
      if(!empty($critere_eco) && $critere_eco != 'Non renseigné') {
        // Vérifiez si l'entrée existe déjà
        $check_sql = "SELECT * FROM critere_eco_product WHERE critere_eco_id = '$critere_eco' AND product_id = '$product_id'";
        $check_result = mysqli_query($db_handle, $check_sql);

        // Si aucune entrée n'existe, effectuez l'insertion
        if (mysqli_num_rows($check_result) == 0) {
          $data_critere_eco_product = ['critere_eco_id' => $critere_eco, 'product_id' => $product_id];
          $sql = create_insert_query('critere_eco_product', $data_critere_eco_product);
          $result = mysqli_query($db_handle, $sql);
          
          if (!$result) {
            echo "Erreur lors de l'insertion : " . mysqli_error($db_handle). " -->  product: " . $product['x_studio_rfrence_pantacom'];
          }
        }
      }
    }
    //suppression des duo critere_eco product qui sont présente en bdd mais pas sur excel
    // Construisez la liste des critere_eco_id à conserver
    $ids_to_keep = [];
    foreach($criteres_eco as $critere_eco) {
      if(!empty($critere_eco) && $critere_eco != 'Non renseigné') {
        $ids_to_keep[] = "'" . mysqli_real_escape_string($db_handle, $critere_eco) . "'";
      }
    }
    $ids_to_keep_string = implode(',', $ids_to_keep);

    // Supprimez les entrées qui ne sont pas dans cette liste
    if (!empty($ids_to_keep_string)) {
      $delete_sql = "DELETE FROM critere_eco_product WHERE product_id = '$product_id' AND critere_eco_id NOT IN ($ids_to_keep_string)";
      $delete_result = mysqli_query($db_handle, $delete_sql);
      if (!$delete_result) {
        echo "Erreur lors de la suppression : " . mysqli_error($db_handle);
      }
    } 


    $certifications = explode(';', $product['certification']);
    // Étape 1 : Récupérer les certifications existantes pour ce produit
    $existingCertificationsQuery = "SELECT certif_id FROM certif_products WHERE product_id = '$product_id'";
    $existingCertificationsResult = mysqli_query($db_handle, $existingCertificationsQuery);
    $existingCertifications = [];
    if ($existingCertificationsResult) {
      while ($row = mysqli_fetch_assoc($existingCertificationsResult)) {
        $existingCertifications[] = $row['certif_id'];
      }
    }
    foreach ($certifications as $certification) {
      // Supprimer les espaces en début et en fin de la chaîne
      $certification = trim($certification);
      // Vérifier si la certification est vide, null ou égale à "Non renseigné"
      if (empty($certification) || $certification == 'Non renseigné' || strtolower($certification) == 'non renseigné') {
        continue; // Passe à la prochaine certification
      }
      // Nettoyer et valider le nom de certification
      $certification = mysqli_real_escape_string($db_handle, $certification);

      // Vérifier si le nom de certification existe dans la table certification
      $checkQuery = "SELECT id FROM certification WHERE name = '$certification'";
      $checkResult = mysqli_query($db_handle, $checkQuery);
      if ($checkResult) {
        if (mysqli_num_rows($checkResult) > 0) {
          // Le nom de certification existe, récupérez son ID
          $row = mysqli_fetch_assoc($checkResult);
          $certificationId = $row['id'];
        } else {
          // Le nom de certification n'existe pas, insérez-le dans la table certification
          $insertQuery = "INSERT INTO certification (name) VALUES ('$certification')";
          $insertResult = mysqli_query($db_handle, $insertQuery);

          if ($insertResult) {
            // Récupérer l'ID de la nouvelle certification
            $certificationId = mysqli_insert_id($db_handle);
          } else {
            echo "Erreur lors de l'insertion de la nouvelle certification : " . mysqli_error($db_handle);
            continue; // Passe à la prochaine certification en cas d'erreur
          }
        }

        // Si la certification est trouvée ou ajoutée, retirez-la de la liste des certifications existantes
        if (($key = array_search($certificationId, $existingCertifications)) !== false) {
          unset($existingCertifications[$key]);
        }

        // Vérifier si l'entrée existe déjà dans certif_products
        $checkCertifProductQuery = "SELECT * FROM certif_products WHERE certif_id = '$certificationId' AND product_id = '$product_id'";
        $checkCertifProductResult = mysqli_query($db_handle, $checkCertifProductQuery);

        if ($checkCertifProductResult && mysqli_num_rows($checkCertifProductResult) == 0) {
          // Si l'entrée n'existe pas, procédez à l'insertion
          $insertCertifProductQuery = "INSERT INTO certif_products (certif_id, product_id) VALUES ('$certificationId', '$product_id')";
          $insertCertifProductResult = mysqli_query($db_handle, $insertCertifProductQuery);
          if (!$insertCertifProductResult) {
            echo "Erreur lors de l'insertion dans certif_products : " . mysqli_error($db_handle);
          }
        } 
      } else {
        echo "Erreur lors de la vérification de la certification existante : " . mysqli_error($db_handle);
      }
    }
    // Étape 3 : Supprimer les certifications qui ne sont plus associées au produit
    foreach ($existingCertifications as $certifIdToDelete) {
        $deleteQuery = "DELETE FROM certif_products WHERE certif_id = '$certifIdToDelete' AND product_id = '$product_id'";
        $deleteResult = mysqli_query($db_handle, $deleteQuery);
        if (!$deleteResult) {
            echo "Erreur lors de la suppression de la certification : " . mysqli_error($db_handle);
        }
    }

    $elastic_doc_ref[] = $product['x_studio_rfrence_pantacom'];
    foreach($public_categ_ids as $public_categ_id) {
      if(!in_array($public_categ_id, $categories_for_control)) {
        $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur public_categ_id : ' . $public_categ_id;
        $will_insert = false;
      }
      
      $elastic_doc_refCat = [
        'ref'          => $product['x_studio_rfrence_web'],
        'category'     => $public_categ_id
      ];

      $update_status = doesExistInExistingRefs($elastic_doc_refCat, $existingRefsCategories);

      $elastic_doc = [
        'product_id'   => $product_id,
        'title'        => $product['name'],
        'description'  => $product['website_description'],
        'price'        => $price,
        'ref'          => $product['x_studio_rfrence_web'],
        'ref_interne'  => $product['x_studio_rfrence_pantacom'],
        'fournisseur_id'=> $fournisseur_id,
        'qte'          => $product['x_studio_qts_minimales_de_commandes'],
        'rand'         => rand(0, 1000),
        'custom_fieds' => '',
        'category'     => [],
        'string_facet' => [],
        'created_at'   => $created_at_rfr_fournisseur,
        'update_status'=> $update_status
      ];

      $elastic_doc['category'][] = $public_categ_id;
      $result_cat = mysqli_query($db_handle, "SELECT * FROM categories WHERE id = ".$public_categ_id);
      $result_cat = mysqli_fetch_assoc($result_cat);
      if($result_cat['parent_id'] != 0) {
        $elastic_doc['category'][] = $result_cat['parent_id'];
        $result_cat = mysqli_query($db_handle, "SELECT * FROM categories WHERE id = ".$result_cat['parent_id']);
        $result_cat = mysqli_fetch_assoc($result_cat);
        if($result_cat['parent_id'] != 0) {
          $elastic_doc['category'][] = $result_cat['parent_id'];
        }
      }


      if($fabs['fab_france']) {
        $elastic_doc['string_facet'][] = [
          "facet_name"  => 'Fabrication',
          "facet_value" => 'Fabrication France'
        ];
      }
      if($fabs['fab_europe']) {
        $elastic_doc['string_facet'][] = [
          "facet_name"  => 'Fabrication',
          "facet_value" => 'Fabrication Europe'
        ];
      }
      if($fabs['eco']) {
        $elastic_doc['string_facet'][] = [
          "facet_name"  => 'Fabrication',
          "facet_value" => 'Éco-Responsable'
        ];
      }
      if($fabs['assemble_france']) {
        $elastic_doc['string_facet'][] = [
          "facet_name"  => 'Fabrication',
          "facet_value" => 'Assemblé en France'
        ];
      }
      if($fabs['assemble_europe']) {
        $elastic_doc['string_facet'][] = [
          "facet_name"  => 'Fabrication',
          "facet_value" => 'Assemblé en Europe'
        ];
      }

      /** Custom Field **/

      // Get custom fields for category
      $customs_for_categoy = mysqli_query($db_handle, "SELECT * FROM custom_fields_category WHERE category_id = " . $public_categ_id);
      $custom_ids = [];
      foreach($customs_for_categoy as $custom) {
        $custom_ids[] = $custom['field_id'];
      }

      // For elastic search in custom field text
      $field_options = [];

      if(!empty($product['custome_file'] && $product['custome_file'] != "Non renseigné")) {

        $custom_fields_option_ids = explode(";", $product['custome_file']);

        $deleteQuery = "DELETE FROM custom_fields_product WHERE product_id = '" . $product_id . "'";
        mysqli_query($db_handle, $deleteQuery);

        foreach($custom_fields_option_ids as $custom_fields_option_id) {
          if(in_array($custom_fields_option_id, $all_customs_categories_in_db)) {
            $result = mysqli_query($db_handle, "SELECT * FROM custom_fields_options WHERE id = ".$custom_fields_option_id);
            $option = mysqli_fetch_assoc($result);

            $result = mysqli_query($db_handle, "SELECT * FROM custom_fields WHERE id = ".$option['field_id']);
            $custom_field = mysqli_fetch_assoc($result);

            $data = array(
              'field_id' => $option['field_id'],
              'product_id' => $product_id,
              'custom_field_id' => $option['id'],
              'product_filter_key' => $custom_field['product_filter_key']
            );
            $data['field_value'] = $option['field_option'];
            $data['selected_option_common_id'] = $option['common_id'];
            $product_filter_key = mysqli_real_escape_string($db_handle, $custom_field['product_filter_key']);
            $field_id = mysqli_real_escape_string($db_handle, $option['field_id']);
            $product_id = mysqli_real_escape_string($db_handle, $product_id);
            $field_value = mysqli_real_escape_string($db_handle, $data['field_value']);
            $result = mysqli_query($db_handle, "SELECT * FROM custom_fields_product WHERE product_filter_key = '$product_filter_key' AND field_id = '$field_id' AND product_id = '$product_id' AND field_value = '$field_value'");
            $custom_product = mysqli_fetch_assoc($result);
            if (!$custom_product) {
                $sql = create_insert_query('custom_fields_product', $data);
                mysqli_query($db_handle, $sql);
            }

            // Elasticsearch
            if(in_array($custom_field['id'], $custom_ids)) {
              $elastic_doc['string_facet'][] = [
                "facet_name"  => $custom_field['product_filter_key'],
                "facet_value" => $option['field_option']
              ];

              $field_options[] = $option['field_option'];
            }


          } else {
            $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur field_id : ' . $custom_fields_option_id;
          }
        }
      }

      $elastic_doc['custom_fieds'] = implode(' ', $field_options);
      // var_dump($elastic_doc['custom_fieds']); die();

      // Elasticsearch Landing
      $landing_ids = explode(';', $product['landing']);
      foreach($landing_ids as $landing_id) {
        if(strlen($landing_id) > 0) {

          $result = mysqli_query($db_handle, "SELECT * FROM landings WHERE id = ".$landing_id);
          $landing = mysqli_fetch_assoc($result);

          if($landing['visibility_search']) {
            $elastic_doc['string_facet'][] = [
              "facet_name"  => 'Thématique',
              "facet_value" => $landing_id
            ];
          }
        }
      }
      // Elasticsearch
      if(count($elastic_doc_colors) > 0) {
        $elastic_doc_colors = array_unique($elastic_doc_colors);
        foreach($elastic_doc_colors as $elastic_doc_color) {
          $elastic_doc['string_facet'][] = [
            "facet_name"  => 'Couleur',
            "facet_value" => $elastic_doc_color
          ];
        }
      }
      
      if (!empty($product['marque_fournisseur']) && $product['marque_fournisseur'] != 'Non renseigné') {
        $elastic_doc['string_facet'][] = [
          "facet_name" => 'Marque',
          "facet_value" => trim($product['marque_fournisseur'])
        ];
      }

      if (!empty($product['fournisseur']) && $product['fournisseur'] != 'Non renseigné') {
        $elastic_doc['string_facet'][] = [
          "facet_name" => 'Fournisseur',
          "facet_value" => $fournisseur
        ];
      }

      if(!empty($product['pays_de_marquage']) && $product['pays_de_marquage'] != 'Non renseigné') {
        $elastic_doc['string_facet'][] = [
          "facet_name" => 'Pays de marquage',
          "facet_value" => 'Marquage ' . ucfirst($product['pays_de_marquage'])
        ];
      }

      if (!empty($product['certification'])) {
        $certifications = explode(';', $product['certification']);
        foreach ($certifications as $certification) {
          if ($certification != null && $certification != 'Non renseigné') {
            $elastic_doc['string_facet'][] = [
              "facet_name" => 'Certification',
              "facet_value" => $certification
            ];
          }
        }
      }

      if (!empty($product['x_studio_technique_possible_de_marquage'])) {
        $markings = explode(';', $product['x_studio_technique_possible_de_marquage']);
        foreach ($markings as $marking_id) {
          if($marking_id != null && $marking_id != 'Non renseigné'){
            if (array_key_exists($marking_id, $marquagesBdd)) {
              $elastic_doc['string_facet'][] = [
                "facet_name" => 'Marquage',
                "facet_value" => $marquagesBdd[$marking_id]
              ];
            } else {
              $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur marquage_id : ' . $marking_id;
            }
          }
        }
      }
      $elastic_doc_colors = [];
      $elastic_docs['body'][] = [
          'index' => [
            '_index' => $indexName,
            // '_id'   => $product['x_studio_rfrence_web']
            '_id'   => $product_id
        ]
      ];
      
      $elastic_docs['body'][] = $elastic_doc;
      unset($elastic_doc);
      
      //Tableau de product_categories
      $datas_product_categ = [
        'product_id'   => $product_id,
        'category_id' => $public_categ_id
      ];

      $datasProductCateFinal = array_merge($datasProductCateFinal, $datas_product_categ);

      //Insertion de product_categories
      $sql_product_categories = create_insert_query('product_categories', $datas_product_categ);
      $result_product_categories = mysqli_query($db_handle, $sql_product_categories);
    }

    /* Update Landings */
    $landing_ids = explode(';', $product['landing']);
    // Créer un tableau pour stocker les combinaisons actuelles de landing_id et product_id
    $combinations = [];

    foreach ($landing_ids as $landing_id) {
      if (strlen($landing_id) > 0) {
        $combinations[] = ['landing_id' => $landing_id, 'product_id' => $product_id];
        // Vérifie si la combinaison existe dans la base de données
        $query = "SELECT COUNT(*) as count FROM landings_products WHERE landing_id = '$landing_id' AND product_id = '$product_id'";
        $result = mysqli_query($db_handle, $query);
        $row = mysqli_fetch_assoc($result);

        if ($row['count'] == 0) {
          // La combinaison n'existe pas, donc l'ajouter à la base de données
          $insertQuery = "INSERT INTO landings_products (landing_id, product_id) VALUES ('$landing_id', '$product_id')";
          mysqli_query($db_handle, $insertQuery);
        }
      }
    }

    // Suppression des combinaisons en trop dans la base de données pour ce product_id spécifique
    $query = "SELECT landing_id, product_id FROM landings_products WHERE product_id = '$product_id'";
    $result = mysqli_query($db_handle, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        if (!in_array($row, $combinations)) {
            // La combinaison est en trop pour ce product_id, donc la supprimer
            $deleteQuery = "DELETE FROM landings_products WHERE landing_id = '".$row['landing_id']."' AND product_id = '".$row['product_id']."'";
            mysqli_query($db_handle, $deleteQuery);
        }
    }

    // Libérer le résultat de la requête
    mysqli_free_result($result);

   
    
    print('product processed : ' . $fournisseur . ' - ' . $product['name']."\n\r");
    flush();
    // ob_flush();

   
    //AJOUT DES VIDEOS A LA BDD
    $datasMedias = [
      'x_studio_rfrence_web'  => $product['x_studio_rfrence_web'],
      'video_file_name'       => $product['video_file_name'],
      'url_video'             => $product['url_video']
    ];
    
    $x_studio_rfrence_web = $datasMedias['x_studio_rfrence_web'];
    
    $video_file_name = (!empty($datasMedias['video_file_name']) && $datasMedias['video_file_name'] != "Non renseigné") ? $datasMedias['video_file_name'] : null;
    
    $url_video = (!empty($datasMedias['url_video']) && $datasMedias['url_video'] != 'Non renseigné') ? $datasMedias['url_video'] : null;
    
    // Check dans la base de données
    $result = mysqli_query($db_handle, "SELECT id FROM media WHERE x_studio_rfrence_web = '$x_studio_rfrence_web'");
    
    // Si les deux valeurs sont null, vérifier qu'il n'existe pas de ligne avec le même x_studio_rfrence,
    // si elle existe, alors la supprimer
    if ($video_file_name == null && $url_video == null) {
      if ($result->num_rows > 0) {
        $sql = "DELETE FROM media WHERE x_studio_rfrence_web = '$x_studio_rfrence_web'";
        mysqli_query($db_handle, $sql);
      }
    } else {
        // Si les valeurs ne sont pas toutes null, insérer ou mettre à jour la ligne
        if ($result->num_rows == 0) {
          // L'enregistrement n'existe pas, donc l'insérer
          $sql = "INSERT INTO media (x_studio_rfrence_web, video_file_name, url_video) VALUES ('$x_studio_rfrence_web', '$video_file_name', '$url_video')";
        } else {
          // L'enregistrement existe déjà, donc le mettre à jour
          $sql = "UPDATE media SET video_file_name = '$video_file_name', url_video = '$url_video' WHERE x_studio_rfrence_web = '$x_studio_rfrence_web'";
        }
        mysqli_query($db_handle, $sql);
    }
    
  }

  // a faire en plus le check si la valeur est deja dans la bdd à chaque insert avec la clause WHERE et NOT IN (SELECT * FROM) ou par replace pour  l'update
  //check que le produit n'est plus dans la bdd excel et suppression le cas echeant
  $result = mysqli_query($db_handle,
  "SELECT id, x_studio_rfrence_web 
  FROM products p 
  JOIN fournisseur f 
  ON p.fournisseur_id = f.fournisseur_id 
  WHERE f.name = '$fournisseur'");
  if ($result->num_rows > 0) {
    while ($products_bdd = $result->fetch_assoc()) {
      $id = $products_bdd['id'];
      $found = false;
      $x_studio_rfrence_web = $products_bdd['x_studio_rfrence_web'];

      foreach ($productsArrayComplete as $productRfrenceWeb) {// a revoir!
        if ($productRfrenceWeb == $x_studio_rfrence_web) {
          $found = true;
          break;
        }
      }
      if ($found === false) {
        // Supprimer l'enregistrement de la base de données
        $sql = "DELETE FROM products WHERE id = $id";
        mysqli_query($db_handle,$sql);
      }
    }
  }
  // Supprimer les enregistrements de product_categories qui n'existent plus dans la bdd excel
  $result = mysqli_query($db_handle,
  "SELECT pc.id, pc.product_id, pc.category_id
  FROM product_categories pc
  JOIN products p ON pc.product_id = p.id
  JOIN fournisseur f ON p.fournisseur_id = f.fournisseur_id
  WHERE f.name = '$fournisseur';");
  if ($result->num_rows > 0) {
    while ($productCat_bdd = $result->fetch_assoc()) {
      $id = $productCat_bdd['id'];
      $product_id = $productCat_bdd['product_id'];
      $category_id = $productCat_bdd['category_id'];
      $found = false;

      foreach ($datasProductCateFinal as $row) {
        if (isset($row['product_id']) && $row['product_id'] == $product_id && $row['category_id'] == $category_id) {
          $found = true;
          //echo(var_dump('video file existe'));
          break;
        }
      }
      if ($found === false) {
        // Supprimer l'enregistrement de la base de données
        $sql = "DELETE FROM media WHERE id = $id";
        //echo(var_dump('supprésion video file'));
        mysqli_query($db_handle,$sql);
      }
    }
  }

  // Récupérer toutes les certifications qui n'ont pas d'occurence dans la table certif_products
  $query = "SELECT name FROM certification WHERE id NOT IN (SELECT certif_id FROM certif_products)";
  $result = mysqli_query($db_handle, $query);

  $certificationsToDelete = [];
  
  if($result) {
      while ($row = mysqli_fetch_assoc($result)) {
          $certificationsToDelete[] = $row['name'];
      }
      mysqli_free_result($result);
  } else {
      echo "Erreur lors de la récupération des certifications à supprimer : " . mysqli_error($db_handle);
  }

  foreach ($certificationsToDelete as $certificationName) {
    $sqlDelete = "DELETE FROM certification WHERE name = '$certificationName'";
    mysqli_query($db_handle, $sqlDelete);
  }

  $processedProducts = [];
  $isMeta = true; // Variable pour savoir si on est sur une entrée métadonnée ou un document

  foreach ($elastic_docs['body'] as $doc) {
    if ($isMeta) {
      $isMeta = false;
      continue; // Si c'est une entrée métadonnée, passer à la suivante
    }

    if (isset($doc['ref']) && isset($doc['category'])) {
      $productRef = $doc['ref'];
      $firstCategory = $doc['category'][0];

      $existsInElastic = false;
      foreach ($existingRefsCategories as $existingRefCategory) {
        if ($existingRefCategory['ref'] == $productRef && $existingRefCategory['category'] == $firstCategory) {
          $existsInElastic = true;
          break;
        }
      }

      if ($existsInElastic && isset($doc['update_status']) && $doc['update_status'] == 1) {
        // Mise à jour
        $documentId = getDocumentIdByRefAndCategory($client, $productRef, $firstCategory, $indexName); // Récupération de l'ID existant
        $processedProducts[] = [
          'update' => [
            '_index' => $indexName,
            '_id' => $documentId
          ]
        ];
        $processedProducts[] = ['doc' => $doc];
      } else {
        // Ajout
        // Pas besoin de fournir un ID ici car Elasticsearch le générera automatiquement
        $processedProducts[] = [
          'index' => [
            '_index' => $indexName
          ]
        ];
        $processedProducts[] = $doc;
      }
    }
    $isMeta = true; // Réinitialiser pour la prochaine entrée
  }

  // Indexation/mise à jour
  $client->bulk(['body' => $processedProducts]);

  $prefixes = [];
  foreach ($elastic_doc_ref as $ref) {
      $prefixes[] = substr($ref, 0, 2); // récupère les deux premières lettres
  }
  $uniquePrefixes = array_unique($prefixes); // pour éviter les doublons

  // Récupérer tous les ref_interne commençant par ces deux lettres
  $elastic_ref_interne = [];
  foreach ($uniquePrefixes as $prefix) {
      $params = [
          'index' => $indexName,
          'body' => [
              'query' => [
                  'prefix' => ['ref_interne' => $prefix]
              ],
              '_source' => ['ref_interne']
          ]
      ];
      $response = $client->search($params);
      foreach ($response['hits']['hits'] as $hit) {
          $elastic_ref_interne[] = $hit['_source']['ref_interne'];
      }
  }

  // Trouver les ref_interne à supprimer
  $refsToDelete = array_diff($elastic_ref_interne, $elastic_doc_ref);

  // Supprimer ces documents
  foreach ($refsToDelete as $ref) {
      $params = [
          'index' => $indexName,
          'body' => [
              'query' => [
                  'match' => ['ref_interne' => $ref]
              ]
          ]
      ];
      $client->deleteByQuery($params);
  }

  /** url FOURNISSEURS **/
  $url_fournisseur = __DIR__.'/../import/liste_fournisseur_url.xlsx';
  $fournisseurs = [];
  if ($xlsx_fournisseur = SimpleXLSX::parse($url_fournisseur)) {
      foreach ($xlsx_fournisseur->rows() as $k => $r) {
          // Ignorer la première ligne (ligne des en-têtes)
          if ($k === 0) {
              continue;
          }
          // Mettre le name_fournisseur en majuscule
          $name_fournisseur = strtoupper($r[0]);
          $url = $r[1];
          // Stocker dans le tableau $fournisseurs
          $fournisseurs[$name_fournisseur] = $url;
      }
  } else {
      echo SimpleXLSX::parseError();
  }
  // Comparer $fournisseur avec les name_fournisseur du tableau $fournisseurs
  $fournisseur = strtoupper($fournisseur); // s’assurer que $fournisseur est en majuscules
  if (array_key_exists($fournisseur, $fournisseurs)) {
      $url_correspondante = $fournisseurs[$fournisseur];
      // Construisez la requête SQL
      $sql = "UPDATE fournisseur SET url = '$url_correspondante' WHERE name = '$fournisseur'";
      // Exécutez la requête SQL
      $result = mysqli_query($db_handle, $sql);
      // Vérifiez si la mise à jour a été effectuée avec succès
      if ($result) {
          echo "URL mise à jour avec succès.";
      } else {
          echo "Erreur lors de la mise à jour de l'URL: " . mysqli_error($db_handle);
      }
  }
  $fournisseur = mysqli_real_escape_string($db_handle, $fournisseur);
  // Construisez la requête SQL pour récupérer le nombre de produits pour le fournisseur spécifié
  $sql = "SELECT f.name AS fournisseur_name, COUNT(p.id) AS product_count
  FROM fournisseur f
  LEFT JOIN products p ON f.fournisseur_id = p.fournisseur_id
  WHERE f.name = '$fournisseur'
  GROUP BY f.fournisseur_id";

  // Exécutez la requête SQL
  $result = mysqli_query($db_handle, $sql);

  // Vérifiez si la requête a réussi
  if (!$result) {
      echo "Erreur lors de l'exécution de la requête : " . mysqli_error($db_handle);
      return;
  }

  // Affichez le nombre de produits pour le fournisseur spécifié
  echo ">Nombre de produits pour le fournisseur $fournisseur : \n\r";
  while ($row = mysqli_fetch_assoc($result)) {
      echo "Fournisseur : " . $row['fournisseur_name'] . " - Nombre de produits : " . $row['product_count'] . "\n\r";
  }

  $synonymFilterName = 'synonym_filter';

  // Étape 1: Supprimer les synonymes existants
  $paramsClearSynonyms = [
      'index' => $indexName,
      'body' => [
          'settings' => [
              'analysis' => [
                  'filter' => [
                      $synonymFilterName => [
                          'type' => 'synonym',
                          'synonyms' => []
                      ]
                  ]
              ]
          ]
      ]
  ];
  // Fermer l'index, mettre à jour les settings, et le rouvrir
  $client->indices()->close(['index' => $indexName]);
  $client->indices()->putSettings($paramsClearSynonyms);
  $client->indices()->open(['index' => $indexName]);

  $params = ['index' => $indexName];
  $docs = $client->search($params);
  $reindexSuccess = true;

  foreach ($docs['hits']['hits'] as $doc) {
    $indexParams = [
      'index' => $indexName,
      'id'    => $doc['_id'],
      'body'  => $doc['_source']
    ];
    $response = $client->index($indexParams);

    // Vérifiez le code de statut HTTP de la réponse.
    if (!in_array($response['result'], ['created', 'updated'])) {
      $reindexSuccess = false;
      // Loggez l’erreur pour le débogage et l'audit.
      error_log("Failed to reindex document id: " . $doc['_id']);
    }
  }
  $count = $client->count($params);

  if ($reindexSuccess) {
    echo "\nLes documents ont été réindexés avec succès pour la 1ere fois.\n";
  } else {
    echo "\nLa réindexation a échoué pour certains documents. Vérifiez les logs pour plus de détails.\n";
  }
  
  // Charger les nouveaux synonymes à partir d'un fichier
  $synonyms = file_get_contents('./synonyms.txt');
  $synonyms = preg_split('/\n|\r\n?/', $synonyms);

  $params = [
      'index' => $indexName,
      'body' => [
          'settings' => [
              'analysis' => [
                  'filter' => [
                      'synonym_filter' => [
                          'type' => 'synonym',
                          'synonyms' => $synonyms
                      ]
                  ]
              ]
          ]
      ]
  ];
  // Mettre à jour les paramètres de l'index avec les nouveaux synonymes
  $response = $client->indices()->close(['index' => $indexName]);
  $response = $client->indices()->putSettings($params);
  $response = $client->indices()->open(['index' => $indexName]);

  //suppression des marques qui n'ont plus de produits dans la bdd
  $result = mysqli_query($db_handle, "SELECT id FROM marque_fournisseur");
  if ($result->num_rows > 0) {
      while ($brand = $result->fetch_assoc()) {
          $brand_id = $brand['id'];

          // Vérifier si des produits sont associés à cette marque
          $productResult = mysqli_query($db_handle, "SELECT id FROM products WHERE marque_fournisseur_id = $brand_id");
          if ($productResult->num_rows == 0) {
              // Aucun produit associé, supprimer la marque
              $sql = "DELETE FROM marque_fournisseur WHERE id = $brand_id";
              mysqli_query($db_handle, $sql);
          }
      }
  }

  // Vérification et gestion des erreurs
  if (isset($response['acknowledged']) && $response['acknowledged']) {
      echo "\nLes synonymes ont été mis à jour avec succès.\n";
  } else {
      echo "\nUne erreur s'est produite lors de la mise à jour des synonymes.\n";
  }
  $params = ['index' => $indexName];
  $docs = $client->search($params);
  $reindexSuccess = true;

  foreach ($docs['hits']['hits'] as $doc) {
    $indexParams = [
      'index' => $indexName,
      'id'    => $doc['_id'],
      'body'  => $doc['_source']
    ];
    $response = $client->index($indexParams);

    // Vérifiez le code de statut HTTP de la réponse.
    if (!in_array($response['result'], ['created', 'updated'])) {
      $reindexSuccess = false;
      // Loggez l’erreur pour le débogage et l'audit.
      error_log("Failed to reindex document id: " . $doc['_id']);
    }
  }
  $count = $client->count($params);

  echo "\nNombre total de documents dans $indexName: ", $count['count'], "\n";
  if ($reindexSuccess) {
    echo "\nLes documents ont été réindexés avec succès pour la 2eme fois.\n";
  } else {
    echo "\nLa réindexation a échoué pour certains documents. Vérifiez les logs pour plus de détails.\n";
  }
}
else{
  $productRfrence=[];
  // Index Elastic Search
  $indexName = 'product_' . date('Y_m_d_H_i_s');
  // Save Index Name
  mysqli_query($db_handle, "UPDATE general_settings SET elastic_index_name = '" . $indexName . "' WHERE id = 1");
  foreach($scanned_directory as $file) {
    $fournisseur = $file;

    // Échappez le nom du fournisseur pour éviter les injections SQL
    $fournisseur = mysqli_real_escape_string($db_handle, $fournisseur);
    
    // Vérifiez si le fournisseur existe déjà dans la base de données
    $sql = "SELECT fournisseur_id FROM fournisseur WHERE name = '$fournisseur'";
    $result = mysqli_query($db_handle, $sql);
    $row = mysqli_fetch_assoc($result);
    
    // Si le fournisseur existe déjà, récupérez son ID
    if ($row) {
      $fournisseur_id = $row['fournisseur_id'];
    } 
    else {
      // Si le fournisseur n'existe pas, vérifiez si le fichier correspondant existe
      $url = __DIR__ . '/../import/' . $fournisseur . '/bdd.xlsx';
      if (file_exists($url)) {
        // Si le fichier existe, ajoutez le fournisseur à la base de données
        $arrayFournisseur = ['name' => $fournisseur];
        $sql = create_insert_query('fournisseur', $arrayFournisseur);
        $result = mysqli_query($db_handle, $sql);

        // Récupérez l'ID du fournisseur nouvellement créé
        $fournisseur_id = mysqli_insert_id($db_handle);
      } 
      else {
        // Gérez l'erreur: le fichier n'existe pas
        echo "Le fichier $url n'existe pas.";
      }
    }
    $url = __DIR__.'/../import/'.$fournisseur.'/bdd.xlsx';

    if ($xlsx = SimpleXLSX::parse($url)) {
      $header_values = $products = [];
      foreach ( $xlsx->rows() as $k => $r ) {
        if ( $k === 0 ) {
          $header_values = $r;
          continue;
        }
        $products[] = array_combine( $header_values, $r );
      }
    } else {
      echo SimpleXLSX::parseError();
    }
    $VideosFinal = [];
    $productsArrayComplete = [];
    $datasProductCateFinal = [];
    $n = 0;
    foreach($products as $product) {
      $n++;
      if($n < 3) continue;
      if($product['x_studio_en_ligne'] == 0) continue;
      $productRfrence[]=$product['x_studio_rfrence_web'];
      $marque_fournisseur = trim($product['marque_fournisseur']); // Supprime les espaces avant et après la chaîne
      if(!empty($marque_fournisseur) && strtolower($marque_fournisseur) != 'marque fournisseur' && strtolower($marque_fournisseur) != 'non renseigné'){
        //check si marque fournisseur est dans la table marque_fournisseur
        $marque_fournisseur_escaped = mysqli_real_escape_string($db_handle, $marque_fournisseur);
        $sql = "SELECT id FROM marque_fournisseur WHERE name = '$marque_fournisseur_escaped'";
        $result = mysqli_query($db_handle, $sql);
        $row = mysqli_fetch_assoc($result);
        //si elle y est je récupérer l'id
        if($result->num_rows > 0){
          $marque_fournisseur_id = $row['id'];
        }
        //si elle n'y est pas la créer dans la table et je récupère l'id
        else{
          $sql = create_insert_query('marque_fournisseur', ['name' => $marque_fournisseur_escaped]);
          $result = mysqli_query($db_handle, $sql);
          if ($result) {
            $marque_fournisseur_id = mysqli_insert_id($db_handle);
          }
        }
      }
      else{
        $marque_fournisseur_id = null;
      }
  
      $will_insert = true;
  
      // echo "\r\n" . 'Product : ' . $fournisseur . ' - ' .$product['x_studio_rfrence_pantacom'];
      // if($product['x_studio_rfrence_pantacom'] != 'CA.840') continue;
  
      
      $public_categ_ids = explode(';', $product['public_categ_ids']);
  
      $controls[$product['x_studio_rfrence_pantacom']] = [];
  
      /*- Conrol -*/
      if(empty($product['x_studio_seo_meta'])) {
        $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur x_studio_seo_meta vide';
      }
  
      if(empty($product['x_studio_seo_title'])) {
        $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur x_studio_seo_title vide';
      }
  
      if(empty($product['website_description'])) {
        $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur website_description vide';
      }
  
  
      if(!empty($product['pays_de_marquage']) && !in_array($product['pays_de_marquage'], ['Non renseigné', 'france', 'europe'])){
        $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur pays_de_marquage : ' . $product['pays_de_marquage'];
        print("Erreur sur la colonne pays_de_marquages, vérifié que la variable est egal à Non renseigné ou france ou europe");
        $will_insert = false;
      }
  
      if($product['x_studio_qts_minimales_de_commandes'] != 'Non renseigné' && !is_int($product['x_studio_qts_minimales_de_commandes'])) {
        $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur x_studio_qts_minimales_de_commandes non numérique';
      }
  
  
      if($product['x_studio_qts_minimales_de_commandes'] != 'Non renseigné') {
        $x_studio_qts_minimales_de_commandes = (int) $product['x_studio_qts_minimales_de_commandes'];
      } else {
        $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur x_studio_qts_minimales_de_commandes non numérique';
        $x_studio_qts_minimales_de_commandes = 1;
      }
  
      //  Vignettes
      $fabs = [
        'eco' => false,
        'fab_france' => false,
        'fab_europe' => false,
        'assemble_france' => false,
        'assemble_europe' => false
      ];

      $vignettes = explode(';', $product['x_studio_vignette']);
      
      foreach($vignettes as $vignette) {
        /*- CONTROL -*/
        if($vignette != 'Non renseigné' && $vignette != null) {
          // Si $vignette est une clé dans $fabs, mettez sa valeur à true.
          if(array_key_exists($vignette, $fabs)) {
            $fabs[$vignette] = true;
          } else {
            // S'il n'existe pas, enregistrez une erreur.
            $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur x_studio_vignette : ' . $vignette;
          }
        }
      }
  
      $price = 0;
      if(in_array($product['x_studio_prix_site'], ['Non renseigné', 'Sur devis'])) {
        $price = 0;
      } else {
        $price = (float) $product['x_studio_prix_site'] * 100;
      }
      $datas = [
        'title'                             => $product['name'],
        'slug'                              => str_slug($product['name']),
        'fournisseur_id'                    => $fournisseur_id,
        'product_type'                      => 'physical',
        'listing_type'                      => 'sell_on_site',
        'price'                             => $price,
        'quantity'                          => 1000000,
        'status'                            => 1,
        'currency'                          => 'EUR',
        'description'                       => $product['website_description'],
        'user_id'                           => 1,
        'visibility'                        => 1,
        'is_sold'                           => 0,
        'is_deleted'                        => 0,
        'is_draft'                          => 0,
  
        'x_studio_image_title'              => $product['x_studio_image_title'],
        'landing'                           => $product['landing'],
  
        'x_studio_en_ligne'                 => $product['x_studio_en_ligne'],
        'x_studio_rfrence_fournisseur'      => $product['x_studio_rfrence_fournisseur'],
        'url_produit_fournisseur'           => $product['url_produit_fournisseur'],
        'x_studio_rfrence_web'              => $product['x_studio_rfrence_web'],
        'x_studio_rfrence_pantacom'         => $product['x_studio_rfrence_pantacom'],
  
        'x_studio_seo_title'                => $product['x_studio_seo_title'],
        'x_studio_seo_meta'                 => $product['x_studio_seo_meta'],
  
        'marque_fournisseur_id'             => $marque_fournisseur_id,
        'x_studio_couleurs'                 => $product['x_studio_couleurs'],
        'x_studio_matiere_principale'       => $product['x_studio_matiere_principale'],
        'x_studio_dimension'                => $product['x_studio_dimension'],
        'weight'                            => $product['weight'],
        'x_studio_couleur_de_lencre'        => $product['x_studio_couleur_de_lencre'],
  
        'x_studio_prix_site'                => $price,
        'x_studio_prix_indicatifs_site'     => $product['x_studio_prix_indicatifs_site'],
  
        'x_studio_qts_minimales_de_commandes'=> $x_studio_qts_minimales_de_commandes,
  
        'x_studio_garantie_du_produit'      => $product['x_studio_garantie_du_produit'],
  
        'pays_de_marquage'                  => $product['pays_de_marquage'],
        'lieu_personnalisation'             => $product['lieu_personnalisation'], 
        'pays_origin'                       => $product['pays_origin'],
  
        'external_link'                     => isset($product['external_link']) ? $product['external_link'] : ''
      ];

      $created_at_rfr_fournisseur = extractDateFromReference($product['x_studio_rfrence_web']);

      //gestion des pays de marquages / perso
      if($datas['lieu_personnalisation'] === null || $datas['lieu_personnalisation'] === 'Non renseigné' || $datas['lieu_personnalisation'] === ''){
        $datas['lieu_personnalisation'] = 'Non connu';
      }
      if($datas['pays_origin'] === null || $datas['pays_origin'] === 'Non renseigné' || $datas['pays_origin'] === ''){
        $datas['pays_origin'] = 'Non connu';
      }
      /** COLORS **/
      $elastic_doc_colors = [];
      if(!empty($product['x_studio_couleurs']) && $product['x_studio_couleurs'] != 'Non renseigné') {
        //$product['x_studio_couleurs'] = str_replace($color_ref->name, $color_ref->id, $product['x_studio_couleurs']);
  
        $product_colors = [];
        $product_colors_multi = [];
        $product_colors_chromatique = [];
  
        foreach(explode(';', $product['x_studio_couleurs']) as $colors_list) {
  
          $colors = explode('/', $colors_list);
  
          if(count($colors) > 1) {
            // COLOR MULTI
            $ids = [];
            foreach($colors as $color) {
              $color_datas = _get_color_datas($color, $colors_ref);
              if(!$color_datas) {
                print("\r\nProblème pour la couleur multi de l'article : " . $product['x_studio_rfrence_pantacom'] . "  (" . $product['name'] . ") - ");
                print("\r\nCouleurs : " . $color);
              } else {
                $ids[] = $color_datas['id'];
  
                // Color for Elasticsearch
                $elastic_doc_colors[] = $color_datas['family'];
              }
            }
            $product_colors_multi[] = implode('/', $ids);
          } else {
            // COLOR UNIQUE
            $color_datas = _get_color_datas($colors[0], $colors_ref);
            if(!$color_datas) {
              print("\r\nProblème pour la couleur de l'article : " . $product['x_studio_rfrence_pantacom'] . "  (" . $product['name'] . ") - ");
              print("\r\nCouleurs : " . $colors[0]);
            } else {
  
              if($color_datas['family'] == "pantone") {
                $product_colors_chromatique[] = $color_datas['id'];
              } else {
                $product_colors[] = $color_datas['id'];
              }
              // Color for Elasticsearch
              $elastic_doc_colors[] = $color_datas['family'];
            }
          }
        }
  
        sort($product_colors);
        sort($product_colors_multi);
        $x_studio_couleurs = array_merge($product_colors, $product_colors_multi, $product_colors_chromatique);
        $datas['colors'] = implode(';', $x_studio_couleurs);
      }
      /** Colors Encre **/
  
      if(!empty($product['x_studio_couleur_de_lencre']) && $product['x_studio_couleur_de_lencre'] != 'Non renseigné') {
        $product_colors = [];
        $product_colors_multi = [];
  
        foreach(explode(';', $product['x_studio_couleur_de_lencre']) as $color) {
          $colors = explode('/', $color);
  
          if(count($colors) > 1) {
  
            $ids = [];
            foreach($colors as $color) {
              $color_datas = _get_encre_datas($color, $encres_ref);
  
              if(!$color_datas) {
                print("\r\n\r\nProblème pour l'encre multi de l'article : " . $product['x_studio_rfrence_pantacom'] . "  (" . $product['name'] . ") - ");
                print('Encre : ' . $color);
              } else {
                $ids[] = $color_datas['id'];
              }
            }
            $product_colors_multi[] = implode('/', $ids);
          } else {
  
            $color_datas = _get_encre_datas($color, $encres_ref);
  
            if($color_datas) {
              $product_colors[] = $color_datas['id'];
            } else {
                print("\r\n\r\nProblème pour l'encre de l'article : " . $product['x_studio_rfrence_pantacom'] . "  (" . $product['name'] . ") - ");
                ptint('Encre : ' . $color);
            }
          }
        }
        $product_colors = array_merge($product_colors, $product_colors_multi);
        $datas['colors_encre'] = implode(';', $product_colors);
  
      }
  
      /** End Colors **/
      $all_products_xls[$product['x_studio_rfrence_pantacom']] = $datas;
  
      if($will_insert) {
        $sql = create_insert_query('products', $datas);
        $result = mysqli_query($db_handle, $sql);
        $sql = "SELECT id FROM products WHERE x_studio_rfrence_web = '$product[x_studio_rfrence_web]'";
        $result = mysqli_query($db_handle, $sql);
        $row = mysqli_fetch_assoc($result);
        $product_id = $row['id'];
        array_push($productsArrayComplete, $product['x_studio_rfrence_web']);
      }
      
      // Récupération de tous les fabrication_id associés au produit dans la base de données
      $sql = "SELECT fabrication_id FROM product_fabrications WHERE product_id = $product_id";
      $result = mysqli_query($db_handle, $sql);
      $current_fabrications = [];
      while ($row = mysqli_fetch_assoc($result)) {
        $current_fabrications[] = $row['fabrication_id'];
      }
  
      // Parcours du tableau $vignettes et construction d'un tableau des nouveaux fabrication_id
      $new_fabrications = [];
      foreach ($vignettes as $vignette) {
        $vignette = trim($vignette);
        if ($vignette !== "" && strtolower($vignette) !== "non renseigné" && strtolower($vignette) !== "null") {
          $vignette = mysqli_real_escape_string($db_handle, $vignette);
          $sql = "SELECT id FROM fabrication WHERE name = '$vignette'";
          $result = mysqli_query($db_handle, $sql);
          $row = mysqli_fetch_assoc($result);
          if ($row) {
            $fabrication_id = $row['id'];
            $new_fabrications[] = $fabrication_id;
  
            $check_sql = "SELECT * FROM product_fabrications WHERE product_id = $product_id AND fabrication_id = $fabrication_id";
            $check_result = mysqli_query($db_handle, $check_sql);
            if (mysqli_num_rows($check_result) == 0) {
              $sql = "INSERT INTO product_fabrications (product_id, fabrication_id) VALUES ($product_id, $fabrication_id)";
              $insert_result = mysqli_query($db_handle, $sql);
              if (!$insert_result) {
                echo "Erreur lors de l'insertion pour la vignette $vignette: " . mysqli_error($db_handle) . "\n\r";
              }
            }
          }
        }
      }
  
      // Trouver les fabrications à supprimer
      $to_delete = array_diff($current_fabrications, $new_fabrications);
  
      // Supprimer les fabrications non présentes dans $vignettes
      foreach ($to_delete as $delete_id) {
        $sql = "DELETE FROM product_fabrications WHERE product_id = $product_id AND fabrication_id = $delete_id";
        $delete_result = mysqli_query($db_handle, $sql);
        if (!$delete_result) {
          echo "Erreur lors de la suppression de la fabrication avec l'ID $delete_id pour le produit $product_id: " . mysqli_error($db_handle) . "\n\r";
        }
      }
  
      //ajout des liste des marquages pour chaque produit
      $techniques_marquage = explode(';', $product['x_studio_technique_possible_de_marquage']);
      foreach($techniques_marquage as $technique_marquage) {
        if($technique_marquage != 'Non renseigné') {
          // Vérifiez si l'entrée existe déjà
          $check_sql = "SELECT * FROM marquage_product WHERE marquage_id = '$technique_marquage' AND product_id = '$product_id'";
          $check_result = mysqli_query($db_handle, $check_sql);
  
          // Si aucune entrée n'existe, effectuez l'insertion
          if (mysqli_num_rows($check_result) == 0) {
            $data_marquage_product = ['marquage_id' => $technique_marquage, 'product_id' => $product_id];
            $sql = create_insert_query('marquage_product', $data_marquage_product);
            $result = mysqli_query($db_handle, $sql);
            
            if (!$result) {
              echo "Erreur lors de l'insertion de la technique de marquage: " . mysqli_error($db_handle). " -->  product: " . $product['x_studio_rfrence_pantacom'];
            }
          }
        }
      }
      //suppression des duo marquage product qui sont présente en bdd mais pas sur excel
      // Construisez la liste des marquage_id à conserver
      $ids_to_keep = [];
      foreach($techniques_marquage as $technique_marquage) {
        if($technique_marquage != 'Non renseigné') {
          $ids_to_keep[] = "'" . mysqli_real_escape_string($db_handle, $technique_marquage) . "'";
        }
      }
      $ids_to_keep_string = implode(',', $ids_to_keep);
  
      // Supprimez les entrées qui ne sont pas dans cette liste
      if (!empty($ids_to_keep_string)) {
        $delete_sql = "DELETE FROM marquage_product WHERE product_id = '$product_id' AND marquage_id NOT IN ($ids_to_keep_string)";
        $delete_result = mysqli_query($db_handle, $delete_sql);
        if (!$delete_result) {
          echo "Erreur lors de la suppression : " . mysqli_error($db_handle);
        }
      }
  
  
      //ajout des duo de critere eco/product et suppression de celle existante en bdd mais non présente dans l'excel
      $criteres_eco = explode(';', $product['critere_eco_id']);
      foreach($criteres_eco as $critere_eco) {
        if(!empty($critere_eco) &&  $critere_eco != 'Non renseigné') {
          // Vérifiez si l'entrée existe déjà
          $check_sql = "SELECT * FROM critere_eco_product WHERE critere_eco_id = '$critere_eco' AND product_id = '$product_id'";
          $check_result = mysqli_query($db_handle, $check_sql);
  
          // Si aucune entrée n'existe, effectuez l'insertion
          if (mysqli_num_rows($check_result) == 0) {
            $data_critere_eco_product = ['critere_eco_id' => $critere_eco, 'product_id' => $product_id];
            $sql = create_insert_query('critere_eco_product', $data_critere_eco_product);
            $result = mysqli_query($db_handle, $sql);
            
            if (!$result) {
              echo "Erreur lors de l'insertion : " . mysqli_error($db_handle) . " -->  product: " . $product['x_studio_rfrence_pantacom'];
            }
          }
        }
      }
      //suppression des duo critere_eco product qui sont présente en bdd mais pas sur excel
      // Construisez la liste des critere_eco_id à conserver
      $ids_to_keep = [];
      foreach($criteres_eco as $critere_eco) {
        if(!empty($critere_eco) &&  $critere_eco != 'Non renseigné') {
          $ids_to_keep[] = "'" . mysqli_real_escape_string($db_handle, $critere_eco) . "'";
        }
      }
      $ids_to_keep_string = implode(',', $ids_to_keep);
  
      // Supprimez les entrées qui ne sont pas dans cette liste
      if (!empty($ids_to_keep_string)) {
        $delete_sql = "DELETE FROM critere_eco_product WHERE product_id = '$product_id' AND critere_eco_id NOT IN ($ids_to_keep_string)";
        $delete_result = mysqli_query($db_handle, $delete_sql);
        if (!$delete_result) {
          echo "Erreur lors de la suppression : " . mysqli_error($db_handle);
        }
      } 
  
  
      $certifications = explode(';', $product['certification']);
      // Étape 1 : Récupérer les certifications existantes pour ce produit
      $existingCertificationsQuery = "SELECT certif_id FROM certif_products WHERE product_id = '$product_id'";
      $existingCertificationsResult = mysqli_query($db_handle, $existingCertificationsQuery);
      $existingCertifications = [];
      if ($existingCertificationsResult) {
        while ($row = mysqli_fetch_assoc($existingCertificationsResult)) {
          $existingCertifications[] = $row['certif_id'];
        }
      }

      foreach ($certifications as $certification) {
        // Supprimer les espaces en début et en fin de la chaîne
        $certification = trim($certification);
        // Vérifier si la certification est vide, null ou égale à "Non renseigné"
        if (empty($certification) || $certification == 'Non renseigné' || strtolower($certification) == 'non renseigné') {
          continue; // Passe à la prochaine certification
        }
        // Nettoyer et valider le nom de certification
        $certification = mysqli_real_escape_string($db_handle, $certification);

        // Vérifier si le nom de certification existe dans la table certification
        $checkQuery = "SELECT id FROM certification WHERE name = '$certification'";
        $checkResult = mysqli_query($db_handle, $checkQuery);
        if ($checkResult) {
          if (mysqli_num_rows($checkResult) > 0) {
            // Le nom de certification existe, récupérez son ID
            $row = mysqli_fetch_assoc($checkResult);
            $certificationId = $row['id'];
          } else {
            // Le nom de certification n'existe pas, insérez-le dans la table certification
            $insertQuery = "INSERT INTO certification (name) VALUES ('$certification')";
            $insertResult = mysqli_query($db_handle, $insertQuery);

            if ($insertResult) {
              // Récupérer l'ID de la nouvelle certification
              $certificationId = mysqli_insert_id($db_handle);
            } else {
              echo "Erreur lors de l'insertion de la nouvelle certification : " . mysqli_error($db_handle);
              continue; // Passe à la prochaine certification en cas d'erreur
            }
          }

          // Si la certification est trouvée ou ajoutée, retirez-la de la liste des certifications existantes
          if (($key = array_search($certificationId, $existingCertifications)) !== false) {
            unset($existingCertifications[$key]);
          }

          // Vérifier si l'entrée existe déjà dans certif_products
          $checkCertifProductQuery = "SELECT * FROM certif_products WHERE certif_id = '$certificationId' AND product_id = '$product_id'";
          $checkCertifProductResult = mysqli_query($db_handle, $checkCertifProductQuery);

          if ($checkCertifProductResult && mysqli_num_rows($checkCertifProductResult) == 0) {
            // Si l'entrée n'existe pas, procédez à l'insertion
            $insertCertifProductQuery = "INSERT INTO certif_products (certif_id, product_id) VALUES ('$certificationId', '$product_id')";
            $insertCertifProductResult = mysqli_query($db_handle, $insertCertifProductQuery);
            if (!$insertCertifProductResult) {
              echo "Erreur lors de l'insertion dans certif_products : " . mysqli_error($db_handle);
            }
          } 
        } else {
          echo "Erreur lors de la vérification de la certification existante : " . mysqli_error($db_handle);
        }
      }

      // Étape 3 : Supprimer les certifications dans certif_products qui ne sont plus associées au produit
      foreach ($existingCertifications as $certifIdToDelete) {
          $deleteQuery = "DELETE FROM certif_products WHERE certif_id = '$certifIdToDelete' AND product_id = '$product_id'";
          $deleteResult = mysqli_query($db_handle, $deleteQuery);
          if (!$deleteResult) {
              echo "Erreur lors de la suppression de la certification : " . mysqli_error($db_handle);
          }
      }
  
      foreach($public_categ_ids as $public_categ_id) {
        if(!in_array($public_categ_id, $categories_for_control)) {
          $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur public_categ_id : ' . $public_categ_id;
          $will_insert = false;
        }

        $update_status = 0;

        $elastic_doc = [
          'product_id'   => $product_id,
          'title'        => $product['name'],
          'description'  => $product['website_description'],
          'price'        => $price,
          'ref'          => $product['x_studio_rfrence_web'],
          'ref_interne'  => $product['x_studio_rfrence_pantacom'],
          'fournisseur_id'=> $fournisseur_id,
          'qte'          => $product['x_studio_qts_minimales_de_commandes'],
          'rand'         => rand(0, 1000),
          'custom_fieds' => '',
          'category'     => [],
          'string_facet' => [],
          'created_at'   => $created_at_rfr_fournisseur,
          'update_status'=> $update_status
        ];

  
        $elastic_doc['category'][] = $public_categ_id;
        $result_cat = mysqli_query($db_handle, "SELECT * FROM categories WHERE id = ".$public_categ_id);
        $result_cat = mysqli_fetch_assoc($result_cat);
        if($result_cat['parent_id'] != 0) {
          $elastic_doc['category'][] = $result_cat['parent_id'];
          $result_cat = mysqli_query($db_handle, "SELECT * FROM categories WHERE id = ".$result_cat['parent_id']);
          $result_cat = mysqli_fetch_assoc($result_cat);
          if($result_cat['parent_id'] != 0) {
            $elastic_doc['category'][] = $result_cat['parent_id'];
            $result_cat = mysqli_query($db_handle, "SELECT * FROM categories WHERE id = ".$result_cat['parent_id']);
            $result_cat = mysqli_fetch_assoc($result_cat);
            if($result_cat['parent_id'] != 0) {
              $elastic_doc['category'][] = $result_cat['parent_id'];
            }
          }
        }
  
  
        if($fabs['fab_france']) {
          $elastic_doc['string_facet'][] = [
            "facet_name"  => 'Fabrication',
            "facet_value" => 'Fabrication France'
          ];
        }
        if($fabs['fab_europe']) {
          $elastic_doc['string_facet'][] = [
            "facet_name"  => 'Fabrication',
            "facet_value" => 'Fabrication Europe'
          ];
        }
        if($fabs['eco']) {
          $elastic_doc['string_facet'][] = [
            "facet_name"  => 'Fabrication',
            "facet_value" => 'Éco-Responsable'
          ];
        }
        if($fabs['assemble_france']) {
          $elastic_doc['string_facet'][] = [
            "facet_name"  => 'Fabrication',
            "facet_value" => 'Assemblé en France'
          ];
        }
        if($fabs['assemble_europe']) {
          $elastic_doc['string_facet'][] = [
            "facet_name"  => 'Fabrication',
            "facet_value" => 'Assemblé en Europe'
          ];
        }
        // Elasticsearch
        if(count($elastic_doc_colors) > 0) {
          $elastic_doc_colors = array_unique($elastic_doc_colors);
          foreach($elastic_doc_colors as $elastic_doc_color) {
            $elastic_doc['string_facet'][] = [
              "facet_name"  => 'Couleur',
              "facet_value" => $elastic_doc_color
            ];
          }
        }
        
        if (!empty($product['marque_fournisseur']) && $product['marque_fournisseur'] != 'Non renseigné') {
          $elastic_doc['string_facet'][] = [
            "facet_name" => 'Marque',
            "facet_value" => trim($product['marque_fournisseur'])
          ];
        }
  
        if (!empty($product['fournisseur']) && $product['fournisseur'] != 'Non renseigné') {
          $elastic_doc['string_facet'][] = [
            "facet_name" => 'Fournisseur',
            "facet_value" => $fournisseur
          ];
        }

        if(!empty($product['pays_de_marquage']) && $product['pays_de_marquage'] != 'Non renseigné') {
          $elastic_doc['string_facet'][] = [
            "facet_name" => 'Pays de marquage',
            "facet_value" => 'Marquage ' . ucfirst($product['pays_de_marquage'])
          ];
        }
  
        if (!empty($product['certification'])) {
          $certifications = explode(';', $product['certification']);
          foreach ($certifications as $certification) {
            if ($certification != null && $certification != 'Non renseigné') {
              $elastic_doc['string_facet'][] = [
                "facet_name" => 'Certification',
                "facet_value" => $certification
              ];
            }
          }
        }
  
        if (!empty($product['x_studio_technique_possible_de_marquage'])) {
          $markings = explode(';', $product['x_studio_technique_possible_de_marquage']);
          foreach ($markings as $marking_id) {
            if($marking_id != null && $marking_id != 'Non renseigné'){
              if (array_key_exists($marking_id, $marquagesBdd)) {
                $elastic_doc['string_facet'][] = [
                  "facet_name" => 'Marquage',
                  "facet_value" => $marquagesBdd[$marking_id]
                ];
              } else {
                $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur marquage_id : ' . $marking_id;
              }
            }
          }
        }

        $elastic_doc_colors = [];
        /** Custom Field **/
  
        // Get custom fields for category
        $customs_for_categoy = mysqli_query($db_handle, "SELECT * FROM custom_fields_category WHERE category_id = " . $public_categ_id);
        $custom_ids = [];
        foreach($customs_for_categoy as $custom) {
          $custom_ids[] = $custom['field_id'];
        }
  
        // For elastic search in custom field text
        $field_options = [];
  
        if(!empty($product['custome_file'] && $product['custome_file'] != "Non renseigné")) {

          $custom_fields_option_ids = explode(";", $product['custome_file']);

          $deleteQuery = "DELETE FROM custom_fields_product WHERE product_id = '" . $product_id . "'";
          mysqli_query($db_handle, $deleteQuery);
          
          foreach($custom_fields_option_ids as $custom_fields_option_id) {
  
            if(in_array($custom_fields_option_id, $all_customs_categories_in_db)) {
              $result = mysqli_query($db_handle, "SELECT * FROM custom_fields_options WHERE id = ".$custom_fields_option_id);
              $option = mysqli_fetch_assoc($result);
  
              $result = mysqli_query($db_handle, "SELECT * FROM custom_fields WHERE id = ".$option['field_id']);
              $custom_field = mysqli_fetch_assoc($result);
  
              $data = array(
                'field_id' => $option['field_id'],
                'product_id' => $product_id,
                'custom_field_id' => $option['id'],
                'product_filter_key' => $custom_field['product_filter_key']
              );
              $data['field_value'] = $option['field_option'];
              $data['selected_option_common_id'] = $option['common_id'];
              $product_filter_key = mysqli_real_escape_string($db_handle, $custom_field['product_filter_key']);
              $field_id = mysqli_real_escape_string($db_handle, $option['field_id']);
              $product_id = mysqli_real_escape_string($db_handle, $product_id);
              $field_value = mysqli_real_escape_string($db_handle, $data['field_value']);
              $result = mysqli_query($db_handle, "SELECT * FROM custom_fields_product WHERE product_filter_key = '$product_filter_key' AND field_id = '$field_id' AND product_id = '$product_id' AND field_value = '$field_value'");
              $custom_product = mysqli_fetch_assoc($result);
              if (!$custom_product) {
                  $sql = create_insert_query('custom_fields_product', $data);
                  mysqli_query($db_handle, $sql);
              }
  
              // Elasticsearch
              if(in_array($custom_field['id'], $custom_ids)) {
                $elastic_doc['string_facet'][] = [
                  "facet_name"  => $custom_field['product_filter_key'],
                  "facet_value" => $option['field_option']
                ];
  
                $field_options[] = $option['field_option'];
              }
  
  
            } else {
              $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur field_id : ' . $custom_fields_option_id;
            }
          }
        }
  
        $elastic_doc['custom_fieds'] = implode(' ', $field_options);
        // var_dump($elastic_doc['custom_fieds']); die();
  
        // Elasticsearch Landing
        $landing_ids = explode(';', $product['landing']);
        foreach($landing_ids as $landing_id) {
          if(strlen($landing_id) > 0) {
  
            $result = mysqli_query($db_handle, "SELECT * FROM landings WHERE id = ".$landing_id);
            $landing = mysqli_fetch_assoc($result);
  
            if($landing['visibility_search']) {
              $elastic_doc['string_facet'][] = [
                "facet_name"  => 'Thématique',
                "facet_value" => $landing_id
              ];
            }
          }
        }
  
        $elastic_docs['body'][] = [
            'index' => [
              '_index' => $indexName,
          ]
        ];
        
        $elastic_docs['body'][] = $elastic_doc;
        unset($elastic_doc);
        
        //Tableau de product_categories
        $datas_product_categ = [
          'product_id'   => $product_id,
          'category_id' => $public_categ_id
        ];
  
        $datasProductCateFinal = array_merge($datasProductCateFinal, $datas_product_categ);
  
        //Insertion de product_categories
        $sql_product_categories = create_insert_query('product_categories', $datas_product_categ);
        $result_product_categories = mysqli_query($db_handle, $sql_product_categories);
      }
  
      
      /* Update Landings */
      $landing_ids = explode(';', $product['landing']);
      foreach($landing_ids as $landing_id) {
        if(strlen($landing_id) > 0) {
          /*- Conrol -*/
          if(!in_array($landing_id, $landing_for_control)) {
            $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur landing : ' . $landing_id;
          } else {
  
            if(!isset($landings[$landing_id])) {
              $landings[$landing_id] = [$product['x_studio_rfrence_web']];
            } else {
              $landings[$landing_id][] = $product['x_studio_rfrence_web'];
            }
          }
        }
  
      }
      /* Update Landings */
      $landing_ids = explode(';', $product['landing']);
      // Créer un tableau pour stocker les combinaisons actuelles de landing_id et product_id
      $combinations = [];

      foreach ($landing_ids as $landing_id) {
        if (strlen($landing_id) > 0) {
          $combinations[] = ['landing_id' => $landing_id, 'product_id' => $product_id];
          // Vérifie si la combinaison existe dans la base de données
          $query = "SELECT COUNT(*) as count FROM landings_products WHERE landing_id = '$landing_id' AND product_id = '$product_id'";
          $result = mysqli_query($db_handle, $query);
          $row = mysqli_fetch_assoc($result);
          if ($row['count'] == 0) {
            // La combinaison n'existe pas, donc l'ajouter à la base de données
            $insertQuery = "INSERT INTO landings_products (landing_id, product_id) VALUES ('$landing_id', '$product_id')";
            mysqli_query($db_handle, $insertQuery);
          }
        }
      }

      // Suppression des combinaisons en trop dans la base de données pour ce product_id spécifique
      $query = "SELECT landing_id, product_id FROM landings_products WHERE product_id = '$product_id'";
      $result = mysqli_query($db_handle, $query);
      while ($row = mysqli_fetch_assoc($result)) {
          if (!in_array($row, $combinations)) {
              // La combinaison est en trop pour ce product_id, donc la supprimer
              $deleteQuery = "DELETE FROM landings_products WHERE landing_id = '".$row['landing_id']."' AND product_id = '".$row['product_id']."'";
              mysqli_query($db_handle, $deleteQuery);
          }
      }

      // Libérer le résultat de la requête
      mysqli_free_result($result);
  
      print('product processed : ' . $fournisseur . ' - ' . $product['name']."\n\r");
      flush();
      // ob_flush();
  
      
      //AJOUT DES VIDEOS A LA BDD
      $datasMedias = [
        'x_studio_rfrence_web'  => $product['x_studio_rfrence_web'],
        'video_file_name'       => $product['video_file_name'],
        'url_video'             => $product['url_video']
      ];
      
      $x_studio_rfrence_web = $datasMedias['x_studio_rfrence_web'];
      
      $video_file_name = (!empty($datasMedias['video_file_name']) && $datasMedias['video_file_name'] != "Non renseigné") ? $datasMedias['video_file_name'] : null;
      
      $url_video = (!empty($datasMedias['url_video']) && $datasMedias['url_video'] != 'Non renseigné') ? $datasMedias['url_video'] : null;
      
      // Check dans la base de données
      $result = mysqli_query($db_handle, "SELECT id FROM media WHERE x_studio_rfrence_web = '$x_studio_rfrence_web'");
      
      // Si les deux valeurs sont null, vérifier qu'il n'existe pas de ligne avec le même x_studio_rfrence,
      // si elle existe, alors la supprimer
      if ($video_file_name == null && $url_video == null) {
        if ($result->num_rows > 0) {
          $sql = "DELETE FROM media WHERE x_studio_rfrence_web = '$x_studio_rfrence_web'";
          mysqli_query($db_handle, $sql);
        }
      } else {
          // Si les valeurs ne sont pas toutes null, insérer ou mettre à jour la ligne
          if ($result->num_rows == 0) {
            // L'enregistrement n'existe pas, donc l'insérer
            $sql = "INSERT INTO media (x_studio_rfrence_web, video_file_name, url_video) VALUES ('$x_studio_rfrence_web', '$video_file_name', '$url_video')";
          } else {
            // L'enregistrement existe déjà, donc le mettre à jour
            $sql = "UPDATE media SET video_file_name = '$video_file_name', url_video = '$url_video' WHERE x_studio_rfrence_web = '$x_studio_rfrence_web'";
          }
          mysqli_query($db_handle, $sql);
      }
      
    }
    // a faire en plus le check si la valeur est deja dans la bdd à chaque insert avec la clause WHERE et NOT IN (SELECT * FROM) ou par replace pour  l'update
    //check que le produit n'est plus dans la bdd excel et suppression le cas echeant
    $result = mysqli_query($db_handle,
    "SELECT id, x_studio_rfrence_web 
    FROM products p 
    JOIN fournisseur f 
    ON p.fournisseur_id = f.fournisseur_id 
    WHERE f.name = '$fournisseur'");
    if ($result->num_rows > 0) {
      while ($products_bdd = $result->fetch_assoc()) {
        $id = $products_bdd['id'];
        $found = false;
        $x_studio_rfrence_web = $products_bdd['x_studio_rfrence_web'];

        foreach ($productsArrayComplete as $productRfrenceWeb) {// a revoir!
          if ($productRfrenceWeb == $x_studio_rfrence_web) {
            $found = true;
            break;
          }
        }
        if ($found === false) {
          // Supprimer l'enregistrement de la base de données
          $sql = "DELETE FROM products WHERE id = $id";
          mysqli_query($db_handle,$sql);
        }
      }
    }
    // Supprimer les enregistrements de product_categories qui n'existent plus dans la bdd excel
    $result = mysqli_query($db_handle,
    "SELECT pc.id, pc.product_id, pc.category_id
    FROM product_categories pc
    JOIN products p ON pc.product_id = p.id
    JOIN fournisseur f ON p.fournisseur_id = f.fournisseur_id
    WHERE f.name = '$fournisseur';");
    if ($result->num_rows > 0) {
      while ($productCat_bdd = $result->fetch_assoc()) {
        $id = $productCat_bdd['id'];
        $product_id = $productCat_bdd['product_id'];
        $category_id = $productCat_bdd['category_id'];
        $found = false;

        foreach ($datasProductCateFinal as $row) {
          if (isset($row['product_id']) && $row['product_id'] == $product_id && $row['category_id'] == $category_id) {
            $found = true;
            //echo(var_dump('video file existe'));
            break;
          }
        }
        if ($found === false) {
          // Supprimer l'enregistrement de la base de données
          $sql = "DELETE FROM media WHERE id = $id";
          //echo(var_dump('supprésion video file'));
          mysqli_query($db_handle,$sql);
        }
      }
    }
  }

  // Récupérer toutes les certifications qui n'ont pas d'occurence dans la table certif_products
  $query = "SELECT name FROM certification WHERE id NOT IN (SELECT certif_id FROM certif_products)";
  $result = mysqli_query($db_handle, $query);

  $certificationsToDelete = [];
  
  if($result) {
      while ($row = mysqli_fetch_assoc($result)) {
          $certificationsToDelete[] = $row['name'];
      }
      mysqli_free_result($result);
  } else {
      echo "Erreur lors de la récupération des certifications à supprimer : " . mysqli_error($db_handle);
  }

  foreach ($certificationsToDelete as $certificationName) {
    $sqlDelete = "DELETE FROM certification WHERE name = '$certificationName'";
    mysqli_query($db_handle, $sqlDelete);
  }

  // Elastic Index
  // Remove previous index
  // $deleteParams = ['index' => 'product'];
  // $client->indices()->delete($deleteParams);

  $synonyms = file_get_contents('./synonyms.txt');
  $synonyms = preg_split('/\n|\r\n?/', $synonyms);

  // Put mapping & Analyzer

  $params = [
    'index' => $indexName,
      'body' => [
        "settings" => [
          "analysis" => [
            "filter" => [
              "french_elision" => [
                "type" => "elision",
                "articles_case" => true,
                "articles" => [
                    "l", "m", "t", "qu", "n", "s",
                    "j", "d", "c", "jusqu", "quoiqu",
                    "lorsqu", "puisqu"
                  ]
              ],
              "french_stop" => [
                "type" => "stop",
                "stopwords" =>  "_french_"
              ],
              "french_keywords" => [
                "type" =>       "keyword_marker",
                "keywords" =>   ["Example"]
              ],
              "french_stemmer" => [
                "type" =>       "stemmer",
                "language" =>   "light_french"
              ],
              "synonym_filter" => [
                "type" => "synonym",
                "lenient" => true,
                "synonyms" => $synonyms,
              ]
            ],
            "analyzer" => [
              "rebuilt_french" => [
                "tokenizer" =>  "standard",
                "filter" => [
                  "french_elision",
                  "lowercase",
                  "french_stop",
                  "french_keywords",
                  "french_stemmer",
                  "synonym_filter"
                ]
              ]
            ]
          ]
        ],
        "mappings" => [
          "properties" => [
            "string_facet" => [
              "type" => "nested",
              "properties" => [
                "facet_name" => [ "type" => "keyword"],
                "facet_value" => ["type" => "keyword"]
              ]
            ],
            "title" => [
              "type" => "text",
              "analyzer" => "rebuilt_french"
            ],
            "description" => [
              "type" => "text",
              "analyzer" => "rebuilt_french"
            ],
          ]
        ]
      ]
  ];
  
  $res = $client->indices()->create($params);
  $response = $client->bulk($elastic_docs);
  // print_r($response);


  /** url FOURNISSEURS **/
  $url_fournisseur = __DIR__.'/../import/liste_fournisseur_url.xlsx';
  $fournisseurs = [];
  if ($xlsx_fournisseur = SimpleXLSX::parse($url_fournisseur)) {
    foreach ($xlsx_fournisseur->rows() as $k => $r) {
      // Ignorer la première ligne (ligne des en-têtes)
      if ($k === 0) {
        continue;
      }
      // Mettre le name_fournisseur en majuscule
      $name_fournisseur = strtoupper($r[0]);
      $url = $r[1];
      // Stocker dans le tableau $fournisseurs
      $fournisseurs[$name_fournisseur] = $url;
    }
  } else {
    echo SimpleXLSX::parseError();
  }
  // Comparer $fournisseur avec les name_fournisseur du tableau $fournisseurs
  $fournisseur = strtoupper($fournisseur); // s’assurer que $fournisseur est en majuscules
  if (array_key_exists($fournisseur, $fournisseurs)) {
    $url_correspondante = $fournisseurs[$fournisseur];
    // Construisez la requête SQL
    $sql = "UPDATE fournisseur SET url = '$url_correspondante' WHERE name = '$fournisseur'";
    // Exécutez la requête SQL
    $result = mysqli_query($db_handle, $sql);
    // Vérifiez si la mise à jour a été effectuée avec succès
    if ($result) {
      echo "URL mise à jour avec succès.";
    } else {
      echo "Erreur lors de la mise à jour de l'URL: " . mysqli_error($db_handle);
    }
  }
  //suppression des produits non présents dans les bdd fournisseur et présent en bdd sql
  // Récupérez tous les x_studio_rfrence_web de la table products
  $query = "SELECT x_studio_rfrence_web FROM products";
  $result = mysqli_query($db_handle, $query);

  if ($result) {
      while ($row = mysqli_fetch_assoc($result)) {
          $referenceInDb = $row['x_studio_rfrence_web'];

          // Si la x_studio_rfrence_web n'est pas dans $productRfrence, supprimez le produit correspondant
          if (!in_array($referenceInDb, $productRfrence)) {
              $deleteQuery = "DELETE FROM products WHERE x_studio_rfrence_web = ?";
              $stmt = $db_handle->prepare($deleteQuery);

              if ($stmt) {
                  $stmt->bind_param("s", $referenceInDb);
                  $stmt->execute();
                  if ($stmt->affected_rows > 0) {
                      echo "Produit avec la référence $referenceInDb supprimé.\n\r";
                  } else {
                      echo "Aucun produit avec la référence $referenceInDb à supprimer.\n\r";
                  }
                  $stmt->close();
              } else {
                  echo "Erreur lors de la préparation de la requête de suppression: " . mysqli_error($db_handle) . "\n\r";
              }
          }
      }
  } else {
      echo "Erreur lors de la récupération des données: " . mysqli_error($db_handle);
  }

  //suppression des marques qui n'ont plus de produits dans la bdd
  $result = mysqli_query($db_handle, "SELECT id FROM marque_fournisseur");
  if ($result->num_rows > 0) {
      while ($brand = $result->fetch_assoc()) {
          $brand_id = $brand['id'];

          // Vérifier si des produits sont associés à cette marque
          $productResult = mysqli_query($db_handle, "SELECT id FROM products WHERE marque_fournisseur_id = $brand_id");
          if ($productResult->num_rows == 0) {
              // Aucun produit associé, supprimer la marque
              $sql = "DELETE FROM marque_fournisseur WHERE id = $brand_id";
              mysqli_query($db_handle, $sql);
          }
      }
  }

  //affichage du nombre de produits par fournisseur
  // Construisez la requête SQL pour récupérer le nombre de produits par fournisseur
  $sql = "SELECT f.name AS fournisseur_name, COUNT(p.id) AS product_count
  FROM fournisseur f
  LEFT JOIN products p ON f.fournisseur_id = p.fournisseur_id
  GROUP BY f.fournisseur_id";

  // Exécutez la requête SQL
  $result = mysqli_query($db_handle, $sql);

  // Vérifiez si la requête a réussi
  if (!$result) {
  echo "Erreur lors de l'exécution de la requête : " . mysqli_error($db_handle);
  return;
  }

  // Affichez le nombre de produits pour chaque fournisseur
  echo ">Nombre de produits par fournisseur : \n\r";
  while ($row = mysqli_fetch_assoc($result)) {
  echo "Fournisseur : " . $row['fournisseur_name'] . " - Nombre de produits : " . $row['product_count'] . "\n\r";
  }
}
// $this->db->query("UPDATE products SET order_display = RAND();");
mysqli_query($db_handle, "UPDATE products SET order_display = RAND();");

foreach($landings as $landing_id => $products) {
  shuffle($products);

  mysqli_query($db_handle, "UPDATE landings SET products = '" . implode(', ', $products) . "' WHERE id = ".$landing_id);

}


// echo "<pre>"; var_dump($controls);
foreach($controls as $key => $controls_array) {
  if(count($controls_array) > 0) {
    foreach($controls_array as $control) {
      echo $key . ' - ' . $control . "\r\n";
    }
  }
}

$viewed = [];


function clean_string_for_search($string){

  $string = strip_tags($string);
  $string = str_replace(
      array('à','á','â','ã','ä','å','ç','è','é','ê','ë','ì',
      'í','î','ï','ñ','ò','ó','ô','õ','ö','ø','ù','ú',
      'û','ü','ý','ÿ','À','Á','Â','Ã','Ä','Ç','È','É',
      'Ê','Ë','Ì','Í','Î','Ï','Ñ','Ò','Ó','Ô','Õ','Ö',
      'Ù','Ú','Û','Ü','Ý'),
      array('a','a','a','a','a','a','c','e','e','e','e','i',
      'i','i','i','n','o','o','o','o','o','o','u','u',
      'u','u','y','y','A','A','A','A','A','C','E','E',
      'E','E','I','I','I','I','N','O','O','O','O','O',
      'U','U','U','U','Y'),
      $string
  );
  $string = strtolower($string);

  $string = str_replace(
    array(',', '\'', '’', '-'),
    array(' ', ' ', ' ', ' '),
    $string
  );

  $string = iconv('utf-8', 'us-ascii//TRANSLIT', $string);

  return $string;
}


/**
 * Convert a hexadecimal color in RGB
 * @param string $hex
 * @return array
 */
function hexToHsl($hex){
    list($r, $g, $b) = sscanf($hex, "#%02x%02x%02x");
    return rgbToHsl($r, $g, $b);
}

function hexToRgb($hex){
    list($r, $g, $b) = sscanf($hex, "#%02x%02x%02x");
    return [$r, $g, $b];
}


/**
 * Convert a RGB color in its HSL value
 * @param int $r red
 * @param int $g green
 * @param int $b blue
 * @return array
 */
function rgbToHsl($r, $g, $b)
{
    $r /= 255;
    $g /= 255;
    $b /= 255;

    $max = max($r, $g, $b);
    $min = min($r, $g, $b);

    $h = 0;
    $l = ($max + $min) / 2;
    $d = $max - $min;

    if ($d == 0) {
        $h = $s = 0; // achromatic
    } else {
        $s = $d / (1 - abs(2 * $l - 1));

        switch ($max) {
            case $r:
                $h = 60 * fmod((($g - $b) / $d), 6);
                if ($b > $g) {
                    $h += 360;
                }
                break;

            case $g:
                $h = 60 * (($b - $r) / $d + 2);
                break;

            case $b:
                $h = 60 * (($r - $g) / $d + 4);
                break;
        }
    }
    return array('h' => round($h, 2), 's' => round($s, 2), 'l' => round($l, 2));
}


/**
 * Check if two hues are in the same given interval
 * @param float $hue1
 * @param float $hue2
 * @param int $interval
 * @return bool
 */
function huesAreinSameInterval($hue1, $hue2, $interval = 30){
    return (round(($hue1 / $interval), 0, PHP_ROUND_HALF_DOWN) === round(($hue2 / $interval), 0, PHP_ROUND_HALF_DOWN));
}


function create_insert_query($tablename, $array) {

  global $db_handle;
  foreach($array as $k => $v) {
    $array[$k] = mysqli_real_escape_string($db_handle, $v);
  }

  $key = array_keys($array);
  $val = array_values($array);

  
  //sanitation needed!
  $query = "INSERT INTO $tablename (" . implode(', ', $key) . ") " . "VALUES ('" . implode("', '", $val) . "') ON DUPLICATE KEY UPDATE ";
  $update = array();
  foreach ($array as $k => $v) {
    if(is_string($v)){
      array_push($update, "$k = '$v'");
    }
    else{
      array_push($update, "$k = $v");
    }
  }
  $query .= implode(", ", $update);
  return($query);
}

function generate_short_unique_id() {
  $id = uniqid("", TRUE);
  return str_replace(".", "-", $id);
}

function str_slug($text)
{

  // replace non letter or digits by -
  $text = preg_replace('~[^\pL\d]+~u', '-', $text);

  // transliterate
  $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);

  // remove unwanted characters
  $text = preg_replace('~[^-\w]+~', '', $text);

  // trim
  $text = trim($text, '-');

  // remove duplicate -
  $text = preg_replace('~-+~', '-', $text);

  // lowercase
  $text = strtolower($text);

  if (empty($text)) {
    return 'n-a';
  }

  return $text;

}

