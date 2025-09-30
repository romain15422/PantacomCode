<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('email/_header', ['title' => 'pantacom vous remercie pour votre demande de devis !']); ?>
	<!-- START CENTERED WHITE CONTAINER -->
	<table role="presentation" class="main">
		<!-- START MAIN CONTENT AREA -->
		<?php if (!empty($order)): ?>
			<tr>
				<td class="wrapper">
					<table role="presentation" border="0" cellpadding="0" cellspacing="0">
						<tr>
							<td>
								<h1 style="text-decoration: none; font-size: 24px;line-height: 28px;font-weight: bold">pantacom vous remercie pour votre demande de devis !</h1>
								<div class="mailcontent" style="line-height: 26px;font-size: 14px;">
									<p style='text-align: left;color: #555;'>
										Votre demande de devis nous est bien parvenue. Un conseiller va prendre contact avec vous. Voici ci-dessous le récapitulatif de votre demande :
									</p><br>
									<h2 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;">Informations sur votre demande de devis</h2>
									Demande de devis : #<?php echo $order->order_number ?><br>
									Date:&nbsp;<?php echo date("d/m/Y"); ?> à <?php echo date("H:i"); ?><br>
								</div>

								<?php $shipping = get_order_shipping($order->id);
								if (!empty($shipping)):?>
									<table role="presentation" border="0" cellpadding="0" cellspacing="0" style="margin-top: 30px;">
										<tr>
											<td>
												<h3 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;">Coordonnées de la Société :</h3>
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
													<?php echo $shipping->shipping_genre == "m" ? "Monsieur" : "Madame"; ?><br>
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
										<th style="">Référence</th>
										<th style=""><?php echo trans("product"); ?></th>
										<th style=""><?php echo trans("unit_price"); ?></th>
										<th><?php echo trans("quantity"); ?></th>
										<th><?php echo trans("price"); ?></th>
									</tr>
									<?php foreach ($order_products as $item): ?>
										<?php $product = get_available_product($item->product_id); ?>
										<tr>
											<td><?php echo $product->x_studio_rfrence_web; ?></td>
											<a href="https://pantacom.fr/<?php echo $product->slug; ?>" target="_blank"><?php echo $item->product_title; ?></a>
											<div style="display: flex;justify-content: left;flex-flow: column nowrap;">
											<?php if(!empty($item->product_coloris)): ?><br />Coloris : <?php echo $item->product_coloris ?><?php endif ?>
											<?php if(!empty($item->product_encre)): ?><br />Encre : <?php echo $item->product_encre ?><?php endif ?></td>
											<?php if(!empty($item->product_taille)): ?><br />Taille : <?php echo $item->product_taille ?><?php endif ?></td>
											<?php if(!empty($item->product_capacitegb)): ?><br />Capacité GB : <?php echo $item->product_capacitegb ?><?php endif ?></td>
											</div>
											<td><?php echo (int)$item->product_unit_price === 0 ? 'sur devis' : '<div style="font-size: 10px">à partir de </div><div>' . print_price($item->product_unit_price, $item->product_currency) . '</div>'; ?></td>
											<td><?php echo $item->product_quantity; ?></td>
											<td><?php echo (int)$item->product_unit_price === 0 ? 'sur devis' : '<div style="font-size: 10px">à partir de </div><div>' . print_price($item->product_total_price, $item->product_currency) . '</div>'; ?></td>
										</tr>
									<?php endforeach; ?>
								</table>
								<table role="presentation" border="0" cellpadding="0" cellspacing="0" style="text-align: right;margin-top: 20px;">
									<tr>
										<td style="width: 70%"><?php echo trans("total"); ?></td>
										<td style="width: 30%;padding-right: 15px;font-weight: 600;">
											<td>
												<?php echo (int)$order->price_total === 0 ? 'sur devis' : '<div style="font-size: 10px">à partir de </div><div>' . print_price($order->price_total, $order->price_currency) . '</div>'; ?>
											</td>
									</tr>
								</table>

								<h2 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;">Votre commentaire :</h2>
								<p><?php echo $shipping->shipping_comment ?></p>


							</td>
						</tr>
					</table>
				</td>
			</tr>
		<?php endif; ?>
		<!-- END MAIN CONTENT AREA -->
	</table>
<?php $this->load->view('email/_footer'); ?>
