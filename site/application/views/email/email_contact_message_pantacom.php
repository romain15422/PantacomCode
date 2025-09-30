<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('email/_header', ['title' => trans("email_text_thank_for_order")]); ?>
	<!-- START CENTERED WHITE CONTAINER -->
	<table role="presentation" class="main">
		<!-- START MAIN CONTENT AREA -->
			<tr>
				<td class="wrapper">
					<table role="presentation" border="0" cellpadding="0" cellspacing="0">
						<tr>
							<td>
								<h1 style="text-decoration: none; font-size: 24px;line-height: 28px;font-weight: bold">Demande de Contact #C<?php echo $message_id; ?> du <?php echo date('d/m/Y') ?></h1>
								<div class="mailcontent" style="line-height: 26px;font-size: 14px;">

									<h2 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;">Informations sur la demande</h2>
									Demande de contact:&nbsp;#C<?php echo $message_id; ?><br>
									Date:&nbsp;<?php echo date("d/m/Y"); ?> à <?php echo date("H:i"); ?><br>
								</div>

								<table role="presentation" border="0" cellpadding="0" cellspacing="0" style="margin-top: 30px;">
									<tr>
										<td>
											<h3 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;">Société</h3>
											<p style="color: #555; padding-right: 10px;">
												Dénomination:&nbsp;<?php echo $message_societe ?><br>
											</p>
										</td>
										<td>
											<h3 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;">Coordonnées du contact</h3>
											<p style="color: #555; padding-right: 10px;">
												Nom, prénom:&nbsp;<?php echo $message_name; ?><br>
												Email:&nbsp;<?php echo $message_email; ?><br>
												Téléphone:&nbsp;<?php echo $message_telephone; ?><br>
											</p>
										</td>
									</tr>
									<tr>
										<td colspan="2">
											<h3 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;">Objet de la demande :</h3>
											<p style="color: #555; padding-right: 10px;">
												<?php echo $message_objet ?><br>
											</p>
											<h3 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;">Commentaire du prospect/client :</h3>
											<p style="color: #555; padding-right: 10px;">
												<?php echo $message_message ?><br>
											</p>
										</td>
									</tr>
								</table>

							</td>
						</tr>
					</table>
				</td>
			</tr>
		<!-- END MAIN CONTENT AREA -->
	</table>
<?php $this->load->view('email/_footer'); ?>
