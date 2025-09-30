<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script src="<?php echo base_url(); ?>assets/vendor/ckeditor/ckeditor.js"></script>
<div class="row">
    <div class="col-sm-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><?php echo trans('update_marquage'); ?></h3>
            </div><!-- /.box-header -->

            <!-- form start -->
            <?php echo form_open_multipart('marquage_controller/update_marquage_post/'.$marquage->id); ?>
            <input type="hidden" name="id" value="<?php echo $marquage->id; ?>">

            <div class="box-body">
                <!-- include message block -->
                <?php $this->load->view('admin/includes/_messages'); ?>
                <div class="form-group">
                    <label class="control-label"><?php echo trans("id"); ?></label>
                    <input type="text" class="form-control" name="id" placeholder="<?php echo trans("id"); ?>"
                           value="<?php echo $marquage->id; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
                </div>
                <div class="form-group">
                    <label class="control-label"><?php echo trans('title'); ?></label>
                    <input type="text" class="form-control" name="title" placeholder="<?php echo trans('title'); ?>"
                           value="<?php echo $marquage->title; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?> required>
                </div>
                <div class="form-group">
                    <label class="control-label"><?php echo trans("slug"); ?>
                        <small>(<?php echo trans("slug_exp"); ?>)</small>
                    </label>
                    <input type="text" class="form-control" name="slug" placeholder="<?php echo trans("slug"); ?>"
                           value="<?php echo $marquage->slug; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
                </div>
                <div class="form-group">
                    <label class="control-label"><?php echo trans('title'); ?> (<?php echo trans('meta_tag'); ?>)</label>
                    <input type="text" class="form-control" name="title_tag" placeholder="<?php echo trans('title'); ?> (<?php echo trans('meta_tag'); ?>)"
                           value="<?php echo $marquage->title_tag; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?> required>
                </div>
                <div class="form-group">
					<label class="control-label"><?php echo trans('banniere_title'); ?> (1920 x 515 px)</label>
                    <div class="display-block m-b-15">
                        <img src="<?php echo base_url() . $marquage->banniere_title; ?>" alt="" class="img-responsive" style="max-width: 300px; max-height: 300px;">
                    </div>
                    <div class="display-block">
                    <a class='btn btn-success btn-sm btn-file-upload'>
                        <?php echo trans('select_image'); ?>
                        <input type="file" name="banniere_title" size="40" accept=".png, .jpg, .jpeg, .gif" onchange="show_preview_image(this);">
                    </a>
                    </div>
                    <img src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==" id="img_preview_banniere_title" class="img-file-upload-preview">
				</div>
                <div class="form-group">
                    <label class="control-label"><?php echo trans("description"); ?> (<?php echo trans('meta_tag'); ?>)</label>
                    <input type="text" class="form-control" name="description"
                           placeholder="<?php echo trans("description"); ?> (<?php echo trans('meta_tag'); ?>)" value="<?php echo $marquage->description; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
                </div>
                <div class="form-group" style="margin-top: 30px;">
                    <label><?php echo trans('marquage_content'); ?></label>
                    <div class="row">
						<div class="col-sm-12 m-b-10">
							<button type="button" class="btn btn-sm bg-purple color-white btn_ck_add_image"><i class="icon-image"></i><?php echo trans("add_image"); ?></button>
							<button type="button" class="btn btn-sm btn-info color-white btn_ck_add_video"><i class="icon-image"></i><?php echo trans("add_video"); ?></button>
							<button type="button" class="btn btn-sm btn-warning color-white btn_ck_add_iframe"><i class="icon-image"></i><?php echo trans("add_iframe"); ?></button>
						</div>
					</div>
                    <textarea id="ckEditor" class="form-control" name="marquage_content" placeholder="Content"><?php echo $marquage->marquage_content; ?></textarea>
                </div>
                <div class="form-group">
					<label class="control-label"><?php echo trans('icone'); ?> (200 x 200 px)</label>
                    <div class="display-block m-b-15">
                        <img src="<?php echo base_url() . $marquage->icone; ?>" alt="" class="img-responsive" style="max-width: 300px; max-height: 300px;">
                    </div>
					<div class="display-block">
						<a class='btn btn-success btn-sm btn-file-upload'>
							<?php echo trans('select_image'); ?>
							<input type="file" name="icone" size="40" accept=".png, .jpg, .jpeg, .gif" onchange="show_preview_image(this);">
						</a>
					</div>
					<img src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==" id="img_preview_icone" class="img-file-upload-preview">
				</div>
                <div class="form-group">
					<label class="control-label"><?php echo trans('badge'); ?> (193 x 193 px)</label>
                    <div class="display-block m-b-15">
                        <img src="<?php echo base_url() . $marquage->badge; ?>" alt="" class="img-responsive" style="max-width: 300px; max-height: 300px;">
                    </div>
					<div class="display-block">
						<a class='btn btn-success btn-sm btn-file-upload'>
							<?php echo trans('select_image'); ?>
							<input type="file" name="badge" size="40" accept=".png, .jpg, .jpeg, .gif" onchange="show_preview_image(this);">
						</a>
					</div>
					<img src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==" id="img_preview_badge" class="img-file-upload-preview">
				</div>
                <div class="form-group">
                    <label class="control-label"><?php echo trans("description_tile"); ?> </label>
                    <input type="text" class="form-control" name="description_tile"
                           placeholder="<?php echo trans("description_tile"); ?>" value="<?php echo $marquage->description_tile; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
                </div>
                <div class="form-group">
                    <label class="control-label"><?php echo trans("url_video"); ?> </label>
                    <input type="text" class="form-control" name="video"
                           placeholder="<?php echo trans("url_video"); ?> " value="<?php echo $marquage->video; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
                </div>
                <div class="form-group" style="margin-top: 30px;">
                    <label><?php echo trans('atout'); ?></label>
                    <textarea id="editor1" class="form-control" name="atout" placeholder="atout"><?php echo $marquage->atout; ?></textarea>
                </div>
                <div class="form-group" style="margin-top: 30px;">
                    <label><?php echo trans('contrainte'); ?></label>
                    <textarea id="editor2" class="form-control" name="contrainte" placeholder="contrainte"><?php echo $marquage->contrainte; ?></textarea>
                </div>
                <div class="form-group" style="margin-top: 30px;">
                    <label><?php echo trans('produit_adapte'); ?></label>
                    <textarea id="editor3" class="form-control" name="produit_adapte" placeholder="produit_adapte"><?php echo $marquage->produit_adapte; ?></textarea>
                </div>
                <div class="form-group">
					<label class="control-label"><?php echo trans('icone_produit_adapte'); ?> (53 x 53 px)</label>
                    <div class="display-block m-b-15">
                        <img src="<?php echo base_url() . $marquage->icone_produit_adapte; ?>" alt="" class="img-responsive" style="max-width: 300px; max-height: 300px;">
                    </div>
					<div class="display-block">
						<a class='btn btn-success btn-sm btn-file-upload'>
							<?php echo trans('select_image'); ?>
							<input type="file" name="icone_produit_adapte" size="40" accept=".png, .jpg, .jpeg, .gif" onchange="show_preview_image(this);">
						</a>
					</div>
					<img src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==" id="img_preview_icone_produit_adapte" class="img-file-upload-preview">
				</div>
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
    CKEDITOR.replace('editor1');

    // Initialiser le deuxième éditeur
    CKEDITOR.replace('editor2');
    // Initialiser le troisieme éditeur
    CKEDITOR.replace('editor3');

    // Initialisez autant d'éditeurs que nécessaire en utilisant les ID appropriés
</script>
