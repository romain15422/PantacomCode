<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>


<?php $product_colors_list = explode('/', $product_colors) ?>

<?php if(count($product_colors_list) > 1): ?>

	<?php
		$colors_hex = [];
		$colors_names = [];
		foreach($product_colors_list as $color_id) {
			$color_data = get_encre_datas($color_id);
			$colors_hex[] = $color_data->hex;
			$colors_names[] = $color_data->name;
		} ?>

		<div class="color-pastil border tooltiptext-trigger js-pastil-encre droplet" data-encre-id="<?php echo $product_colors ?>" data-name="<?php echo implode(' / ', $colors_names) ?>">
			<span class="sparklines" sparkdisableInteraction="true" sparkwidth="30" sparkheight="30" sparkType="pie" sparkOffset="+90"
				values="<?php for($i=0; $i < count($colors_hex); $i++) {echo '1,';} ?>"
				sparksliceColors="[<?php echo implode(',', $colors_hex) ?>]"></span>
		</div>
		<div class="tooltiptext">
				<?php echo implode(' / ', $colors_names) ?>
		</div>

<?php  else:  ?>

	<?php $color_data = get_encre_datas($product_colors); ?>

	<?php if($color_data->family == 'multicouleur'): ?>
		<div class="color-pastil tooltiptext-trigger js-pastil-encre droplet" data-encre-id="<?php echo $color_data->id ?>" data-name="multicouleur">
			<img src="/assets/img/pastil-sur-mesure.jpg" />
		</div>
	<?php /* elseif($color_data->name == 'mine 4 couleurs'): ?>
		<div class="color-pastil border tooltiptext-trigger js-pastil-encre droplet" data-encre-id="<?php echo $color_data->id ?>" data-name="mine 4 couleurs">
			<span class="sparklines" sparkdisableInteraction="true" sparkwidth="30" sparkheight="30" sparkType="pie" sparkOffset="+90" values="[1, 1, 1, 1]" sparksliceColors="[#006400, #0000FF, #000000, #FF0000]"></span>
		</div>
		<?php */ ?>
	<?php else: ?>
		<div class="color-pastil tooltiptext-trigger js-pastil-encre droplet" data-encre-id="<?php echo $color_data->id ?>"  data-name="<?php echo $color_data->name ?>">
				<div class="color-pastil-color" style="background-color: <?php echo $color_data->hex ?>; border-radius: 0"></div>
		</div>
	<?php endif ?>

	<div class="tooltiptext">
			<?php echo $color_data->name ?>
	</div>
<?php endif ?>
