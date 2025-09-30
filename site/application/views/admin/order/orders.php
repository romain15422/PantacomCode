<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="box">
    <div class="box-header with-border">
        <h3 class="box-title"><?php echo $title; ?></h3>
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
                    <table class="table table-bordered table-striped" role="grid">
                        <?php $this->load->view('admin/order/_filter_orders'); ?>
                        <thead>
                        <tr role="row">
                            <th><?php echo trans('order'); ?></th>
                            <th><?php echo trans('buyer'); ?></th>
                            <th><?php echo trans('total'); ?></th>
                            <th>Statut</th>
                            <th><?php echo trans('updated'); ?></th>
                            <th><?php echo trans('date'); ?></th>
                            <th class="max-width-120"><?php echo trans('options'); ?></th>
                        </tr>
                        </thead>
                        <tbody>

                        <?php foreach ($orders as $item): ?>
                            <tr>
                                <td class="order-number-table">
                                    <a href="<?php echo admin_url(); ?>order-details/<?php echo html_escape($item->id); ?>" class="table-link">
                                        #<?php echo html_escape($item->order_number); ?>
                                    </a>
                                </td>
                                <td>
                                    <div class="table-orders-user">
                                        <img src="<?php echo get_user_avatar(null); ?>" alt="buyer" class="img-responsive" style="height: 50px;">
                                        <?php $shipping = get_order_shipping($item->id);
                                        if (!empty($shipping)): ?>
                                            <span><?php echo $shipping->shipping_first_name . " " . $shipping->shipping_last_name; ?></span>
                                        <?php endif; ?>
                                        <label class="label bg-olive" style="position: absolute;top: 0; left: 0;"><?php echo trans("guest"); ?></label>
                                    </div>
                                </td>
                                <td><strong><?php echo print_price($item->price_total, $item->price_currency); ?></strong></td>
                                <td>
                                    <?php if ($item->status == 1): ?>
                                        <label class="label label-success">Traité</label>
                                    <?php else: ?>
                                        <label class="label label-default">En cours</label>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo time_ago($item->updated_at); ?></td>
                                <td> <?php echo date("d/m/Y à h:i", strtotime($item->created_at)); ?></td>
                                <td>
                                    <?php echo form_open_multipart('order_admin_controller/order_options_post'); ?>
                                    <input type="hidden" name="id" value="<?php echo $item->id; ?>">
                                    <div class="dropdown">
                                        <button class="btn bg-purple dropdown-toggle btn-select-option"
                                                type="button"
                                                data-toggle="dropdown"><?php echo trans('select_option'); ?>
                                            <span class="caret"></span>
                                        </button>
                                        <ul class="dropdown-menu options-dropdown" style="min-width: 190px;">
                                            <li>
                                                <a href="<?php echo admin_url(); ?>order-details/<?php echo html_escape($item->id); ?>"><i class="fa fa-info option-icon"></i><?php echo trans('view_details'); ?></a>
                                            </li>
                                            <li>
                                                <?php if ($item->status == 0): ?>
                                                    <button type="submit" name="option" value="payment_received" class="btn-list-button">
                                                        <i class="fa fa-check option-icon"></i>Traité
                                                    </button>
                                                <?php endif; ?>
                                            </li>
                                            <li>
                                                <a href="javascript:void(0)" onclick="delete_item('order_admin_controller/delete_order_post','<?php echo $item->id; ?>','<?php echo trans("confirm_delete"); ?>');"><i class="fa fa-trash option-icon"></i><?php echo trans('delete'); ?></a>
                                            </li>
                                        </ul>
                                    </div>
                                    <?php echo form_close(); ?><!-- form end -->
                                </td>
                            </tr>

                        <?php endforeach; ?>

                        </tbody>
                    </table>

                    <?php if (empty($orders)): ?>
                        <p class="text-center">
                            <?php echo trans("no_records_found"); ?>
                        </p>
                    <?php endif; ?>
                    <div class="col-sm-12 table-ft">
                        <div class="row">
                            <div class="pull-right">
                                <?php echo $this->pagination->create_links(); ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div><!-- /.box-body -->
</div>
