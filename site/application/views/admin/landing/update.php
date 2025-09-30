<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row">
    <div class="col-sm-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><?php echo trans('update_landing'); ?></h3>
            </div><!-- /.box-header -->

            <!-- form start -->
            <?php echo form_open_multipart('landing_controller/update_landing_post'); ?>

            <div class="box-body">
                <!-- include message block -->
                <?php $this->load->view('admin/includes/_messages'); ?>
                <div class="form-group">
                  <div class="row">
                      <div class="col-sm-1">
                        <label class="control-label">id</label>
                        <input type="number" class="form-control" name="id" value="<?php echo $landing->id; ?>" required>
                      </div>
                    </div>
                </div>
                <div class="form-group">
                  <div class="row">
                      <div class="col-sm-1">
                        <label class="control-label">Ordre</label>
                        <input type="text" class="form-control" name="landing_order" value="<?php echo $landing->landing_order ?>">
                      </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label">Title Tag</label>
                    <input type="text" class="form-control" name="title" placeholder="<?php echo trans('title'); ?>"
                           value="<?php echo $landing->title; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?> required>
                </div>
                <?php if ($landing->slug != "terms-conditions"): ?>
                    <div class="form-group">
                        <label class="control-label"><?php echo trans("slug"); ?>
                            <small>(<?php echo trans("slug_exp"); ?>)</small>
                        </label>
                        <input type="text" class="form-control" name="slug" placeholder="<?php echo trans("slug"); ?>"
                               value="<?php echo $landing->slug; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
                    </div>
                <?php else: ?>
                    <input type="hidden" name="slug" value="<?php echo $landing->slug; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label class="control-label"><?php echo trans("description"); ?> (<?php echo trans('meta_tag'); ?>)</label>
                    <input type="text" class="form-control" name="description"
                           placeholder="<?php echo trans("description"); ?> (<?php echo trans('meta_tag'); ?>)" value="<?php echo $landing->description; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
                </div>

                <div class="form-group">
                    <label class="control-label"><?php echo trans('keywords'); ?> (<?php echo trans('meta_tag'); ?>)</label>
                    <input type="text" class="form-control" name="keywords"
                           placeholder="<?php echo trans('keywords'); ?> (<?php echo trans('meta_tag'); ?>)" value="<?php echo $landing->keywords; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
                </div>

                <div class="form-group">
                  <div class="row">
                      <div class="col-sm-6">
                        <label class="control-label">Cluster</label>
                        <input type="text" class="form-control" name="cluster" value="<?php echo $landing->cluster ?>" required>
                      </div>
                </div>
                <div class="form-group" style="margin-top: 20px">
                    <label class="control-label"><?php echo trans('icone_landing'); ?> (32 x 32 px) .svg</label>
                    <div class="display-block m-b-15">
                        <img src="<?php echo base_url() . $landing->icone_landing; ?>" alt="" class="img-responsive" style="max-width: 300px; max-height: 300px;" id="img_preview_icone_landing">
                    </div>
                    <div class="display-block">
                        <a class='btn btn-success btn-sm btn-file-upload'>
                            <?php echo trans('select_image'); ?>
                            <input type="file" name="icone_landing" size="40" accept=".png, .jpg, .jpeg, .gif, .svg" onchange="show_preview_image(this);" id="input_icone_landing">
                        </a>
                        <button type="button" class="btn btn-danger btn-sm" onclick="reinitialiserImage()">Supprimer l'image</button>
                    </div>
                    <!-- Champ caché pour la suppression de l'image -->
                    <input type="hidden" name="supprimer_icone_landing" id="supprimer_icone_landing" value="0">
                </div>

                <?php /*
                <div class="form-group">
                    <label class="control-label">Produits (Références pantacom)</label>
                    <input type="text" class="form-control" name="products"
                           placeholder="PR160208236, PR160205220055" value="<?php echo $landing->products; ?>">
                </div>
                */ ?>

                <div class="form-group">
                    <div class="row">
                        <div class="col-sm-3 col-xs-12">
                            <label><?php echo trans('visibility'); ?></label>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-12 col-option">
                            <input type="radio" name="visibility" value="1" id="landing_enabled"
                                   class="square-purple" <?php echo ($landing->visibility == 1) ? 'checked' : ''; ?>>
                            <label for="landing_enabled" class="option-label"><?php echo trans('show'); ?></label>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-12 col-option">
                            <input type="radio" name="visibility" value="0" id="landing_disabled"
                                   class="square-purple" <?php echo ($landing->visibility == 0) ? 'checked' : ''; ?>>
                            <label for="landing_disabled" class="option-label"><?php echo trans('hide'); ?></label>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <div class="row">
                        <div class="col-sm-3 col-xs-12">
                            <label>Bannière sur la page d'acceuil</label>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-12 col-option">
                            <input type="radio" name="banner_active" value="1" id="banner_enabled"
                                   class="square-purple" <?php echo ($landing->banner_active == 1) ? 'checked' : ''; ?>>
                            <label for="banner_enabled" class="option-label"><?php echo trans('yes'); ?></label>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-12 col-option">
                            <input type="radio" name="banner_active" value="0" id="banner_disabled"
                                   class="square-purple" <?php echo ($landing->banner_active == 0) ? 'checked' : ''; ?>>
                            <label for="banner_disabled" class="option-label"><?php echo trans('no'); ?></label>
                        </div>
                    </div>
                </div>

                <div class="form-group display-none">
                    <div class="row">
                        <div class="col-sm-3 col-xs-12">
                            <label>Visibilité barre de recherche</label>
                        </div>
                        <div class="col-md-2 col-sm-4 col-xs-12 col-option">
                            <input type="hidden" name="visibility_search" value="1" id="landing_search_enabled">
                        </div>
                    </div>
                </div>

                <div class="form-group">
                  <div class="row">
                      <div class="col-sm-6">
                        <label class="control-label">Titre barre de recherche</label>
                        <input type="text" class="form-control" name="search_title" value="<?php echo $landing->search_title ?>" required>
                      </div>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 30px;">
                    <label><?php echo trans('content'); ?></label>
          					<div class="row">
          						<div class="col-sm-12 m-b-10">
          							<button type="button" class="btn btn-sm bg-purple color-white btn_ck_add_image"><i class="icon-image"></i><?php echo trans("add_image"); ?></button>
          							<button type="button" class="btn btn-sm btn-info color-white btn_ck_add_video"><i class="icon-image"></i><?php echo trans("add_video"); ?></button>
          							<button type="button" class="btn btn-sm btn-warning color-white btn_ck_add_iframe"><i class="icon-image"></i><?php echo trans("add_iframe"); ?></button>
          						</div>
          					</div>
                    <textarea id="ckEditor" class="form-control" name="landing_content" placeholder="Content"><?php echo $landing->landing_content; ?></textarea>
                </div>
            </div>
            <!-- /.box-body -->
            <div class="box-footer">
                <button type="submit" class="btn btn-primary pull-right"><?php echo trans('save_changes'); ?></button>
            </div>
            <!-- /.box-footer -->

            <?php echo form_close(); ?><!-- form end -->
        </div>
        <!-- /.box -->
    </div>
</div>
<script>
   function reinitialiserImage() {
        // Réinitialiser l'aperçu de l'image
        document.getElementById('img_preview_icone_landing').src = 'data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==';
        
        // Réinitialiser le champ de sélection de fichier
        var oldInput = document.getElementById('input_icone_landing');
        var newInput = document.createElement('input');
        newInput.type = 'file';
        newInput.name = oldInput.name;
        newInput.className = oldInput.className;
        newInput.accept = oldInput.accept;
        newInput.id = oldInput.id;
        newInput.onchange = oldInput.onchange;
        oldInput.parentNode.replaceChild(newInput, oldInput);

        // Indiquer que l'image doit être supprimée
        document.getElementById('supprimer_icone_landing').value = '1';
    }
</script>