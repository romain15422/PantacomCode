<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<script>
    $(window).bind("load", function () {
        $("#payment-button-container").css("visibility", "visible");
    });
</script>

<!-- Wrapper -->
<div id="wrapper">
	<div class="payment-container">
    <div class="row">
			<div class="col-12">
				<?php if ($cart_items != null): ?>
					<div class="shopping-cart">
						<div class="row">
							<div class="col-sm-12">
								<div class="left">
                  <div class="div-title-payment">
                    <img class="img-devis" src="/assets/img/logo-devis.svg" alt="image représentant une feuille de papier et un crayon"><h1 class="cart-section-title">Mon Devis<img src="/assets/img/petal.svg" alt="petal icon"/></h1>
                  </div>
                  <table class="cart-table">
                    <tr>
                      <th style="width: 150px">Produit</th>
                      <th class="label"></th>
                      <th style="width: 150px; text-align: center;">Quantité</th>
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
                                <div class="cart-infos-product">Taille : <?php echo($cart_item->product_taille); ?></div>
                              <?php endif ?>
                              <?php if(!empty($cart_item->product_capacitegb)): ?>
                                <div class="cart-infos-product">Capacité GB : <?php echo($cart_item->product_capacitegb); ?></div>
                              <?php endif ?>
                              <?php if(!empty($cart_item->product_colors_id)): ?>
                                <div class="cart-infos-product">Coloris : <?php $this->load->view('product/_product_coloris', ['product_colors' => $cart_item->product_colors_id]); ?></div>
                              <?php endif ?>
                              <?php if(!empty($cart_item->product_colors_encre_id)): ?>
                                <div class="cart-infos-product">Encre : <?php $this->load->view('product/_product_encre', ['product_colors' => $cart_item->product_colors_encre_id]); ?></div>
                              <?php endif ?>
                            </td>
                            <td>
                              <div class="choose-quantity-devis">
                                <?php if ($product->quantity > 1): ?>
                                  <div class="remove-1-quantity-devis">-</div>
                                  <input type="text" id="quantity_touchspin_<?php echo $cart_item->cart_item_id; ?>" value="<?php echo $cart_item->quantity; ?>" data-min="<?php echo $product->x_studio_qts_minimales_de_commandes ? $product->x_studio_qts_minimales_de_commandes : 1; ?>" class="quantity-devis">
                                  <div class="add-1-quantity-devis">+</div>
                                <?php endif; ?>
                              </div>
                            </td>
                            <td class="display-none-mobile">
                              <?php
                              if((int)$cart_item->unit_price == 0) {
                                echo 'Sur devis';
                              } else {
                                echo "<div class='list-item reference'>à partir de</div><span class='prix-devis prix-unitaire'>". number_format($cart_item->unit_price / 100, 2, ',', ' ').' €</span>';
                              } ?>
                            </td>
                            <td>
                              <?php
                              if((int)$cart_item->unit_price == 0) {
                                echo '-';
                              } else {
                                echo "<div class='list-item reference display-none-mobile'>à partir de</div><span class='prix-devis'>" . number_format($cart_item->total_price / 100, 2, ',', ' ').' €</span>';
                              } ?>
                            </td>
                            <td>
                              <a href="javascript:void(0)" class="btn btn-md btn-outline-gray-devis" onclick="remove_from_cart('<?php echo $cart_item->cart_item_id; ?>');">x</a>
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
                      <td class="total-devis">Total HT</td>
                      <td><?php echo "<div class='list-item reference display-none-mobile'>à partir de</div><span  id='total-sum-td' class='prix-devis-total'>" . number_format($cart_total->total /  100, 2, ',', ' ').' €</span>'?></td>
                      <td></td>
                    </tr>
                  </table>
								</div>
                <a href="<?php echo $last_product_url; ?>" class="btn btn-md btn-custom m-t-15 btn-devis"><i class="icon-arrow-left m-r-2"></i>Ajouter d'autres produits</a>
                <a href="javascript:void(0)" id="cart-contact-infos-show" class="btn btn-md btn-custom m-t-15 float-right btn-devis">Finaliser<i class="icon-arrow-right m-l-2"></i></a>
              </div>
            </div>

  					<div class="row" id="cart-contact-infos" style="display: none">
  							<div class="left">
  								<div class="tab-checkout tab-checkout-open">
                    <?php $data = array('total_amount' => $total_amount, 'currency' => $currency, 'mds_payment_type' => $mds_payment_type, 'cart_total' => $cart_total);
                    $this->load->view("cart/payment_methods/_bank_transfer", $data); ?>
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
    <aside class="devis-aside">
      <div class="aside-body">
        <h4 class="title-why-pantacom">Pourquoi choisir <img src="/assets/img/img-why-pantacom.svg" alt="image représentant le nom de l'entreprise avec un point d'intérogation" class="img-why-pantacom"></h4>
        <div class="first-why-pantacom">
          <p>
            <span class="nb-body">1</span><img src="/assets/img/point-carre-jaune.svg" alt="image représentant le nom de l'entreprise avec un point d'intérogation" class="point-jaune-why-pantacom">Votre devis personnalisé <span class="montserrat-bold">&ensp;&ensp;&ensp;gratuit sous 24h</span>
          </p>
          <img src="/assets/img/first-img-why-pantacom.svg" alt="une feuille et un stylo">
        </div>
        <div class="second-why-pantacom">
          <p>
          <span class="nb-body">2</span><img src="/assets/img/point-carre-jaune.svg" alt="image représentant le nom de l'entreprise avec un point d'intérogation" class="point-jaune-why-pantacom">Un <span class="montserrat-bold">expert en objets et textiles &ensp;&ensp;&ensp;personnalisés</span> reconnu
          </p>
          <img src="/assets/img/second-img-why-pantacom.svg" alt="un t-shirt, une tasse avec un coeur dessus et 5 étoiles google">
        </div>
        <div class="third-why-pantacom">
          <p>
          <span class="nb-body">3</span><img src="/assets/img/point-carre-jaune.svg" alt="image représentant le nom de l'entreprise avec un point d'intérogation" class="point-jaune-why-pantacom">Un <span class="montserrat-bold">accompagnement sur-mesure </span>&ensp;&ensp;avec un interlocuteur unique
          </p>
          <img src="/assets/img/third-img-why-pantacom.svg" alt="une personne qui appel ou qui envoi un mail">
        </div>
      </div>
      <img src="/assets/img/fix-left-payment.svg" alt="vague bleu avec trait jaune" class="img-fix-left-payment">
      <img src="/assets/img/fix-right-payment.svg" alt="vague bleu avec trait jaune" class="img-fix-right-payment">
    </aside>
	</div>
</div>
<!-- Wrapper End-->
<div class="pantamodal">
  <div class="pantamodal-overlay pantamodal-toggle"></div>
  <div class="pantamodal-wrapper pantamodal-transition">
    <button class="pantamodal-close pantamodal-toggle"><i class="icon-close"></i></button>

    <div class="pantamodal-body">
        <h2 class="titre-modal-leave">Vous nous quittez déjà ?<img src="/assets/img/petal.svg" alt="petal icon" class="petal-modal-leave"/></h2>
        <img alt="Logo pantacom" class="img-modal-leave" src="/assets/img/modal-leave.svg">
        <p class="p-modal-leave">Peut-être préférez-vous que l’on vous rappelle ?</p>
        <form class="div-modal-leave">
          <input type="text" id="input-exitintent" name="phone_number" class="form-control form-input mask-phone" value="" placeholder="N° pour vous joindre"  maxlength="14" style="width: 210px; display: inline-block;"  minlength="10" required>
          <button type="submit" name="submit" value="update" class="btn btn-lg btn-custom" id="btn-exitintent">Envoyer</button>
        </form>
        <button class="pantamodal-toggle btn-modal-leave">Finaliser mon Devis</button>
    </div>
  </div>
</div>

<script src="<?php echo base_url(); ?>assets/vendor/touchspin/jquery.bootstrap-touchspin.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/Simple-Fast-Popup/dist/jquery.simple-popup.min.js"></script>

<script>
  $(document).ready(function() {
    var changeTimeout;

    $('.add-1-quantity-devis').click(function() {
      if (changeTimeout) {
        clearTimeout(changeTimeout); // Annule le timeout précédent
      }
      var input = $(this).siblings('.quantity-devis');
      var currentValue = parseInt(input.val(), 10);
      var newValue = currentValue + 1;
      input.val(newValue); // Met à jour la valeur affichée
      input.attr('value', newValue); // Met à jour l'attribut 'value' de l'input
      changeTimeout = setTimeout(function() {
        input.change();
      }, 1000); // Délai de 1 seconde
    });

    $('.remove-1-quantity-devis').click(function() {
      if (changeTimeout) {
        clearTimeout(changeTimeout); // Annule le timeout précédent
      }
      var input = $(this).siblings('.quantity-devis');
      var minValue = parseInt(input.data('min'), 10);
      var currentValue = parseInt(input.val(), 10);
      var newValue;
      if (currentValue > minValue) {
        var newValue = currentValue - 1;
      }else{
        var newValue = currentValue;
      }
      input.val(newValue); // Met à jour la valeur affichée
      input.attr('value', newValue); // Met à jour l'attribut 'value' de l'input
      changeTimeout = setTimeout(function() {
        input.change();
      }, 1000); // Délai de 1 seconde
    });
  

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
  });
</script>

<?php if (!empty($cart_items)):
    foreach ($cart_items as $cart_item):
        $product = get_available_product($cart_item->product_id);
        if (!empty($product) && $product->quantity > 1): ?>
            <script>
                $("#quantity_touchspin_<?php echo $cart_item->cart_item_id; ?>").change(function () {
                    var input = $(this);
                    var minValue = parseInt(input.data('min'), 10);
                    var currentValue = parseInt(input.val(), 10);

                    // Vérifier si la valeur est inférieure à la valeur minimale ou nulle
                    if (isNaN(currentValue) || currentValue < minValue) {
                        input.val(minValue);
                        currentValue = minValue;
                    }

                    var data = {
                        'product_id': '<?php echo $cart_item->product_id; ?>',
                        'cart_item_id': '<?php echo $cart_item->cart_item_id; ?>',
                        'quantity': currentValue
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
            </script>
        <?php
        endif;
    endforeach;
endif; ?>

