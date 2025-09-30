
<div class="row">
    <div class="col-md-12">
		<div class="box">
			<div class="box-header with-border">
				<div class="left">
					<h3 class="box-title"><?php echo trans('marquages'); ?></h3>
				</div>
				<div class="right">
					<a href="<?php echo admin_url(); ?>add-marquage" class="btn btn-success btn-add-new">
						<i class="fa fa-plus"></i>&nbsp;&nbsp;<?php echo trans('add_marquage'); ?>
					</a>
				</div>
			</div><!-- /.box-header -->
			<div class="row">
				<!-- include message block -->
				<div class="col-sm-12">
					<?php $this->load->view('admin/includes/_messages'); ?>
				</div>
			</div>
			<div class="box-body">
				<div class="row">
					<div class="col-sm-12">
						<div class="overflow-scroll-table">
							<table class="table table-bordered table-striped dataTable" id="cs_datatable_lang" role="grid"
								aria-describedby="example1_info">
								<thead>
									<tr role="row">
										<th width="20"><?php echo trans('id'); ?></th>
										<th><?php echo trans('title'); ?></th>
										<th><?php echo trans('slug'); ?></th>
										<th><?php echo trans('title'); ?> (<?php echo trans('meta_tag'); ?>)</th>
										<th><?php echo trans('banniere_title'); ?></th>
										<th><?php echo trans('description'); ?> (<?php echo trans('meta_tag'); ?>)</th>
										<th><?php echo trans('content'); ?></th>
										<th><?php echo trans('icone'); ?></th>
										<th><?php echo trans('badge'); ?></th>
										<th><?php echo trans('description_tile'); ?></th>
										<th><?php echo trans('video'); ?></th>
										<th><?php echo trans('atout'); ?></th>
										<th><?php echo trans('contrainte'); ?></th>
										<th><?php echo trans('produit_adapte'); ?></th>
										<th><?php echo trans('icone_produit_adapte'); ?></th>
										<th class="th-options"><?php echo trans('options'); ?></th>
									</tr>
								</thead>
								<tbody>
									<?php foreach ($marquages as $item): ?>
										<tr class="tr-marquages">
											<td><div><?php echo html_escape($item->id); ?></div></td>
											<td><div><?php echo html_escape($item->title); ?></div></td>
											<td><div><?php echo html_escape($item->slug); ?></div></td>
											<td><div><?php echo html_escape($item->title_tag); ?></div></td>
											<td><div>
												<img src="<?php echo base_url() . $item->banniere_title; ?>" alt="" style="width: 200px;"/>
											</div></td>
											<td><div><?php echo html_escape($item->description); ?></div></td>
											<td><div><?php echo html_escape($item->marquage_content); ?></div></td>
											<td><div>
												<img src="<?php echo base_url() . $item->icone; ?>" alt="" style="width: 200px;"/>
											</div></td>
											<td><div>
												<img src="<?php echo base_url() . $item->badge; ?>" alt="" style="width: 200px;"/>
											</div></td>
											<td><div><?php echo html_escape($item->description_tile); ?></div></td>
											<td><div><?php echo html_escape($item->video); ?></div></td>
											<td><div><?php echo html_escape($item->atout); ?></div></td>
											<td><div><?php echo html_escape($item->contrainte); ?></div></td>
											<td><div><?php echo html_escape($item->produit_adapte); ?></div></td>
											<td><div>
												<img src="<?php echo base_url() . $item->icone_produit_adapte; ?>" alt="" style="width: 200px;"/>
											</div></td>
											<td><div>
												<div class="dropdown">
													<button class="btn bg-purple dropdown-toggle btn-select-option"
															type="button"
															data-toggle="dropdown"><?php echo trans('select_option'); ?>
														<span class="caret"></span>
													</button>
													<ul class="dropdown-menu options-dropdown">
														<li>
															<a href="<?php echo admin_url(); ?>update-marquage/<?php echo html_escape($item->id); ?>"><i class="fa fa-edit option-icon"></i><?php echo trans('edit'); ?></a>
														</li>
														<li>
															<a href="javascript:void(0)" onclick="delete_item('marquage_controller/delete_marquage_post','<?php echo $item->id; ?>','<?php echo trans('confirm_marquage'); ?>');"><i class="fa fa-trash option-icon"></i><?php echo trans('delete'); ?></a>
														</li>
													</ul>
												</div>
											</div></td>
										</tr>
									<?php endforeach; ?>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div><!-- /.box-body -->
		</div>
	</div>
</div>
<script>
	$(document).ready(function(){
		var table = $('#cs_datatable_lang').DataTable({
            dom: 'l<"#table_dropdown">frtip',
            "order": [[0, "desc"]],
            "aLengthMenu": [[15, 30, 60, 100], [15, 30, 60, 100, "All"]]
        });
        //insert a label
        $('<label class="table-label"><label/>').text('Language').appendTo('#table_dropdown');

        //insert the select and some options
        $select = $('<select class="form-control input-sm"><select/>').appendTo('#table_dropdown');

        $('<option/>').val('').text('Tout').appendTo($select);
                $('<option/>').val('Français').text('Français').appendTo($select);
        
        table.column(2).search('').draw();

        $("#table_dropdown select").change(function () {
            table.column(2).search($(this).val()).draw();
        });
	});
</script>
