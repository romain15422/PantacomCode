<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="container">

	<div class="search-results-ajax-close"><i class="icon-close"></i></div>


	<div class="js-search-query" data-query="<?php echo $query ?>"><div>

	<!-- form start -->
	<?php echo form_open(current_url(), ['id' => 'form-product-filters-ajax', 'method' => 'get']);
	$search = trim($this->input->get('search', TRUE));
	//if (!empty($search)):?>
		<input type="hidden" class="js-input-search" name="search" value="<?php echo html_escape($search); ?>">
	<?php //endif; ?>

	<div class="row">

		<?php $this->load->view('product/_product_filters_ajax'); ?>

		<div class="col-12 search-results-ajax-col-right">
			<div class="products-ajax-header">
				<div class="products-ajax-header-toggle">
					<div class="products-ajax-header-toggle-button" data-target="line">
						<svg fill="#999999" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
					      <path d="M4 18h17v-6H4v6zM4 5v6h17V5H4z"></path>
					      <path d="M0 0h24v24H0z" fill="none"></path>
					  </svg>
					</div>
					<div class="products-ajax-header-toggle-button" data-target="tile">
						<svg fill="#999999" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg">
					      <path d="M4 11h5V5H4v6zm0 7h5v-6H4v6zm6 0h5v-6h-5v6zm6 0h5v-6h-5v6zm-6-7h5V5h-5v6zm6-6v6h5V5h-5z"></path>
					      <path d="M0 0h24v24H0z" fill="none"></path>
					  </svg>
					</div>
				</div>

				<?php if(count($products) >= 50): ?>
					<div class="products-ajax-header-info">50+ résultats</div>
				<?php elseif(!empty($search)): ?>
					<div class="products-ajax-header-info"><?php echo count($products) ?> résultats</div>
				<?php endif ?>
			</div>

			<div class="filter-reset-tag-container">
				<?php $filters = get_filters_query_string_array();
				if (!empty($filters)):
					foreach ($filters as $key => $value):

						$values = [];
	          if(is_array($value)) {
	            foreach($value as $val) {
	              $values[] = $val;
	            }
	          } else {
	            $values = [$value];
	          }

						foreach($values as $value):
							if (!empty($value) && !in_array($key, ['sort', 'condition', 'country', 'state', 'city', 'p_min', 'p_max', 'page', 'par_page', 'search', 'slug'])): ?>
								<div class="filter-reset-tag">
									<div class="left">
										<a href="javascript:void(0)" onClick="ajaxSearchFromString('<?php echo remove_filter_from_query_string($key, $value); ?>')"><i class="icon-close"></i></a>
									</div>
									<div class="right">
		                <?php $key = translate_key($key); ?>
		                <span class="reset-tag-title"><?php echo str_replace('_', ' ', $key) ?></span>
		                <?php if($key == 'Thématique'): ?>
		                  <?php $landing = get_landing_by_id($value); ?>
		                  <span><?php echo html_escape($landing->search_title); ?></span>
		                <?php else: ?>
		                  <span><?php echo html_escape($value); ?></span>
		                <?php endif ?>
		              </div>
									<?php /*
									<div class="right">
										<?php $key = translate_key($key); ?>
										<span class="reset-tag-title"><?php echo str_replace('_', ' ', $key); //get_filter_name_by_key($key); ?></span>

										<?php if($key != 'Thématique'): ?>
											<?php $value = str_replace('fab-', ' ', $value) ?>
											<span><?php echo html_escape($value); ?></span>
										<?php else: ?>
											<?php $current_landing = get_filter_query_string_key_value('landing');
											$landing = get_landing_by_id($current_landing); ?>
											<span><?php echo html_escape($landing->search_title); ?></span>
										<?php endif ?>
									</div>
									*/ ?>
								</div>
							<?php endif;
						endforeach;

					endforeach;
				endif;

				/*
				$filter_p_max = @(float)get_filter_query_string_key_value('p_max');
				$filter_p_min = @(float)get_filter_query_string_key_value('p_min');
				if (!empty($filter_p_max) || !empty($filter_p_min)): ?>
					<div class="filter-reset-tag">
						<div class="left">
							<a href="<?php echo remove_filter_from_query_string('price'); ?>"><i class="icon-close"></i></a>
						</div>
						<div class="right">
							<span class="reset-tag-title"><?php echo trans('price') . '(' . get_currency($this->payment_settings->default_product_currency) . ')'; ?></span>
							<span>
                              <?php if ($filter_p_min != 0):
								echo trans('min') . ': ' . $filter_p_min;
							endif; ?>&nbsp;&nbsp;
                              <?php if ($filter_p_max != 0):
								echo trans('max') . ': ' . $filter_p_max;
							endif; ?>
                          </span>
						</div>
					</div>
				<?php endif;
				*/
				?>

			</div>
			<div class="product-list-content">
				<!-- print products-->
				<div class="products-ajax-layout js-layout-tile">
					<div class="row row-product ">
						<?php foreach ($products as $product): //echo "<pre>"; var_dump($product); die(); ?>
							<div class="col-6 col-sm-6 col-md-4 col-lg-3 col-product">
								<?php
								$key = 'product_item_' . $product['_source']['ref']. '_research';
								$family = $this->input->get('filter_coloris', TRUE);
								if($family) {
									$key = $key.$family;
								}
								$product_item = get_cached_data($key);
								if (!$product_item) {
									$product = get_product_by_ref($product['_source']['ref']);
									$product_item = $this->load->view('product/_product_item_research', ['product' => $product, 'promoted_badge' => true], true);
									set_cache_data($key, $product_item);
								}
								echo $product_item;
							?>
							</div>
						<?php endforeach; ?>
					</div>

				<?php /*
				<div class="products-ajax-layout js-layout-line">
					<div class="row row-product">
						<?php foreach ($products as $product): ?>
							<div class="col-12 col-product">
									<?php $this->load->view('product/_product_item', ['product' => $product, 'promoted_badge' => true]); ?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
				*/ ?>

				<div class="search-ajax-loader-container">
					<img class="search-ajax-loader" src="/assets/img/ajax-loader.gif"  alt="trois petits points"/>
				</div>

				<?php if (empty($products)): ?>
					<div class="row row-product">
						<div class="col-12">
							<p class="no-records-found"><?php echo trans("no_products_found"); ?></p>
						</div>
					</div>
				<?php endif; ?>
			</div>


		</div>
	</div>


	<?php echo form_close(); ?>
	<!-- form end -->
</div>
