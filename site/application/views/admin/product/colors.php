<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="box">
	<div class="box-header with-border">
		<h3 class="box-title">Couleurs</h3>
	</div><!-- /.box-header -->

	<div class="box-body">

		<div class="row">
			<div class="col-sm-12">
				<div class="table-responsive">
					<table class="table table-bordered table-striped" role="grid">
						<thead>
						<tr role="row">
							<th style="width: 150px">Famille</th>
							<th>Couleur</th>
							<th style="width: 150px">Code Hexadecimal</th>
						</tr>
						</thead>
						<tbody>

						<?php foreach ($colors as $color): ?>
							<tr>
								<td><?php echo $color['famille'] ?></td>
								<td>
									<div class="color-pastil" style="display: inline-block; width: 30px; height: 30px; border-radius: 30px; vertical-align: middle; margin-right: 10px; background-color: <?php echo $color['hex code'] ?>"></div>
									<?php echo $color['couleur'] ?>
								</td>
								<td><?php echo $color['hex code'] ?></td>
							</tr>
						<?php endforeach; ?>

						</tbody>
					</table>

				</div>
			</div>
		</div>
	</div><!-- /.box-body -->
</div>
