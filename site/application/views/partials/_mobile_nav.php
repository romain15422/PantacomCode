<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div id="navMobile" class="nav-mobile">
	<div class="mobile-nav-logo">
		<a href="<?php echo lang_base_url(); ?>"><img src="<?php echo base_url(); ?>assets/img/logo-pantacom.svg" alt="logo"></a>
	</div>
	<a href="javascript:void(0)" class="btn-close-mobile-nav"><i class="icon-close-thin"></i></a>
	<div class="nav-mobile-inner">
		<ul class="mobile-nav-list">
			<li class="mobile-nav-item">
				<a href="<?php echo lang_base_url(); ?>" class="mobile-nav-link"><?php echo trans("home"); ?></a>
			</li>
			<?php if (!empty($parent_categories)):
				foreach ($parent_categories as $category):
					$subcategories = get_subcategories_by_parent_id($category->id);
					if (empty($subcategories)):?>
						<li class="mobile-nav-item">
							<a href="<?php echo generate_category_url($category, $this->category_model); ?>" class="mobile-nav-link">
								<?php if(!empty($category->image_1)): ?>
									<img class="category-icon" src="/<?php echo $category->image_1 ?>" alt="">
								<?php endif ?>
								<?php echo html_escape(get_category_name_by_lang($category->id, $this->selected_lang->id)); ?>
							</a>
						</li>
					<?php else: ?>
						<li class="mobile-nav-item">
							<a class="mobile-nav-link mobile-nav-toggle" href="javascript:void(0)">
								<?php if(!empty($category->image_1)): ?>
									<img class="category-icon" src="/<?php echo $category->image_1 ?>" alt="">
								<?php endif ?>
								<?php echo html_escape(get_category_name_by_lang($category->id, $this->selected_lang->id)); ?><i class="icon-arrow-down"></i>
							</a>
							<ul class="mobile-submenu">
								<li><a class="mobile-submenu-item" href="<?php echo generate_category_url($category, $this->category_model); ?>"><?php echo trans("all"); ?></a></li>
								<?php foreach ($subcategories as $subcategory): ?>
									<?php $third_categories = get_subcategories_by_parent_id($subcategory->id) ?>
									<?php if(!empty($third_categories)): ?>
										<li>
											<a class="mobile-submenu-item mobile-nav-sub" href="javascript:void(0)">
												<?php if(!empty($subcategory->image_1)): ?>
													<img class="category-icon" src="/<?php echo $subcategory->image_1 ?>" alt="">
												<?php endif ?>
												<?php echo html_escape(get_category_name_by_lang($subcategory->id, $this->selected_lang->id)); ?><i class="icon-arrow-down"></i>
											</a>
											<ul class="mobile-submenu">
												<li><a class="mobile-submenu-item" href="<?php echo generate_category_url($subcategory, $this->category_model); ?>"><?php echo trans("all"); ?></a></li>
												<?php foreach ($third_categories as $item): ?>
													<li>
														<a class="mobile-submenu-item" href="<?php echo generate_category_url($item, $this->category_model); ?>">
															<?php if(!empty($item->image_1)): ?>
																<img class="category-icon" src="/<?php echo $item->image_1 ?>" alt="">
															<?php endif ?>
															<?php echo html_escape($item->name); ?>
														</a>
													</li>
												<?php endforeach ?>
											</ul>
										</li>
									<?php else: ?>
										<li>
											<a class="mobile-submenu-item" href="<?php echo generate_category_url($subcategory, $this->category_model); ?>">
												<?php if(!empty($subcategory->image_1)): ?>
													<img class="category-icon" src="/<?php echo $subcategory->image_1 ?>" alt="">
												<?php endif ?>
												<?php echo html_escape($subcategory->name); ?>
											</a>
										</li>
									<?php endif ?>
								<?php endforeach; ?>
							</ul>
						</li>
					<?php endif;
				endforeach;
			endif; ?>
		</ul>
	</div>
</div>
