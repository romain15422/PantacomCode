<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="box">
	<div class="box-header with-border">
			<h3 class="box-title">Migration</h3>
	</div>

	<div class="box-body">
		<div class="row">
			<!-- include message block -->
			<div class="col-sm-12">
				<?php $this->load->view('admin/includes/_messages'); ?>
			</div>
		</div>
		<div class="row">
			<div class="col-sm-12">
				<?php echo form_open('admin_controller/migration_post'); ?>
					<button class="btn btn-success btn-add-new">Migrer de Dev vers Preprod</button>
				<?php echo form_close(); ?><!-- form end -->
			</div>
		</div>

		<div class="row">
			<div class="col-sm-12">
				Result : <?php echo $result ?>
			</div>
		</div>

	</div><!-- /.box-body -->
</div>
