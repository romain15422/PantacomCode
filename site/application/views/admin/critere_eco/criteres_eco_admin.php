<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="box">
	<div class="box-header with-border">
		<div class="left">
			<h3 class="box-title"><?php echo trans('critere_eco'); ?></h3>
		</div>
		<div class="right">
			<a href="<?php echo admin_url(); ?>add-critere_eco" class="btn btn-success btn-add-new">
				<i class="fa fa-plus"></i>&nbsp;&nbsp;<?php echo trans('add_critere_eco'); ?>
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
							<th width="20"><?php echo trans('id'); ?></th>
							<th><?php echo trans('title'); ?></th>
							<th>Categorie</th>
							<th>Contenue</th>
							<th>badge</th>
							<th>Résumé</th>
							<th class="th-options"><?php echo trans('options'); ?></th>
						</tr>
						</thead>
						<tbody>

						<?php foreach ($criteres_eco as $item): ?>
							<tr>
								<td><?php echo html_escape($item->id); ?></td>
								<td><?php echo html_escape($item->title); ?></td>
								<td>
									<?php foreach($critere_eco_categories as $categorie): ?>
										<?php if($categorie->id == $item->categorie):?>
											<?php echo $categorie->title ?>
										<?php endif; ?>
									<?php endforeach; ?>
								</td>
								<td><?php echo html_escape($item->critere_eco_content);?></td>
								<td>
									<div>
										<img src="<?php echo base_url() . $item->badge; ?>" alt="" style="width: 200px;"/>
									</div>
								</td>
								<td><?php echo html_escape($item->resume);?></td>
								<td>
									<div class="dropdown">
										<button class="btn bg-purple dropdown-toggle btn-select-option"
												type="button"
												data-toggle="dropdown"><?php echo trans('select_option'); ?>
											<span class="caret"></span>
										</button>
										<ul class="dropdown-menu options-dropdown">
											<li>
												<a href="<?php echo admin_url(); ?>update-critere_eco/<?php echo html_escape($item->id); ?>"><i class="fa fa-edit option-icon"></i><?php echo trans('edit'); ?></a>
											</li>
											<li>
												<a href="javascript:void(0)" onclick="delete_item('critere_eco_controller/delete_critere_eco_post','<?php echo $item->id; ?>','<?php echo trans("confirm_critere_eco"); ?>');"><i class="fa fa-trash option-icon"></i><?php echo trans('delete'); ?></a>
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
