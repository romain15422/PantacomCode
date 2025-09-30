<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('email/_header', ['title' => trans("you_have_new_order")]); ?>
    <!-- START CENTERED WHITE CONTAINER -->
    <table role="presentation" class="main">
        <!-- START MAIN CONTENT AREA -->
        <?php if (!empty($order)): ?>
            <tr>
                <td class="wrapper">
                    <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                        <tr>
                            <td>
                                <h1 style="text-decoration: none; font-size: 24px;line-height: 28px;font-weight: bold"><?php echo trans("you_have_new_order"); ?></h1>
                                <div class="mailcontent" style="line-height: 26px;font-size: 14px;">
                                    <h2 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;">Information sur la demande de devis</h2>
                                    <p style="color: #555;">
                                        Demande de devis:&nbsp;#<?php echo $order->order_number; ?><br>
                                        Date:&nbsp;<?php echo date("d/m/Y", strtotime($order->created_at)); ?><br>
                                    </p>
                                </div>
                                <?php $shipping = get_order_shipping($order->id);
                                if (!empty($shipping)):?>
                                  <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="margin-top: 30px;">
                										<tr>
                											<td>
                												<h3 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;">Société</h3>
                												<p style="color: #555; padding-right: 10px;">
                													Dénomination:&nbsp;<?php echo $shipping->shipping_company; ?><br>
                													Adresse:&nbsp;<?php echo $shipping->shipping_address; ?><br>
                													Code Postal:&nbsp;<?php echo $shipping->shipping_cp; ?><br>
                													Ville:&nbsp;<?php echo $shipping->shipping_city; ?><br>
                													Pays:&nbsp;<?php echo $shipping->shipping_country; ?><br>
                												</p>
                											</td>
                											<td>
                												<h3 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;">Coordonnées</h3>
                												<p style="color: #555; padding-right: 10px;">
                													Nom:&nbsp;<?php echo $shipping->shipping_last_name; ?><br>
                													Prénom:&nbsp;<?php echo $shipping->shipping_first_name; ?><br>
                													Email:&nbsp;<?php echo $shipping->shipping_email; ?><br>
                													Téléphone:&nbsp;<?php echo $shipping->shipping_phone_number; ?><br>
                												</p>
                											</td>
                										</tr>
                									</table>
                                <?php endif; ?>

                                <h3 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;border-bottom: 1px solid #d1d1d1;padding-bottom: 5px; margin-top: 30px;"><?php echo trans("products"); ?></h3>
                                <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="text-align: left" class="table-products">
                                    <tr>
                                        <th style=""><?php echo trans("product"); ?></th>
                                        <th style=""><?php echo trans("unit_price"); ?></th>
                                        <th><?php echo trans("quantity"); ?></th>
                                        <th><?php echo trans("price"); ?></th>
                                    </tr>
                                    <?php foreach ($order_products as $item): ?>
                                        <tr>
                                            <td><?php echo $item->product_title; ?></td>
                                            <td><?php echo print_price($item->product_unit_price, $item->product_currency); ?></td>
                                            <td><?php echo $item->product_quantity; ?></td>
                                            <td><?php echo print_price($item->product_total_price, $item->product_currency); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </table>
                                <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="text-align: right;margin-top: 20px;">
                                  <tr>
                                    <td style="width: 70%"><?php echo trans("total"); ?></td>
                                    <td style="width: 30%;padding-right: 15px;font-weight: 600;"><?php echo print_price($order->price_total, $order->price_currency); ?></td>
                                  </tr>
                                </table>

                                <?php /*<p style='text-align: center;margin-top: 40px;'>
                                    <a href="<?php echo lang_base_url() . '/admin/order-details/' . $order->id; ?>" style='font-size: 14px;text-decoration: none;padding: 14px 40px;background-color: #09b1ba;color: #ffffff !important; border-radius: 3px;'>
                                        <?php echo trans("see_order_details"); ?>
                                    </a>
                                </p> */ ?>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        <?php endif; ?>
        <!-- END MAIN CONTENT AREA -->
    </table>
<?php $this->load->view('email/_footer'); ?>
