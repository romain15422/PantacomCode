<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row">
    <div class="col-sm-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Modification d'un sticker</h3>
            </div><!-- /.box-header -->

            <!-- form start -->
            <?php echo form_open('sticker_controller/update_sticker_post'); ?>
            <input type="hidden" name="id" value="<?php echo $sticker->id; ?>">

            <div class="box-body">
                <!-- include message block -->
                <?php $this->load->view('admin/includes/_messages'); ?>

                <div class="form-group">
                    <div><strong>Id :</strong> <?php echo $sticker->id; ?></div>
                </div>


                <div class="form-group">
                    <label class="control-label"><?php echo trans('title'); ?></label>
                    <input type="text" class="form-control" name="title" placeholder="<?php echo trans('title'); ?>"
                           value="<?php echo $sticker->title; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?> required>
                </div>

                <div class="form-group">
                    <label class="control-label"><?php echo trans("slug"); ?>
                        <small>(<?php echo trans("slug_exp"); ?>)</small>
                    </label>
                    <input type="text" class="form-control" name="slug" placeholder="<?php echo trans("slug"); ?>"
                           value="<?php echo $sticker->slug; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
                </div>

                <div class="form-group">
                    <label class="control-label">Ordre</label>
                    <input type="text" class="form-control" name="order" value="<?php echo $sticker->order; ?>">
                </div>

                <div class="form-group">
                    <label class="control-label">Url de l'icone</label>
                    <input type="text" class="form-control" name="icon_url" value="<?php echo $sticker->icon_url; ?>">
                </div>

                <div class="form-group">
                  <div class="row">

                      <div class="col-sm-6">
                        <label class="control-label">Couleur (Hex)</label>
                        <input type="text" class="form-control" name="hex" value="<?php echo $sticker->hex ?>">
                      </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label">Lien</label>
                    <input type="text" class="form-control" name="link" value="<?php echo $sticker->link; ?>">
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
