<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php if ($general_settings->selected_navigation == 1): ?>
	<div class="navbar navbar-light navbar-expand">
		<div class="nav-item mega-nav-trigger">
			<div  class="nav-link dropdown-toggle-menu categories-main-nav">
				Catégories
			</div>
			<ul class="nav navbar-nav mega-menu-left">
			<?php $stickers = get_stickers(); ?>
				<?php foreach($stickers as $sticker): ?>
					<?php if($sticker->order == 0) {continue; } ?>
					<li class="sticker-nav-item <?php //echo isset($slug) && $slug == 'blog' ? 'active' : '' ?>" style="border-color: <?php echo $sticker->hex ?>">
						<a class="sticker-link" href="<?php echo $sticker->link ?>" onMouseOver="this.style.color='<?php echo $sticker->hex ?>'" onMouseOut="this.style.color='#222'">
							<img alt="image sticker" class="sticker"src="/uploads/stickers/<?php echo $sticker->icon_url ?>" />
							<div style="color: <?php echo $sticker->hex ?>" ><?php echo $sticker->title ?></div>
						</a>
					</li>
				<?php endforeach ?>
			</ul>
		</div>
		<ul class="nav navbar-nav mega-menu-right">
			<li class="nav-item dropdown">
				<a href="/nos-services" id="nav-nos-services" class="main-nav-right">
					Nos Services
				</a>
				<ul id="nav-dropdown-menu" class="dropdown-menu-right">
					<li>
						<img class="img-menu-deroulant" src="/assets/img/services/manutention-bleu.png" alt="">
						<a href="/nos-services/nos-missions">Nos missions</a>
					</li>
					<li>
						<img class="img-menu-deroulant" src="/assets/img/services/stockage-bleu.png" alt="">
						<a href="/nos-services/logistique">Logistique</a>
					</li>
					<li>
						<img class="img-menu-deroulant" src="/assets/img/services/studio-bleu.png" alt="">
						<a href="/nos-services/studio-graphique">Studio Graphique</a>
					</li>
					<li>
						<img class="img-menu-deroulant" src="/assets/img/services/eshop-bleu.png" alt="">
						<a href="/nos-services/votre-e-shop">Votre E-Shop</a>
					</li>
					<li>
						<img class="img-menu-deroulant" src="/assets/img/services/marquages-bleu.png" alt="">
						<a href="/techniques-de-marquage">Nos Marquages</a>
					</li>
					<li>
						<img class="img-menu-deroulant" src="/assets/img/services/conseils-bleu.png" alt="">
						<a href="/nos-services/nos-expertises">Conseils en <br>Communication</a>
					</li>
				</ul>
			</li>
			<li class="nav-item">
				<a href="/foire-aux-questions" class="main-nav-right">
					FAQ
				</a>
			</li>
			<li class="nav-item <?php echo isset($slug) && $slug == 'notre-demarche-rse' ? 'active' : '' ?>">
				<a href="/notre-demarche-rse" class="main-nav-right">
					RSE
				</a>
			</li>
			<li class="nav-item <?php echo isset($slug) && $slug == 'contact' ? 'active' : '' ?>">
				<a href="/contact" class="main-nav-right">
					Contact
				</a>
			</li>
		</ul>
	</div>
	<?php $this->load->view('partials/_mega_nav', true) ?>

<?php else: ?>
	<div class="container">
		<div class="navbar navbar-light navbar-expand">
			<ul class="nav navbar-nav mega-menu">
				<?php
				$limit = $general_settings->menu_limit;
				$menu_item_count = 1;
				if (!empty($parent_categories)):
					foreach ($parent_categories as $category):
						if ($menu_item_count <= $limit):?>
							<li class="nav-item dropdown" data-category-id="<?php echo $category->id; ?>">
								<a href="<?php echo generate_category_url($category); ?>" class="nav-link dropdown-toggle">
									<?php echo html_escape(get_category_name_by_lang($category->id, $this->selected_lang->id)); ?>
								</a>
								<?php $subcategories = get_subcategories_by_parent_id($category->id);
								if (!empty($subcategories)):?>
									<div id="mega_menu_content_<?php echo $category->id; ?>" class="dropdown-menu dropdown-menu-large">
										<div class="row">

											<div class="col-4 left">
												<?php
												$count = 0;
												foreach ($subcategories as $subcategory): ?>
													<div class="large-menu-item <?php echo ($count == 0) ? 'large-menu-item-first active' : ''; ?>" data-subcategory-id="<?php echo $subcategory->id; ?>">
														<a href="<?php echo generate_category_url($subcategory); ?>" class="second-category">
															<?php echo html_escape($subcategory->name); ?>
															<i class="icon-arrow-right"></i>
														</a>
													</div>
													<?php
													$count++;
												endforeach; ?>
											</div>

											<div class="col-8 right">
												<?php
												$count = 0;
												foreach ($subcategories as $subcategory): ?>
													<div id="large_menu_content_<?php echo $subcategory->id; ?>" class="large-menu-content <?php echo ($count == 0) ? 'large-menu-content-first active' : ''; ?>">
														<?php $third_categories = get_subcategories_by_parent_id($subcategory->id);
														if (!empty($third_categories)): ?>
															<div class="row">
																<?php foreach ($third_categories as $item): ?>
																	<div class="col-4 item-large-menu-content">
																		<a href="<?php echo generate_category_url($item); ?>"><?php echo html_escape($item->name); ?></a>
																	</div>
																<?php endforeach; ?>
															</div>
														<?php endif; ?>
													</div>
													<?php
													$count++;
												endforeach; ?>
											</div>

										</div>
									</div>
								<?php endif; ?>
							</li>
							<?php $menu_item_count++;
						endif;
					endforeach;

					if (count($parent_categories) > $limit): ?>
						<li class="nav-item dropdown menu-li-more">
							<a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false"><?php echo trans("more"); ?></a>
							<div class="dropdown-menu dropdown-menu-more-items">
								<?php
								$menu_item_count = 1;
								if (!empty($parent_categories)):
									foreach ($parent_categories as $category):
										if ($menu_item_count > $limit): ?>
											<a href="<?php echo generate_category_url($category); ?>" class="dropdown-item">
												<?php echo html_escape(get_category_name_by_lang($category->id, $this->selected_lang->id)); ?>
											</a>
										<?php endif;
										$menu_item_count++;
									endforeach;
								endif; ?>
							</div>
						</li>
					<?php endif;
				endif; ?>
			</ul>
		</div>
	</div>
<?php endif; ?>
