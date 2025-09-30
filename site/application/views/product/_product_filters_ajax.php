<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php $query_string = "";
if (!empty($_SERVER["QUERY_STRING"])) {
	$query_string = "?" . $_SERVER["QUERY_STRING"];
} ?>

<!--product filters-->
<div class="col-12 sidebar-products search-results-ajax-col-left">
	<div id="collapseFilters" class="product-filters">

		<?php if(!empty($category_suggests)): ?>
			<h4 class="title-all-categories">
				Rechercher "<strong><?php echo $search ?></strong>" dans la catégorie :
			</h4>
			<div class="filter-item">
				<div class="filter-list-container">
					<ul class="filter-list filter-custom-scrollbar">
					<?php $i = 0; foreach($category_suggests as $category_suggest):
						$count = $category_suggest['count']; 
						if($category_suggest['category'] != null){
							$category_suggest = $category_suggest['category'];
						}
						else{
							continue;
						}
						?>
						<?php $i++; if($i > 6) break; ?>
						<li>
							<div class="rigt">
								<label for="cat_<?php echo($category_suggest->id); ?>" class="checkbox-list-item-label" onclick="searchInCategory('<?php echo generate_category_url_from_id($category_suggest->id) ?>')">
									<?php if(!empty($category_suggest->image_1)): ?>
										<div class="icon-container"><img class="category-icon" src="/<?php echo $category_suggest->image_1 ?>" alt=""></div>
									<?php endif ?>
									<?php echo html_escape(get_category_name_by_lang($category_suggest->id, $this->selected_lang->id)); ?>
									<span class="checkbox-list-item-label-span">(<?php echo born_count($count) ?>)</span>
								</label>
							</div>
							</li>
					<?php endforeach ?>
					</ul>
				</div>
			</div>
		<?php endif ?>

		<?php if (!empty($category)): ?>
			<div class="search-current-category"  data-value="<?php echo $category->slug ?>" />
			<?php if (!empty($parent_category)):?>
			<div class="filter-item">
				<h4 class="title-all-categories">
					<a href="javascript:void(0)" onclick="ajaxSearch('<?php echo $parent_category->slug ?>')"><i class="icon-angle-left"></i><?php echo html_escape(get_category_name_by_lang($parent_category->id, $this->selected_lang->id)) ?></a>
				</h4>
			<?php else: ?>
				<div class="filter-item">
					<h4 class="title-all-categories">
						<a href="javascript:void(0)" onclick="ajaxSearch()"><i class="icon-angle-left"></i><?php echo trans("categories_all"); ?></a>
					</h4>
			<?php endif; ?>
		<?php else: ?>
			<div class="filter-item collapse">
				<h4 class="title title-all-categories">
					<a><i class="icon-arrow-right"></i> <?php echo trans("categories"); ?></a>
				</h4>
		<?php endif; ?>
		<?php if (!empty($categories)): ?>
				<div class="filter-list-container">
					<ul class="filter-list filter-custom-scrollbar">
						<?php foreach ($categories as $item): ?>
							<li>
								<div class="left">
									<div class="custom-control custom-checkbox">
										<input type="radio" class="custom-control-input" id="cat_<?php echo $item->id; ?>" value="<?php echo $item->id; ?>" <?php echo (!empty($category) && $category->id == $item->id) ? 'checked' : ''; ?>>
										<label for="cat_<?php echo $item->id; ?>" class="custom-control-label" onclick="ajaxSearch('<?php echo $item->slug ?>')"></label>
									</div>
								</div>
								<div class="rigt">
									<label for="cat_<?php echo $item->id; ?>" class="checkbox-list-item-label" onclick="ajaxSearch('<?php echo $item->slug ?>')">
										<?php if(!empty($item->image_1)): ?>
											<div class="icon-container"><img class="category-icon" src="/<?php echo $item->image_1 ?>" alt=""></div>
										<?php endif ?>
										<?php echo html_escape(get_category_name_by_lang($item->id, $this->selected_lang->id)); ?>
									</label>
								</div>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>
		<?php endif; ?>

		<?php if(isset($buckets['Couleur'])): ?>
			<div class="filter-item">
				<h4 class="title">Couleurs</h4>
				<div class="filter-list-container colors">
						<?php $this->load->view('product/_product_coloris_family_ajax'); ?>
				</div>
			</div>
		<?php endif ?>


		<?php $keys = get_query_string_key_value_cleaned(); ?>
		<?php foreach($buckets as $bucket):  ?>
			<?php if(empty($bucket['key']) || in_array($bucket['key'], ['Couleur', 'Fabrication', 'Thématique'])) continue; ?>
			<?php $get_option_value = get_filter_query_string_key_value($bucket['key']); ?>

			<div class="filter-item collapse">
				<h4 class="title"><i class="icon-arrow-right"></i> <?php echo preg_replace("/[0-9]+/", "",$bucket['key']) ?></h4>
				<div class="filter-list-container">
					<ul class="filter-list filter-custom-scrollbar">
						<?php $options = $bucket['values']['buckets'] ?>
						<?php $n = 0; foreach($options as $option): $n++ ?>
							<li style="<?php echo $n > 10 ? 'display:none' : '' ?>">
											<div class="left">
												<div class="custom-control custom-checkbox">
													<input type="checkbox"
														name="<?php echo $bucket['key'] ?>[]"
														id="filter_option_<?php echo str_slug($bucket['key']) . '-' . str_slug($option['key']) ?>"
														value="<?php echo $option['key'] ?>"
														class="custom-control-input"
													  onchange="ajaxSearch();"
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
										<?php // endif ?>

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


		<div class="filter-item">
			<h4 class="title">Fabrication</h4>
			<div class="filter-list-container">
				<ul class="filter-list filter-custom-scrollbar">
					<?php $get_option_value = get_filter_query_string_key_value_cleaned('Fabrication'); ?>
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
										<input type="radio" name="Fabrication" id="filter_option_<?php echo 'fabrication-' . str_slug($bucket['key']) ?>" value="<?php echo $bucket['key']; ?>" class="custom-control-input" onchange="ajaxSearch();" <?php echo ($get_option_value == $bucket['key']) ? 'checked' : ''; ?>>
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
		<?php if(isset($buckets['Thématique'])): ?>
			<?php $get_option_value = get_filter_query_string_key_value_cleaned('Thématique'); ?>
			<div class="filter-item">
				<h4 class="title title-all-categories">
					<a><i class="icon-arrow-right"></i> Thématique</a>
				</h4>
				<div class="filter-list-container">
					<ul class="filter-list filter-custom-scrollbar">
					<?php foreach ($buckets['Thématique'] as $bucket): ?>
						<?php $landing = get_landing_by_id($bucket['key']) ?>
						<li>
							<div class="left">
								<div class="custom-control custom-checkbox">
									<input type="radio" name="Thématique" id="filter_option_<?php echo 'landing-' . str_slug($bucket['key']) ?>" value="<?php echo $bucket['key']; ?>" class="custom-control-input"  onchange="ajaxSearch()" <?php echo ($get_option_value == $bucket['key']) ? 'checked' : ''; ?>>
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
						<div class="btn btn-sm btn-default btn-filter-price float-left" style="font-size: 12px" onclick="ajaxSearch()">Rechercher <i class="icon-arrow-right"></i></div>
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
							<div class="btn btn-sm btn-default btn-filter-price float-left" style="font-size: 12px" onclick="ajaxSearch()">Rechercher <i class="icon-arrow-right"></i></div>
						</div>
					</div>
				</div>
			</div>
		<?php endif; ?>
	</div>

	<div class="row-custom">
		<!--Include banner-->
		<?php $this->load->view("partials/_ad_spaces_sidebar", ["ad_space" => "products_sidebar", "class" => "m-b-15"]); ?>
	</div>
</div>