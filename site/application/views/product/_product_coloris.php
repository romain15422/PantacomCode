<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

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
				<span class="sparklines <?php if(in_array('sur-mesure', $colors_names) || in_array('pantone', $colors_names)) echo 'multi' ?>" sparkdisableInteraction="true" sparkwidth="30" sparkheight="30" sparkType="pie" sparkOffset="+90"
					values="<?php for($i=0; $i < count($colors_hex); $i++) {echo '1,';} ?>"
					sparksliceColors="[<?php echo implode(',', $colors_hex) ?>]" ></span>
			</div>
			<div class="tooltiptext">
				<?php echo implode(' / ', $colors_names) ?>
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
			<div class="tooltiptext">
					<?php echo $color_data->name ?>
			</div>
	<?php endif ?>
