<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php //if ($cart_payment_method->payment_option == "bank_transfer"): ?>

<!--PRODUCT SALES-->
<div class="">
	<div class="">
		<?php $this->load->view('product/_messages'); ?>
	</div>
</div>
<?php echo form_open_multipart('cart_controller/bank_transfer_payment_post', ['id' => 'form_cart']); ?>
<input type="hidden" name="mds_payment_type" value="<?php echo $mds_payment_type; ?>">

<div class="section-form-devis">
	<div class="cart-form-shipping-address">
		<h1 class="cart-section-title-form">Société</h1>
		<div class="">
			<label>Dénomination*</label>
			<input type="text" name="shipping_company" class="form-control form-input form-placeholder-devis max-width-form" value="" placeholder="Nom de l'Entreprise, Administration, Association..." required>
		</div>
		<div class="">
			<label>Adresse</label>
			<input type="text" name="shipping_address" class="form-control form-input form-placeholder-devis max-width-form" value="" placeholder="Adresse du siège social">
		</div>
		<div class="form-group-devis">
			<article class="max-width-form">
				<label>Code Postal</label>
				<input type="text" name="shipping_cp" class="form-control form-input form-placeholder-devis max-width-form" value="" placeholder="CP">
			</article>
			<article class="max-width-form">
				<label>Ville</label>
				<input type="text" name="shipping_city" class="form-control form-input form-placeholder-devis  max-width-form" value="" placeholder="VILLE">
			</article>
		</div>
		<div class="">
			<label>Pays</label>
			<div class="selectdiv">
				<select id="countries" name="shipping_country" class="form-control form-placeholder-devis-country  max-width-form">
					<option value="" selected><?php echo trans("select_country"); ?></option>
					<?php foreach ($countries as $item): ?>
						<option value="<?php echo html_escape($item->name); ?>" <?php echo ($shipping_address->shipping_country_id == $item->id) ? 'selected' : ''; ?>><?php echo html_escape($item->name); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</div>
		<img class="banniere-finalisation-devis" src="/assets/img/visuel_popup_devis.svg" alt="définie notre clientel principal, administrations, associations et entreprises">
	</div>

		<div class="cart-form-shipping-address">
			<h1 class="cart-section-title-form">Vos Coordonnées</h1>
			<div class="form-group-devis margin-top-devis-form">
				<label>&nbsp;</label>
				<article class="custom-control custom-radio">
					<input type="radio" name="shipping_genre" value="mme" id="shipping_genre_mme" class="custom-control-input">
					<label for="shipping_genre_mme" class="custom-control-label form-placeholder-devis">Madame</label>
				</article>
				<article class="custom-control custom-radio">
					<input type="radio" name="shipping_genre" value="m" id="shipping_genre_m" class="custom-control-input">
					<label for="shipping_genre_m" class="custom-control-label form-placeholder-devis">Monsieur</label>
				</article>
			</div>


			<div class="form-group-devis">
				<article class="max-width-form">
					<label>Nom</label>
					<input type="text" name="shipping_last_name" class="form-control form-input form-placeholder-devis max-width-form" value="" placeholder="Nom du Contact">
				</article>
				<article class="max-width-form">
					<label>Prénom</label>
					<input type="text" name="shipping_first_name" class="form-control form-input form-placeholder-devis max-width-form" value="" placeholder="Prénom du Contact">
				</article>
			</div>
			<div class="form-group-devis">
				<article class="max-width-form">
					<label>Email*</label>
					<input type="email" name="shipping_email" class="form-control form-input form-placeholder-devis max-width-form" value="" placeholder="Email du Contact" required>
				</article>
				<article class="max-width-form">
					<label>Téléphone*</label>
					<input type="text" name="shipping_phone_number" class="form-control form-input mask-phone form-placeholder-devis" value="" placeholder="N° pour vous joindre" required>
				</article>
			</div>
			<div class="">
				<label>Commentaire</label>
				<textarea name="shipping_comment" class="form-control form-input commentaire-form-devis" value="" placeholder=""></textarea>
			</div>
			<div style="position: absolute; left: -9999px;">
				<input type="text" id="website6" name="website6" autocomplete="off">
			</div>
			<div class="flex-column-left -modale w-full">
				<label style="color: #BFBFBF; font-size: 12px; font-family:'Montserrat-regular', sans-serif; font-weight: 400;"><strong>Vous pouvez joindre votre logo, les formats suivants sont acceptés : .eps, .ai, .pdf et vectorisé. (optionnel)</strong></label>
				<div id="file-inputs-container">
					<div class="file-input-wrapper" id="file-input-1">
						<input type="file" name="file1" accept=".eps, .ai, .pdf, .svg" class="btn-form-file">
						<button type="button" class="remove-file-button" style="display: none;">&times;</button>
					</div>
				</div>
				<button type="button" id="add-file-button">Ajouter un fichier</button>
			</div>
			
		<div class="form-group-devis btn-modal-envoyer">
			<?php generate_recaptcha('cart'); ?>
			<button type="submit" class="btn btn-lg btn-custom float-right btn-devis" id="submit-cart">Envoyer ma demande<img class="fleche-modal-envoyer" src="/assets/img/fleche-modal-envoyer.png" alt="fleche blanche qui indique qu'il faut cliqué ici pour passer à l'étape suivante"></button>
		</div>
	</div>
</div>
<div id="payment-button-container" class="paypal-button-cnt">
	<div class="bank-account-container">
		<?php echo $payment_settings->bank_transfer_accounts; ?>
	</div>
</div>
<?php echo form_close(); ?>

<hr />
<br />
<div class="page-content"><?php echo $page->page_content ?></div>

<script>
	$(document).ready(function () {
		const $formCart = $('#form_cart');
		const $submitBtnCart = $('#submit-cart');
		if ($formCart.length && $submitBtnCart.length) {
			$submitBtnCart.prop('disabled', true).addClass('btn-disable-opacity cursor-not-allowed');
		}
	});
	function recaptchaCallbackCart() {
		const $formCart = $('#form_cart');
		const $submitBtnCart = $('#submit-cart');

		if ($formCart.length && $submitBtnCart.length) {
			$submitBtnCart.prop('disabled', false).removeClass('btn-disable-opacity cursor-not-allowed');
		}
	}
</script>