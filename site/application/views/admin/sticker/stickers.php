<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="box">
	<div class="box-header with-border">
		<div class="left">
			<h3 class="box-title">Stickers</h3>
		</div>
		<div class="right">
			<a href="<?php echo admin_url(); ?>add-sticker" class="btn btn-success btn-add-new">
				<i class="fa fa-plus"></i>&nbsp;&nbsp;<?php echo trans('add_sticker'); ?>
			</a>
		</div>
	</div><!-- /.box-header -->

	<div class="box-body">
		<div class="row">
			<!-- include message block -->
			<div class="col-sm-12">
				<?php $this->load->view('admin/includes/_messages'); ?>
			</div>
		</div>
		<div class="row">
			<div class="col-sm-12">
				<div class="table-responsive">
					<table class="table table-bordered table-striped dataTable" id="cs_datatable" role="grid" aria-describedby="example1_info">
						<thead>
						<tr role="row">
							<th width="20">Ordre</th>
							<th><?php echo trans('title'); ?></th>
							<th>Couleur</th>
							<th><?php echo trans('date'); ?></th>
							<th class="th-options"><?php echo trans('options'); ?></th>
						</tr>
						</thead>
						<tbody>

						<?php foreach ($stickers as $item): ?>
							<tr>
								<td><?php echo html_escape($item->order); ?></td>
								<td><?php echo html_escape($item->title); ?></td>
								</td>
								<td><span style="background-color: <?php echo $item->hex; ?>"><?php echo $item->hex; ?></span></td>

								<td><?php echo $item->created_at; ?></td>
								<td>
									<div class="dropdown">
										<button class="btn bg-purple dropdown-toggle btn-select-option"
												type="button"
												data-toggle="dropdown"><?php echo trans('select_option'); ?>
											<span class="caret"></span>
										</button>
										<ul class="dropdown-menu options-dropdown">
											<li>
												<a href="<?php echo admin_url(); ?>update-sticker/<?php echo html_escape($item->id); ?>"><i class="fa fa-edit option-icon"></i><?php echo trans('edit'); ?></a>
											</li>
											<li>
												<a href="javascript:void(0)" onclick="delete_item('sticker_controller/delete_sticker_post','<?php echo $item->id; ?>','<?php echo trans("confirm_sticker"); ?>');"><i class="fa fa-trash option-icon"></i><?php echo trans('delete'); ?></a>
											</li>
										</ul>
									</div>
								</td>
							</tr>
						<?php endforeach; ?>

						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div><!-- /.box-body -->
</div>
