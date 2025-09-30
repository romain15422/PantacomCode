<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>


<div class="owl-carousel owl-theme product-slider banner-criteres_eco">
	<?php foreach($criteres_eco as $critere_eco): ?>
		<div class="critere_eco-container">
			<div class="critere_eco-card" style="background-color: <?php echo $critere_eco->hex ?>">
				<div class="critere_eco-title"><?php echo $critere_eco->title ?></div>
				<div class="critere_eco-content"><?php echo $critere_eco->critere_eco_content ?></div>
			</div>
			<figure class="image">
			    <img src="<?php echo $critere_eco->background_url ?>" alt="<?php echo $critere_eco->title ?>">
			</figure>
		</div>
	<?php endforeach ?>
</div>
