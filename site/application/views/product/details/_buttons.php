<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div>
	<?php if($product->pays_de_marquage == 'france'): ?>
		<img alt="Marquage France" src="/assets/img/marquage-france.svg" style="width: 60px">
	<?php elseif($product->pays_de_marquage == 'europe'): ?>
		<img alt="Marquage France" src="/assets/img/marquage-europe.svg" style="width: 60px">
	<?php endif ?>
	<?php if(!empty($custom_fields["Certification"])):?>
		<?php foreach ($custom_fields["Certification"] as $certification):?>
			<img class="img-certif" src="<?php switch ($certification) {
				case "Sans PVC": echo "/assets/img/logo-certif/sans-pvc.svg"; break;
				case "FAIRETRADE": echo "/assets/img/logo-certif/fairtrade.svg"; break;
				case "FLOCERT": echo "/assets/img/logo-certif/flocert.svg"; break;
				case "GRS": echo "/assets/img/logo-certif/global-recycled.svg"; break;
				case "GOTS": echo "/assets/img/logo-certif/global-organic.svg"; break;
				case "OEKOTEX 100": echo "/assets/img/logo-certif/oeko-tex.svg"; break;
				case "AMFORI": echo "/assets/img/logo-certif/amfori.svg"; break;
				case "APPROVED VEGAN": echo "/assets/img/logo-certif/approved-vegan.svg"; break;
				case "BSCI": echo "/assets/img/logo-certif/bsci.svg"; break;
				case "Reach": echo "/assets/img/logo-certif/reach.svg"; break;
				case "Rohs": echo "/assets/img/logo-certif/rohs.svg"; break;
				case "Carbon Neutre": echo "/assets/img/logo-certif/carbon-neutre.svg"; break;
				case "FAIR WEAR": echo "/assets/img/logo-certif/fairwear.svg"; break;
				case "MSDS": echo "/assets/img/logo-certif/msds.svg"; break;
				case "SMETA": echo "/assets/img/logo-certif/smeta.svg"; break;
				}?>" alt="logo certification <?php echo($certification)?>">
		<?php endforeach;?>
	<?php endif;?>
</div>


<?php if (!empty($custom_fields)):?>
	<?php if(!empty($custom_fields["Taille adulte"])):?>
		<div class="product-detail-section-title">TAILLES</div>
		<?php foreach ($custom_fields["Taille adulte"] as $taille):?>
			<button class="button-taille" data-taille="<?php echo($taille);?>"><?php echo($taille); ?></button>	
		<?php endforeach;?>
	<?php endif;?>
	<?php if(!empty($custom_fields["Taille enfant"])):?>
		<div class="product-detail-section-title">TAILLES</div>
		<?php foreach ($custom_fields["Taille enfant"] as $taille):?>
			<button class="button-taille" data-taille="<?php echo($taille);?>"><?php echo($taille); ?></button>	
		<?php endforeach;?>
	<?php endif;?>
	<?php if(!empty($custom_fields["Taille chaussettes"])):?>
		<div class="product-detail-section-title">TAILLES</div>
		<?php foreach ($custom_fields["Taille chaussettes"] as $taille):?>
			<button class="button-taille" data-taille="<?php echo($taille);?>"><?php echo($taille); ?></button>	
		<?php endforeach;?>
	<?php endif;?>
<?php endif;?>
<?php if (!empty($custom_fields)):?>
	<?php if(!empty($custom_fields["Capacité GB"])):?>
		<div class="product-detail-section-title">Capacité GB</div>
		<?php foreach ($custom_fields["Capacité GB"] as $capacitegb):?>
			<button class="button-taille" data-capacitegb="<?php echo($capacitegb);?>"><?php echo($capacitegb); ?></button>	
		<?php endforeach;?>
	<?php endif;?>
<?php endif;?>
<?php if(count($product_colors) > 0): ?>
	<div class="clearfix"></div>
	<div class="product-detail-section-title">COLORIS</div>
	<div class="color-pastil-container">
		<?php foreach($product_colors as $color_id): ?>
			<?php $this->load->view('product/_product_coloris', ['product_colors' => $color_id]); ?>
		<?php endforeach ?>
	</div>
<?php endif ?>


<?php if(count($product_colors_encre) > 0): ?>
	<div class="clearfix"></div>
	<div class="product-detail-section-title">COULEURS DE L'ENCRE</div>

<?php else: ?>
	<div class="clearfix"></div>
	<div class="m-t-10"></div>
<?php endif ?>

<?php if(count($product_colors_encre) > 0): ?>
	<div class="color-pastil-container">
		<?php foreach($product_colors_encre as $color_id): ?>
			<?php $this->load->view('product/_product_encre', ['product_colors' => $color_id]); ?>
		<?php endforeach ?>
	</div>
<?php endif ?>



<?php if(count($product_colors_encre) > 0): ?>
<div class="clearfix"></div>
<br />
<?php endif ?>


<?php if (!empty($input_form_suffix)) {
	$input_form_suffix = '_' . $input_form_suffix;
} ?>

<?php $is_favorite = is_product_in_favorites_admins($product->id) ?>
<?php if($is_favorite): ?>
<?php $fav_user = get_user($is_favorite->user_id);	?>
	<p><a href="/coup-de-coeur#product-<?php echo $product->id ?>"><img alt="Coup de coeur de <?php echo $fav_user->username ?>" src="/assets/img/heart.svg" style="width: 30px"> Coup de coeur de <?php echo $fav_user->username ?></a></p>
<?php endif ?>

<?php echo form_open(lang_base_url() . 'add-to-cart', ['id' => 'form_add_cart' . $input_form_suffix, 'data-product-title' => $product->title, 'data-product-ref' => $product->x_studio_rfrence_pantacom, 'onkeydown' => "return event.key != 'Enter';"]); ?>
<?php $this->load->view('product/details/_product_variations', ['input_id_suffix' => $input_id_suffix]); ?>
<?php if ($product->is_sold == 0): ?>
<?php if ($product->quantity > 1 && $product->product_type == 'physical'): ?>
	<div class="row-custom">
		<label class="lbl-quantity"><?php echo trans("quantity"); ?></label>
		<div class="touchspin-container">
			<input id="quantity_touchspin<?php echo $input_form_suffix; ?>" type="text" value="<?php echo $product->x_studio_qts_minimales_de_commandes ? $product->x_studio_qts_minimales_de_commandes : 1; ?>" class="form-input" data-min="<?php echo $product->x_studio_qts_minimales_de_commandes ? $product->x_studio_qts_minimales_de_commandes : 1; ?>">
		</div>
		<?php if($product->x_studio_qts_minimales_de_commandes): ?>
			<div class="product-info-quantity">Quantité minimale de commande : <?php echo $product->x_studio_qts_minimales_de_commandes; ?> pièce<?php if($product->x_studio_qts_minimales_de_commandes > 1) echo 's'  ?></div>
		<?php endif ?>
	</div>
<?php endif; ?>

<?php $this->load->view('product/details/_messages'); ?>

<div class="row-custom m-t-15">
	<input type="hidden" name="product_id" value="<?php echo $product->id; ?>">
	<input type="hidden" name="product_quantity" value="<?php echo $product->x_studio_qts_minimales_de_commandes ? $product->x_studio_qts_minimales_de_commandes : 1; ?>" />
	<input type="hidden" name="coloris" value="" />
	<input type="hidden" name="coloris-name" value="" />
	<input type="hidden" name="encre" value="" />
	<input type="hidden" name="encre-name" value="" />
	<input type="hidden" name="taille" value="" />
	<input type="hidden" name="capacitegb" value="" />

	<button class="btn btn-md btn-block">Ajouter à mon devis</button>
	<div class="notify" style="display: none; padding: .68rem 1.5rem; text-align: center; color: #175A72">Votre produit a été ajouté à votre devis avec succès</div>
</div>

	<?php endif; ?>
	<?php echo form_close(); ?>


<?php if (!empty($product->demo_url)): ?>
	<div class="row-custom m-t-10">
		<a href="<?php echo $product->demo_url; ?>" target="_blank" class="btn btn-favorite"><i class="icon-preview"></i><?php echo trans("live_preview") ?></a>
	</div>
<?php endif; ?>

<?php if (auth_check()): ?>
<div class="row-custom m-t-10">
	<?php echo form_open('product_controller/add_remove_favorites'); ?>
	<input type="hidden" name="product_id" value="<?php echo $product->id; ?>">
	<?php if (is_product_in_favorites($product->id)): ?>
		<button class="btn btn-favorite"><i class="icon-heart"></i>Retirer des favoris</button>
	<?php else: ?>
		<button class="btn btn-favorite"><i class="icon-heart-o"></i><?php echo trans("add_to_favorites") ?></button>
	<?php endif; ?>
	<?php echo form_close(); ?>
</div>
<?php endif; ?>
