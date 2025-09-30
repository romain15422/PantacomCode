<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row">
    <div class="col-sm-12">
        <div class="box box-primary">
			<div class="box-header with-border">
				<div class="left">
					<h3 class="box-title">Ajout d'un sticker</h3>
				</div>
				<div class="right">
					<a href="<?php echo admin_url(); ?>stickers" class="btn btn-success btn-add-new">
						<i class="fa fa-list-ul"></i>Stickers
					</a>
				</div>
			</div><!-- /.box-header -->

            <!-- form start -->
            <?php echo form_open('sticker_controller/add_sticker_post'); ?>
            <div class="box-body">
                <!-- include message block -->
                <?php $this->load->view('admin/includes/_messages'); ?>

                <div class="form-group">
                    <label class="control-label">Titre</label>
                    <input type="text" class="form-control" name="title" placeholder="<?php echo trans('title'); ?>"
                           value="<?php echo old('title'); ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?> required>
                </div>

                <div class="form-group">
                    <label class="control-label">Slug
                        <small>(<?php echo trans("slug_exp"); ?>)</small>
                    </label>
                    <input type="text" class="form-control" name="slug" placeholder="<?php echo trans("slug"); ?>" value="<?php echo old('slug'); ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
                </div>

                <div class="form-group">
                    <label class="control-label">Ordre</label>
                    <input type="text" class="form-control" name="order" value="0">
                </div>

                <div class="form-group">
                    <label class="control-label">Url de l'icone</label>
                    <input type="text" class="form-control" name="icon_url">
                </div>


                <div class="form-group">
                  <div class="row">
                      <div class="col-sm-6">
                        <label class="control-label">Couleur (Hex)</label>
                        <input type="text" class="form-control" name="hex" value="">
                      </div>
                    </div>
                </div>

                <div class="form-group" style="margin-top: 30px;">
                  <label class="control-label">Lien</label>
                  <input type="text" class="form-control" name="link" value="">
                </div>
            </div>
            <!-- /.box-body -->
            <div class="box-footer">
                <button type="submit" class="btn btn-primary pull-right">Créer le sticker</button>
            </div>
            <!-- /.box-footer -->

            <?php echo form_close(); ?><!-- form end -->
        </div>
        <!-- /.box -->
    </div>
</div>
