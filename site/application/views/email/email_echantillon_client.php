<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('email/_header', ['title' => "Pantacom vous remercie pour votre demande d'échantillon !"]); ?>
	<!-- START CENTERED WHITE CONTAINER -->
	<table role="presentation" class="main">
		<!-- START MAIN CONTENT AREA -->
		<?php if (!empty($echantillon)): ?>
			<tr>
				<td class="wrapper">
					<table role="presentation" border="0" cellpadding="0" cellspacing="0">
						<tr>
							<td>
								<h1 style="text-decoration: none; font-size: 24px;line-height: 28px;font-weight: bold; text-transform: none;">Pantacom vous remercie pour votre demande d'échantillon !</h1>
								<div class="mailcontent" style="line-height: 26px;font-size: 14px;">
									<p style='text-align: left;color: #555;'>
										Votre demande d'échantillon nous est bien parvenue. Un conseiller va prendre contact avec vous. Voici ci-dessous le récapitulatif de votre demande :
									</p><br>
									<h2 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;">Informations sur votre demande d'échantillon</h2>
									Demande d'échantillon : #<?php echo $echantillon['echantillon_id']; ?><br>
									Date:&nbsp;<?php echo date("d/m/Y"); ?> à <?php echo date("H:i"); ?><br>
								</div>
								<table role="presentation" border="0" cellpadding="0" cellspacing="0" style="margin-top: 30px;">
									<tr>
										<td>
											<h3 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;">Coordonnées de la Société :</h3>
											<p style="color: #555; padding-right: 10px;">
												Dénomination:&nbsp;<?php echo $echantillon['societe']; ?><br>
												Adresse:&nbsp;<?php echo $echantillon['adresse']; ?><br>
												Ville:&nbsp;<?php echo $echantillon['ville']; ?><br>
												Code postal:&nbsp;<?php echo $echantillon['code_postal']; ?><br>
												Pays:&nbsp;<?php echo $echantillon['pays']; ?><br>
											</p>
										</td>
										<td>
											<h3 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;">Vos coordonnées</h3>
											<p style="color: #555; padding-right: 10px;">
												Nom:&nbsp;<?php echo $echantillon['name']; ?><br>
												Prénom:&nbsp;<?php echo $echantillon['prenom']; ?><br>
												Email:&nbsp;<?php echo $echantillon['mail']; ?><br>
												Téléphone:&nbsp;<?php echo $echantillon['phone']; ?><br>
											</p>
										</td>
									</tr>
								</table>

								<h3 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;border-bottom: 1px solid #d1d1d1;padding-bottom: 5px; margin-top: 30px;"><?php echo trans("products"); ?></h3>
								<table role="presentation" border="0" cellpadding="0" cellspacing="0" style="text-align: left" class="table-products">
									<tr>
										<th>Référence</th>
										<th>Nom du produit</th>
									</tr>
									<tr>
										<td>
											<?php echo $echantillon_products[0]->x_studio_rfrence_web; ?>
										</td>
										<td>
											<a href="https://pantacom.fr/<?php echo $echantillon_products[0]->slug; ?>" target="_blank"><?php echo $echantillon_products[0]->title; ?></a>
										</td>
									</tr>
								</table>
								<h2 style="margin-bottom: 10px; font-size: 16px;font-weight: 600;">Votre commentaire :</h2>
								<p><?php echo $echantillon['comment']; ?></p><br><br>
							</td>
						</tr>
					</table>
				</td>
			</tr>
		<?php endif; ?>
		<!-- END MAIN CONTENT AREA -->
	</table>
<?php $this->load->view('email/_footer'); ?>
