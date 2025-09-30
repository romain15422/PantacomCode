<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php $query_string = "";
if (!empty($_SERVER["QUERY_STRING"])) {
	$query_string = "?" . $_SERVER["QUERY_STRING"];
} ?>

<!--product filters-->
<div class="col-12 col-md-3 sidebar-products">
	<div id="collapseFilters" class="product-filters">
		
		<h4 class="title-all-categories">
			<a href="<?php echo lang_base_url() . "products" . $query_string; ?>"><i class="icon-angle-left"></i><?php echo trans("categories_all"); ?></a>
		</h4>


		<?php if (!empty($category)):
			if (!empty($parent_category)):?>
				<h4 class="title-all-categories">
					<a href="<?php echo generate_category_url($parent_category) . $query_string; ?>"><i class="icon-angle-left"></i>
						<?php if(!empty($parent_category->image_1)): ?>
							<img class="category-icon" src="/<?php echo $parent_category->image_1 ?>" alt="">
						<?php endif ?>
						<?php echo html_escape(get_category_name_by_lang($parent_category->id, $this->selected_lang->id)) ?>
					</a>
				</h4>
			<?php else: ?>
				<h4 class="title-all-categories">
					<a href="<?php echo lang_base_url() . "products" . $query_string; ?>"><i class="icon-angle-left"></i><?php echo trans("categories_all"); ?></a>
				</h4>
			<?php endif; ?>
		<?php else: ?>
			<h4 class="title-all-categories">
				<a><?php echo trans("categories"); ?></a>
			</h4>
		<?php endif;  ?>
		<?php if (!empty($categories)): ?>
			<div class="filter-item">
				<div class="filter-list-container">
					<ul class="filter-list filter-custom-scrollbar">
						<?php foreach ($categories as $item): ?>
							<li>
								<div class="left">
									<div class="custom-control custom-checkbox">
										<input type="radio" class="custom-control-input" id="cat_<?php echo $item->id; ?>" value="<?php echo $item->id; ?>" <?php echo (!empty($category) && $category->id == $item->id) ? 'checked' : ''; ?>>
										<label for="cat_<?php echo $item->id; ?>" class="custom-control-label" onclick="window.location.href= '<?php echo generate_category_url($item) . $query_string; ?>'"></label>
									</div>
								</div>
								<div class="rigt">
									<label for="cat_<?php echo $item->id; ?>" class="checkbox-list-item-label" onclick="window.location.href= '<?php echo generate_category_url($item) . $query_string; ?>'">
										<?php if(!empty($item->image_1)): ?>
											<img class="category-icon" src="/<?php echo $item->image_1 ?>" alt="">
										<?php endif ?>
										<?php echo html_escape(get_category_name_by_lang($item->id, $this->selected_lang->id)); ?></label>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		<?php endif;  ?>

			<?php $current_category = isset($category) ? $category : false ?>
			<div class="filter-item collapse active">
				<h4 class="title"><i class="icon-arrow-right"></i> Toutes les catégories</h4>

				<div class="filter-list-container" style="display: block">
					<ul class="filter-list filter-custom-scrollbar">
						<?php foreach ($parent_categories as $category): ?>
							<?php $subcategories = get_subcategories_by_parent_id($category->id); ?>
							<?php $active_cat = !empty($current_category) && $current_category->id == $category->id ? true : false ?>
							<li>
								<div class="left" style="display: none">
									<div class="custom-control">
										<input type="radio" id="cat_<?php echo $category->id; ?>" value="<?php echo $category->id; ?>" <?php if($active_cat) echo 'checked' ?>>
										<label for="cat_<?php echo $category->id; ?>" onclick="window.location.href= '<?php echo generate_category_url($category) . $query_string; ?>'"></label>
									</div>
								</div>
								<div class="rigt <?php if($active_cat) echo 'active' ?>">
									<label for="cat_<?php echo $category->id; ?>" class="checkbox-list-item-label" onclick="window.location.href= '<?php echo generate_category_url($category) . $query_string; ?>'">
										<?php if(!empty($category->image_1)): ?>
											<img class="category-icon" src="/<?php echo $category->image_1 ?>" alt="">
										<?php endif ?>
										<?php echo html_escape(get_category_name_by_lang($category->id, $this->selected_lang->id)); ?>
									</label>

									<?php if (!empty($subcategories)): ?>
										<i class="icon-arrow-down"></i>
									<?php endif ?>
								</div>


								<?php if (!empty($subcategories)): ?>
									<ul>
										<?php
										foreach ($subcategories as $subcategory): ?>
											<li>
												<?php $third_categories = get_subcategories_by_parent_id($subcategory->id); ?>
												<?php $active_sub = !empty($current_category) && $current_category->id == $subcategory->id ? true : false; ?>
												<div class="left">
													<div class="custom-control">
														<input type="radio" style="display: none" id="cat_<?php echo $subcategory->id; ?>" value="<?php echo $subcategory->id; ?>" <?php if($active_sub) echo 'checked' ?>>
														<label for="cat_<?php echo $subcategory->id; ?>" onclick="window.location.href= '<?php echo generate_category_url($subcategory) . $query_string; ?>'"></label>
													</div>
												</div>
												<div class="rigt <?php if($active_sub) echo 'active' ?>">
													<label for="cat_<?php echo $subcategory->id; ?>" class="checkbox-list-item-label" onclick="window.location.href= '<?php echo generate_category_url($subcategory) . $query_string; ?>'">
														<?php if(!empty($subcategory->image_1)): ?>
															<img class="category-icon" src="/<?php echo $subcategory->image_1 ?>" alt="">
														<?php endif ?>
														<?php echo html_escape(get_category_name_by_lang($subcategory->id, $this->selected_lang->id)); ?>
													</label>
													<?php if (!empty($third_categories)): ?>
														<i class="icon-arrow-down"></i>
													<?php endif ?>
												</div>

												<?php if (!empty($third_categories)): ?>
													<ul>
														<?php foreach ($third_categories as $item): ?>
															<?php $active_third = !empty($current_category) && $current_category->id == $item->id ? true : false ?>
															<li>
																<div class="left">
																	<div class="custom-control">
																		<input type="radio" style="display: none" id="cat_<?php echo $item->id; ?>" value="<?php echo $item->id; ?>" <?php if($active_third) echo 'checked' ?>>
																		<label for="cat_<?php echo $item->id; ?>" onclick="window.location.href= '<?php echo generate_category_url($item) . $query_string; ?>'"></label>
																	</div>
																</div>
																<div class="rigt <?php if($active_third) echo 'active' ?>">
																	<label for="cat_<?php echo $item->id; ?>" class="checkbox-list-item-label" onclick="window.location.href= '<?php echo generate_category_url($item) . $query_string; ?>'">
																		<?php if(!empty($item->image_1)): ?>
																			<img class="category-icon" src="/<?php echo $item->image_1 ?>" alt="">
																		<?php endif ?>
																		<?php echo html_escape(get_category_name_by_lang($item->id, $this->selected_lang->id)); ?></label>
																</div>
															</li>
														<?php endforeach; ?>
													</ul>
												<?php endif; ?>

											</li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</li>

						<?php endforeach; ?>
					</ul>
				</div>
			</div>



		<?php	if(isset($buckets['Thématique'])): ?>
			<?php $get_option_value = get_filter_query_string_key_value_cleaned('Thématique'); ?>
				<div class="filter-item">
					<h4 class="title title-all-categories">
						<a><i class="icon-arrow-right"></i> Thématique</a>
					</h4>
					<div class="filter-list-container">
						<ul class="filter-list filter-custom-scrollbar">
						<?php foreach ($buckets['Thématique']['values']['buckets'] as $bucket): ?>
							<?php $landing = get_landing_by_id($bucket['key']) ?>
							<li>
								<div class="left">
									<div class="custom-control custom-checkbox">
										<input type="radio" name="Thématique" id="filter_option_<?php echo 'landing-' . str_slug($bucket['key']) ?>" value="<?php echo $bucket['key']; ?>" class="custom-control-input" onchange="this.form.submit();" <?php echo ($get_option_value == $bucket['key']) ? 'checked' : ''; ?>>
										<label for="filter_option_<?php echo 'landing-' . str_slug($bucket['key']) ?>" class="custom-control-label"></label>
									</div>
								</div>
								<div class="rigt">
									<label for="filter_option_<?php echo 'landing-' . str_slug($bucket['key']) ?>" class="checkbox-list-item-label">
										<?php echo $landing->search_title ?>
										<span class="checkbox-list-item-label-span">(<?php echo born_count($bucket['unique_product']['unique_product_cardinality']['value']) ?>)</span>
									</label>
								</div>
							</li>
						<?php	endforeach; ?>
						</ul>
					</div>
				</div>
		<?php endif ?>


		<?php if(isset($buckets['Couleur'])): ?>
			<div class="filter-item">
				<h4 class="title">Couleurs</h4>
				<div class="filter-list-container">
						<?php $this->load->view('product/_product_coloris_family'); ?>
				</div>
			</div>
		<?php endif ?>


		<div class="filter-item">
			<h4 class="title">Quantité souhaitée (pièce)</h4>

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


		<?php if ($this->form_settings->price == 1):
			$filter_p_max = @(float)get_filter_query_string_key_value('p_max');
			$filter_p_min = @(float)get_filter_query_string_key_value('p_min'); ?>
			<div class="filter-item">
				<h4 class="title"><?php echo trans("price"); ?></h4>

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
						<h4 class="title"><i class="icon-arrow-right"></i> <?php echo preg_replace("/[0-9]+/", "",$custom_filter->name) ?></h4>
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


		<?php  if(!isset($ajax)):  ?>
			<?php $keys = get_query_string_key_value_cleaned(); // echo "<pre>"; var_dump($keys); die(); ?>
			<?php foreach($buckets as $bucket):  ?>
				<?php if(in_array($bucket['key'], ['Couleur', 'Fabrication', 'Thématique'])) continue; ?>
				<?php $get_option_value = get_filter_query_string_key_value($bucket['key']); ?>

				<div class="filter-item collapse">
					<h4 class="title"><i class="icon-arrow-right"></i> <?php echo preg_replace("/[0-9]+/", "",$bucket['key']) ?></h4>
					<div class="filter-list-container">
						<?php  if(in_array($bucket['key'], $keys['keys'])): ?>
							<div class="filter-item-caption">
								<button class="filter-reset">décocher</button>
							</div>
						<?php endif ?>
						<ul class="filter-list filter-custom-scrollbar">
							<?php $options = $bucket['values']['buckets']; ?>
							<?php $n = 0; foreach($options as $option): $n++ ?>
								<li style="<?php echo $n > 10 ? 'display:none' : '' ?>">
									<div class="left">
										<div class="custom-control custom-checkbox">
											<input type="checkbox"
												name="<?php echo $bucket['key'] ?>[]"
												id="filter_option_<?php echo str_slug($bucket['key']) . '-' . str_slug($option['key']) ?>"
												value="<?php echo $option['key'] ?>"
												class="custom-control-input"
												onchange="this.form.submit();"
												<?php echo in_array($bucket['key'], $keys['keys']) && in_array($option['key'], $keys['values']) ? 'checked' : ''; ?>
											>
											<label for="filter_option_<?php echo str_slug($bucket['key']) . '-' . str_slug($option['key']) ?>" class="custom-control-label"></label>
										</div>
									</div>
									<div class="rigt">
										<label for="filter_option_<?php echo str_slug($bucket['key']) . '-' . str_slug($option['key']) ?>" class="checkbox-list-item-label">
											<?php echo $option['key'] ?>
											<span class="checkbox-list-item-label-span">(<?php echo born_count($option['unique_product']['unique_product_cardinality']['value']) ?>)</span>
										</label>
									</div>
								</li>
							<?php endforeach ?>
						</ul>
						<?php if($n > 10): ?>
							<div class="filter-list-show-more"><i class="icon-arrow-down"></i> voir plus <i class="icon-arrow-down"></i></div>
							<div class="filter-list-show-less" style="display: none"><i class="icon-arrow-up"></i> voir moins <i class="icon-arrow-up"></i></div>
						<?php endif ?>
					</div>
				</div>
			<?php endforeach ?>
		<?php endif   ?>

		<?php	if(isset($buckets['Fabrication'])): ?>
			<div class="filter-item">
				<h4 class="title">Fabrication</h4>
				<div class="filter-list-container">
					<ul class="filter-list filter-custom-scrollbar">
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
						<?php $fabs = ['Fabrication France' => 'fab-france', 'Fabrication Europe' => 'fab-europe', 'Fabrication sur-mesure' => 'fab-mesure', 'Éco-Responsable' => 'fab-ecolo']; ?>

							<?php foreach ($buckets['Fabrication']['values']['buckets'] as $bucket): ?>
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
											<?php echo $bucket['key'] ?>
											<span class="checkbox-list-item-label-span">(<?php echo born_count($bucket['unique_product']['unique_product_cardinality']['value']) ?>)</span>
										</label>
									</div>
								</li>
							<?php	endforeach; ?>
					</ul>
				</div>
			</div>
	<?php endif ?>

	</div>


	<div class="row-custom">
		<!--Include banner-->
		<?php $this->load->view("partials/_ad_spaces_sidebar", ["ad_space" => "products_sidebar", "class" => "m-b-15"]); ?>
	</div>
</div>
