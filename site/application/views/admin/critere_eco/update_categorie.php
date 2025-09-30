<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row">
    <div class="col-sm-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Modification de la categorie critere_eco</h3>
            </div><!-- /.box-header -->

            <!-- form start -->
            <?php echo form_open_multipart('critere_eco_controller/update_critere_eco_categorie_post/'.$critere_eco_categorie->id); ?>
            <input type="hidden" name="id" value="<?php echo $critere_eco_categorie->id; ?>">

            <div class="box-body">
                <!-- include message block -->
                <?php $this->load->view('admin/includes/_messages'); ?>

                <div class="form-group">
                    <label class="control-label"><?php echo trans('title'); ?></label>
                    <input type="text" class="form-control" name="title" placeholder="<?php echo trans('title'); ?>"
                           value="<?php echo $critere_eco_categorie->title; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?> required>
                </div>
                <div class="form-group">
					<label class="control-label"><?php echo trans('image_categorie'); ?> (460 x 170 px)</label>
                    <div class="display-block m-b-15">
                        <img src="<?php echo base_url() . $critere_eco_categorie->image_categorie; ?>" alt="" class="img-responsive" style="max-width: 300px; max-height: 300px;">
                    </div>
					<div class="display-block">
						<a class='btn btn-success btn-sm btn-file-upload'>
							<?php echo trans('select_image'); ?>
							<input type="file" name="image_categorie" size="40" accept=".png, .jpg, .jpeg, .gif" onchange="show_preview_image(this);">
						</a>
					</div>
					<img src="data:image/gif;base64,R0lGODlhAQABAIAAAP///wAAACH5BAEAAAAALAAAAAABAAEAAAICRAEAOw==" id="img_preview_image_categorie" class="img-file-upload-preview">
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
