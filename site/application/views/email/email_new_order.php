<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('email/_header', ['title' => trans("email_text_thank_for_order")]); ?>
	<!-- START CENTERED WHITE CONTAINER -->
	<table role="presentation" class="main">
		<!-- START MAIN CONTENT AREA -->
		<?php if (!empty($order)): ?>
			<tr>
				<td class="wrapper">
					<table role="presentation" border="0" cellpadding="0" cellspacing="0">
						<tr>
							<td>
								<h1 style="text-decoration: none; font-size: 24px;line-height: 28px;font-weight: bold"><?php echo trans("email_text_thank_for_order"); ?></h1>
								<div class="mailcontent" style="line-height: 26px;font-size: 14px;">
									<p style='text-align: left;color: #555;'>
										<?php echo trans("email_text_new_order"); ?>
									</p><br>
									<h2 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;"><?php echo trans("order_information"); ?></h2>
									Date:&nbsp;<?php echo date("d/m/Y", strtotime($order->created_at)); ?><br>
									<?php /* <p style="color: #555;">
										<?php echo trans("order"); ?>:&nbsp;#<?php echo $order->order_number; ?><br>
										<?php echo trans("payment_status"); ?>:&nbsp;<?php echo trans($order->payment_status); ?><br>
										<?php echo trans("payment_method"); ?>:&nbsp;<?php
										if ($order->payment_method == "Bank Transfer") {
											echo trans("bank_transfer");
										} elseif ($order->payment_method == "Cash On Delivery") {
											echo trans("cash_on_delivery");
										} else {
											echo $order->payment_method;
										} ?>
										<br>

									</p>
									*/ ?>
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
												<h3 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;">Vos coordonnées</h3>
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

							</td>
						</tr>
					</table>
				</td>
			</tr>
		<?php endif; ?>
		<!-- END MAIN CONTENT AREA -->
	</table>
<?php $this->load->view('email/_footer'); ?>
