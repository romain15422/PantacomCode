<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Wrapper -->
<div id="wrapper" class="index-wrapper">

	<div class="container">

			<?php if ($page->title_active == 1): ?>
				<h1 class="page-title"><?php echo $page->title ?></h1>
			<?php endif; ?>
			<div class="page-content"><?php echo $page->page_content ?></div>

			<?php $n = 1; foreach($users as $user): $n++ ?>
			<?php $product = $user['favorite']; $profile = $user['profile']; ?>

			<div class="row coup-de-coeur" style="margin-bottom: 100px" id="product-<?php echo $product->id ?>">
					<?php if($n%2==0): ?>
				    <div class="col-sm-3 text-center">
							<div class="follower-item">
									<div style="display: inline-block; width: 200px">
											<img alt="<?php echo get_shop_name($profile); ?>" src="<?php echo get_user_avatar($profile); ?>" alt="<?php echo get_shop_name($profile); ?>" class="img-fluid img-profile lazyload">
											<p class="username">
													<?php echo get_shop_name($profile); ?>
											</p>
									</div>
									<br>
							</div>
				    </div>
					<?php else: ?>
						<div class="col-sm-3">
								<?php if($product): ?>
									<div class="product-item small">
										<div class="row-custom">
											<a href="<?php echo generate_product_url($product); ?>">
												<div class="img-product-container">
													<img src="<?php echo $img_bg_product_small; ?>" data-src="<?php echo get_product_image($product->x_studio_rfrence_pantacom, 'image_small'); ?>" alt="<?php echo html_escape($product->title); ?>" class="lazyload img-fluid img-product" onerror="this.src='<?php echo $img_bg_product_small; ?>'">
												</div>
												<?php $fabs = get_product_fabs($product->id); ?>
													<?php if(count($fabs) > 0): ?>
													<div class="badge badge-dark badge-promoted">
														<?php foreach($fabs as $fab): ?>
															<img alt="fabrication <?php echo $fab ?>" src="<?php echo base_url(); ?>assets/img/<?php echo $fab ?>.svg" />
														<?php endforeach ?>
													</div>
												<?php endif; ?>
											</a>
										</div>
										<div class="row-custom item-details">
											<h3 class="product-title">
												<a href="<?php echo generate_product_url($product); ?>"><?php echo html_escape($product->title); ?></a>
											</h3>
										</div>
									</div>
								<?php endif ?>
						</div>
					<?php endif ?>

					<div class="col-sm-6">
						<div style="text-align: justify"><?php echo $profile->about_me; ?></div>
					</div>

					<?php if($n%2==0): ?>
						<div class="col-sm-3">
								<?php if($product): ?>
									<div class="product-item small">
										<div class="row-custom">
											<a href="<?php echo generate_product_url($product); ?>">
												<div class="img-product-container">
													<img src="<?php echo $img_bg_product_small; ?>" data-src="<?php echo get_product_image($product->x_studio_rfrence_pantacom, 'image_small'); ?>" alt="<?php echo html_escape($product->title); ?>" class="lazyload img-fluid img-product" onerror="this.src='<?php echo $img_bg_product_small; ?>'">
												</div>
												<?php $fabs = get_product_fabs($product->id); ?>
													<?php if(count($fabs) > 0): ?>
													<div class="badge badge-dark badge-promoted">
														<?php foreach($fabs as $fab): ?>
															<img alt="fabrication <?php echo $fab ?>" src="<?php echo base_url(); ?>assets/img/<?php echo $fab ?>.svg" />
														<?php endforeach ?>
													</div>
												<?php endif; ?>
											</a>
										</div>
										<div class="row-custom item-details">
											<h3 class="product-title">
												<a href="<?php echo generate_product_url($product); ?>"><?php echo html_escape($product->title); ?></a>
											</h3>
										</div>
									</div>
								<?php endif ?>
						</div>
					<?php else: ?>
						<div class="col-sm-3 text-center">
							<div class="follower-item">
									<div style="display: inline-block; width: 200px">
											<img src="<?php echo get_user_avatar($profile); ?>" alt="<?php echo get_shop_name($profile); ?>" class="img-fluid img-profile lazyload">
											<p class="username">
													<?php echo get_shop_name($profile); ?>
											</p>
									</div>
									<br>
							</div>
				    </div>
					<?php endif ?>

			</div>
			<?php endforeach ?>

		</div>
</div>
<!-- Wrapper End-->
