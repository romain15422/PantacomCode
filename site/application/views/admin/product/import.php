<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="box">
	<div class="box-header with-border">
		<h3 class="box-title">Importation</h3>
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
				<?php /*
				<a href="/admin/import-categories" class="btn btn-success btn-add-new">
					<i class="fa fa-plus"></i>&nbsp;&nbsp;Mise à jour des Catégories
				</a>

				<button class="btn btn-success btn-add-new" id="import-products-trigger">Synchroniser les fichiers Excel avec la BDD</button>
					*/	?>
				<br /><br />
				<a href="/admin/clear-cache" class="btn btn-success btn-add-new">Effacer le cache</a>

			</div>
		</div>


		<div class="row">
			<div class="col-sm-12">
				<div id="import-products-result"></div>
			</div>
		</div>

	</div><!-- /.box-body -->
</div>
