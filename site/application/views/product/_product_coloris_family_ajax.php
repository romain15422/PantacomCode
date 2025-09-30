<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>


<?php $colors = [
	"rouge" => "#F7230C",
	"violet" => "#884DA7",
	"bleu" 		=> "#318CE7",
	"vert" => "#1DA765",
	"jaune" 	=> "#FCDC12",
	"marron" 	=> "#A76726",
	"orange" 	=> "#ff8300",
	"rose" => "#FD6C9E",
	"gris" 		=> "#AFAFAF",
	"naturel" => "#F4F3E4",
	"blanc" 	=> "#FFFFFF",
	"transparent" => "#E7ECF1",
	"noir" 		=> "#130E0A",
];

$family = $this->input->get('filter_coloris', TRUE);

?>

<?php $category_id = empty($category) ? '' : $category->id; ?>
<?php 
	$bucketCouleur = $buckets['Couleur'];
	foreach($bucketCouleur as $index => $color) {
		if (empty($color['key'])) {
			unset($bucketCouleur[$index]); // Supprime l'entrée si 'key' est vide
		}
	}
?>
<?php foreach($bucketCouleur as $bucket): ?>
	<?php if($bucket['key'] == 'drapeaux' || empty($bucket['key'])) continue; ?>
	<input type="radio" style="display: none"
		name="filter_coloris"
		id="filter_option_coloris_<?php echo $bucket['key'] ?>"
		 onchange="ajaxSearch();"
		value="<?php echo $bucket['key']; ?>" <?php if($bucket['key'] == $family) echo 'checked' ?>
		>
	<label for="filter_option_coloris_<?php echo $bucket['key'] ?>">
		<div class="color-pastil tooltiptext-trigger js-pastil-coloris <?php if($bucket['key'] == $family) echo 'active' ?>" data-family="<?php echo $bucket['key'] ?>">

			<?php if($bucket['key'] == 'pantone'): ?>
				<img src="/assets/img/pastil-pantone.jpg" alt="pastil multicolor"/>
			<?php elseif($bucket['key'] == 'sur-mesure'): ?>
				<img src="/assets/img/pastil-sur-mesure.jpg" alt="couleur sur mesure"/>
			<?php else: ?>
				<div class="color-pastil-color border" style="background-color: <?php echo $colors[$bucket['key']] ?>"></div>
			<?php endif ?>

		</div>
		<div class="tooltiptext">
				<?php echo $bucket['key'] ?>
		</div>
	</label>

<?php endforeach ?>


<?php /* foreach($colors as $name => $hex):
	$num = count_option_for_color($name, $category_id);
	if($num == 0) continue; ?>
	<input type="radio" style="display: none" name="filter_coloris" id="filter_option_coloris_<?php echo $name ?>" onchange="ajaxSearch();" value="<?php echo $name; ?>" <?php if($family == $name) echo 'checked' ?>>
	<label for="filter_option_coloris_<?php echo $name ?>">
		<div class="color-pastil tooltiptext-trigger js-pastil-coloris <?php if($family == $name) echo 'active' ?>" data-family="<?php echo $name ?>">
				<div class="color-pastil-color border" style="background-color: <?php echo $hex ?>"></div>
		</div>
		<div class="tooltiptext">
				<?php echo $name ?>
		</div>
	</label>
<?php endforeach */ ?>

<?php
/*
$num = count_option_for_color('mesure', $category_id);
	if($num > 0): ?>
	<input type="radio" style="display: none" name="filter_coloris" id="filter_option_coloris_mesure" onchange="ajaxSearch();" value="mesure" <?php if($family == 'mesure') echo 'checked' ?>>
	<label for="filter_option_coloris_mesure">
		<div class="color-pastil tooltiptext-trigger js-pastil-coloris <?php if($family == 'mesure') echo 'active' ?>" data-family="sur-mesure" data-name="sur-mesure">
			<img src="/assets/img/pastil-sur-mesure.jpg"  alt="pastil multicolor"/>
		</div>
		<div class="tooltiptext">sur mesure</div>
	</label>
<?php endif ?>

<?php
$num = count_option_for_color('pantone', $category_id);
	if($num > 0): ?>
	<input type="radio" style="display: none" name="filter_coloris" id="filter_option_coloris_pantone" onchange="ajaxSearch();" value="pantone" <?php if($family == 'pantone') echo 'checked' ?>>
	<label for="filter_option_coloris_pantone">
		<div class="color-pastil tooltiptext-trigger js-pastil-coloris <?php if($family == 'pantone') echo 'active' ?>" data-family="pantone" data-name="pantone">
			<img src="/assets/img/pastil-pantone.jpg"  alt="pastil multicolor"/>
		</div>
		<div class="tooltiptext">pantone</div>
	</label>
<?php endif  */ ?>
