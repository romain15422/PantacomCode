<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>


<?php foreach($banners as $banner): ?>
	<div class="section section-latest-products section-slider">

		<div class="row-custom m-b-20">
			<?php echo $banner->landing_content_home ?>
		</div>

		<?php /*
		<div class="row row-product">
			<?php foreach ($banner->products as $product): ?>
				<div class="col-6 col-sm-6 col-md-4 col-lg-3 col-product">
					<?php $this->load->view('product/_product_item', ['product' => $product, 'promoted_badge' => false]); ?>
				</div>
			<?php endforeach; ?>
		</div>
		*/ ?>

		<div class="clearfix"></div>
		<!-- main slider -->

		<?php if(count($banner->products) > 0): ?>
			<div class="owl-carousel product-slider banner-slider <?php if(!empty($banner->hex)) echo 'color' ?>" data-color="<?php if(!empty($banner->hex)) echo $banner->hex ?>" <?php // if(!empty($banner->hex)) echo 'style="border-color: '.$banner->hex.'"' ?>>
				<?php foreach ($banner->products as $product): ?>
					<div class="item col-product">
						<?php $this->load->view('product/_product_item', ['product' => $product, 'promoted_badge' => false, 'banner' => $banner]); ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif ?>
	</div>

<?php endforeach ?>
