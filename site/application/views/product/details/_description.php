<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<section class="bg-white relative rounded-t-full section_description">
  <!-- Sponsors -->
  <?php if(!empty($product->marque_fournisseur_id) && $product->marque_fournisseur_id != 0 && $marque_fournisseur[0]->name !="null" && $marque_fournisseur[0]->name !="" || count($fabs) > 0 || !empty($product->pays_de_marquage) && $product->pays_de_marquage != "Non renseigné" || !empty($certifications)):?>
    <div class="lg:flex absolute -top-24 bg-white left-1/2 -translate-x-1/2 h-24 rounded-t-full justify-between px-12 list-certif">
      <?php if(!empty($product->marque_fournisseur_id) && $product->marque_fournisseur_id != 0 && $marque_fournisseur[0]->name !="null" && $marque_fournisseur[0]->name !=""):?>
        <a href="<?php echo base_url(); ?>lp/<?php echo $marque_fournisseur[0]->name; ?>/<?php echo $marque_fournisseur[0]->name; ?>" class="certifs">
          <img alt="Marque produit" class="img-certifs-product" src="/uploads/logo-marque-fournisseur/<?php echo $marque_fournisseur[0]->name ?>.png">
          <div class="etiquette-logo ms-regular fs-12">
            <?php echo $marque_fournisseur[0]->name; ?>
          </div>
        </a>
      <?php endif; ?>
      <?php if(count($fabs) > 0): ?>
        <?php foreach($fabs as $fab): ?>
          <a href="<?php echo base_url(); ?>lp/<?php echo $fab->name; ?>/<?php echo $fab->name; ?>" class="certifs">
            <img class="img-certifs-product qtip-text" alt="Fabrication <?php echo $fab->name; ?>" src="<?php echo base_url(); ?>assets/img/<?php echo $fab->name; ?>.svg" />
              <div class="etiquette-logo ms-regular fs-12">
                <?php echo $fab->name; ?>
              </div>
            </a>
        <?php endforeach ?>
      <?php endif; ?>
      <?php if(!empty($product->pays_de_marquage && $product->pays_de_marquage != "Non renseigné")):?>
        <?php if($product->pays_de_marquage == 'france'): ?>
          <a href="<?php echo base_url(); ?>lp/marquage_france/marquage_france" class="certifs">
            <img class="img-certifs-product" alt="Marquage France" src="/assets/img/marquage-france.svg">
            <div class="etiquette-logo ms-regular fs-12">Marquage France</div>
          </a>
        <?php elseif($product->pays_de_marquage == 'europe'): ?>
          <a href="<?php echo base_url(); ?>lp/marquage_europe/marquage_europe" class="certifs">
            <img class="img-certifs-product" alt="Marquage Europe" src="/assets/img/marquage-europe.svg">
            <div class="etiquette-logo ms-regular fs-12">Marquage Europe</div>
          </a>
        <?php endif ?>
      <?php endif;?>
      <?php if(!empty($certifications)):?>
        <?php foreach ($certifications as $certification):?>
          <a href="<?php echo base_url(); ?>lp/<?php echo $certification->name; ?>/<?php echo $certification->name; ?>" class="certifs">
            <img class="img-certifs-product" src="uploads/logo-certification/<?php echo $certification->name; ?>.png" alt="logo certification <?php echo $certification->name;?>">
            <div class="etiquette-logo ms-regular fs-12">
              <?php echo $certification->name; ?>
            </div>
          </a>
        <?php endforeach;?>
      <?php endif; ?>
    </div>
  <?php endif;?>
  <!-- End of Sponsors -->
  <!-- Content -->
  <div class="md:container md:mx-auto md:px-20 flex flex-col lg:flex-row pt-5 gap-20">
    <!-- Left -->
    <?php if(!empty($product->description)): ?>
      <div class="flex flex-col w-full lg:w-1/2 p-8">
        <div class="w-max mb-4">
          <h2 class="ms-bold fs-20">Description</h2>
          <div class="h-[2px] w-full bg-gray mt-3"></div>
        </div>
        <div class="ms-regular fs-15 leading-4 text-description-product">
          <?php echo $product->description; ?>
        </div>
      </div>
    <?php endif ?>
    <!-- End of Left -->
    <!-- Right -->
    <?php $meta_customs = [
      'x_studio_matiere_principale' => 'Matière principale',
      'x_studio_garantie_du_produit'=> 'Garantie',
      'x_studio_dimension' 					=> 'Dimension du produit',
      'weight' 											=> 'Poids',
    ];?>
    <?php $is_caract = false;
    foreach($meta_customs as $key => $custom_label) {
      if($product->$key != 'Non renseigné' && !empty($product->$key)) {
        $is_caract = true;
        break;
      }
    } ?>
    <?php if($is_caract): ?>
      <div class="flex flex-col w-full lg:w-1/2 p-8">
        <div class="w-max mb-4">
          <h2 class="ms-bold fs-20">Caractéristiques</h2>
          <div class="h-[2px] w-full bg-gray mt-3"></div>
        </div>
        <?php foreach($meta_customs as $key => $custom_label): ?>
          <?php	if($product->$key == 'Non renseigné' || empty($product->$key)) continue; ?>
            <div class="text-sm">
              <div class="font-semibold mbot-10">
                <?php $key = is_numeric($product->$key) ? number_format($product->$key, 2, ",", " ") : str_replace(';', ', ', $product->$key); ?>
                <span class="ms-semibold fs-15"><?php echo html_escape($custom_label); ?>:</span>&nbsp;&nbsp;<span class="ms-regular fs-15"><?php echo $key; ?></span>
              </div>
            </div>
        <?php endforeach ?>
          <?php if (!empty($custom_fields)): //echo $product->id; echo "<pre>";  ?>
            <div class="custom-field-product">
              <?php foreach ($custom_fields as $key => $custom_fields): //var_dump($custom_field); ?>
                <div class="text-sm">
                  <div class="font-semibold mbot-10">
                    <span class="ms-semibold fs-15"><?php echo preg_replace("/[0-9]+/", "",$key) ?></span>:&nbsp;&nbsp;<span class="ms-regular fs-15"><?php echo implode(' / ', $custom_fields); ?></span>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
      </div>
    <?php endif ?>
  </div>
  <!-- End of Right -->
  <!-- End of Content -->
</section>
<section class="bg-neutral mt-10 pt-10 pb-20 section_description">
  <!-- Title -->
  <?php if(!empty($marquages_product)):?>
    <div class="flex-1 flex flex-col justify-center items-center text-2xl text-blue w-full py-10">
      <div class="relative">
        <h3 class="ms-bold fs-33 title-slider-description">Personnalisation</h3>
        <img src="/assets/img/petal.svg" alt="petal icon" class="absolute -right-5 -top-2"/>
      </div>
    </div>
    <!-- End of Title -->
    <!-- Carousel -->    
    <div class="container mx-auto px-5 lg:px-0 w-full relative <?php if(count($marquages_product)<=3):?> no-slider-perso <?php endif; ?>">
        <div id="carousel2" class="owl-carousel owl-theme cursor-grab perso-slider">
          <?php foreach($marquages_product as $marquage_product): ?>
            <?php	if($marquage_product == 'Non renseigné' || empty( $marquage_product)) continue; ?>
            <?php if($marquage_product->id != 111 && $marquage_product->id != 112 && $marquage_product->id != 113):?>
              <a href="<?php echo base_url()?>techniques-de-marquage/<?php echo $marquage_product->slug ?>" class="<?php if(count($marquages_product)<=3):?> item-size <?php endif; ?>" target="_blank">
            <?php else: ?>
              <div>
            <?php endif; ?>
                <div class="shadow-md bg-white rounded-xl h-max w-full flex flex-col lg:flex-row items-center gap-4 px-3 py-3 tuile-carousel_personalisation">
                <img src="<?php echo $marquage_product->badge; ?>" alt="cover img" class="w-36 h-36 rounded-xl object-contain"/>
                <div class="flex flex-col w-full div-text-tile">
                  <span class="ms-semibold fs-19 lh-20"><?php echo $marquage_product->title; ?></span>
                  <?php
                    $content = $marquage_product->description_tile;
                    if(strlen($content) > 150) {
                        $content = substr($content, 0, 150);
                        $lastSpace = strrpos($content, ' ');
                        $content = substr($content, 0, $lastSpace) . ' ...';
                    }
                  ?>
                  <p class="ms-regular fs-13 leading-5">
                    <?php echo $content; ?>
                  </p>
                  <?php if($marquage_product->id != 111 && $marquage_product->id != 112 && $marquage_product->id != 113):?>
                    <p class="ms-bold fs-12 voir-plus-tile" >Voir plus</p>
                  <?php endif; ?>
                </div>
              </div>
          <?php if($marquage_product->id != 111 && $marquage_product->id != 112 && $marquage_product->id != 113):?>
            </a>
          <?php else: ?>
            </div>
          <?php endif; ?>
          <?php endforeach ?>
        </div>
    </div>
  <?php endif; ?>
  <!-- End of Carousel -->
  <!-- Title -->
  <?php if(!empty($criteres_eco_product)):?>
    <div class="flex-1 flex flex-col justify-center items-center text-2xl text-blue w-full pt-20 pb-10">
      <div class="relative">
        <h3 class="ms-bold fs-33 title-slider-description">Critères Écoresponsables</h3>
        <img src="/assets/img/petal.svg"  alt="petal icon"class="absolute -right-5 -top-2"/>
      </div>
    </div>
    <!-- End of Title -->
    <!-- Carousel -->
    <div class="container mx-auto px-5 lg:px-0 w-full relative <?php if(count($criteres_eco_product)<=3):?> no-slider-perso <?php endif; ?>">
      <div id="carousel3" class="owl-carousel owl-theme cursor-grab perso-slider">
        <?php foreach($criteres_eco_product as $critere_eco_item): ?>
          <?php 
            $categorie = $criteres_eco_category[$critere_eco_item->categorie];
            $image_category = $categorie->image_categorie; // Obtenir l'image de la catégorie
            $title_cat = $categorie->title;
          ?>
            <div>
              <div class="shadow-md bg-white rounded-xl h-max w-full flex flex-col lg:flex-row items-center gap-4 px-3 py-3 tuile-carousel_eco relative" style="background-image: url(<?php echo base_url() . $image_category; ?>); background-size: cover; background-repeat: no-repeat; background-position: bottom 0px right -5px;">
                <img src="<?php echo base_url() . $critere_eco_item->badge; ?>" alt="cover img" class="w-36 h-36 rounded-xl object-contain"/>
                <div class="flex flex-col w-full">
                  <span class="ms-semibold fs-19 lh-20"><?php echo $critere_eco_item->title; ?></span>
                  <div class="ms-regular fs-13 leading-4">
                    <?php
                    $marquage_content = $critere_eco_item->resume;
                    if(strlen($marquage_content) > 280) {
                        $marquage_content = substr($marquage_content, 0, 280);
                        $lastSpace = strrpos($marquage_content, ' ');
                        $marquage_content = substr($marquage_content, 0, $lastSpace) . ' ...';
                    }
                    echo $marquage_content;
                    ?>
                  </div>
                </div>
              </div>
              <div class="invisible-critere-eco">
                <div class="title-cat-critere-eco"><?php echo $title_cat; ?></div>
              </div>
            </div>
        <?php endforeach; ?>
      </div>
    </div>
<?php endif; ?>
  <!-- End of Carousel -->
</section>