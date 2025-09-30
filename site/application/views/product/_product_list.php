<div class="product_list_home">
	<?php /*$this->load->view('product/_product_filters');*/ ?>
  <div>
    <div class="filter-reset-tag-container product-filters filter-custom-container">
    <div id="collapseFilters" class="product-filters">
		<?php	if(isset($buckets['Thématique'])): ?>
			<?php $get_option_value = get_filter_query_string_key_value_cleaned('Thématique'); ?>
			<div class="filter-item">
				<h4 class="filter-reset-item">
					Thématique
				</h4>
				<div class="filter-list-container">
					<ul class="filter-list filter-custom-scrollbar">
						<?php foreach ($buckets['Thématique'] as $bucket): ?>
							<?php $landing = get_landing_by_id($bucket['key']); ?>
							<li>
								<div class="left">
									<div class="custom-control custom-checkbox">
										<input type="radio" name="Thématique" id="filter_option_<?php echo 'landing-' . str_slug($bucket['key']); ?>" value="<?php echo $bucket['key']; ?>" class="custom-control-input" onchange="this.form.submit();" <?php echo ($get_option_value == $bucket['key']) ? 'checked' : ''; ?>>
										<label for="filter_option_<?php echo 'landing-' . str_slug($bucket['key']); ?>" class="custom-control-label"></label>
									</div>
								</div>
								<div class="right">
									<label for="filter_option_<?php echo 'landing-' . str_slug($bucket['key']); ?>" class="checkbox-list-item-label">
										<?php echo $landing->search_title; ?>
										<span class="checkbox-list-item-label-span">(<?php echo born_count($bucket['unique_product']['unique_product_cardinality']['value']); ?>)</span>
									</label>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		<?php endif ?>


		<?php if(isset($buckets['Couleur'])): ?>
			<div class="filter-item">
				<h4 class="filter-reset-item">Couleurs</h4>
				<div class="filter-list-container">
					<div class="filter-list color-home">
						<?php 
							$colors = [
								"rouge" => "#F7230C",
								"violet" => "#884DA7",
								"bleu" => "#318CE7",
								"vert" => "#1DA765",
								"jaune" => "#FCDC12",
								"marron" => "#A76726",
								"orange" => "#ff8300",
								"rose" => "#FD6C9E",
								"gris" => "#AFAFAF",
								"naturel" => "#F4F3E4",
								"blanc" => "#FFFFFF",
								"transparent" => "#E7ECF1",
								"noir" => "#130E0A",
							];
							$color_selected = $this->input->get('filter_coloris', TRUE);
						?>
						<?php $category_id = empty($category) ? '' : $category->id; ?>
						<?php foreach($buckets['Couleur'] as $bucket): ?>
							<?php if($bucket['key'] == 'drapeaux' || empty($bucket['key'])) continue; ?>
							<input type="radio" style="display: none" name="filter_coloris" id="filter_option_coloris_<?php echo $bucket['key']; ?>" onchange="this.form.submit();" value="<?php echo $bucket['key']; ?>" <?php if($bucket['key'] == $color_selected) echo 'checked'; ?>>
							<label for="filter_option_coloris_<?php echo $bucket['key']; ?>">
								<div class="color-pastil tooltiptext-trigger js-pastil-coloris color-pastil-home<?php if($bucket['key'] == $color_selected) echo ' active'; ?>" data-family="<?php echo $bucket['key']; ?>">
									<?php if($bucket['key'] == 'pantone'): ?>
										<img src="/assets/img/pastil-pantone.jpg" alt="pastil multicolor"/>
										<div>&nbsp &nbsp<?php echo $bucket['key']; ?></div>
									<?php elseif($bucket['key'] == 'sur-mesure'): ?>
										<img src="/assets/img/pastil-sur-mesure.jpg" alt="couleur sur mesure"/>
										<div>&nbsp &nbsp<?php echo $bucket['key']; ?></div>
									<?php else: ?>
										<div class="color-pastil-color border" style="background-color: <?php echo $colors[$bucket['key']]; ?>"></div>
										<div>&nbsp &nbsp<?php echo $bucket['key']; ?></div>
									<?php endif; ?>
								</div>
								<div class="tooltiptext">
									<?php echo $bucket['key']; ?>
								</div>
							</label>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		<?php endif; ?>



		<div class="filter-item">
			<h4 class="filter-reset-item">Quantité</h4>
			<div class="filter-list-container">
				<div class="filter-list">
					<div class="range-slider">
								<?php
								$qte_max = @(float)get_filter_query_string_key_value('qte_max');
								$qte_min = @(float)get_filter_query_string_key_value('qte_min');
								?>
								<input type="text" class="js-qte-slider" id="js-qte-slider" value="" />
						</div>
						<div class="price-filter-inputs">
							<div class="row align-items-baseline row-price-inputs">
								<div class="col-4 col-md-4 col-lg-5 col-price-inputs" style="display: none">
									<span><?php echo trans("min"); ?></span>
									<input type="input" name="<?php echo (get_filter_query_string_key_value('qte_min')) ? 'qte_min' : ''; ?>" class="qte_min" id="qte_min" value="<?php echo ($qte_min != 0) ? $qte_min : ''; ?>" class="form-control price-filter-input" placeholder="<?php echo trans("min"); ?>"
											onchange="this.name='qte_min'"
											oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
								</div>
								<div class="col-4 col-md-4 col-lg-5 col-price-inputs" style="display: none">
									<span><?php echo trans("max"); ?></span>
									<input type="input" name="<?php echo (get_filter_query_string_key_value('qte_max')) ? 'qte_max' : ''; ?>" class="qte_max" id="qte_max" value="<?php echo ($qte_max != 0) ? $qte_max : ''; ?>" class="form-control price-filter-input" placeholder="<?php echo trans("max"); ?>"
											onchange="this.name='qte_max'"
											oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
								</div>
								<div class="col-12 col-price-inputs text-left">
									<button class="btn btn-sm btn-default btn-filter-price float-left">Rechercher <i class="icon-arrow-right"></i></button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		<?php if ($this->form_settings->price == 1):
			$filter_p_max = @(float)get_filter_query_string_key_value('p_max');
			$filter_p_min = @(float)get_filter_query_string_key_value('p_min'); ?>
			<div class="filter-item">
				<h4 class="filter-reset-item"><?php echo trans("price"); ?></h4>
				<div class="filter-list-container">
					<div class="filter-list">
						<div class="range-slider">
								<input type="text" class="js-range-slider" id="js-range-slider" value="" />
						</div>
						<div class="price-filter-inputs">
							<div class="row align-items-baseline row-price-inputs">
								<div class="col-4 col-md-4 col-lg-5 col-price-inputs" style="display: none">
									<span><?php echo trans("min"); ?></span>
									<input type="input" name="<?php echo (get_filter_query_string_key_value('p_min')) ? 'p_min' : ''; ?>" class="price_min" id="price_min" value="<?php echo ($filter_p_min != 0) ? $filter_p_min : ''; ?>" class="form-control price-filter-input" placeholder="<?php echo trans("min"); ?>"
											onchange="this.name='p_min'"
											oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
								</div>
								<div class="col-4 col-md-4 col-lg-5 col-price-inputs" style="display: none">
									<span><?php echo trans("max"); ?></span>
									<input type="input" name="<?php echo (get_filter_query_string_key_value('p_max')) ? 'p_max' : ''; ?>" class="price_max" id="price_max" value="<?php echo ($filter_p_max != 0) ? $filter_p_max : ''; ?>" class="form-control price-filter-input" placeholder="<?php echo trans("max"); ?>"
											onchange="this.name='p_max'"
											oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');">
								</div>
								<div class="col-12 col-price-inputs text-left">
									<button class="btn btn-sm btn-default btn-filter-price float-left">Rechercher <i class="icon-arrow-right"></i></button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		<?php endif; ?>

		<?php
		
		if (!empty($category) && false):
			$common_ids = get_filter_query_string_common_ids();
			// var_dump($common_ids);
			$category_id = $category->id;
			$custom_filters = get_custom_filters($category_id);
			if (!empty($custom_filters)):

				foreach ($custom_filters as $custom_filter): ?>
					<div class="filter-item collapse">
						<h4 class="filter-reset-item"><i class="icon-arrow-right"></i> <?php echo preg_replace("/[0-9]+/", "",$custom_filter->name) ?></h4>
						<div class="filter-list-container">
							<ul class="filter-list filter-custom-scrollbar">
								<?php $options = get_custom_field_options_by_lang($custom_filter->id, $this->selected_lang->id); ?>
								<?php if (!empty($options)):
									foreach ($options as $option):
										// var_dump(array_merge($common_ids, [$option->common_id]));
										// $num = count_option_for_category(array_merge($common_ids, [$option->common_id]), $category_id);

										$product_filter_key = str_replace(' ', '_', $custom_filter->product_filter_key);
										$get_option_value = get_filter_query_string_key_value($product_filter_key);
										$num = count_option_for_category($custom_filter->name, $option->field_option, $category_id);

										if($num == 0) continue;

										?>
										<li>
											<div class="left">
												<div class="custom-control custom-checkbox">
													<input type="radio" name="<?php echo $custom_filter->product_filter_key; ?>" id="filter_option_<?php echo $custom_filter->id . '-' . $option->id ?>" value="<?php echo $option->field_option; ?>" class="custom-control-input" onchange="this.form.submit();" <?php echo ($get_option_value == $option->field_option) ? 'checked' : ''; ?>>
													<label for="filter_option_<?php echo $custom_filter->id . '-' . $option->id ?>" class="custom-control-label"></label>
												</div>
											</div>
											<div class="rigt">
												<label for="filter_option_<?php echo $custom_filter->id . '-' . $option->id ?>" class="checkbox-list-item-label">
													<?php echo $option->field_option; ?>
													<span class="checkbox-list-item-label-span">(<?php echo $num ?>)</span>
												</label>
											</div>
										</li>
									<?php
									endforeach;
								endif; ?>
							</ul>
						</div>
					</div>
				<?php endforeach;
			endif;
		endif;  ?>

		<?php if(isset($buckets['Fabrication'])): ?>
			<div class="filter-item">
				<h4 class="filter-reset-item">Fabrication</h4>
				<div class="filter-list-container">
					<ul class="filter-list">
						<?php $get_option_value = get_filter_query_string_key_value_cleaned('Fabrication'); ?>
						<li>
							<div class="left">
								<div class="custom-control custom-checkbox">
									<input type="radio" name="Fabrication" id="filter_option_<?php echo 'fabrication-' . str_slug($get_option_value) ?>" value="" class="custom-control-input" onchange="this.form.submit();" <?php echo ($get_option_value == '') ? 'checked' : ''; ?>>
									<label for="filter_option_<?php echo 'fabrication-' . str_slug($get_option_value) ?>" class="custom-control-label"></label>
								</div>
							</div>
							<div class="rigt">
								<label for="filter_option_<?php echo 'fabrication-' . str_slug($get_option_value) ?>" class="checkbox-list-item-label">Tous</label>
							</div>
						</li>
						<?php 
							$fabs = [
								'Fabrication France' => 'fab_france',
								'Fabrication Europe' => 'fab_europe',
								'Éco-Responsable' => 'eco',
								'Assemblé en France' => 'assemble_france',
								'Assemblé en Europe' => 'assemble_europe'
							];
						?>
						<?php foreach ($buckets['Fabrication'] as $bucket): ?>
							<li>
								<div class="left">
									<div class="custom-control custom-checkbox">
										<input type="radio" name="Fabrication" id="filter_option_<?php echo 'fabrication-' . str_slug($bucket['key']) ?>" value="<?php echo $bucket['key']; ?>" class="custom-control-input" onchange="this.form.submit();" <?php echo ($get_option_value == $bucket['key']) ? 'checked' : ''; ?>>
										<label for="filter_option_<?php echo 'fabrication-' . str_slug($bucket['key']) ?>" class="custom-control-label"></label>
									</div>
								</div>
								<div class="rigt">
									<label for="filter_option_<?php echo 'fabrication-' . str_slug($bucket['key']) ?>" class="checkbox-list-item-label">
										<div class="icon-container">
											<img alt="Fabrication <?php echo 'fabrication-' . str_slug($bucket['key']) ?>" src="<?php echo base_url(); ?>assets/img/<?php echo $fabs[$bucket['key']] ?>.svg" />
										</div>
										<?php echo $bucket['key']; ?>
										<span class="checkbox-list-item-label-span">(<?php echo born_count($bucket['unique_product']['unique_product_cardinality']['value']); ?>)</span>
									</label>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		<?php endif; ?>

		<?php if(isset($buckets['Certifications'])): ?>
			<div class="filter-item">
				<h4 class="filter-reset-item">Certifications</h4>
				<div class="filter-list-container">
					<ul class="filter-list">
						<?php $selected_certifications = $this->input->get('Certification', TRUE); ?>
						<?php if ($selected_certifications && !is_array($selected_certifications)) {
							$selected_certifications = [$selected_certifications];
						} ?>
						<?php foreach ($buckets['Certifications'] as $bucket): ?>
							<li>
								<div class="left">
									<div class="custom-control custom-checkbox">
										<input type="checkbox" name="Certification[]" id="filter_option_<?php echo 'certification-' . str_slug($bucket['key']); ?>" value="<?php echo $bucket['key']; ?>" class="custom-control-input" onchange="this.form.submit();" <?php echo isset($selected_certifications) && in_array($bucket['key'], $selected_certifications) ? 'checked' : ''; ?>>
										<label for="filter_option_<?php echo 'certification-' . str_slug($bucket['key']); ?>" class="custom-control-label"></label>
									</div>
								</div>
								<div class="right">
									<label for="filter_option_<?php echo 'certification-' . str_slug($bucket['key']); ?>" class="checkbox-list-item-label">
										<?php echo $bucket['key']; ?>
										<span class="checkbox-list-item-label-span">(<?php echo born_count($bucket['unique_product']['unique_product_cardinality']['value']); ?>)</span>
									</label>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		<?php endif; ?>

		<?php if(isset($buckets['Marques'])): ?>
			<div class="filter-item">
				<h4 class="filter-reset-item">Marques</h4>
				<div class="filter-list-container">
					<ul class="filter-list">
						<?php $selected_marques = $this->input->get('Marque', TRUE); ?>
						<?php if ($selected_marques && !is_array($selected_marques)) {
							$selected_marques = [$selected_marques];
						} ?>				
						<?php foreach ($buckets['Marques'] as $bucket): ?>
							<li>
								<div class="left">
									<div class="custom-control custom-checkbox">
										<input type="checkbox" name="Marque[]" id="filter_option_<?php echo 'marque-' . str_slug($bucket['key']); ?>" value="<?php echo $bucket['key']; ?>" class="custom-control-input" onchange="this.form.submit();" <?php echo isset($selected_marques) && in_array($bucket['key'], $selected_marques) ? 'checked' : ''; ?>>
										<label for="filter_option_<?php echo 'marque-' . str_slug($bucket['key']); ?>" class="custom-control-label"></label>
									</div>
								</div>
								<div class="right">
									<label for="filter_option_<?php echo 'marque-' . str_slug($bucket['key']); ?>" class="checkbox-list-item-label">
										<?php echo $bucket['key']; ?>
										<span class="checkbox-list-item-label-span">(<?php echo born_count($bucket['unique_product']['unique_product_cardinality']['value']); ?>)</span>
									</label>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		<?php endif; ?>

		<?php $logs = []; ?>
        <?php if(isset($buckets['Marquages'])): ?>
			<div class="filter-item">
				<h4 class="filter-reset-item">Marquages</h4>
				<div class="filter-list-container">
					<ul class="filter-list">
						<?php 	$selected_marquages = $this->input->get('Marquage', TRUE); 
								if ($selected_marquages && !is_array($selected_marquages)) {
									$selected_marquages = [$selected_marquages];
								}
						?>
						<?php foreach ($buckets['Marquages'] as $bucket): ?>
							<li>
								<div class="left">
									<div class="custom-control custom-checkbox">
									<input 	type="checkbox" name="Marquage[]" id="filter_option_<?php echo 'marquage-' . str_slug($bucket['key']); ?>" value="<?php echo $bucket['key']; ?>" class="custom-control-input" onchange="this.form.submit();" <?php echo isset($selected_marquages) && in_array($bucket['key'], $selected_marquages) ? 'checked' : ''; ?>>
										<label for="filter_option_<?php echo 'marquage-' . str_slug($bucket['key']); ?>" class="custom-control-label"></label>
									</div>
								</div>
								<div class="right">
									<label for="filter_option_<?php echo 'marquage-' . str_slug($bucket['key']); ?>" class="checkbox-list-item-label">
										<?php echo $bucket['key']; ?>
										<span class="checkbox-list-item-label-span">(<?php echo born_count($bucket['unique_product']['unique_product_cardinality']['value']); ?>)</span>
									</label>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		<?php endif; ?>
		<?php $keys = get_query_string_key_value_cleaned(); ?>
		<?php foreach($buckets as $bucket_key => $bucket): ?>
			<?php 
			if(in_array($bucket_key, ['Couleur', 'Fabrication', 'Thématique', 'Certifications', 'Marquages', 'Marques', 'fournisseur_id', 'Marquage', 'Certification', 'Marque'])) continue; 
			if(!isset($bucket) || empty($bucket)) continue; 
			?>
			<?php $get_option_value = get_filter_query_string_key_value($bucket_key); ?>
			<div class="filter-item <?php if(in_array($bucket_key, $keys['keys'])) echo "active"; ?>">
				<h4 class="filter-reset-item <?php if(in_array($bucket_key, $keys['keys'])): ?>background-grey<?php endif; ?>">
					<?php if(in_array($bucket_key, $keys['keys'])): ?>
						<div class="filter-item-caption">
							<button class="filter-reset"><i class="icon-close"></i></button>
						</div>
					<?php endif; ?>
					<?php echo preg_replace("/[0-9]+/", "", $bucket_key); ?>
				</h4>
				<div class="filter-list-container">
					<ul class="filter-list filter-custom-scrollbar">
						<?php $n = 0; foreach($bucket as $option): $n++; ?>
							<li style="<?php echo $n > 10 ? 'display:none' : ''; ?>">
								<div class="left">
									<div class="custom-control custom-checkbox">
										<input type="checkbox" name="<?php echo $bucket_key; ?>[]" id="filter_option_<?php echo str_slug($bucket_key) . '-' . str_slug($option['key']); ?>" value="<?php echo $option['key']; ?>" class="custom-control-input" onchange="this.form.submit();" <?php echo in_array($bucket_key, $keys['keys']) && in_array($option['key'], $keys['values']) ? 'checked' : ''; ?>>
										<label for="filter_option_<?php echo str_slug($bucket_key) . '-' . str_slug($option['key']); ?>" class="custom-control-label"></label>
									</div>
								</div>
								<div class="right">
									<label for="filter_option_<?php echo str_slug($bucket_key) . '-' . str_slug($option['key']); ?>" class="checkbox-list-item-label">
										<?php echo $option['key']; ?>
										<span class="checkbox-list-item-label-span">(<?php echo $option['unique_product']['unique_product_cardinality']['value']; ?>)</span>
									</label>
								</div>
							</li>
						<?php endforeach; ?>
						<?php if($n > 10): ?>
							<div class="filter-list-show-more"><i class="icon-arrow-down"></i> voir plus <i class="icon-arrow-down"></i></div>
							<div class="filter-list-show-less" style="display: none"><i class="icon-arrow-up"></i> voir moins <i class="icon-arrow-up"></i></div>
						<?php endif; ?>
					</ul>
				</div>
			</div>
		<?php endforeach; ?>

		<?php $filters = get_filters_query_string_array(); ?>
		<?php if (!empty($filters)): ?>
			<?php foreach ($filters as $key => $value): ?>
				<?php $values = is_array($value) ? $value : [$value]; ?>
				<?php foreach($values as $val): ?>
					<?php if (!empty($val) && !in_array($key, ['sort', 'condition', 'country', 'state', 'p_min', 'p_max', 'city', 'page', 'par_page']) && in_array($key, ['filter_coloris', 'qte_min', 'qte_max', 'Thématique', 'Fabrication', 'Marque', 'Marquage', 'Certification'])): ?>
						<div class="filter-reset-tag">
							<div class="left">
								<a href="<?php echo remove_filter_from_query_string($key, $val); ?>"><i class="icon-close"></i></a>
							</div>
							<div class="right">
								<?php $key = translate_key($key); ?>
								<?php if($key == 'qte'): ?>
									<span class="reset-tag-title">Quantité minimale de commande</span>
								<?php else: ?>
									<span class="reset-tag-title"><?php echo str_replace('_', ' ', $key); ?></span>
								<?php endif; ?>

								<?php if($key == 'Thématique'): ?>
									<?php $landing = get_landing_by_id($val); ?>
									<span><?php echo html_escape($landing->search_title); ?></span>
								<?php else: ?>
									<span><?php echo html_escape($val); ?></span>
								<?php endif; ?>
							</div>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>
			<?php endforeach; ?>
		<?php endif;
		$filter_p_max = @(float)get_filter_query_string_key_value('p_max');
		$filter_p_min = @(float)get_filter_query_string_key_value('p_min');
		if (!empty($filter_p_max) || !empty($filter_p_min)): ?>
			<div class="filter-reset-tag">
			<div class="left">
				<a href="<?php echo remove_filter_from_query_string('price', false); ?>"><i class="icon-close"></i></a>
			</div>
				<div class="right">
					<span class="reset-tag-title"><?php echo trans('price') . '(' . get_currency($this->payment_settings->default_product_currency) . ')'; ?></span>
					<span>
						<?php 	if ($filter_p_min != 0):
									echo trans('min') . ': ' . $filter_p_min;
								endif; 
						?>&nbsp;&nbsp;
						<?php 	if ($filter_p_max != 0):
									echo trans('max') . ': ' . $filter_p_max;
								endif; 
						?>
					</span>
				</div>
			</div>
		<?php endif; ?>
    </div>
    <div class="display-product-list">
      <div class="row row-product">
        <?php foreach ($products as $product): ?>
          <div class="col-6 col-sm-6 col-md-6 col-lg-3 col-product tuile-product-list">
            <?php
            $key = 'product_item_' . $product['_source']['ref'];
            $family = $this->input->get('filter_coloris', TRUE);
            if($family) {
              $key = $key.'_'.$family;
            }
            reset_cache_data();
            $product_item = get_cached_data($key);
        		if (!$product_item) {
              $product = get_product_by_ref($product['_source']['ref']);
              $product_item = $this->load->view('product/_product_item', ['product' => $product, 'promoted_badge' => true], true);
              set_cache_data($key, $product_item);
        			// set_cache_data('product_item_' . $product->x_studio_rfrence_web, $product_item);
            }
            echo $product_item;
            ?>
          </div>
        <?php endforeach;  ?>
        <?php if (empty($products)): ?>
          <div class="col-12">
            <p class="no-records-found"><?php echo trans("no_products_found"); ?></p>
          </div>
        <?php endif; ?>
      </div>
    </div>
    <?php if(count($products) >= 24):?>
      <div class="custom-flex-center">
        <div class="add-products-circle" id="products-scroll">
          <div name="add-outline" class="plus-add-products">+</div>
        </div>
        <img class="ajax-loader" src="/assets/img/ajax-loader.gif"  alt="trois petits points"/>
        <input type="hidden" id="paginate-offset" value="1" />
        <?php if (isset($category) && !empty($category)): ?>
          <input type="hidden" id="category-id" value="<?php echo $category->id ?>" />
        <?php endif ?>
      </div>
    <?php endif; ?>
  </div>
</div>
	