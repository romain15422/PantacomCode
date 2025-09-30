<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row">
	<div class="col-lg-7 col-md-12">
		<div class="box box-primary">
			<div class="box-header with-border">
				<h3 class="box-title"><?php echo trans("update_category"); ?></h3>
			</div>
			<!-- /.box-header -->

			<!-- form start -->
			<?php echo form_open_multipart('category_controller/update_category_post', ['id' => 'category_form']); ?>

			<input type="hidden" name="id" value="<?php echo $category->id; ?>">

			<div class="box-body">

				<!-- include message block -->
				<?php $this->load->view('admin/includes/_messages'); ?>
				<div class="form-group">
					<label><?php echo trans("category_name"); ?></label>
					<input type="text" class="form-control" name="name" placeholder="<?php echo trans("category_name"); ?>" value="<?php echo html_escape($category->name); ?>" maxlength="255" required>
				</div>

				<div class="form-group">
					<label class="control-label"><?php echo trans("slug"); ?>
						<small>(<?php echo trans("slug_exp"); ?>)</small>
					</label>
					<input type="text" class="form-control" name="slug" value="<?php echo html_escape($category->slug); ?>" placeholder="<?php echo trans("slug"); ?>">
				</div>

				<div class="form-group">
					<label class="control-label"><?php echo trans('title'); ?> (<?php echo trans('meta_tag'); ?>)</label>
					<input type="text" class="form-control" name="title_meta_tag" placeholder="<?php echo trans('title'); ?> (<?php echo trans('meta_tag'); ?>)" value="<?php echo html_escape($category->title_meta_tag); ?>">
				</div>

				<div class="form-group">
					<label class="control-label"><?php echo trans('description'); ?> (<?php echo trans('meta_tag'); ?>)</label>
					<input type="text" class="form-control" name="description" placeholder="<?php echo trans('description'); ?> (<?php echo trans('meta_tag'); ?>)" value="<?php echo html_escape($category->description); ?>">
				</div>

				<div class="form-group">
					<label class="control-label"><?php echo trans('keywords'); ?> (<?php echo trans('meta_tag'); ?>)</label>
					<input type="text" class="form-control" name="keywords" placeholder="<?php echo trans('keywords'); ?> (<?php echo trans('meta_tag'); ?>)" value="<?php echo html_escape($category->keywords); ?>">
				</div>


				<div class="form-group" style="margin-top: 30px;">
					<label>Description sur le site</label>
					<textarea id="ckEditorBis" class="form-control" name="page_description" placeholder="Content"><?php echo $category->page_description; ?></textarea>
				</div>

				<div class="form-group" style="margin-top: 30px;">
					<label>Texte SEO en bas de categorie produit</label>
					<div class="row">
						<div class="col-sm-12 m-b-10">
							<button type="button" class="btn btn-sm bg-purple color-white btn_ck_add_image"><i class="icon-image"></i><?php echo trans("add_image"); ?></button>
							<button type="button" class="btn btn-sm btn-info color-white btn_ck_add_video"><i class="icon-image"></i><?php echo trans("add_video"); ?></button>
							<button type="button" class="btn btn-sm btn-warning color-white btn_ck_add_iframe"><i class="icon-image"></i><?php echo trans("add_iframe"); ?></button>
						</div>
					</div>
					<textarea id="ckEditor" class="form-control" name="text_for_products" placeholder="Content"><?php echo $category->text_for_products; ?></textarea>
				</div>

				<div class="form-group">
					<label><?php echo trans('order'); ?></label>
					<input type="number" class="form-control" name="category_order" placeholder="<?php echo trans('order'); ?>" value="<?php echo html_escape($category->category_order); ?>" min="1" max="99999" required>
				</div>

				<div class="form-group">
					<label><?php echo trans('homepage_order'); ?></label>
					<input type="number" class="form-control" name="homepage_order" placeholder="<?php echo trans('homepage_order'); ?>" value="<?php echo html_escape($category->homepage_order); ?>" min="1" max="99999" required>
				</div>
				<?php if(!empty($alpha_parent_categories)): ?>
					<?php foreach($alpha_parent_categories as $index => $parent_category): ?>
						<div id="category_block_<?php echo $index + 1; ?>" class="form-group">
							<label><?php echo trans('parent_category'); ?></label>
							<?php if($index + 1 >= 2): ?>
								<button type="button" class="btn btn-danger btn-sm delete-parent-category btn-delete-category">Supprimer</button>
							<?php endif; ?>
							<select class="form-control" name="parent_id<?php echo $index + 1; ?>" required onchange="onSubcategoryChange(this.value, 'category_block_<?php echo $index + 1; ?>');">
								<option value="0"><?php echo trans('none'); ?></option>
								<option value="<?php echo $parent_category->id; ?>" selected><?php echo $parent_category->name; ?></option>
								<?php foreach ($parent_categories as $item): ?>
									<?php if($item->id != $parent_category->id): ?>
										<option value="<?php echo $item->id; ?>"><?php echo $item->name; ?></option>
									<?php endif; ?>
								<?php endforeach; ?>
							</select>
							<div class="subcategories_container"></div>
						</div>
					<?php endforeach; ?>
				<?php else: ?>
					<div id="category_block_1" class="form-group">
					<label><?php echo trans('parent_category'); ?></label>
					<select class="form-control parent-id1" name="parent_id1" required onchange="onSubcategoryChange(this.value, 'category_block_1');">
						<option value="0"><?php echo trans('none'); ?></option>
						<?php foreach ($parent_categories as $item):?>
								<option value="<?php echo $item->id; ?>"><?php echo $item->name; ?></option>
						<?php endforeach; ?>
					</select>
					<div class="subcategories_container">
						
					</div>
				</div>
				<?php endif; ?>
				<div id="additional_parent_categories_container"></div>
				<div class="btn-add-parent-category" id="add_new_parent_category">Ajouter une nouvelle Catégorie Parentale</div>
				<div class="form-group">
					<div class="row">
						<div class="col-sm-4 col-xs-12">
							<label><?php echo trans('visibility'); ?></label>
						</div>
						<div class="col-sm-4 col-xs-12 col-option">
							<input type="radio" name="visibility" value="1" id="visibility_1"
								   class="square-purple" <?php echo ($category->visibility == '1') ? 'checked' : ''; ?>>
							<label for="visibility_1" class="option-label cursor-pointer"><?php echo trans('show'); ?></label>
						</div>
						<div class="col-sm-4 col-xs-12 col-option">
							<input type="radio" name="visibility" value="0" id="visibility_2"
								   class="square-purple" <?php echo ($category->visibility == '0') ? 'checked' : ''; ?>>
							<label for="visibility_2" class="option-label cursor-pointer"><?php echo trans('hide'); ?></label>
						</div>
					</div>
				</div>

				<div class="form-group">
					<div class="row">
						<div class="col-sm-4 col-xs-12">
							<label><?php echo trans('show_on_homepage'); ?></label>
						</div>
						<div class="col-sm-4 col-xs-12 col-option">
							<input type="radio" name="show_on_homepage" value="1" id="show_on_homepage_1" class="square-purple" <?php echo ($category->show_on_homepage == '1') ? 'checked' : ''; ?>>
							<label for="show_on_homepage_1" class="option-label"><?php echo trans('yes'); ?></label>
						</div>
						<div class="col-sm-4 col-xs-12 col-option">
							<input type="radio" name="show_on_homepage" value="0" id="show_on_homepage_2" class="square-purple" <?php echo ($category->show_on_homepage == '0') ? 'checked' : ''; ?>>
							<label for="show_on_homepage_2" class="option-label"><?php echo trans('no'); ?></label>
						</div>
					</div>
				</div>

				<div class="form-group">
					<div class="row">
						<div class="col-sm-4 col-xs-12">
							<label><?php echo trans('show_image_on_navigation'); ?></label>
						</div>
						<div class="col-sm-4 col-xs-12 col-option">
							<input type="radio" name="show_image_on_navigation" value="1" id="show_image_on_navigation_1" class="square-purple" <?php echo ($category->show_image_on_navigation == '1') ? 'checked' : ''; ?>>
							<label for="show_image_on_navigation_1" class="option-label"><?php echo trans('yes'); ?></label>
						</div>
						<div class="col-sm-4 col-xs-12 col-option">
							<input type="radio" name="show_image_on_navigation" value="0" id="show_image_on_navigation_2" class="square-purple" <?php echo ($category->show_image_on_navigation == '0') ? 'checked' : ''; ?>>
							<label for="show_image_on_navigation_2" class="option-label"><?php echo trans('no'); ?></label>
						</div>
					</div>
				</div>

				<div class="form-group">
					<label class="control-label"><?php echo trans('image'); ?> 298 x 298</label>
					<?php if (!empty($category->image_1)): ?>
						<div class="display-block m-b-15">
							<img src="<?php echo get_category_image_url($category, 'image_1'); ?>" alt="" style="height: 200px;">
						</div>
					<?php endif; ?>
					<div class="display-block">
						<a class='btn btn-success btn-sm btn-file-upload'>
							<?php echo trans('select_image'); ?>
							<input type="file" name="file" size="40" accept=".png, .jpg, .jpeg, .gif, .svg" onchange="show_preview_image(this);">
						</a>
					</div>
					<img src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==" id="img_preview_file" class="img-file-upload-preview">
					<div class="form-group" style="margin-top: 30px">
						<label class="control-label"><?php echo trans('banniere'); ?> 1920 x 368</label>
						<?php if (!empty($category->banniere)): ?>
							<div class="display-block m-b-15">
								<img src="<?php echo get_category_image_url($category, 'banniere'); ?>" alt="" style="width: 300px;">
							</div>
						<?php endif; ?>
						<div class="display-block">
							<a class='btn btn-success btn-sm btn-file-upload'>
								<?php echo trans('select_banniere'); ?>
								<input type="file" name="banniere" size="40" accept=".png, .jpg, .jpeg, .gif, .svg" onchange="show_preview_image(this);">
							</a>
						</div>
						<img src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==" id="img_preview_banniere" class="img-file-upload-preview">
					</div>
				</div>
			</div>
			<!-- /.box-body -->
			<div class="box-footer">
				<button type="submit" class="btn btn-primary pull-right"><?php echo trans('save_changes'); ?> </button>
			</div>
			<!-- /.box-footer -->
			<?php echo form_close(); ?><!-- form end -->
		</div>
		<!-- /.box -->
	</div>
</div>

<script>
  	$(document).ready(function() {
		var categoryCount = $('div[id*="category_block_"]').length;
		var firstCategoryBlockClone = null;
		$(function() {
			var firstCategoryBlock = $('.form-group').has('select[name*="parent_id"]').first();
			firstCategoryBlockClone = firstCategoryBlock.clone();
		});

		$('#add_new_parent_category').click(function() {
			categoryCount++;
			var clonedBlock = firstCategoryBlockClone.clone();
			var newBlockId = 'category_block_' + categoryCount;
			clonedBlock.attr('id', newBlockId);
			var lastNum = $('select[name*="parent_id"]').length; // Compte tous les select existants
        	var newSelectName = 'parent_id' + (lastNum + 1);
			clonedBlock.find('select').each(function() {
				$(this).attr('name', newSelectName); // Ajuste le nom du select
			});
			clonedBlock.find('.subcategory-select:not(:first)').remove();
			clonedBlock.find('select').val('');
			clonedBlock.find('select').attr('onchange', function(index) {
				return `onSubcategoryChange(this.value, '${newBlockId}');`;
			});
			// Création et ajout du bouton de suppression
			var deleteButton = $('<button/>', {
				text: 'Supprimer',
				type: 'button',
				class: 'btn btn-danger btn-sm delete-parent-category',
				click: function() { 
					// Supprimer le bloc entier lorsque le bouton est cliqué
					$('#' + newBlockId).remove();
					updateSelectNames();
				}
			});
			clonedBlock.find('label').first().after(deleteButton);
			
			$('#additional_parent_categories_container').append(clonedBlock);
		});
		$('#category_form').on('submit', function(e) {
			var categoryBlocks = $('[id*="category_block_"]');
			
			// Parcourir tous les blocs de catégories
			categoryBlocks.each(function() {
				var $selects = $(this).find('select[name*="parent_id"]');
				var lastValidSelect = null;
				
				// Trouver le dernier select valide dans ce bloc
				$selects.each(function() {
					if ($(this).val() !== "0" && $(this).val() !== "") {
						lastValidSelect = $(this);
					}
				});
				
				// Désactiver tous les selects sauf le dernier select valide
				if (lastValidSelect !== null) {
					$selects.not(lastValidSelect).prop('disabled', true);
				}
			});
			var totalSelects = $('select[name*="parent_id"]').length;
			var activeSelects = $('select[name*="parent_id"]').not(':disabled').length;
			var disabledSelects = $('select[name*="parent_id"]:disabled').length;

			console.log("Nombre total de selects :", totalSelects);
			console.log("Nombre de selects actifs :", activeSelects);
			console.log("Nombre de selects désactivés :", disabledSelects);
			$('select[name*="parent_id"]').not(':disabled').each(function(index) {
				console.log((index + 1) + ":", $(this)); // Affiche le numéro et l'élément du select actif
			});
		});
		$(document).on('click', '.btn-delete-category', function() {
			// Trouve le bloc .form-group parent le plus proche et le supprime
			$(this).closest('div[id^="category_block_"]').remove();
			updateSelectNames();
		});
	});
</script>
