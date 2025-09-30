<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="box">
	<div class="box-header with-border">
		<div class="left">
			<h3 class="box-title"><?php echo trans('landings'); ?></h3>
		</div>
		<div class="right">
			<a href="<?php echo admin_url(); ?>add-landing" class="btn btn-success btn-add-new">
				<i class="fa fa-plus"></i>&nbsp;&nbsp;<?php echo trans('add_landing'); ?>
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
					<table class="table table-bordered table-striped dataTable" id="cs_datatable_lang" role="grid"
						   aria-describedby="example1_info">
						<thead>
						<tr role="row">
							<th width="20"><?php echo trans('id'); ?></th>
							<th width="20">Ordre</th>
							<th><?php echo trans('title'); ?></th>
							<th>url</th>
							<th><?php echo trans('location'); ?></th>
							<th><?php echo trans('visibility'); ?></th>
							<th><?php echo trans('date'); ?></th>
							<th class="th-options"><?php echo trans('options'); ?></th>
						</tr>
						</thead>
						<tbody>

						<?php foreach ($landings as $item): ?>
							<tr>
								<td><?php echo html_escape($item->id); ?></td>
								<td><?php echo html_escape($item->landing_order); ?></td>
								<td><?php echo html_escape($item->title); ?></td>
								<td><a href="<?php echo base_url() . 'lp/' . $item->cluster ?>/<?php echo $item->slug ?>"><?php echo base_url() . 'lp/' . $item->cluster ?>/<?php echo $item->slug ?></a>
								</td>
								<td>
									<?php echo trans("footer_" . $item->location); ?>
								</td>
								<td>
									<?php if ($item->visibility == 1): ?>
										<label class="label label-success"><i class="fa fa-eye"></i></label>
									<?php else: ?>
										<label class="label label-danger"><i class="fa fa-eye"></i></label>
									<?php endif; ?>
								</td>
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
												<a href="<?php echo admin_url(); ?>update-landing/<?php echo html_escape($item->id); ?>"><i class="fa fa-edit option-icon"></i><?php echo trans('edit'); ?></a>
											</li>
											<li>
												<a href="javascript:void(0)" onclick="delete_item('landing_controller/delete_landing_post','<?php echo $item->id; ?>','<?php echo trans("confirm_landing"); ?>');"><i class="fa fa-trash option-icon"></i><?php echo trans('delete'); ?></a>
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
	<button class="btn-generate-landing" >Générer les landings</button>
	<div id="generationModal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); z-index: 9999; text-align: center; font-weight: 600">
		<div style="display: inline-block; background-color: white; padding: 20px; margin-top: 15%; border-radius: 8px;">
			<p>Le processus de génération des landings est lancé, <span style="font-weight: 800">veuillez ne pas fermer cet onglet</span> jusqu'au reload de la page et donc à la disparition de cette alerte.</p>
			<p>Vous pouvez suivre l'avancement de la génération des landings en ouvrant la console de l'outil de développeur de votre navigateur (F12, console).</p>
		</div>
	</div>
</div>

<script>
	$(document).ready(function() {
		$('.btn-generate-landing').on('click', function() {
			var confirmation = confirm("Avez-vous bien lancé le script 'process_product' en mode 'all' au préalable ?");
			if (confirmation) {
				$('#generationModal').show();
				var startTime = new Date().getTime();
				var data = {};
				data[csfr_token_name] = $.cookie(csfr_cookie_name);
				$.ajax({
					url: base_url + 'admin/landings/generate_landings',
					method: 'POST',
					data: data,
					success: function(response) {
						var endTime = new Date().getTime();
						var executionTime = (endTime - startTime) / 1000;
						console.log("Première fonction exécutée avec succès en " + executionTime + " secondes");
						console.log("Réponse de generate_landings : ", response);

						setTimeout(function() {
							startTime = new Date().getTime();
							data[csfr_token_name] = $.cookie(csfr_cookie_name);
							$.ajax({
								url: base_url + 'admin/landings/add_products_to_landing',
								method: 'POST',
								data: data,
								success: function(response) {
									endTime = new Date().getTime();
									executionTime = (endTime - startTime) / 1000;
									console.log("Deuxième fonction exécutée avec succès en " + executionTime + " secondes");
									console.log("Réponse de add_products_to_landing : ", response);

									setTimeout(function() {
										startTime = new Date().getTime();
										data[csfr_token_name] = $.cookie(csfr_cookie_name);
										$.ajax({
											url: base_url + 'admin/landings/update_landings_categories',
											method: 'POST',
											data: data,
											success: function(response) {
												endTime = new Date().getTime();
												executionTime = (endTime - startTime) / 1000;
												console.log("Troisième fonction exécutée avec succès en " + executionTime + " secondes");
												console.log("Réponse de update_landings_categories : ", response);
												setTimeout(function() {
													location.reload();
												}, 5000);
											},
											error: function() {
												console.error('Erreur lors de update_landings_categories');
											}
										});
									}, 1000);
								},
								error: function() {
									console.error('Erreur lors de add_products_to_landing');
								}
							});
						}, 1000);
					},
					error: function() {
						console.error('Erreur lors de generate_landings');
					}
				});
			}
			else {
				console.log('Action annulée par l\'utilisateur.');
			}
		});
	});
</script>
