<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<script>
    $(window).bind("load", function () {
        $("#payment-button-container").css("visibility", "visible");
    });
</script>

<!-- Wrapper -->
<div id="wrapper">
	<div class="container">
    <div class="row">
			<div class="col-12">
				<?php if ($cart_items != null): ?>
					<div class="shopping-cart">
						<div class="row">
							<div class="col-sm-12">
								<div class="left">
                  <h1 class="cart-section-title"><img class="img-devis" src="/assets/img/logo-devis.svg" alt="image représentant une feuille de papier et un crayon">Mon Devis<img src="/assets/img/petal.svg" alt="petal icon"/></h1>
                  <table class="cart-table">
                    <tr>
                      <th style="width: 150px"></th>
                      <th class="label">Désignation</th>
                      <th style="width: 150px">Quantité</th>
                      <th style="width: 150px">Prix Unitaire HT</th>
                      <th style="width: 150px">Prix Total HT</th>
                      <th style="width: 130px"></th>
                    </tr>
                    <?php if (!empty($cart_items)):
  										$last_product_url = "";
  										foreach ($cart_items as $cart_item):
  											$product = get_available_product($cart_item->product_id);
  											if (!empty($product)): ?>
                        <tr class="cart-item-tr" data-quantity="<?php echo $cart_item->quantity; ?>" data-price="<?php echo $cart_item->unit_price / 100 ?>" data-ref="<?php echo $cart_item->x_studio_rfrence_pantacom ?>" data-title="<?php echo html_escape($cart_item->product_title) ?>">
                          <td>
                            <div class="cart-item-image">
  														<div class="img-cart-product">
  															<a href="<?php echo generate_product_url($product); ?>">
  																<img src="<?php echo $img_bg_product_small; ?>" data-src="<?php echo get_product_image($cart_item->x_studio_rfrence_pantacom, 'image_small'); ?>" alt="<?php echo html_escape($cart_item->product_title); ?>" class="lazyload img-fluid img-product" onerror="this.src='<?php echo $img_bg_product_small; ?>'">
  															</a>
  														</div>
  													</div>
                          </td>
                          <td class="label">
                            <a href="<?php echo generate_product_url($product); ?>">
                              <?php echo html_escape($cart_item->product_title); ?>
                            </a>
                            <div class="list-item reference">
															<?php echo $product->x_studio_rfrence_web ?>
														</div>
                            <?php if(!empty($cart_item->product_taille)): ?>
                              <div>Taille : <?php echo($cart_item->product_taille); ?></div>
                            <?php endif ?>
                            <?php if(!empty($cart_item->product_capacitegb)): ?>
                              <div>Capacité GB : <?php echo($cart_item->product_capacitegb); ?></div>
                            <?php endif ?>
                            <?php if(!empty($cart_item->product_colors_id)): ?>
                              <div>Coloris : <?php $this->load->view('product/_product_coloris', ['product_colors' => $cart_item->product_colors_id]); ?></div>
                            <?php endif ?>
                            <?php if(!empty($cart_item->product_colors_encre_id)): ?>
                              <div>Encre : <?php $this->load->view('product/_product_encre', ['product_colors' => $cart_item->product_colors_encre_id]); ?></div>
                            <?php endif ?>
                          </td>
                          <td>
                            <div class="cart-item-quantity">
                              <?php if ($cart_item->purchase_type == 'bidding'): ?>
                                <div class="touchspin-container">
                                  <span><?php echo $cart_item->quantity; ?></span>
                                </div>
                              <?php else: ?>
                                <?php if ($product->quantity > 1): ?>
                                  <div class="touchspin-container">
                                    <input id="quantity_touchspin_<?php echo $cart_item->cart_item_id; ?>" type="text" value="<?php echo $cart_item->quantity; ?>" class="form-input" data-min="<?php echo $product->x_studio_qts_minimales_de_commandes ? $product->x_studio_qts_minimales_de_commandes : 1; ?>">
                                  </div>
                                <?php endif; ?>
                              <?php endif; ?>
                            </div>
                          </td>
                          <td>
                            <?php
                            if((int)$cart_item->unit_price == 0) {
                        			echo 'Sur devis';
                        		} else {
                              echo "<div class='list-item reference'>à partir de</div>" . number_format($cart_item->unit_price / 100, 2, ',', ' ').' €';
                            } ?>
                          </td>
                          <td>
                            <?php
                            if((int)$cart_item->unit_price == 0) {
                              echo '-';
                            } else {
                              echo "<div class='list-item reference'>à partir de</div>" . number_format($cart_item->total_price / 100, 2, ',', ' ').' €';
                            } ?>
                          </td>
                          <td>
                            <a href="javascript:void(0)" class="btn btn-md btn-outline-gray" onclick="remove_from_cart('<?php echo $cart_item->cart_item_id; ?>');"><i class="icon-close"></i> <?php echo trans("remove"); ?></a>
                          </td>
                        </tr>

                      <?php
											$last_product_url = generate_product_url($product);
                      endif;
										endforeach;
									endif; ?>
                  <tr class="cart-table-total">
                    <td></td>
                    <td></td>
                    <td></td>
                    <td><strong>Total HT</strong></td>
                    <td><strong><?php echo "<div class='list-item reference'>à partir de</div>" . number_format($cart_total->total /  100, 2, ',', ' ') ?> €</strong></td>
                    <td></td>
                  </tr>
                  </table>

                  <table class="cart-table-mobile">

                    <?php if (!empty($cart_items)):
  										$last_product_url = "";
  										foreach ($cart_items as $cart_item):
  											$product = get_available_product($cart_item->product_id);
  											if (!empty($product)): ?>
                        <tr>
                          <td style="width: 100px">
                            <div class="cart-item-image">
  														<div class="img-cart-product">
  															<a href="<?php echo generate_product_url($product); ?>">
  																<img src="<?php echo $img_bg_product_small; ?>" data-src="<?php echo get_product_image($cart_item->x_studio_rfrence_pantacom, 'image_small'); ?>" alt="<?php echo html_escape($cart_item->product_title); ?>" class="lazyload img-fluid img-product" onerror="this.src='<?php echo $img_bg_product_small; ?>'">
  															</a>
  														</div>
  													</div>
                          </td>
                          <td class="label">
                            <a href="<?php echo generate_product_url($product); ?>">
                              <?php echo html_escape($cart_item->product_title); ?>
                            </a>
                            <div class="list-item reference">
															<?php echo $product->x_studio_rfrence_web ?>
														</div>
                            <?php if(!empty($cart_item->product_taille)): ?>
                              <div>Taille : <?php echo($cart_item->product_taille); ?></div>
                            <?php endif ?>
                            <?php if(!empty($cart_item->product_capacitegb)): ?>
                              <div>Capacité GB : <?php echo($cart_item->product_capacitegb); ?></div>
                            <?php endif ?>
                            <?php if(!empty($cart_item->product_colors_id)): ?>
                              <div>Coloris : <?php $this->load->view('product/_product_coloris', ['product_colors' => $cart_item->product_colors_id]); ?></div>
                            <?php endif ?>
                            <?php if(!empty($cart_item->product_colors_encre_id)): ?>
                              <div>Encre : <?php $this->load->view('product/_product_encre', ['product_colors' => $cart_item->product_colors_encre_id]); ?></div>
                            <?php endif ?>
                            <br>
                            <div class="cart-item-quantity">
                              <?php if ($cart_item->purchase_type == 'bidding'): ?>
                                <div class="touchspin-container">
                                  <span><?php echo $cart_item->quantity; ?></span>
                                </div>
                              <?php else: ?>
                                <?php if ($product->quantity > 1): ?>
                                  <div class="touchspin-container">
                                    <input id="quantity_touchspin_<?php echo $cart_item->cart_item_id; ?>_mobile" type="text" value="<?php echo $cart_item->quantity; ?>" class="form-input" data-min="<?php echo $product->x_studio_qts_minimales_de_commandes ? $product->x_studio_qts_minimales_de_commandes : 1; ?>">
                                  </div>
                                <?php endif; ?>
                              <?php endif; ?>
                            </div>
                            <br>
                            <?php
                            if((int)$cart_item->unit_price == 0) {
                        			echo 'Sur devis';
                        		} else {
                              echo "<strong>Prix Unitaire HT :</strong> " . number_format($cart_item->unit_price / 100, 2, ',', ' ').' € HT';
                            } ?>
                            <br>
                            <?php
                            if((int)$cart_item->unit_price == 0) {
                              echo '-';
                            } else {
                              echo "<strong>Prix Total HT :</strong> ".number_format($cart_item->total_price / 100, 2, ',', ' ').' € HT<br>';
                            } ?>
                            <br>
                            <a href="javascript:void(0)" class="btn btn-md btn-outline-gray" onclick="remove_from_cart('<?php echo $cart_item->cart_item_id; ?>');"><i class="icon-close"></i> <?php echo trans("remove"); ?></a>
                          </td>
                        </tr>

                      <?php
											$last_product_url = generate_product_url($product);
                      endif;
										endforeach;
									endif; ?>

                    <tr class="cart-table-total">
                      <td colspan="2">
                        <div class="cart-table-total-mobile">
                          <strong>Total HT : </strong> <?php echo number_format($cart_total->total /  100, 2, ',', ' ') ?> €
                        </div>
                      </td>
                    </tr>

                  </table>

								</div>
                <a href="<?php echo $last_product_url; ?>" class="btn btn-md btn-custom m-t-15"><i class="icon-arrow-left m-r-2"></i>Ajouter d'autres produits</a>
                <a href="javascript:void(0)" id="cart-contact-infos-show" class="btn btn-md btn-custom m-t-15 float-right">Finaliser</i></a>
              </div>
            </div>

  					<div class="row" id="cart-contact-infos" style="display: none">
  						<div class="col-sm-12">
  							<div class="left">
  								<div class="tab-checkout tab-checkout-open">
  									<!-- <h2 class="title"></h2> -->
  									<div class="row">
  										<div class="col-12">
  											<?php
  											$data = array('total_amount' => $total_amount, 'currency' => $currency, 'mds_payment_type' => $mds_payment_type, 'cart_total' => $cart_total);
                        $this->load->view("cart/payment_methods/_bank_transfer", $data); ?>
  										</div>
  									</div>
  								</div>
  							</div>
  						</div>
  					</div>
          </div>
        </div>

				<?php else: ?>
					<div class="panier-vide">
            <img src="/assets/img/panier-vide.png" alt="image d'un cadis triste">
            <p class="panier-vide-bold">Votre panier est vide</p>
            <p class="panier-vide-regular">Explorer les categories pour ajouter des articles à votre panier</p>
            <a href="<?php echo lang_base_url(); ?>" class="btn-close-cart">Commencer ma sélection</a>
					</div>
				<?php endif; ?>

			</div>
		</div>
	</div>
</div>
<!-- Wrapper End-->


<?php /* Modèle de Modal complète

<div class="pantamodal">
  <div class="pantamodal-overlay pantamodal-toggle"></div>
  <div class="pantamodal-wrapper pantamodal-transition">
    <div class="pantamodal-header">
      <button class="pantamodal-close pantamodal-toggle"><svg class="icon-close icon" viewBox="0 0 32 32"><use xlink:href="#icon-close"></use></svg></button>
      <h2 class="pantamodal-heading"></h2>
    </div>

    <div class="pantamodal-body">
      <div class="pantamodal-content">
        <p><br /> Peut-être préférez-vous que l’on vous rappelle ?</p>
        <button class="pantamodal-toggle">Fermer</button>
      </div>
    </div>
  </div>
</div>
*/ ?>


<div class="pantamodal">
  <div class="pantamodal-overlay pantamodal-toggle"></div>
  <div class="pantamodal-wrapper pantamodal-transition">
    <button class="pantamodal-close pantamodal-toggle"><i class="icon-close"></i></button>

    <div class="pantamodal-body">
      <div class="pantamodal-content">

        <img alt="Logo pantacom" style="width: 300px; margin: 20px auto 30px; display: block;" src="/assets/img/logo-pantacom.svg">

        <br />
        <p>Dommage vous nous quittez déjà… <img style="width: 30px" src="<?php echo base_url(); ?>assets/img/icons8-confused.svg" /><br /> Peut-être préférez-vous que l’on vous rappelle ?</p>
        <div class="form-group">
						<div class="row">
								<div class="col-12">
										<input type="text" id="input-exitintent" name="phone_number" class="form-control form-input mask-phone" value="" placeholder="N° pour vous joindre"  maxlength="14" style="width: 210px; display: inline-block;" minlength="10" required>
                    <button type="submit" name="submit" value="update" class="btn btn-lg btn-custom" id="btn-exitintent">Envoyer</button>
								</div>
						</div>
				</div>

        <br /><br />

        <p style="font-size: 11px">Chez pantacom, on respecte la confidentialité de vos données <br />  Consultez notre <a href="<?php echo lang_base_url(); ?>confidentialite-des-donnees" class="link-terms" target="_blank"><strong>politique RGPD</strong></a></p>
        <br />

      </div>
    </div>
  </div>
</div>

<script src="<?php echo base_url(); ?>assets/vendor/touchspin/jquery.bootstrap-touchspin.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/Simple-Fast-Popup/dist/jquery.simple-popup.min.js"></script>

<script>

$('#cart-contact-infos-show').click(function(){
    $('#cart-contact-infos').slideDown(300);
    $(this).hide();

    // Elasticsearch
    log_event('Devis', 'Formulaire affiché', '');

		// Exit Intent
		$.exitIntent('enable');
		$(document).bind('exitintent', function() {

      // Elasticsearch
      log_event('Devis', 'Popup affichée', '');

      // Amplitude
      // amplitude.getInstance().logEvent('Demande de devis - popup quitte la page - début');

      $('.pantamodal').addClass('is-visible');

      $('.pantamodal-overlay, .pantamodal-toggle').on('click', function(e) {
        $('.pantamodal').removeClass('is-visible');

        // Elasticsearch
        log_event('Devis', 'Popup fermée', '');

        // amplitude.getInstance().logEvent('Demande de devis - popup quitte la page - ferme popup');
      })
	  });
});

</script>
<?php if (!empty($cart_items)):
	foreach ($cart_items as $cart_item):
		$product = get_available_product($cart_item->product_id);
		if (!empty($product) && $product->quantity > 1):?>
			<script>
        if($( window ).width() > 768) {

          //  DESKTOP
          $("#quantity_touchspin_<?php echo $cart_item->cart_item_id; ?>").TouchSpin({
              min: 1,
              max: <?php echo $product->quantity; ?>,
              verticalbuttons: true,
              verticalupclass: 'icon-arrow-up',
              verticaldownclass: 'icon-arrow-down'
          });
          $("#quantity_touchspin_<?php echo $cart_item->cart_item_id; ?>").change(function () {
              var quantity = $(this).val();
              var data = {
                  'product_id': '<?php echo $cart_item->product_id; ?>',
                  'cart_item_id': '<?php echo $cart_item->cart_item_id; ?>',
                  'quantity': quantity
              };
              data[csfr_token_name] = $.cookie(csfr_cookie_name);
              $.ajax({
                  type: "POST",
                  url: base_url + "cart_controller/update_cart_product_quantity",
                  data: data,
                  success: function (response) {
                      location.reload();
                  }
              });
          });

        } else {
          // MOBILE
          $("#quantity_touchspin_<?php echo $cart_item->cart_item_id; ?>_mobile").TouchSpin({
              min: 1,
              max: <?php echo $product->quantity; ?>,
              verticalbuttons: true,
              verticalupclass: 'icon-arrow-up',
              verticaldownclass: 'icon-arrow-down'
          });
          $("#quantity_touchspin_<?php echo $cart_item->cart_item_id; ?>_mobile").change(function () {
              var quantity = $(this).val();
              var data = {
                  'product_id': '<?php echo $cart_item->product_id; ?>',
                  'cart_item_id': '<?php echo $cart_item->cart_item_id; ?>',
                  'quantity': quantity
              };
              data[csfr_token_name] = $.cookie(csfr_cookie_name);
              $.ajax({
                  type: "POST",
                  url: base_url + "cart_controller/update_cart_product_quantity",
                  data: data,
                  success: function (response) {
                      location.reload();
                  }
              });
          });
        }

			</script>
		<?php
		endif;
	endforeach;
endif; ?>
