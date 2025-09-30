<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="product-item" data-product-id="<?php echo $product->id; ?>">
	<div>
		<a href="<?php echo "/research" . generate_product_url($product); ?>">
			<div class="img-product-container">
				<?php
				$family = $this->input->get('filter_coloris', TRUE);
				if($family): ?>
					<?php if(isset($product->x_studio_rfrence_pantacom)): ?>
						<img src="<?php echo $img_bg_product_small; ?>" data-src="<?php echo get_product_image_color($product->x_studio_rfrence_pantacom, 'image_small', $family); ?>" alt="<?php echo html_escape($product->title); ?>" class="lazyload img-fluid img-product" onerror="this.src='<?php echo $img_bg_product_small; ?>'">
					<?php endif ?>
				<?php else: ?>
					<img src="<?php echo $img_bg_product_small; ?>" data-src="<?php echo get_product_image($product->x_studio_rfrence_pantacom, 'image_small'); ?>" alt="<?php echo html_escape($product->title); ?>" class="lazyload img-fluid img-product" onerror="this.src='<?php echo $img_bg_product_small; ?>'">
				<?php endif ?>
			</div>
		</a>
		<?php if(!empty($product->landing)): ?>
			<div class="div-landing">
				<?php $landings = get_landings($product);?>
				<?php if(count($landings) > 0): ?>
					<?php foreach($landings as $landing): ?>
					<?php if($landing->cluster != 'pantacom'): ?>
						<a href="<?php echo base_url(); ?>lp/<?php echo $landing->cluster ?>/<?php echo $landing->slug ?>">
							<img class="icone-landing" src="<?php echo base_url() . $landing->icone_landing; ?>" alt="icone du landing <?php echo $landing->cluster; ?>">
						</a>
					<?php endif;?>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		<?php endif;?>
		<?php
		$family = $this->input->get('filter_coloris', TRUE);
		if($family) {
				$n = 0;
				$product_colors = explode(';', $product->colors);
				foreach($product_colors as $product_color) {
					if($n > 4) break;
					$colors = explode('/', $product_color);
					if(count($colors) > 1) {
						foreach($colors as $color) {
							$color_datas = get_color_datas($color);
							if($color_datas->family == $family): $n += 1; ?>
							<?php $this->load->view('product/_product_coloris', ['product_colors' => $product_color]); ?>
							<?php endif;
						}
					}else{
						$color_datas = get_color_datas($colors[0]);
						if($color_datas->family == $family): $n += 1; ?>
						<?php $this->load->view('product/_product_coloris', ['product_colors' => $color_datas->id]); ?>
					<?php endif;
					}
				}
			}
		?>
	</div>
	<div class="separator-product-item"></div>
	<div class="item-details">
		<h3 class="product-title">
			<a href="<?php echo "/research" . generate_product_url($product); ?>"><?php echo html_escape($product->title); ?></a>
		</h3>
		<div class="item-details-bottom">
			<div class="product-reference" data-ref="<?php echo $product->x_studio_rfrence_web ?>">
				<?php echo $product->x_studio_rfrence_web ?>
				<?php if($this->auth_check): ?>
					<br /><span><?php echo $product->x_studio_rfrence_pantacom ?></span>
				<?php endif ?>
			</div>
			<?php if(!empty($product->description)): ?>
				<?php $description = strip_tags($product->description);  ?>
				<div class="description-large display-none ms-regular fs-12px">
					<?php echo strlen($description) > 150 ? preg_replace('/\s+?(\S+)?$/', '', substr($description, 0, 150)) . '...' : $description; ?>
				</div>
			<?php endif ?>
			<div class="bottom-product-item">
				<div class="fab-badge">
					<?php $fabs = get_product_fabs($product->id); ?>
					<?php if(count($fabs) > 0): ?>
					<?php foreach($fabs as $fab): ?>
						<img class="qtip-text" alt="Fabrication <?php echo $fab->name; ?>"  src="<?php echo base_url(); ?>assets/img/<?php echo $fab->name ?>.svg" />
					<?php endforeach ?>
					<?php endif; ?>
					<?php if(!empty($product)):?>
						<?php if($product->pays_de_marquage == 'france'): ?>
							<img class="qtip-text" alt="Marquage France" src="/assets/img/marquage-france.svg">
						<?php elseif($product->pays_de_marquage == 'europe'): ?>
							<img class="qtip-text" alt="Marquage Europe" src="/assets/img/marquage-europe.svg">
						<?php endif ?>
					<?php endif;?>
				</div>
				<div class="bottom-price">
					<div class="texte-price">dès</div>
					<div class="product-price"><?php echo print_price($product->price, $product->currency); ?></div>
					<?php if($product->x_studio_qts_minimales_de_commandes): ?>
						<div class="product-info-quantity display-none">Quantité minimum : <?php echo $product->x_studio_qts_minimales_de_commandes; ?> pièce<?php if($product->x_studio_qts_minimales_de_commandes > 1) echo 's'  ?>
						</div>
					<?php endif ?>
				</div>
			</div>
		</div>
	</div>
	<div class="quickbuy-product display-none">
		<div class="button-quickbuy display-none">
			Ajouter au devis<img alt="logo cadis blanc sur fond bleu" src="/assets/img/cart_white_picto-01.svg" />
		</div>
		<div class="quickbuy-add">
			<label class="quickbuy-quantity">
				<div>Quantité</div>
				<div>(min <?php echo $product->x_studio_qts_minimales_de_commandes; ?>):</div>
			</label>
			<div class="touchspin-container">
				<input class="quantity_touchspin_product_item"
					data-product-id="<?php echo $product->id; ?>"
					data-product-title="<?php echo $product->title ?>"
					data-product-ref="<?php echo $product->x_studio_rfrence_pantacom ?>"
					type="text"
					value="<?php echo $product->x_studio_qts_minimales_de_commandes ? $product->x_studio_qts_minimales_de_commandes : 1; ?>"
					class="form-input"
					data-min="<?php echo $product->x_studio_qts_minimales_de_commandes ? $product->x_studio_qts_minimales_de_commandes : 1; ?>"
				/>
			</div>
			<div class="button-quickbuy-add">
				<img alt="logo-check" src="/assets/img/check_picto-01.svg">
			</div>
		</div>
	</div>
</div>
