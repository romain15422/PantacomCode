<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Wrapper -->
<div id="wrapper" class="index-wrapper">

	<div class="container">
			<h1 class="page-title">Plan du site</h1>

			<div class="row category-map">
				<div class="col-sm-3">
					<div class="category-map-title">Menu</div>
					<ul>
						<li><a href="<?php echo lang_base_url(); ?>"><?php echo trans("home"); ?></a></li>
						<li><a href="<?php echo lang_base_url(); ?>la-team">Pantéquipe</a></li>
						<?php foreach ($footer_quick_links as $item): ?>
							<li><a href="<?php echo lang_base_url() . $item->slug; ?>"><?php echo html_escape($item->title); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
				<div class="col-sm-3">
					<div class="category-map-title">Informations</div>
					<ul>
						<?php foreach ($footer_information_links as $item): ?>
							<li><a href="<?php echo lang_base_url() . $item->slug; ?>"><?php echo html_escape($item->title); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			</div>


			<div class="row category-map">
			<?php foreach ($parent_categories as $category): ?>
				<div class="col-sm-3">

					<div class="category-map-title">
						<a href="<?php echo generate_category_url($category, $this->category_model); ?>" >
							<?php echo html_escape(get_category_name_by_lang($category->id, $this->selected_lang->id)); ?>
						</a>
					</div>

					<?php $subcategories = get_subcategories_by_parent_id($category->id);
					if (!empty($subcategories)): ?>
							<ul>
								<?php foreach ($subcategories as $subcategory): ?>
									<li>
										<a href="<?php echo generate_category_url($subcategory,  $this->category_model); ?>" class="second-category"><?php echo html_escape($subcategory->name); ?></a>
									</li>
								<?php endforeach ?>
							</ul>
					<?php endif ?>
				</div>
			<?php endforeach ?>
			</div>

		</div>
</div>
<!-- Wrapper End-->
