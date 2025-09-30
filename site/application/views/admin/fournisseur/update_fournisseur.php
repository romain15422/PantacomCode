<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row">
    <div class="col-sm-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Update Fournisseur</h3>
            </div><!-- /.box-header -->

            <!-- form start -->
            <?php echo form_open_multipart('product_controller/update_fournisseur_post/'.$fournisseur->fournisseur_id); ?>

            <div class="box-body">
                <!-- include message block -->
                <?php $this->load->view('admin/includes/_messages'); ?>
                <div class="form-group">
                  <div class="row">
                      <div class="col-sm-6">
                        <label class="control-label">name</label>
                        <input type="text"  class="form-control" name="name" value="<?php echo $fournisseur->name; ?>" required>
                      </div>
                    </div>
                </div>
                <div class="form-group">
                  <div class="row">
                      <div class="col-sm-6">
                        <label class="control-label">url</label>
                        <input type="text" class="form-control" name="url" value="<?php echo $fournisseur->url ?>">
                      </div>
                    </div>
                </div>
                <div class="form-group">
                  <div class="row">
                      <div class="col-sm-6">
                        <label class="control-label">products_url</label>
                        <input type="text" class="form-control" name="products_url" value="<?php echo $fournisseur->products_url ?>">
                      </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="control-label">Title Tag</label>
                    <input type="text" class="form-control" name="title" placeholder="<?php echo trans('title'); ?>" value="<?php echo $fournisseur->title; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
                </div>

                <div class="form-group">
                    <label class="control-label"><?php echo trans("description"); ?> (<?php echo trans('meta_tag'); ?>)</label>
                    <input type="text" class="form-control" name="description"
                           placeholder="<?php echo trans("description"); ?> (<?php echo trans('meta_tag'); ?>)" value="<?php echo $fournisseur->description; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
                </div>

                <div class="form-group">
                    <label class="control-label"><?php echo trans('keywords'); ?> (<?php echo trans('meta_tag'); ?>)</label>
                    <input type="text" class="form-control" name="keywords"
                           placeholder="<?php echo trans('keywords'); ?> (<?php echo trans('meta_tag'); ?>)" value="<?php echo $fournisseur->keywords; ?>" <?php echo ($rtl == true) ? 'dir="rtl"' : ''; ?>>
                </div>

                <div class="form-group">
                  <div class="row">
                      <div class="col-sm-6">
                        <label class="control-label">Cluster</label>
                        <input type="text" class="form-control" name="cluster" value="<?php echo $fournisseur->cluster ?>" required>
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
                    <textarea id="ckEditor" class="form-control" name="fournisseur_content" placeholder="Content"><?php echo $fournisseur->fournisseur_content; ?></textarea>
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