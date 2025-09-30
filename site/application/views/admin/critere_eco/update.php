<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row">
    <div class="col-sm-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Modification d'un critere_eco</h3>
            </div><!-- /.box-header -->

            <!-- form start -->
            <?php echo form_open_multipart('critere_eco_controller/update_critere_eco_post/'.$critere_eco->id); ?>
            <input type="hidden" name="id" value="<?php echo $critere_eco->id; ?>">

            <div class="box-body">
                <!-- include message block -->
                <?php $this->load->view('admin/includes/_messages'); ?>

                <div class="form-group">
                    <label class="control-label"><?php echo trans("id"); ?></label>
                    <input type="text" class="form-control" name="id" placeholder="<?php echo trans("id"); ?>"
                           value="<?php echo $critere_eco->id; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
                </div>
                
                <div class="form-group">
                    <label class="control-label"><?php echo trans('title'); ?></label>
                    <input type="text" class="form-control" name="title" placeholder="<?php echo trans('title'); ?>"
                           value="<?php echo $critere_eco->title; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?> required>
                </div>

                <div class="form-group">
                    <label class="control-label"><?php echo trans("slug"); ?>
                        <small>(<?php echo trans("slug_exp"); ?>)</small>
                    </label>
                    <input type="text" class="form-control" name="slug" placeholder="<?php echo trans("slug"); ?>"
                           value="<?php echo $critere_eco->slug; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
                </div>
                <div class="form-group">
                    <div class="row">
                        <div class="col-sm-6">
                            <label for="pet-select">Choisissez une catégorie:</label>
                            <select name="categorie" id="categorie-select">
                                <option value="">--Choisir une option--</option>
                                <?php foreach($critere_eco_categories as $critere_eco_categorie):?>
                                    <option value="<?php echo $critere_eco_categorie->id ?>" <?php if ($critere_eco->categorie === $critere_eco_categorie->id) echo "selected"; ?>><?php echo $critere_eco_categorie->title ?></option>
                                <?php endforeach; ?>
                            </select>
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
                    <textarea id="ckEditor" class="form-control" name="critere_eco_content" placeholder="Content"><?php echo $critere_eco->critere_eco_content; ?></textarea>
                </div>
                <div class="form-group">
					<label class="control-label"><?php echo trans('badge_critere_eco'); ?> (193 x 193 px)</label>
                    <div class="display-block m-b-15">
                        <img src="<?php echo base_url() . $critere_eco->badge; ?>" alt="" class="img-responsive" style="max-width: 300px; max-height: 300px;">
                    </div>
					<div class="display-block">
						<a class='btn btn-success btn-sm btn-file-upload'>
							<?php echo trans('select_image'); ?>
							<input type="file" name="badge" size="40" accept=".png, .jpg, .jpeg, .gif" onchange="show_preview_image(this);">
						</a>
					</div>
					<img src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==" id="img_preview_badge" class="img-file-upload-preview">
				</div>
                <div class="form-group" style="margin-top: 30px;">
                    <label><?php echo trans('critere_eco_resume'); ?> (280 caractères max en code html)</label>
                    <textarea id="editor1" class="form-control" name="resume" placeholder="Résumé"><?php echo $critere_eco->resume; ?></textarea>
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
    // Initialiser le premier éditeur
    document.addEventListener('DOMContentLoaded', function() {
        // Ce code sera exécuté une fois que le DOM est complètement chargé
        CKEDITOR.replace('editor1');
    });
</script>
