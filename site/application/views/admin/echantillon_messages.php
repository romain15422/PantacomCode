<div class="box">
    <div class="box-header with-border">
        <div class="left">
            <h3 class="box-title">Demande d'échantillon</h3>
        </div>
    </div><!-- /.box-header -->

    <!-- include message block -->
    <div class="col-sm-12">
        <?php $this->load->view('admin/includes/_messages'); ?>
    </div>

    <div class="box-body">
        <div class="row">
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped dataTable" id="cs_datatable" role="grid"
                           aria-describedby="example1_info">
                        <thead>
                        <tr role="row">
                            <th width="20"><?php echo trans('id'); ?></th>
                            <th>Société</th>
                            <th><?php echo trans('name'); ?></th>
                            <th>Contact</th>
                            <th>Adresse</th>
                            <th><?php echo trans('message'); ?></th>
                            <th>référence du produit</th>
                            <th>created_at</th>
                            <th class="max-width-120"><?php echo trans('options'); ?></th>
                        </tr>
                        </thead>
                        <tbody>

                        <?php foreach ($echantillons as $item): ?>
                            <tr>
                                <td><?php echo html_escape($item->id); ?></td>
                                <td><?php echo html_escape($item->societe); ?></td>
                                <td><?php echo html_escape($item->name) . ' '.html_escape($item->prenom); ?></td>
                                <td><?php echo html_escape($item->mail); ?><br /><?php echo html_escape($item->phone); ?></td>
                                <td><?php echo html_escape($item->adresse); ?><br /><?php echo html_escape($item->code_postal); ?> <?php echo html_escape($item->ville); ?><br /><?php echo html_escape($item->pays); ?></td>
                                <td class="break-word"><br /><?php echo html_escape($item->comment); ?></td>
                                <td><?php echo html_escape($item->x_studio_rfrence_web); ?></td>
                                <td><?php echo html_escape($item->created_at); ?></td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn bg-purple dropdown-toggle btn-select-option"
                                                type="button"
                                                data-toggle="dropdown"><?php echo trans('select_option'); ?>
                                            <span class="caret"></span>
                                        </button>
                                        <ul class="dropdown-menu options-dropdown">
                                            <li>
                                                <a href="javascript:void(0)" onclick="delete_item('admin_controller/delete_echantillon_message_post','<?php echo $item->id; ?>','<?php echo trans("confirm_message"); ?>');"><i class="fa fa-trash option-icon"></i><?php echo trans('delete'); ?></a>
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