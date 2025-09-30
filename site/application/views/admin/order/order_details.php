<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="row">
    <div class="col-sm-12">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title"><?php echo trans("order_details"); ?></h3>
            </div><!-- /.box-header -->

            <div class="box-body">
                <div class="row" style="margin-bottom: 30px;">
                    <div class="col-sm-12 col-md-12 col-lg-6">
                        <h4 class="sec-title"><?php echo trans("order"); ?>#<?php echo $order->order_number; ?></h4>
                        <div class="row row-details">
                            <div class="col-xs-12 col-sm-4 col-right">
                                <strong> <?php echo trans("status"); ?></strong>
                            </div>
                            <div class="col-sm-8">
                                <?php if ($order->status == 1): ?>
                                    <label class="label label-success">Traité</label>
                                <?php else: ?>
                                    <label class="label label-default">En cours</label>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="row row-details">
                            <div class="col-xs-12 col-sm-4 col-right">
                                <strong> <?php echo trans("order_number"); ?></strong>
                            </div>
                            <div class="col-sm-8">
                                <strong class="font-right"><?php echo $order->order_number; ?></strong>
                            </div>
                        </div>

                        <div class="row row-details">
                            <div class="col-xs-12 col-sm-4 col-right">
                                <strong> <?php echo trans("updated"); ?></strong>
                            </div>
                            <div class="col-sm-8">
                                <strong class="font-right"><?php echo date("d/m/Y à h:i", strtotime($order->updated_at)); ?>&nbsp;(<?php echo time_ago($order->updated_at); ?>)</strong>
                            </div>
                        </div>
                        <div class="row row-details">
                            <div class="col-xs-12 col-sm-4 col-right">
                                <strong> <?php echo trans("date"); ?></strong>
                            </div>
                            <div class="col-sm-8">
                                <strong class="font-right"><?php echo date("d/m/Y à h:i", strtotime($order->created_at)); ?>&nbsp;(<?php echo time_ago($order->created_at); ?>)</strong>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-12 col-lg-6">

                      <h4 class="sec-title">Contact</h4>
                      <?php $shipping = get_order_shipping($order->id); ?>
                      <div class="row row-details">
                          <div class="col-xs-12 col-sm-4 col-right">
                              <strong> Société</strong>
                          </div>
                          <div class="col-sm-8">
                              <strong class="font-right"><?php echo $shipping->shipping_company; ?></strong>
                          </div>
                      </div>
                      <div class="row row-details">
                          <div class="col-xs-12 col-sm-4 col-right">
                              <strong> Adresse</strong>
                          </div>
                          <div class="col-sm-8">
                              <strong class="font-right"><?php echo $shipping->shipping_address; ?></strong><br>
                              <strong class="font-right"><?php echo $shipping->shipping_cp; ?> <?php echo $shipping->shipping_city; ?></strong><br>
                              <strong class="font-right"><?php echo $shipping->shipping_country; ?></strong>
                          </div>
                      </div>
                      <div class="row row-details">
                          <div class="col-xs-12 col-sm-4 col-right">
                              <strong> Nom</strong>
                          </div>
                          <div class="col-sm-8">
                              <strong class="font-right"><?php echo $shipping->shipping_last_name; ?> <?php echo $shipping->shipping_first_name; ?></strong>
                          </div>
                      </div>
                      <div class="row row-details">
                          <div class="col-xs-12 col-sm-4 col-right">
                              <strong> <?php echo trans("email"); ?></strong>
                          </div>
                          <div class="col-sm-8">
                              <strong class="font-right"><?php echo $shipping->shipping_email; ?></strong>
                          </div>
                      </div>
                      <div class="row row-details">
                          <div class="col-xs-12 col-sm-4 col-right">
                              <strong> <?php echo trans("phone_number"); ?></strong>
                          </div>
                          <div class="col-sm-8">
                              <strong class="font-right"><?php echo $shipping->shipping_phone_number; ?></strong>
                          </div>
                      </div>


                    </div>
                </div>


            </div><!-- /.box-body -->
        </div>
    </div>
    <div class="col-sm-12">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title"><?php echo trans("products"); ?></h3>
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
                        <div class="table-responsive" id="t_product">
                            <table class="table table-bordered table-striped" role="grid">
                                <thead>
                                <tr role="row">
                                    <th><?php echo trans('product'); ?></th>
                                    <th><?php echo trans('unit_price'); ?></th>
                                    <th><?php echo trans('quantity'); ?></th>
                                    <th><?php echo trans('total'); ?></th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $is_order_has_physical_product = false; ?>
                                <?php foreach ($order_products as $item):
                                    if ($item->product_type == 'physical') {
                                        $is_order_has_physical_product = true;
                                    } ?>
                                    <tr>

                                        <td>
                                            <div class="img-table" style="height: 67px;">
                                                <a href="<?php echo base_url() . $item->product_slug; ?>" target="_blank">
                                                    <img src="<?php echo get_product_image($item->product_id, 'image_small'); ?>" data-src="" alt="" class="lazyload img-responsive post-image"/>
                                                </a>
                                            </div>
                                            <p>
                                                <?php if ($item->product_type == 'digital'): ?>
                                                    <label class="label bg-black"><i class="icon-cloud-download"></i><?php echo trans("instant_download"); ?></label>
                                                <?php endif; ?>
                                            </p>
                                            <a href="<?php echo base_url() . $item->product_slug; ?>" target="_blank" class="table-product-title">
                                                <?php echo html_escape($item->product_title); ?>
                                            </a>
                                            <p>
                                                <span><?php echo trans("by"); ?></span>
                                                <?php $seller = get_user($item->seller_id); ?>
                                                <?php if (!empty($seller)): ?>
                                                    <a href="<?php echo base_url(); ?>profile/<?php echo $seller->slug; ?>" target="_blank" class="table-product-title">
                                                        <strong><?php echo html_escape($seller->username); ?></strong>
                                                    </a>
                                                <?php endif; ?>
                                            </p>
                                        </td>
                                        <td><?php echo print_price($item->product_unit_price, $item->product_currency); ?></td>
                                        <td><?php echo $item->product_quantity; ?></td>
                                        <td><?php echo print_price($item->product_total_price, $item->product_currency); ?></td>

                                    </tr>

                                <?php endforeach; ?>

                                </tbody>
                            </table>

                            <?php if (empty($order_products)): ?>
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
    </div>
    <div class="col-sm-12">
        <div class="box-payment-total">
            <div class="row row-details">
                <div class="col-xs-12 col-sm-6 col-right">
                    <strong> <?php echo trans("total"); ?></strong>
                </div>
                <div class="col-sm-6">
                    <strong class="font-right"><?php echo print_price($order->price_total, $order->price_currency); ?></strong>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .sec-title {
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
        font-weight: 600;
    }

    .font-right {
        font-weight: 600;
        margin-left: 5px;
    }

    .font-right a {
        color: #55606e;
    }

    .row-details {
        margin-bottom: 10px;
    }

    .col-right {
        max-width: 240px;
    }

    .label {
        font-size: 12px !important;
    }

    .box-payment-total {
        width: 400px;
        max-width: 100%;
        float: right;
        background-color: #fff;
        padding: 30px;
    }

    @media (max-width: 768px) {
        .col-right {
            width: 100%;
            max-width: none;
        }

        .col-sm-8 strong {
            margin-left: 0;
        }
    }
</style>
