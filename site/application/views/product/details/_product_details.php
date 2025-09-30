<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="ml-0 lg:ml-12 flex flex-col justify-betweenv detail_article">
	<div class="flex flex-col gap-2">
		<?php if(!empty($product->landing)): ?>
			<div class="div-landing-details">
				<?php $landings = get_landings($product);?>
				<?php if(count($landings) > 0): ?>
					<?php foreach($landings as $landing): ?>
					<?php if($landing->cluster != 'pantacom'): ?>
						<a href="<?php echo base_url(); ?>lp/<?php echo $landing->cluster ?>/<?php echo $landing->slug ?>">
							<img class="icone-landing-details" src="<?php echo base_url() . $landing->icone_landing; ?>" alt="icone du landing <?php echo $landing->cluster; ?>">
						</a>
					<?php endif;?>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		<?php endif;?>
		<!-- Reference -->
		<div class="flex gap-3 text-body info-connect">
			<span class="ms-regular fs-16"><?php echo $product->x_studio_rfrence_web ?></span>
			<?php if($this->auth_check): ?>
				<a class="externe_link_product" href="<?php echo $product->url_produit_fournisseur; ?>" target="_blank"><?php echo $product->x_studio_rfrence_pantacom ?> </a>
				<a href="<?php echo $fournisseur[0]['url']; ?>" target="_blank">
					<img alt="logo fournisseur" class="h-6 w-auto" src="uploads/logo-fournisseurs/<?php echo $fournisseur[0]['name'] ?>.png">
				</a>
				<p class="ms-regular fs-14" style="white-space: nowrap;">origine: <?php echo $product->pays_origin; ?> / marquage: <?php echo $product->lieu_personnalisation; ?></p>
				<a class="fproducts" href="<?php echo $fournisseur[0]['products_url']; ?>">Produits</a>
			<?php endif ?>
		</div>
		<!-- End of Reference -->
		<div class="flex flex-col gap-3">
			<!-- Product name -->
			<h1 class="ms-bold fs-24 lg:pt-0"><?php echo html_escape($product->title); ?></h1>
			<!-- End of Product name -->
		</div>
	</div>
	<!-- Price -->
	<div class="price-button-details">
		<div class="price-details">
			<span class="ms-regular fs-22 lh-24">à partir de</span>
			<span class="ms-bold fs-28"><?php echo print_price($product->price, $product->currency); ?></span>
		</div>
		<div class="div-button-details">
			<div id="button-details1">
				<a href="javascript:window.print()"><img alt="Imprimer la fiche produit" src="/assets/img/telecharger.svg"  class="img-button-details"/></a>
				<p class="tooltiptextbutton">
					Fiche Produit PDF
				</p>
			</div>
			<div id="button-details2">
				<a href="/contact"><img alt="poser une question" src="/assets/img/poser-question.svg" class="img-button-details"></a>
				<p class="tooltiptextbutton">
					Poser une question
				</p>
			</div>
		</div>
	</div>
	<div class="ms-regular fs-12">
		<?php if(!empty($product->x_studio_prix_indicatifs_site) && $product->x_studio_prix_indicatifs_site != 'Non renseigné'): ?>
			<?php 
				$phrase_prix_indicatif = $product->x_studio_prix_indicatifs_site;
				$nouvellePhrase = str_replace('Tarif', 'Tarif indicatif', $phrase_prix_indicatif);
			?>
			<?php echo $nouvellePhrase; ?>
		<?php endif ?>
	</div>
	 <!-- End of Price -->
	<div class="flex flex-col gap-3">
		<!-- Colors -->
		<?php if(!empty($custom_fields)):?>
		<?php if(!empty($custom_fields["Taille adulte"])):?>
			<div class="coloris-taille-product border-bottom-grey">
				<div class="ms-semibold fs-18 pr-3 pt-1">Tailles</div>
				<div>
					<?php foreach ($custom_fields["Taille adulte"] as $taille):?>
						<button class="button-taille ms-regular fs-12" data-taille="<?php echo($taille);?>"><?php echo($taille); ?></button>	
					<?php endforeach;?>
				</div>
			</div>
		<?php endif;?>
		<?php if(!empty($custom_fields["Taille enfant"])):?>
			<div class="coloris-taille-product border-bottom-grey">
				<div class="ms-semibold fs-18 pr-3 pt-1">Tailles</div>
				<div>
					<?php foreach ($custom_fields["Taille enfant"] as $taille):?>
						<button class="button-taille ms-regular fs-12" data-taille="<?php echo($taille);?>"><?php echo($taille); ?></button>	
					<?php endforeach;?>
				</div>
			</div>
		<?php endif;?>
		<?php if(!empty($custom_fields["Taille chaussettes"])):?>
			<div class="coloris-taille-product border-bottom-grey">
				<div class="ms-semibold fs-16 pr-3 pt-1">Tailles</div>
				<div>
					<?php foreach ($custom_fields["Taille chaussettes"] as $taille):?>
						<button class="button-taille ms-regular fs-12" data-taille="<?php echo($taille);?>"><?php echo($taille); ?></button>	
					<?php endforeach;?>
				</div>
			</div>
		<?php endif;?>
		<?php endif;?>
		<?php if(!empty($custom_fields)):?>
		<?php if(!empty($custom_fields["Capacité GB"])):?>
			<div class="coloris-taille-product border-bottom-grey">
				<div class="ms-semibold fs-18 pr-3 pt-1">Capacité GB</div>
				<div>
					<?php foreach ($custom_fields["Capacité GB"] as $capacitegb):?>
						<button class="button-taille ms-regular fs-12" data-capacitegb="<?php echo($capacitegb);?>"><?php echo($capacitegb); ?></button>	
					<?php endforeach;?>
				</div>
			</div>
		<?php endif;?>
		<?php endif;?>
		<?php if(count($product_colors) > 0): ?>
		<div class="coloris-taille-product border-bottom-grey">
			<div class="ms-semibold fs-18 pr-3 pt-1">Coloris</div>
			<div>
				<?php foreach($product_colors as $color_id): ?>
					<?php $this->load->view('product/_product_coloris', ['product_colors' => $color_id]); ?>
				<?php endforeach ?>
			</div>
		</div>
		<?php endif ?>
		<?php if(count($product_colors_encre) > 0): ?>
		<div class="coloris-taille-product border-bottom-grey">
			<div class="ms-semibold fs-18 pr-3 pt-1">Couleurs de l'encre</div>
			<div>
				<?php foreach($product_colors_encre as $color_id): ?>
					<?php $this->load->view('product/_product_encre', ['product_colors' => $color_id]); ?>
				<?php endforeach ?>
			</div>
		</div>
		<?php endif ?>
	</div>
        <!-- Add to shop -->
        <div class="lower-detail-product">
          	<?php echo form_open(lang_base_url() . 'add-to-cart', ['id' => 'form_add_cart', 'data-product-title' => $product->title, 'data-product-ref' => $product->x_studio_rfrence_pantacom, 'onkeydown' => "return event.key != 'Enter';"]); ?>
				<?php $this->load->view('product/details/_product_variations', ['input_id_suffix' => 'ds']); ?>
				<?php if($product->is_sold == 0): ?>
					<?php if($product->quantity > 1 && $product->product_type == 'physical'): ?>
						<div class="add-devis-général">
							<div class="choose-quantity">
								<div class="remove-1-quantity-product">-</div>
								<input id="quantity_touchspin_display<?php echo $input_form_suffix; ?>" type="text" value="<?php echo number_format($product->x_studio_qts_minimales_de_commandes ? $product->x_studio_qts_minimales_de_commandes : 1, 0, '', ' '); ?>" class="quantity-devis">
								<div class="add-1-quantity-product">+</div>
							</div>
							<input type="hidden" name="product_id" value="<?php echo $product->id; ?>">
							<input type="hidden" name="product_quantity" value="<?php echo $product->x_studio_qts_minimales_de_commandes ? $product->x_studio_qts_minimales_de_commandes : 1; ?>" />
							<input type="hidden" name="coloris" value="" />
							<input type="hidden" name="coloris-name" value="" />
							<input type="hidden" name="encre" value="" />
							<input type="hidden" name="encre-name" value="" />
							<input type="hidden" name="taille" value="" />
							<input type="hidden" name="capacitegb" value="" />
							<?php $this->load->view('product/details/_messages'); ?>
							<button class="ms-semibold add-devis">Ajouter au devis</button>
							<div class="notify" style="display: none; padding: .68rem 1.5rem; text-align: center; color: #175A72">
								Votre produit a été ajouté à votre devis avec succès
							</div>
						</div>
					<?php endif; ?>
					<?php if($product->x_studio_qts_minimales_de_commandes): ?>
						<div class="product-info-quantity">Quantité minimum : <?php echo $product->x_studio_qts_minimales_de_commandes; ?> pièce<?php if($product->x_studio_qts_minimales_de_commandes > 1) echo 's'  ?>
						</div>
					<?php endif ?>
				<?php endif; ?>
          	<?php echo form_close(); ?>
          <!-- End of Add to shop -->
        </div>
        <!-- End of Product info -->
      </div>
    </div>
</div>
<script>
	$(document).ready(function() {
		// Variables initiales
		let $inputToUpdate = $("input[name='product_quantity']");
		let $inputDisplay = $('#quantity_touchspin_display<?php echo $input_form_suffix; ?>');
		let minValue = parseInt($inputToUpdate.val(), 10); // La valeur minimale est récupérée depuis l'input caché
		// Gestionnaire d'événement pour diminuer la quantité
		$('.remove-1-quantity-product').on('click', function() {
			let value = parseInt($inputToUpdate.val(), 10);
			if (isNaN(value)) {
			value = minValue;
			}
			if (value > minValue) {
			value = value - 1;
			}
			$inputToUpdate.val(value);
			$inputDisplay.val(formatNumber(value));
		});
		// Gestionnaire d'événement pour augmenter la quantité
		$('.add-1-quantity-product').on('click', function() {
			let value = parseInt($inputToUpdate.val(), 10);
			if (isNaN(value)) {
			value = minValue;
			}
			value = value + 1;
			$inputToUpdate.val(value);
			$inputDisplay.val(formatNumber(value));
		});
		// Gestionnaire d'événement pour la saisie manuelle dans le champ
		$inputDisplay.on('input', function() {
			let value = $(this).val().replace(/\D/g, ''); // Retirez tous les caractères non numériques
			// Mettez à jour l'input caché directement sans vérifications à ce stade
			$inputToUpdate.val(value);
		});
		// Lorsque l'input reçoit le focus, videz son contenu
		$inputDisplay.on('focus', function() {
			$(this).val('');
		});
		// Lorsque l'input perd le focus, appliquez les validations
		$inputDisplay.on('blur', function() {
			let value = $(this).val().replace(/\D/g, ''); // Retirez tous les caractères non numériques
			// Si la valeur est vide ou inférieure à la quantité minimale, ajustez la valeur
			if (value === "" || parseInt(value) < minValue) {
			value = minValue;
			}
			// Mettez à jour l'affichage
			$(this).val(formatNumber(parseInt(value)));
			// Mettez à jour l'input caché
			$inputToUpdate.val(value);
		});
		// Fonction pour formater les nombres
		function formatNumber(num) {
			return num.toLocaleString('fr-FR').replace(/,/g, ' '); // Convertit le nombre en chaîne avec des espaces
		}
		var initialQuantity = <?php echo json_encode($product->x_studio_qts_minimales_de_commandes ? $product->x_studio_qts_minimales_de_commandes : 1); ?>;
	});
</script>

