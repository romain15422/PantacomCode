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

$color_selected = $this->input->get('filter_coloris', TRUE);
?>

<?php $category_id = empty($category) ? '' : $category->id; ?>

<?php foreach($buckets['Couleur']['values']['buckets'] as $bucket): ?>
	<?php if($bucket['key'] == 'drapeaux' || empty($bucket['key'])) continue; ?>
	<input type="radio" style="display: none"
		name="filter_coloris"
		id="filter_option_coloris_<?php echo $bucket['key'] ?>"
		onchange="this.form.submit();"
		value="<?php echo $bucket['key']; ?>" <?php if($bucket['key'] == $color_selected) echo 'checked' ?>
		>
	<label for="filter_option_coloris_<?php echo $bucket['key'] ?>">
		<div class="color-pastil tooltiptext-trigger js-pastil-coloris color-pastil-home<?php if($bucket['key'] == $color_selected) echo 'active' ?>" data-family="<?php echo $bucket['key'] ?>">

			<?php if($bucket['key'] == 'pantone'): ?>
				<img src="/assets/img/pastil-pantone.jpg"  alt="pastil multicolor"/>
				<div>&nbsp &nbsp<?php echo $bucket['key'] ?></div>
			<?php elseif($bucket['key'] == 'sur-mesure'): ?>
				<img src="/assets/img/pastil-sur-mesure.jpg"  alt="couleur sur meseure"/>
				<div>&nbsp &nbsp<?php echo $bucket['key'] ?></div>
			<?php else: ?>
				<div class="color-pastil-color border" style="background-color: <?php echo $colors[$bucket['key']] ?>"></div>
				<div>&nbsp &nbsp<?php echo $bucket['key'] ?></div>
			<?php endif ?>

		</div>
		<div class="tooltiptext">
				<?php echo $bucket['key'] ?>
		</div>
	</label>

<?php endforeach ?>
