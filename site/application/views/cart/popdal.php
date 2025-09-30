<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php $cart_items = get_cart_items() ?>

<div class="shopping-cart">
  <?php if (!empty($cart_items)):?>
    <div class="tr-title-modal-envies">
      <div class="title-modal-product">Produit</div>
      <div class="title-modal-quantity">Quantité</div>
      <div class="title-modal-price">Prix Unitaire HT</div>
      <div class="title-modal-btn"> </div>
    </div>
      <?php $last_product_url = "";
      foreach ($cart_items as $cart_item):
        $product = get_available_product($cart_item->product_id);
        if (!empty($product)): ?>
    <div class="tr-item">
      <div class="details">
        <div class="img-product-wrapper">
          <a href="<?php echo generate_product_url($product); ?>">
            <img src="<?php echo $img_bg_product_small; ?>" data-src="<?php echo get_product_image($cart_item->x_studio_rfrence_pantacom, 'image_small'); ?>" alt="<?php echo html_escape($cart_item->product_title); ?>" class="lazyload img-fluid img-product" onerror="this.src='<?php echo $img_bg_product_small; ?>'">
          </a>
        </div>
        <div class="cart-item-details">
          <div class="list-item">
            <a class="title-product" href="<?php echo generate_product_url($product); ?>">
              <?php echo html_escape($cart_item->product_title); ?>
            </a>
            <p class="rfrence-product"><?php echo $product->x_studio_rfrence_web; ?></p>
          </div>
          <div class="details-product">
            <?php if(!empty($cart_item->product_colors_id)): 
              $product_colors = $cart_item->product_colors_id?>
              <div>
                <?php $product_colors_list = explode('/', $product_colors) ?>
                <?php if(count($product_colors_list) > 1): ?>
                  <?php
                    $colors_hex = [];
                    $colors_names = [];
                    foreach($product_colors_list as $color_id) {
                      $color_data = get_color_datas($color_id);
                      $colors_hex[] = $color_data->hex;
                      $colors_names[] = $color_data->name;
                    } ?>
                  <div class="color-pastil border tooltiptext-trigger js-pastil-coloris" data-coloris-id="<?php echo $product_colors ?>" data-name="<?php echo implode(' / ', $colors_names) ?>">
                    <div class="sparklines <?php if(in_array('sur-mesure', $colors_names) || in_array('pantone', $colors_names)) echo 'multi' ?>" sparkdisableInteraction="true" sparkwidth="15" sparkheight="15" sparkType="pie" sparkOffset="+90" values="<?php for($i=0; $i < count($colors_hex); $i++) {echo '1,';} ?>" sparksliceColors="[<?php echo implode(',', $colors_hex) ?>]" >
                  </div>
                    <div class="tooltiptextcart">
                      <?php echo implode(' / ', $colors_names) ?>
                    </div>
                  </div>
                <?php  else:  ?>
                  <?php $color_data = get_color_datas($product_colors_list[0]); ?>
                  <?php if($color_data->family == 'sur-mesure'): ?>
                    <div class="color-pastil tooltiptext-trigger js-pastil-coloris" data-coloris-id="<?php echo $color_data->id ?>" data-name="<?php echo $color_data->name; //"sur-mesure" ?>">
                      <img src="/assets/img/pastil-sur-mesure.jpg" alt="pastil multicolor"/>
                    </div>
                  <?php elseif ($color_data->family == 'pantone'): ?>
                    <div class="color-pastil tooltiptext-trigger js-pastil-coloris" data-coloris-id="<?php echo $color_data->id ?>" data-name="pantone">
                      <img src="/assets/img/pastil-pantone.jpg" alt="couleur sur mesure"/>
                    </div>
                  <?php elseif ($color_data->family == 'drapeaux'): ?>
                    <div class="color-pastil tooltiptext-trigger js-pastil-coloris" style="display: inline-flex" data-coloris-id="<?php echo $color_data->id ?>"  data-name="<?php echo $color_data->name ?>">
                      <?php if ($color_data->name == 'france'): ?>
                        <div class="color-pastil-color-multi" style="background-color: #2980B9" ></div>
                        <div class="color-pastil-color-multi" style="background-color: #F4F6F7" ></div>
                        <div class="color-pastil-color-multi" style="background-color: #C0392B" ></div>
                      <?php elseif ($color_data->name == 'allemagne'): ?>
                        <div class="color-pastil-color-multi" style="background-color: #273746" ></div>
                        <div class="color-pastil-color-multi" style="background-color: #F39C12" ></div>
                        <div class="color-pastil-color-multi" style="background-color: #C0392B" ></div>
                      <?php elseif ($color_data->name == 'italien'): ?>
                        <div class="color-pastil-color-multi" style="background-color: #16A085" ></div>
                        <div class="color-pastil-color-multi" style="background-color: #F4F6F7" ></div>
                        <div class="color-pastil-color-multi" style="background-color: #C0392B" ></div>
                      <?php endif ?>
                    </div>
                  <?php else: ?>
                    <div class="color-pastil tooltiptext-trigger js-pastil-coloris" data-coloris-id="<?php echo $color_data->id ?>"  data-name="<?php echo $color_data->name ?>">
                      <div class="color-pastil-color border" style="background-color: <?php echo $color_data->hex ?>"></div>
                    </div>
                  <?php endif ?>
                  <div class="tooltiptextcart">
                    <?php echo $color_data->name ?>
                  </div>
                <?php endif ?>
              </div>
            <?php endif ?>
            <?php if(!empty($cart_item->product_colors_encre_id)): ?>
              <div> <div style="display: inline-block; margin-left: 12px;"><?php $this->load->view('product/_product_encre', ['product_colors' => $cart_item->product_colors_encre_id]); ?></div></div>
            <?php endif ?>
            <?php if(!empty($cart_item->product_taille)):?>
              <div> <?php echo($cart_item->product_taille);?></div>
            <?php endif ?>
            <?php if(!empty($cart_item->product_capacitegb)):?>
              <div> <?php echo($cart_item->product_capacitegb);?></div>
            <?php endif ?>
          </div>
        </div>
      </div>
      <div class="quantity">
        <div class="choose-quantity-devis">
          <div class="remove-1-quantity"  data-cart-item-id="<?php echo $cart_item->cart_item_id; ?>" data-min="<?php echo $product->x_studio_qts_minimales_de_commandes ? $product->x_studio_qts_minimales_de_commandes : 1; ?>">-</div>
            <input data-cart-item-id="<?php echo $cart_item->cart_item_id; ?>" type="text" id="quantity_touchspin_<?php echo $cart_item->cart_item_id; ?>" value="<?php echo $cart_item->quantity; ?>" data-min="<?php echo $product->x_studio_qts_minimales_de_commandes ? $product->x_studio_qts_minimales_de_commandes : 1; ?>" class="quantity-devis">
          <div class="add-1-quantity" data-cart-item-id="<?php echo $cart_item->cart_item_id; ?>">+</div>
        </div>
      </div>
      <div class="price" data-unit-price="<?php echo $cart_item->unit_price; ?>">
        <p class="price-text">à partir de</p>
        <strong class="lbl-price"><?php echo print_price($cart_item->unit_price, $cart_item->currency); ?></strong>
      </div>
      <div class="delete">
        <a href="javascript:void(0)" class="btn-modal-cart-remove" onclick="remove_from_cart('<?php echo $cart_item->cart_item_id; ?>');">x</a>
      </div>
    </div>
        <?php
      endif;
    endforeach; ?>
  <?php else: ?>
    <div class="panier-vide">
      <img src="/assets/img/panier-vide.png" alt="image d'un cadis triste">
      <p class="panier-vide-bold">Votre panier est vide</p>
      <p class="panier-vide-regular">Explorer les categories pour ajouter des articles à votre panier</p>
      <div class="popdal-close-envie btn-close-popdal-envie">Commencer ma sélection</div>
    </div>
  <?php endif; ?>
</div>

<?php if (!empty($cart_items)): ?>
  <?php $cart_total = get_cart_total() ?>
  <div class="item item-total">
    <div class="item-total-label"><?php echo trans("total"); ?>
      <div class="item-total-label-amount"><?php echo print_price($cart_total->total, $cart_total->currency); ?>
      </div>
    </div>
  </div>
  <div class="div-btn-popdal-envie">
    <div class="popdal-close-envie btn-close-popdal-envie">Continuer ma sélection</div>
    <a href="<?php echo lang_base_url(); ?>cart/mes-envies" class="btn-popdal-envie-devis">Voir mon devis</a>
  </div>
<?php endif; ?>