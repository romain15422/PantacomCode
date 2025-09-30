<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_admin_controller extends Admin_Core_Controller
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
  	 * Import index
  	 */
  	public function import()
  	{
      $data['title'] = "Import";
      // $data['form_action'] = admin_url() . "import_post";

  		$this->load->view('admin/includes/_header', $data);
  		$this->load->view('admin/product/import', $data);
  		$this->load->view('admin/includes/_footer');
    }


  	/**
  	 * Import Product
  	 */
  	public function colors()
  	{
      require_once(__DIR__.'/../third_party/simplexlsx/src/SimpleXLSX.php');

      $url = __DIR__.'/../../import/Couleurs.xlsx';

      if ($xlsx = SimpleXLSX::parse($url)) {

        $header_values = $colors = [];
        foreach ( $xlsx->rows() as $k => $r ) {
          if ( $k === 0 ) {
            $header_values = $r;
            continue;
          }
          $colors[] = array_combine( $header_values, $r );
        }

      } else {
        echo SimpleXLSX::parseError();
      }

      //
      // echo "<pre>";
      // var_dump($colors); die();


      $data['colors'] = $colors;

      $this->load->view('admin/includes/_header', $data);
  		$this->load->view('admin/product/colors', $data);
  		$this->load->view('admin/includes/_footer');
    }

  	/**
  	 * Import Product
  	 */
  	public function import_products()
  	{
      die('not used anymore');
      set_time_limit(30000);
      ini_set('memory_limit', '1024M');

      $products_init = $this->product_model->get_products();

      $this->db->query('TRUNCATE TABLE product_colors');
      $this->db->query('TRUNCATE TABLE product_colors_encre');
      $this->db->query('TRUNCATE TABLE custom_fields');
      $this->db->query('TRUNCATE TABLE custom_fields_category');
      $this->db->query('TRUNCATE TABLE custom_fields_options');
      $this->db->query('TRUNCATE TABLE custom_fields_product');
      $this->db->query('TRUNCATE TABLE custom_fields_lang');



      $this->db->query('TRUNCATE TABLE products');
      $this->db->query("UPDATE landings SET products = ''");

      require_once(__DIR__.'/../third_party/simplexlsx/src/SimpleXLSX.php');

      $directory = __DIR__.'/../../import';
      $scanned_directory = array_diff(scandir($directory), array('..', '.', '.DS_Store', 'Couleurs.xlsx', 'Couleurs_encre.xlsx', 'Custom_file.xlsx'));

      $all_products_xls = [];
      $landings = [];
      $controls = [];
      $landing_for_control = [];
      $categories_for_control = [];


      $landings_in_db = $this->landing_model->get_landings_all();
      foreach($landings_in_db as $landing_in_db) {
        $landing_for_control[] = $landing_in_db->id;
      }


      $categories_in_db = $this->category_model->get_categories_all();
      foreach($categories_in_db as $category_in_db) {
        $categories_for_control[] = $category_in_db->id;
      }


      $customs_in_db = [];
      $customs_categories_in_db = [];

      /** Custom Field **/
      $url_custom = __DIR__.'/../../import/Custom_file.xlsx';
      if ($xlsx_custom = SimpleXLSX::parse($url_custom)) {
        $header_values = $cutoms = [];
        foreach ( $xlsx_custom->rows() as $k => $r ) {
          if ( $k === 0 ) {
            $header_values = $r;
            continue;
          }
          $customs[$r[1]] = array_combine( $header_values, $r );
        }
      } else {
        echo SimpleXLSX::parseError();
      }
      foreach($customs as $custom) {

        if(empty($custom['famille custome file'])) break;

        $custom_name = $custom['famille custome file'];
        $field_id = null;

        if(in_array($custom_name, $customs_in_db)) {
          $field_id = array_search($custom_name, $customs_in_db);
        } else {
          // Create Custom Field
          // $custom_name = url_title(convert_accented_characters(trim($custom_name)), "_", true);
          $custom_field_datas = [
            'field_type' => 'checkbox',
            'is_required' => 0,
            'status' => 1,
            'field_order' => 1,
            'is_product_filter' => 1,
            'product_filter_key' => $custom_name,
          ];
          $this->db->insert('custom_fields', $custom_field_datas);
          $field_id = $this->db->insert_id();

          $custom_fields_lang_datas = [
            "field_id" => $field_id,
            "lang_id"  => 2,
            "name" => $custom_name
          ];
          $this->db->insert('custom_fields_lang', $custom_fields_lang_datas);


          $customs_in_db[$field_id] = $custom_name;
          $customs_categories_in_db[$field_id] = $custom['Catégorie site internet'];
        }

        if($field_id) {

          // Create options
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
          $this->db->insert('custom_fields_options', $option_datas);
          $option_id_in_db = $this->db->insert_id();


        } else {
          die('error $field_id : ' . $field_id);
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
    			$this->db->insert('custom_fields_category', $field_category_datas);
        }

      }


      // die();

      /** COLORS **/
      $url_color = __DIR__.'/../../import/Couleurs.xlsx';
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
        $this->db->insert('product_colors', $color_datas);
      }

      $colors_ref = [];
      $query = $this->db->get('product_colors');
      foreach ($query->result() as $row) {
        $colors_ref[] = $row;
      }

      function _get_color_datas($name, $colors_ref) {
        $res = false;
        foreach($colors_ref as $color_ref) {
          if($color_ref->name == $name) {
            $res = $color_ref;
          }
        }
        return $res;
      }

      // COLORS ENCRE
      $color_families_for_search = ["rouge", "violet", "bleu", "vert", "jaune", "marron", "orange", "rose", "gris", "naturel", "blanc", "transparent", "noir", "pantone", "sur-mesure"];

      $url_color = __DIR__.'/../../import/Couleurs_encre.xlsx';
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
        $this->db->insert('product_colors_encre', $color_datas);
        // $this->db->insert_id();
      }


      $encres_ref = [];
      $query = $this->db->get('product_colors_encre');
      foreach ($query->result() as $row) {
        $encres_ref[] = $row;
      }

      function _get_encre_datas($name, $encres_ref) {
        $res = false;
        foreach($encres_ref as $encre_ref) {
          if($encre_ref->name == $name) {
            $res = $encre_ref;
          }
        }
        return $res;
      }


      foreach($scanned_directory as $file) {

        $fournisseur = $file;

        $url = __DIR__.'/../../import/'.$fournisseur.'/bdd.xlsx';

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


        $n = 0;
        foreach($products as $product) {
          $n++;
          if($n < 14) continue;

          if($product['x_studio_en_ligne'] == 0) continue;

          $public_categ_ids = explode(';', $product['public_categ_ids']);

          $controls[$product['x_studio_rfrence_pantacom']] = [];

          /*- Conrol -*/
          if(empty($product['x_studio_seo_meta'])) {
            $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur x_studio_seo_meta vide';
          }

          if(empty($product['x_studio_seo_title'])) {
            $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur x_studio_seo_title vide';
          }

          if(!empty($product['pays_de_marquage']) && !in_array($product['pays_de_marquage'], ['Non renseigné', 'france', 'europe'])){
            $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur pays_de_marquage : ' . $product['pays_de_marquage'];
          }

          if(empty($product['website_description'])) {
            $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur website_description vide';
          }



          //  Vignettes
          $fabs = [
            'ecolo' => 0,
            'fab-france' => 0,
            'fab-europe' => 0,
            'sur-mesure' => 0,
          ];

          $vignettes = array_merge(
                        explode(';', $product['x_studio_vignette_accueil']),
                        explode(';', $product['x_studio_vignette'])
                      );
          foreach($vignettes as $vignette) {

            /*- CONTROL -*/
            if($vignette != 'Non renseigné' && !array_key_exists(str_slug($vignette), $fabs))
              $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur x_studio_vignette ou x_studio_vignette_accueil : ' . $vignette;
            else {
              $fabs[str_slug($vignette)] = 1;
            }


          }

          foreach($public_categ_ids as $public_categ_id) {


            /*- Conrol -*/
            if(!in_array($public_categ_id, $categories_for_control)) {
              $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur public_categ_id : ' . $public_categ_id;
            }


            $datas = [
              'title'             => $product['name'],
              'slug'              => str_slug($product['name']),
              'fournisseur'       => $fournisseur,
              'product_type'      => 'physical',
              'listing_type'      => 'sell_on_site',
              'category_id'       => $public_categ_id,
              'price'             => in_array($product['x_studio_prix_site'], ['Non renseigné', 'Sur devis']) ? 0 : $product['x_studio_prix_site'] * 100,
              'quantity'          => 1000000,
              'status'            => 1,
              'currency'          => 'EUR',
              'description'       => $product['website_description'],
              'user_id'           => 1,
              'visibility'        => 1,
              'is_sold'           => 0,
              'is_deleted'        => 0,
              'is_draft'          => 0,

              'x_studio_image_title'              => $product['x_studio_image_title'],
              'landing'                           => $product['landing'],

              'x_studio_en_ligne'                 => $product['x_studio_en_ligne'],
              // 'x_studio_rfrence_fournisseur'      => $product['x_studio_rfrence_fournisseur'],
              'x_studio_rfrence_web'              => $product['x_studio_rfrence_web'],
              'x_studio_rfrence_pantacom'         => $product['x_studio_rfrence_pantacom'],
              'x_studio_description_fournisseur'  => $product['x_studio_description_fournisseur'],
              // 'website_description'               => $product['website_description'],
              // 'x_studio_vignette'                 => str_slug(explode(';', $product['x_studio_vignette'])[0]),
              // 'x_studio_vignette_accueil'         => $x_studio_vignette_acceuil,

              'fab_france'                        => $fabs['fab-france'],
              'fab_europe'                        => $fabs['fab-europe'],
              'fab_mesure'                        => $fabs['sur-mesure'],
              'fab_ecolo'                         => $fabs['ecolo'],

              'x_studio_seo_title'                => $product['x_studio_seo_title'],
              'x_studio_seo_meta'                 => $product['x_studio_seo_meta'],
              'x_studio_slug'                     => $product['x_studio_slug'],

              'x_studio_couleurs'                 => $product['x_studio_couleurs'],
              'x_studio_matiere_principale'       => $product['x_studio_matiere_principale'],
              'x_studio_dimension'                => $product['x_studio_dimension'],
              'x_studio_taille_textile'           => $product['x_studio_taille_textile'],
              'weight'                            => $product['weight'],
              'x_studio_capacite'                 => $product['x_studio_capacite'],
              'x_studio_couleur_de_lencre'        => $product['x_studio_couleur_de_lencre'],

              'x_studio_emballage_individuel'     => $product['x_studio_emballage_individuel'],
              'x_studio_emballage_individuel_precision' => $product['x_studio_emballage_individuel_precision'],
              'x_studio_dimensions_du_colis'      => $product['x_studio_dimensions_du_colis'],
              'x_studio_nombre_pices_par_carton'  => $product['x_studio_nombre_pices_par_carton'],
              'x_studio_carton_recycle'           => $product['x_studio_carton_recycle'],
              'x_studio_poids_net_du_colis'       => $product['x_studio_poids_net_du_colis'],
              'x_studio_technique_possible_de_marquage' => $product['x_studio_technique_possible_de_marquage'],
              'x_studio_nombre_de_couleurs_maximum' => $product['x_studio_nombre_de_couleurs_maximum'],
              'x_studio_option_de_personnalisation' => $product['x_studio_option_de_personnalisation'],
              'x_studio_prix_site'                => $product['x_studio_prix_site'],
              'x_studio_prix_indicatifs_site'     => $product['x_studio_prix_indicatifs_site'],

              'x_studio_eco_emballage_fr'         => $product['x_studio_eco_emballage_fr'],
              'x_studio_deee_fr'                  => $product['x_studio_deee_fr'],
              'x_studio_sorecop_fr'               => $product['x_studio_sorecop_fr'],
              'x_studio_contribution_piles_fr'    => $product['x_studio_contribution_piles_fr'],
              'x_studio_eco_emballage_etr'        => $product['x_studio_eco_emballage_etr'],
              'x_studio_deee_etr'                 => $product['x_studio_deee_etr'],
              'x_studio_sorecop_etr'              => $product['x_studio_sorecop_etr'],
              'x_studio_contribution_piles_etr'   => $product['x_studio_contribution_piles_etr'],


              'x_studio_garantie_du_produit'                            => $product['x_studio_garantie_du_produit'],
              'x_studio_surface_possible_de_marquage'                   => $product['x_studio_surface_possible_de_marquage'],
              'x_studio_position_possible_de_marquage_sur_le_produit'   => $product['x_studio_position_possible_de_marquage_sur_le_produit'],
              'information_complementaire'                              => $product['information_complementaire'],

              'pays_de_marquage'                  => $product['pays_de_marquage'],


            ];


            /** COLORS **/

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
                      echo '<br /><br />Problème pour la couleur multi de l\'article : ' . $product['x_studio_rfrence_pantacom'] . '  (' . $product['name'] . ')<br />';
                      echo 'Couleurs : ' . $color;
                    } else {
                      $ids[] = $color_datas->id;

                      // index color for search
                      if(in_array($color_datas->family, $color_families_for_search)) {
                        $datas['color_'.str_replace("sur-", "", $color_datas->family)] = 1;
                      }
                    }
      						}
                  $product_colors_multi[] = implode('/', $ids);
      					} else {
                  // COLOR UNIQUE
      						$color_datas = _get_color_datas($colors[0], $colors_ref);
                  if(!$color_datas) {
                    echo '<br /><br />Problème pour la couleur de l\'article : ' . $product['x_studio_rfrence_pantacom'] . '  (' . $product['name'] . ')<br />';
                    echo 'Couleurs : ' . $colors[0];
                  } else {

                    if($color_datas->family == "pantone") {
                      $product_colors_chromatique[] = $color_datas->id;
                    } else {
                      $product_colors[] = $color_datas->id;
                    }


                    // index color for search
                    if(in_array($color_datas->family, $color_families_for_search)) {
                      $datas['color_'.str_replace("sur-", "", $color_datas->family)] = 1;
                    }
                  }
      					}
      				}
              // if($product['x_studio_rfrence_pantacom'] == 'TT.LT87750') {
              //   echo '<br /> color : ';
              //   var_dump($product_colors);
              //   echo '<br /> multi : ';
              //   var_dump($product_colors_multi);
              //   echo '<br /> chromatique : ';
              //   var_dump($product_colors_chromatique);
              // }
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
                      echo '<br /><br />Problème pour l\'encre multi de l\'article : ' . $product['x_studio_rfrence_pantacom'] . '  (' . $product['name'] . ')<br />';
                      echo 'Encre : ' . $color;
                    } else {
                      $ids[] = $color_datas->id;
                    }
                  }
                  $product_colors_multi[] = implode('/', $ids);
                } else {

                  $color_datas = _get_encre_datas($color, $encres_ref);

                  if($color_datas) {
                    $product_colors[] = $color_datas->id;
                  } else {
                      echo '<br /><br />Problème pour l\'encre de l\'article : ' . $product['x_studio_rfrence_pantacom'] . '  (' . $product['name'] . ')<br />';
                      echo 'Encre : ' . $color;
                  }
                }
              }
              $product_colors = array_merge($product_colors, $product_colors_multi);
              $datas['colors_encre'] = implode(';', $product_colors);

            }

            /** End Colors **/



            $all_products_xls[$product['x_studio_rfrence_pantacom']] = $datas;

            $this->db->insert('products', $datas);
            $product_id = $this->db->insert_id();
            if(!empty($product['custome_file'])) {
              $this->product_model->pantacom_update_product_custom_fields($product_id, $product['custome_file']);
            }
            unset($datas);

          }



          /* Update Landings */
          $landing_ids = explode(';', $product['landing']);
          foreach($landing_ids as $landing_id) {
            if(strlen($landing_id) > 0) {

              /*- Conrol -*/
              if(!in_array($landing_id, $landing_for_control)) {
                $controls[$product['x_studio_rfrence_pantacom']][] = 'Erreur landing : ' . $landing_id;
              }


              if(!isset($landings[$landing_id])) {
                $landings[$landing_id] = [$product['x_studio_rfrence_web']];
              } else {
                $landings[$landing_id][] = $product['x_studio_rfrence_web'];
              }
            }

          }
        }
      }

      $this->db->query("UPDATE products SET order_display = RAND();");

      foreach($landings as $landing_id => $products) {
        shuffle($products);
        $this->db->query("UPDATE landings SET products = '" . implode(', ', $products) . "' WHERE id = ".$landing_id);
      }

      echo '<br /><br />';
      // echo "<pre>"; var_dump($controls);
      foreach($controls as $key => $controls_array) {
        if(count($controls_array) > 0) {
          foreach($controls_array as $control) {
            echo $key . ' - ' . $control . '<br />';
          }
        }
      }

      $viewed = [];


      echo "<table class='table table-bordered table-striped'><tr><th style='width: 200px'>Fournisseur</th><th>Produit</th><th style='width: 200px'>Référence interne</th><th></th><th>Action</th></tr>";
      foreach($products_init as $product_init) {

        if(isset($viewed[$product_init->x_studio_rfrence_pantacom])) continue;
        $viewed[$product_init->x_studio_rfrence_pantacom] = true;

        echo "<tr><td>$product_init->fournisseur</td><td>$product_init->title</td><td>$product_init->x_studio_rfrence_pantacom</td>";

        if(!array_key_exists($product_init->x_studio_rfrence_pantacom, $all_products_xls)) {

          echo '<td></td><td><label class="label label-danger">supprimé</label></td>';

        } else {

          $product_xls = $all_products_xls[$product_init->x_studio_rfrence_pantacom];

          $changed = [];

          foreach($product_xls as $key => $value) {

            if(!isset($product_init->$key) || $key == 'category_id') continue;

            $product_init_key = $product_init->$key;

            if(in_array($key, ['price', 'x_studio_prix_site'])) {

              $product_init_key = round($product_init_key, 4);
              $value = round($value, 4);

            }


            if($product_init_key != $value) {
              $changed[$key] = $product_init_key . " => " . $value;
            }

          }
          if(empty($changed)) { //  Unchanged
            echo '<td></td><td><label class="label label-default">inchangé</label></td>';
          } else { //  Changed
            echo '<td>';
            foreach($changed as $key => $value) {
              echo $key . " <br> " . $value ."<br><br>";
            }
            echo '</td>';
            echo '<td><label class="label label-warning">modifié</label></td>';
          }
          unset($changed);
        }
        echo "</tr>";
      }

      foreach($all_products_xls as $product_xls) {
        if(!array_key_exists($product_xls['x_studio_rfrence_pantacom'], $viewed)) {
          echo "<tr><td>".$product_xls['fournisseur']."</td><td>".$product_xls['title']."</td><td>".$product_xls['x_studio_rfrence_pantacom']."</td><td></td><td><label class='label label-success'>ajouté</label></td></tr>";

        }
      }


      echo "</table>";

    }

    public function import_test()
  	{
      $data['title'] = "Import";
      $data['form_action'] = admin_url() . "import_post";

      $file = $this->input->post('file', true);
      var_dump($file); die();

  		$this->load->view('admin/includes/_header', $data);
  		$this->load->view('admin/product/import_test', $data);
  		$this->load->view('admin/includes/_footer');
  	}

    /**
     * Products
     */
    public function products()
    {
      $data['title'] = trans("products");
      $data['form_action'] = admin_url() . "products";
      $data['list_type'] = "products";
      //get paginated products
      $pagination = $this->paginate(admin_url() . 'products', $this->product_admin_model->get_paginated_products_count('products'));
      $data['admin_settings'] = get_admin_settings();
      $products = $this->product_admin_model->get_paginated_products($pagination['per_page'], $pagination['offset'], 'products');
      $result = [];
      foreach ($products as $product) {
        $sos = $this->product_admin_model->get_sos($product);
        $product->sos = $sos;
        $product->sos_num = count($sos);
      }
      $data['products'] = $products;
      $this->load->view('admin/includes/_header', $data);
      $this->load->view('admin/product/products', $data);
      $this->load->view('admin/includes/_footer');
    }

    /**
     * Pending Products
     */
    public function pending_products()
    {
        $data['title'] = trans("pending_products");
        $data['form_action'] = admin_url() . "pending-products";
        $data['list_type'] = "pending_products";
        //get paginated pending products
        $pagination = $this->paginate(admin_url() . 'pending-products', $this->product_admin_model->get_paginated_pending_products_count('pending_products'));
        $data['products'] = $this->product_admin_model->get_paginated_pending_products($pagination['per_page'], $pagination['offset'], 'pending_products');
        $data['admin_settings'] = get_admin_settings();

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/product/pending_products', $data);
        $this->load->view('admin/includes/_footer');
    }

    /**
     * Hidden Products
     */
    public function hidden_products()
    {
        $data['title'] = trans("hidden_products");
        $data['form_action'] = admin_url() . "hidden-products";
        $data['list_type'] = "hidden_products";
        //get paginated products
        $pagination = $this->paginate(admin_url() . 'hidden-products', $this->product_admin_model->get_paginated_hidden_products_count('hidden_products'));
        $data['products'] = $this->product_admin_model->get_paginated_hidden_products($pagination['per_page'], $pagination['offset'], 'hidden_products');
        $data['admin_settings'] = get_admin_settings();

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/product/products', $data);
        $this->load->view('admin/includes/_footer');
    }

    /**
     * Sold Products
     */
    public function sold_products()
    {
        $data['title'] = trans("sold_products");
        $data['form_action'] = admin_url() . "sold-products";
        $data['list_type'] = "sold_products";
        //get paginated products
        $pagination = $this->paginate(admin_url() . 'sold-products', $this->product_admin_model->get_sold_products_count('sold_products'));
        $data['products'] = $this->product_admin_model->get_paginated_sold_products($pagination['per_page'], $pagination['offset'], 'sold_products');
        $data['admin_settings'] = get_admin_settings();

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/product/products', $data);
        $this->load->view('admin/includes/_footer');
    }

    /**
     * Draft
     */
    public function drafts()
    {
        $data['title'] = trans("drafts");
        $data['form_action'] = admin_url() . "drafts";
        $data['list_type'] = "drafts";
        //get paginated drafts
        $pagination = $this->paginate(admin_url() . 'drafts', $this->product_admin_model->get_paginated_drafts_count('drafts'));
        $data['products'] = $this->product_admin_model->get_paginated_drafts($pagination['per_page'], $pagination['offset'], 'drafts');
        $data['admin_settings'] = get_admin_settings();

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/product/drafts', $data);
        $this->load->view('admin/includes/_footer');
    }

    /**
     * Deleted Products
     */
    public function deleted_products()
    {
        $data['title'] = trans("deleted_products");
        $data['form_action'] = admin_url() . "deleted-products";
        $data['list_type'] = "deleted_products";
        //get paginated products
        $pagination = $this->paginate(admin_url() . 'deleted-products', $this->product_admin_model->get_paginated_deleted_products_count('deleted_products'));
        $data['products'] = $this->product_admin_model->get_paginated_deleted_products($pagination['per_page'], $pagination['offset'], 'deleted_products');
        $data['admin_settings'] = get_admin_settings();

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/product/deleted_products', $data);
        $this->load->view('admin/includes/_footer');
    }

    /**
     * Promoted Products
     */
    public function promoted_products()
    {
        $data['title'] = trans("promoted_products");
        $data['form_action'] = admin_url() . "promoted-products";
        $data['list_type'] = "promoted_products";
        //get paginated promoted products
        $pagination = $this->paginate(admin_url() . 'promoted-products', $this->product_admin_model->get_paginated_promoted_products_count('promoted_products'));
        $data['products'] = $this->product_admin_model->get_paginated_promoted_products($pagination['per_page'], $pagination['offset'], 'promoted_products');
        $data['admin_settings'] = get_admin_settings();

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/promoted/promoted_products', $data);
        $this->load->view('admin/includes/_footer');
    }

    /**
     * Promoted Products Pricing
     */
    public function promoted_products_pricing()
    {
        $data['title'] = trans("pricing");
        $data['admin_settings'] = get_admin_settings();

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/promoted/pricing', $data);
        $this->load->view('admin/includes/_footer');
    }


    /**
     * Promoted Products Pricing Post
     */
    public function promoted_products_pricing_post()
    {
        if ($this->settings_model->update_pricing_settings()) {
            $this->session->set_flashdata('success', trans("msg_updated"));
            redirect($this->agent->referrer());
        } else {
            $this->session->set_flashdata('error', trans("msg_error"));
            redirect($this->agent->referrer());
        }
    }

    /**
     * Promoted Products Transactions
     */
    public function promoted_products_transactions()
    {
        $data['title'] = trans("promoted_products_transactions");
        $data['form_action'] = admin_url() . "promoted-products-transactions";

        $pagination = $this->paginate(admin_url() . 'promoted-products-transactions', $this->transaction_model->get_promoted_transactions_count());
        $data['transactions'] = $this->transaction_model->get_paginated_promoted_transactions($pagination['per_page'], $pagination['offset']);
        $data['admin_settings'] = get_admin_settings();

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/promoted/transactions', $data);
        $this->load->view('admin/includes/_footer');
    }

    /**
     * Delete Promoted Transaction Post
     */
    public function delete_promoted_transaction_post()
    {
        $id = $this->input->post('id', true);
        if ($this->transaction_model->delete_promoted_transaction($id)) {
            $this->session->set_flashdata('success', trans("msg_deleted"));
        } else {
            $this->session->set_flashdata('error', trans("msg_error"));
        }
    }

    /**
     * Product Details
     */
    public function product_details($id)
    {
        $data['title'] = trans("product_details");
        $data['product'] = $this->product_admin_model->get_product($id);
        if (empty($data['product'])) {
            redirect($this->agent->referrer());
        }
        $data['admin_settings'] = get_admin_settings();

        $data['review_count'] = $this->review_model->get_review_count($data["product"]->id);
        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/product/product_details', $data);
        $this->load->view('admin/includes/_footer');
    }

    /**
     * Approve Product
     */
    public function approve_product()
    {
        $id = $this->input->post('id', true);
        if ($this->product_admin_model->approve_product($id)) {
            $this->session->set_flashdata('success', trans("msg_product_approved"));
        } else {
            $this->session->set_flashdata('error', trans("msg_error"));
        }

        //reset cache
        reset_cache_data_on_change();

        $redirect_url = $this->input->post('redirect_url', true);
        if (!empty($redirect_url)) {
            redirect($redirect_url);
        }
    }

    /**
     * Restore Product
     */
    public function restore_product()
    {
        $id = $this->input->post('id', true);
        if ($this->product_admin_model->restore_product($id)) {
            $this->session->set_flashdata('success', trans("msg_updated"));
        } else {
            $this->session->set_flashdata('error', trans("msg_error"));
        }
        //reset cache
        reset_cache_data_on_change();
    }

    /**
     * Delete Product
     */
    public function delete_product()
    {
        $id = $this->input->post('id', true);
        if ($this->product_admin_model->delete_product($id)) {
            $this->session->set_flashdata('success', trans("msg_product_deleted"));
        } else {
            $this->session->set_flashdata('error', trans("msg_error"));
        }

        //reset cache
        reset_cache_data_on_change();
    }

    /**
     * Delete Product Permanently
     */
    public function delete_product_permanently()
    {
        $x_studio_rfrence_pantacom = $this->input->post('id', true);
        if ($this->product_admin_model->delete_product_permanently($x_studio_rfrence_pantacom)) {
            $this->session->set_flashdata('success', trans("msg_product_deleted"));
        } else {
            $this->session->set_flashdata('error', trans("msg_error"));
        }

        //reset cache
        reset_cache_data_on_change();
    }

    /**
     * Delete Selected Products
     */
    public function delete_selected_products()
    {
        $product_ids = $this->input->post('product_ids', true);
        $this->product_admin_model->delete_multi_products($product_ids);

        //reset cache
        reset_cache_data_on_change();
    }

    /**
     * Delete Selected Products Permanently
     */
    public function delete_selected_products_permanently()
    {
        $product_ids = $this->input->post('product_ids', true);
        $this->product_admin_model->delete_multi_products_permanently($product_ids);

        //reset cache
        reset_cache_data_on_change();
    }

    /**
     * Add Remove Promoted Products
     */
    public function add_remove_promoted_products()
    {
        $product_id = $this->input->post('product_id', true);
        $day_count = $this->input->post('day_count', true);
        $is_ajax = $this->input->post('is_ajax', true);
        if ($this->product_admin_model->add_remove_promoted_products($product_id, $day_count)) {
            $this->session->set_flashdata('success', trans("msg_updated"));
        } else {
            $this->session->set_flashdata('error', trans("msg_error"));
        }

        //reset cache
        reset_cache_data_on_change();

        if ($is_ajax == 0) {
            redirect($this->agent->referrer());
        }
    }

    /**
     * Comments
     */
    public function comments()
    {
        $data['title'] = trans("comments");
        $data['comments'] = $this->comment_model->get_all_comments();

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/product/comments', $data);
        $this->load->view('admin/includes/_footer');
    }

    /**
     * Delete Comment
     */
    public function delete_comment()
    {
        $id = $this->input->post('id', true);
        if ($this->comment_model->delete_comment($id)) {
            $this->session->set_flashdata('success', trans("msg_comment_deleted"));
        } else {
            $this->session->set_flashdata('error', trans("msg_error"));
        }
    }

    /**
     * Delete Selected Comments
     */
    public function delete_selected_comments()
    {
        $comment_ids = $this->input->post('comment_ids', true);
        $this->comment_model->delete_multi_comments($comment_ids);
    }

    /**
     * Reviews
     */
    public function product_reviews()
    {
        $data['title'] = trans("reviews");
        $data['reviews'] = $this->review_model->get_all_reviews();

        $this->load->view('admin/includes/_header', $data);
        $this->load->view('admin/review/product_reviews', $data);
        $this->load->view('admin/includes/_footer');
    }

    /**
     * Delete Review
     */
    public function delete_review()
    {
        $id = $this->input->post('id', true);
        if ($this->review_model->delete_review($id)) {
            $this->session->set_flashdata('success', trans("msg_review_deleted"));
        } else {
            $this->session->set_flashdata('error', trans("msg_error"));
        }
    }

    /**
     * Delete Selected Reviews
     */
    public function delete_selected_reviews()
    {
        $review_ids = $this->input->post('review_ids', true);
        $this->review_model->delete_multi_reviews($review_ids);
    }


  	/**
  	 * Import Category Backup Code
  	 */
  	public function import_categories_bk()
  	{

      require_once(__DIR__.'/../third_party/ripcord/ripcord.php');
      $url = 'https://pantacom.odoo.com';
      $url_auth = $url . '/xmlrpc/2/common';
      $url_exec = $url . '/xmlrpc/2/object';
      $db = 'pantacom';
      $username = 'dufour.lyon@gmail.com';
      $password = 'Libertes69';
      $common = ripcord::client($url_auth);
      $uid = $common->authenticate($db, $username, $password, array());
      $models = ripcord::client($url_exec);

      // Backup
      $this->db->query('TRUNCATE TABLE categories');
      $this->db->query('TRUNCATE TABLE categories_lang');

      $categories = $models->execute_kw(
        $db,
        $uid,
        $password,
        'product.public.category', // Model name
        'search_read', // Function name
        array(array()),
        array('fields' => array('child_id', 'name', 'id', 'sequence', 'parent_id'))
      );

      //  Hierarchy categories Niveau 1
      $h_categories = [];
      foreach($categories as $category) {
        if($category['parent_id'] == false) {
          $h_categories[$category['id']] = [
            'name'     => $category['name'],
            'slug'     => str_slug($category['name']),
            'sequence' => $category['sequence'],
            'sub'      => []
          ];
        }
      }

      //  Hierarchy subcategories Niveau 2
      foreach($categories as $category) {
        if($category['parent_id'] != false && count($category['child_id']) > 0) {
          $h_categories[$category['parent_id'][0]]['sub'][$category['id']] = [
            'name'     => $category['name'],
            'slug'     => str_slug($category['name']),
            'sequence' => $category['sequence'],
            'sub'      => []
          ];
        }
      }

      //  Hierarchy subsubcategories Niveau 3
      // var_dump($categories);
      foreach($categories as $category) {
        if($category['parent_id'] != false && count($category['child_id']) == 0) {

          $id_category_root = false;
          // Find Category id Niveau 1
          foreach($h_categories as $key => $value) {
            foreach($value['sub'] as $subkey => $subvalue) {
              if($subkey == $category['parent_id'][0]) {
                $id_category_root = $key;
              }
            }
          }

          if($id_category_root == 0) continue;
          // if($id_category_root == 0) {
          //   var_dump($category);
          //   var_dump($h_categories);
          //   die();
          // }

          $h_categories[$id_category_root]['sub'][$category['parent_id'][0]]['sub'][] = [
            'name'     => $category['name'],
            'slug'     => str_slug($category['name']),
            'sequence' => $category['sequence']
          ];
        }
      }

      //  INSERT IN BDD
      // Category Niveau 1
      foreach($h_categories as $category) {
        $datas = [
          'slug'              => str_slug($category['name']),
          'parent_id'         => 0,
          'title_meta_tag'    => '',
          'description'       => '',
          'keywords'          => '',
          'category_order'    => $category['sequence'],
          'homepage_order'    => $category['sequence'],
          'visibility'        => 1,
          'show_on_homepage'  => 1,
          'storage'           => 'local'
        ];
        $this->db->insert('categories', $datas);
        $insert_id = $this->db->insert_id();

        $datas = [
          'category_id' => $insert_id,
          'lang_id'     => 2,
          'name'        => $category['name']
        ];
        $this->db->insert('categories_lang', $datas);

        // Category Niveau 2
        foreach($category['sub'] as $subcategory) {

          $datas = [
            'slug'              => str_slug($subcategory['name']),
            'parent_id'         => $insert_id,
            'title_meta_tag'    => '',
            'description'       => '',
            'keywords'          => '',
            'category_order'    => $subcategory['sequence'],
            'homepage_order'    => $subcategory['sequence'],
            'visibility'        => 1,
            'show_on_homepage'  => 1,
            'storage'           => 'local'
          ];
          $this->db->insert('categories', $datas);
          $insert_subid = $this->db->insert_id();

          $datas = [
            'category_id' => $insert_subid,
            'lang_id'     => 2,
            'name'        => $subcategory['name']
          ];
          $this->db->insert('categories_lang', $datas);


          // Category Niveau 3
          foreach($subcategory['sub'] as $subsubcategory) {

            $datas = [
              'slug'              => str_slug($subsubcategory['name']),
              'parent_id'         => $insert_subid,
              'title_meta_tag'    => '',
              'description'       => '',
              'keywords'          => '',
              'category_order'    => $subsubcategory['sequence'],
              'homepage_order'    => $subsubcategory['sequence'],
              'visibility'        => 1,
              'show_on_homepage'  => 1,
              'storage'           => 'local'
            ];
            $this->db->insert('categories', $datas);
            $insert_subsubid = $this->db->insert_id();

            $datas = [
              'category_id' => $insert_subsubid,
              'lang_id'     => 2,
              'name'        => $subsubcategory['name']
            ];
            $this->db->insert('categories_lang', $datas);

          }
        }
      }

      $this->session->set_flashdata('success', "Les catégories ont bien été importées");
      redirect($this->agent->referrer());


  	}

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
