<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Wrapper -->
<div id="wrapper">
	<div class="container">
		<div class="row">
			<div class="col-12">
				<nav class="nav-breadcrumb" aria-label="breadcrumb">
					<ol class="breadcrumb breadcrumb-products">
						<li class="breadcrumb-item"><a href="<?php echo lang_base_url(); ?>"><?php echo trans("home"); ?></a></li>
						<?php if (!empty($category)):
							$breadcrumb = get_parent_categories_array($category->id);
							if (!empty($breadcrumb)):
								foreach ($breadcrumb as $item_breadcrumb):
									$item_category = get_category_joined($item_breadcrumb->id);
									if (!empty($item_category)):?>
										<li class="breadcrumb-item"><a href="<?php echo generate_category_url($item_category); ?>"><?php echo html_escape($item_category->name); ?></a></li>
									<?php endif;
								endforeach;
							endif;
						else: ?>
							<li class="breadcrumb-item active" aria-current="page"><?php echo trans("products"); ?></li>
						<?php endif; ?>
					</ol>
				</nav>
			</div>
		</div>
		<!-- form start -->

		<div class="row category-map">

		<?php foreach ($categories as $category): ?>
			<div class="col-sm-3">

				<div class="category-map-title">
					<a href="<?php echo generate_category_url($category); ?>" >
						<img src="<?php echo get_category_image_url($category, 'image_1') ?>" alt="<?php echo html_escape(get_category_name_by_lang($category->id, $this->selected_lang->id)) ?>">
						<?php echo html_escape(get_category_name_by_lang($category->id, $this->selected_lang->id)); ?>
					</a>
				</div>

				<?php $subcategories = get_subcategories_by_parent_id($category->id);
				if (!empty($subcategories)): ?>
						<ul>
							<?php foreach ($subcategories as $subcategory): ?>
								<li>
									<a href="<?php echo generate_category_url($subcategory); ?>" class="second-category">
										<?php if(!empty($subcategory->image_1)): ?>
											<img class="category-icon" src="/<?php echo $subcategory->image_1 ?>" alt="">
										<?php endif ?>
										<?php echo html_escape($subcategory->name); ?>
									</a>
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
