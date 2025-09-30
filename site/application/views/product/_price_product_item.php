<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>


<span class="price">À partir de <?php echo print_price($product->price, $product->currency); ?>

	<div class="mark-product-container" >
		<img src="<?php echo base_url(); ?>assets/img/question.svg" >
	</div>
	<div class="tooltiptext">
			Prix indicatif pour quantité affichée, hors frais de marquage et de port
	</div>

</span>
