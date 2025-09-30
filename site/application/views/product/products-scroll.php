<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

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
<?php endforeach; ?>
