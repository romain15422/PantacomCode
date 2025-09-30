<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- Wrapper -->
<div id="wrapper">
	<div class="container container-wide">

		<?php /* if ($page_1->title_active == 1): ?>
			<h1 class="page-title"><?php echo $page_1->title ?></h1>
		<?php endif; ?>
		<div class="page-content"><?php echo $page_1->page_content ?></div>
		*/	?>
		<br /><br /><br />
		<h1 class="page-title">On vous rappelle</h1>

		<div class="row">

			<div class="col-12">
				<div class="page-contact">

					<div class="row contact-text">
						<div class="col-12">

						</div>
					</div>

					<div class="row">
						<div class="col-12">
							<h2 class="contact-leave-message"><?php echo trans("leave_message"); ?></h2>
						</div>
					</div>
					<?php echo form_open('home_controller/rappel_post'); ?>
					<div class="row">
						<div class="col-md-7 col-12 order-1 order-lg-0">
							<!-- include message block -->
							<?php $this->load->view('partials/_messages'); ?>

							<!-- form start -->

							<div class="form-group">
								<input type="text" class="form-control form-input" name="numero" maxlength="199" placeholder="Numéro de téléphone" maxlength="199" minlength="1" required>
							</div>
							<div class="form-group">
									<div class="custom-control custom-checkbox">
											<input type="radio" class="custom-control-input" id="rappel_matin" name="horraire">
											<label for="rappel_matin" class="custom-control-label">Matin</label>

									</div>
									<div class="custom-control custom-checkbox">
										<input type="radio" class="custom-control-input" id="rappel_midi" name="horraire">
										<label for="rappel_midi" class="custom-control-label">Midi</label>
									</div>
									<div class="custom-control custom-checkbox">
										<input type="radio" class="custom-control-input" id="rappel_apres" name="horraire">
										<label for="rappel_apres" class="custom-control-label">Après midi</label>
									</div>
							</div>

							<div class="form-group">
								<button type="submit" class="btn btn-md btn-custom">
									Envoyer
								</button>
							</div>

						</div>

						<div class="col-md-5 col-12 order-0 order-lg-1 contact-right">

							<div class="contact-card">
								<div class="contact-card-map">
									<div style="overflow:hidden;width: 350px;position: relative;"><iframe width="350" height="240" src="https://maps.google.com/maps?width=350&amp;height=240&amp;hl=fr&amp;q=13%20Rue%20de%20la%20Raboti%C3%A8re%2C%20saint%20herblain+(Title)&amp;ie=UTF8&amp;t=&amp;z=12&amp;iwloc=B&amp;output=embed" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe></div>
									<p style="font-size: 13px; margin-top: 10px;">Nous sommes à votre écoute du Lundi au Jeudi de 9h à 12h30 et de 14h à 18h et le Vendredi jusqu'à 17h30.</p>

									<?php /*<div class="contact-card-text">
										<div>Nos bureaux</div>
										<div>13 Rue de la Rabotière</div>
										<div>44800 SAINT HERBLAIN</div>
										<div>FRANCE</div>
										<div>+33 (0)2.55.40.41.42</div>
									</div>
									*/	?>
								</div>
							</div>
						</div>
					</div>

				</div>

				<?php echo form_close(); ?>

			</div>
		</div>
	</div>

</div>
<!-- Wrapper End-->
<script>
    var iframe = document.getElementById("contact_iframe");
    iframe.src = iframe.src;
</script>
<style>
	#footer {
		margin-top: 0;
	}

</style>
