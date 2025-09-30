<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="box">
	<div class="box-header with-border">
		<div class="left">
			<h3 class="box-title">Fournisseurs</h3>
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
					<table class="table table-bordered table-striped dataTable" id="cs_datatable_lang" role="grid"
						   aria-describedby="example1_info">
						<thead>
						<tr role="row">
							<th width="20"><?php echo trans('id'); ?></th>
							<th>Nom</th>
							<th>url</th>
							<th>url produits</th>
							<th class="th-options"><?php echo trans('options'); ?></th>
						</tr>
						</thead>
						<tbody>
						<?php foreach ($fournisseurs as $item): ?>
							<tr>
								<td><?php echo html_escape($item->fournisseur_id); ?></td>
								<td><?php echo html_escape($item->name); ?></td>
								<td><a href="<?php echo $item->url; ?>"><?php echo $item->url; ?></td>
								<td><a href="<?php echo $item->products_url; ?>"><?php echo $item->products_url; ?></td>
								<td>
									<button class="btn bg-purple dropdown-toggle btn-select-option" type="button" >
										<a href="<?php echo admin_url(); ?>update-fournisseur/<?php echo html_escape($item->fournisseur_id); ?>"><i class="fa fa-edit option-icon"></i><?php echo trans('edit'); ?></a>
									</button>
								</td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div><!-- /.box-body -->
	<a class="btn-generate-landing" href="<?php echo base_url(); ?>admin/generate_fournisseur">Générer les fournisseurs</a>
</div>
