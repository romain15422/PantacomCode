<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="seen-small">
	<div class="seen-list">
		<?php foreach ($products as $product): ?>
			<div class="seen-item">
				<div class="seen-item-header">
					<div class="seen-item-img">
						<a class="href" href="<?php echo generate_product_url($product); ?>">
							<img src="<?php echo $img_bg_product_small; ?>" data-src="<?php echo get_product_image($product->x_studio_rfrence_pantacom, 'image_small'); ?>" alt="<?php echo html_escape($product->title); ?>" class="lazyload img-fluid img-product" onerror="this.src='<?php echo $img_bg_product_small; ?>'">
						</a>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
	<button class="btn-show-big" onClick="showSeenBig()">voir +</button>
</div>

<div class="seen-big">
	<div class="seen-list">
		<?php foreach ($products as $product): ?>
			<div class="seen-item">
				<a class="seen-item-remove" href="#" onClick="remove_seen('<?php echo $product->x_studio_rfrence_web ?>')"><i class="icon-close"></i></a>
				<div class="seen-item-header">
					<div class="seen-item-img">
						<a href="<?php echo generate_product_url($product); ?>">
							<img src="<?php echo $img_bg_product_small; ?>" data-src="<?php echo get_product_image($product->x_studio_rfrence_pantacom, 'image_small'); ?>" alt="<?php echo html_escape($product->title); ?>" class="lazyload img-fluid img-product" onerror="this.src='<?php echo $img_bg_product_small; ?>'">
						</a>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>

	<button class="btn-show-small" onClick="showSeenSmall()">
			<i class="icon-arrow-down" />
	</button>

</div>
