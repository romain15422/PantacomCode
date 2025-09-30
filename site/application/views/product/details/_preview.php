<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="display-none" id="cookie-modal">
	<div class="modal-content-youtube">
		<h2>📽️ Pour voir cette vidéo vous devez accepter les cookies marketing!</h2>
		<p>
			YouTube enverra automatiquement des cookies marketing dès que la vidéo sera chargée.  
			Cela ne dépend pas de notre site : nous ne pouvons pas empêcher YouTube de créer ses propres cookies.  
		</p>
		<p>
			En acceptant les <strong>cookies marketing</strong>, vous autorisez aussi nos propres cookies marketing.
		</p>
		<button class="close-modale-cookie-yt">X</button>
	</div>
</div>
<?php $firstimg = null; ?>
<?php $secondimg = null; ?>
<?php $thirdimg = null; ?>
<?php $nbimg = null; ?>
<?php $bigImgProducts = []; ?>
<?php $defaultImgProduct = []; ?>
<div class="div-img-btn-preview">
	<div class="preview-images-products">
		<!-- slider gauche -->
		<div class="slider-left-vertical">
			<button id="slider-arrow-top">
				<img src="<?php echo base_url()?>assets/img/slider_fleche_up.svg" alt="fleche slider up">
			</button>
			<div class="slider-window">
				<div class="slider-content">
					<?php if (!empty($product_images)):?>
						<?php $i = 1;?>
						<?php $nbimg = count($product_images); ?>
						<?php foreach ($product_images as $image): ?>
							<?php if($i == 1):?>
								<?php $firstimg = $image;?>
							<?php endif; ?>
							<?php if($i == 2):?>
								<?php $secondimg = $image;?>
							<?php endif; ?>
							<?php if($i == 3): ?>
								<?php $thirdimg = $image;?>
							<?php endif ; ?>
							<button id="img-n<?php echo $i?>" class="image-slider-left-vertical <?php if($i==1){ echo 'img-left-selected first-img-slider';}?><?php if($i+1 == $nbimg){ echo 'last-img-slider';}?>">
								<img src="<?php echo get_product_image_url($image, 'image_small'); ?>" alt="<?php echo $product->title?> personnalisable">
								<?php $bigImgProducts[] = get_product_image_url($image, 'image_big'); ?>
								<?php $defaultImgProduct[] = get_product_image_url($image, 'image_default'); ?>
							</button>
							<?php $i++; ?>
						<?php endforeach;?>
					<?php endif; ?>
				</div>
			</div>
			<button id="slider-arrow-bottom">
				<img src="assets/img/slider_fleche_down.svg" alt="fleche slider down">
			</button>
		</div>
		<div class="dots-container">
			<?php foreach ($product_images as $index => $image): ?>
				<?php
					$urlimage = get_product_image_url($image, 'image_small');
					preg_match("/-c-(.*?)-c-/", $urlimage, $matches);
					$color = isset($matches[1]) ? $matches[1] : 'default';
				?>
				<button class="slider-dot" data-image-number="<?php echo $index + 1; ?>" data-color="<?php echo $color; ?>"></button>
			<?php endforeach; ?>
		</div>
		<!-- image du slider actuelle en plus gros -->
		<div class="image-product-mid">
			<?php if (!empty($defaultImgProduct)):?>
				<?php $isFirst = true; ?>
				<?php foreach ($defaultImgProduct as $image): ?>
					<?php if ($isFirst): ?>
						<img class="mainImage imgSelected" src="<?php echo $image; ?>" alt="image du produit <?php echo $product->title?>">
						<?php $isFirst = false; ?>
					<?php else: ?>
						<img class="mainImage imgUnselected" src="<?php echo $image; ?>" alt="image du produit <?php echo $product->title?>">
					<?php endif; ?>
				<?php endforeach; ?>
			<?php endif; ?>
			<button class="prev-main"><i class="icon-arrow-slider-left random-arrow-prev" aria-hidden="true"></i></button>
			<button class="next-main"><i class="icon-arrow-slider-right random-arrow-next" aria-hidden="true"></i></button>
		</div>
		<!-- images à droite de la grosse image -->
		<div class="image-product-right">
			<div class="hidden lg:flex flex-col">
				<div class="flex-shrink-0 bg-white rounded-2xl w-[210px] h-[210px] flex items-center justify-center shadow-md image-right-top">
					<?php if(!empty($product_gif)):?>
						<?php foreach($product_gif as $gif):?>
							<img src="<?php echo get_product_image_url($gif, 'image_default'); ?>" alt="gift du produit <?php echo $product->title?>"/>
						<?php endforeach; ?>
					<?php elseif($nbimg < 2): ?>
						<img src="<?php echo get_product_image_url($firstimg, 'image_small');?>" alt="image du produit <?php echo $product->title?>">
					<?php else: ?>
						<img src="<?php echo get_product_image_url($secondimg, 'image_small'); ?>" alt="image du produit <?php echo $product->title?>"/>
					<?php endif; ?>
				</div>
				<div class="flex-shrink-0 bg-white rounded-2xl w-[210px] h-[210px] flex items-center justify-center shadow-md image-right-bottom">
					<?php if(!empty($video)): ?>
						<?php if($video[0]->url_video != "Non renseigné" && $video[0]->url_video != ''):?>
							<?php if($video[1] == 'youtube'): ?>
								<div class="yt-placeholder" width="200" height="112" data-videourl="https://www.youtube-nocookie.com/embed/<?php echo $video[0]->url_video;?>?autoplay=1">
									<img src="/assets/img/pantacom_playeryoutube.png" alt="Aperçu vidéo">
								</div>
							<?php elseif($video[1] == 'vimeo'): ?>
								<iframe title="vimeo-player" src="https://player.vimeo.com/video/<?php echo $video[0]->url_video;?>" width="200" height="112" frameborder="0"    allowfullscreen></iframe>
							<?php endif; ?>
						<?php elseif($video[0]->video_file_name != "Non renseigné" && $video[0]->video_file_name != ''):?>
							<video id="player" playsinline controls width="200" height="112" class="video-product">
								<source src='/uploads/videos/<?php echo $video[0]->video_file_name;?>.mp4' type="video/mp4"/>
							</video>
						<?php endif; ?>
					<?php elseif($nbimg < 3): ?>
						<img src="<?php echo get_product_image_url($firstimg, 'image_small');?>" alt="image du produit <?php echo $product->title?>">
					<?php else:?>
						<img src="<?php echo get_product_image_url($thirdimg, 'image_small'); ?>" alt="image du produit <?php echo $product->title?>"/>
					<?php endif; ?>	
				</div>
			</div>
		</div>
		<div id="modal-preview" class="modal">
			<span class="close">&times;</span>
			<div class="modal-content-container">
				<?php $isFirst = true; ?>
				<?php foreach ($bigImgProducts as $bigImg): ?>
					<?php if ($isFirst): ?>
						<img class="modal-content-img imgModalSelected" src="<?php echo $bigImg; ?>" alt="Product Image">
						<?php $isFirst = false; ?>
					<?php else: ?>
						<img class="modal-content-img imgModalUnselected" src="<?php echo $bigImg; ?>" alt="Product Image">
					<?php endif; ?>
				<?php endforeach; ?>
				<button class="prev-modal"><i class="icon-arrow-slider-left random-arrow-prev" aria-hidden="true"></i></button>
				<button class="next-modal"><i class="icon-arrow-slider-right random-arrow-next" aria-hidden="true"></i></button>
				<?php if(count($product_colors) > 0): ?>
					<div class="coloris-taille-product-modal border-bottom-grey">
						<div class="coloris-product-modal">
							<?php foreach($product_colors as $color_id): ?>
								<?php $this->load->view('product/_product_coloris', ['product_colors' => $color_id]); ?>
							<?php endforeach ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<div class="div-btn-maquette-echantillon">
		<button class="btn-maquette"><img class="img-left-btn-maquette" src="assets/img/img-maquette-l.png" alt="t-shirt en train d'être maquetter">Maquette<img class="img-right-btn-maquette" src="assets/img/fleche-r.png"></button>
		<button class="btn-echantillon"><img class="img-left-btn-echantillon" src="assets/img/img-echantillon-l.png" alt="image d'un évantaille d'échantillon">Échantillon<img class="img-right-btn-echantillon" src="assets/img/fleche-r.png"></button>
	</div>
</div>
<div id="modale-maquette" style="display:none;">
    <div class="modale-maquette">
		<button class="btn-close-modale-m-e">
			<img src="assets/img/croix-jaune.svg" alt="close" class="close-modale-img-m-e">
		</button>
		<div class="title-maquette-echantillon">
			<img src="assets/img/img-maquette-jaune.png" alt="t-shirt en train d'être maquetté" class="modale-maquette-img-l">
			<h3 class="title-modale-maquette-echantillon">Demande de Maquette</h3>
			<img src="assets/img/img-maquette-jaune.png" alt="t-shirt en train d'être maquetté" class="modale-maquette-img-r">
		</div>
        
        <p class="p-modale-maquette-echantillon">Nous traiterons votre demande sous 24 heures maximum.</p>
        <p class="p-modale-maquette-echantillon">Veuillez joindre votre logo ou visuel pour la réalisation de la maquette.</p>
        <?php echo form_open_multipart('maquette_controller/add_maquette', ['id' => 'form-maquette']); ?>
            <div class="formulaire-maquette-echantillon">
                <!-- include message block -->
                <?php $this->load->view('partials/_messages'); ?>
                <!-- form start -->
                <input type="hidden" name="product_id" value="<?php echo $product->id; ?>">
                <div class="flex-column-left">
                    <label class="label-form-modale">Denomination*</label>
                    <div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-8 w-full div-form-contact">
                        <input type="text" class="w-full focus:outline-none ms-regular fs-14" name="societe" placeholder="Nom de l'entreprise, Administration, Association ..." required>
                    </div>
                </div>
                <div class="flex justify-center gap-10 w-full form-m-e-divs">
                    <div class="flex-column-left">
                        <label class="label-form-modale">Nom*</label>
                        <div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-8 w-full div-form-contact">
                            <input type="text" class="w-full focus:outline-none ms-regular fs-14" name="name" placeholder="Nom du Contact" required>
                        </div>
                    </div>
                    <div class="flex-column-left">
                        <label class="label-form-modale">Prénom*</label>
                        <div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-8 w-full div-form-contact">
                            <input type="text" class="w-full focus:outline-none ms-regular fs-14" name="prenom" placeholder="Prénom du Contact" required>
                        </div>
                    </div>
                </div>
                <div class="flex justify-center gap-10 w-full form-m-e-divs">
                    <div class="flex-column-left">
                        <label class="label-form-modale">Email*</label>
                        <div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-8 w-full div-form-contact">
                            <input type="email" class="w-full focus:outline-none ms-regular fs-14" name="mail" placeholder="Email du Contact" pattern="[^@\s]+@[^@\s]+\.[^@\s]+" required>
                        </div>
                    </div>
                    <div class="flex-column-left">
                        <label class="label-form-modale">Téléphone*</label>
                        <div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-8 w-full div-form-contact">
                            <input type="tel" class="w-full focus:outline-none ms-regular fs-14 mask-phone" name="phone" placeholder="N° pour vous joindre" required>
                        </div>
                    </div>
                </div>
				<div class="flex-column-left comment-modale w-full">
					<label class="label-form-modale">Commentaire*</label>
					<div class="lg:flex justify-between items-center border-gray border rounded-2xl py-2 pl-4 pr-3 h-20 w-full div-form-contact">
						<textarea class="w-full h-full focus:outline-none resize-none ms-regular fs-14" name="comment" placeholder="Laissez-nous un complément d’informations." required></textarea>
					</div>
				</div>
				<div style="position: absolute; left: -9999px;">
					<label for="website">commentaire :</label>
					<input type="text" id="website" name="website" autocomplete="off">
				</div>
				<div class="flex-column-left w-full div-add-file">
					<label class="label-fichier"><strong>Vous pouvez joindre votre logo, les formats suivants sont acceptés : .eps, .ai, .pdf et vectorisé. (optionnel)</strong></label>
					<div id="file-inputs-container">
						<div class="file-input-wrapper" id="file-input-1">
							<input type="file" id="file1" name="file1" accept=".eps, .ai, .pdf, .svg" class="btn-file-input-m">
							<label for="file1" class="btn-file-label-m">Choisir un fichier</label>
							<span id="file-name-m" class="file-name-m">Aucun fichier choisi</span>
							<button type="button" class="remove-file-button">&times;</button>
						</div>
					</div>
					<button type="button" id="add-file-button">Ajouter un fichier</button>
				</div>
                <?php generate_recaptcha("maquette"); ?>
                <div class="flex justify-center w-full">
                    <button type="submit" class="bg-blue py-1 rounded-full button-maquette" id="submit-maquette">
                        Envoyer ma demande
                    </button>
                    <p class="display-none fs-14 text-green text-confirmation-maquette">
                    </p>
                </div>
            </div>
        <?php echo form_close(); ?>
    </div>
</div>
<div id="modale-echantillon" style="display:none;">
	<div class="modale-echantillon">
		<button class="btn-close-modale-m-e">
			<img src="assets/img/croix-jaune.svg" alt="close" class="close-modale-img-m-e">
		</button>
		<div class="title-maquette-echantillon">
			<img src="assets/img/img-echantillon-jaune.png" alt="image d'un évantaille d'échantillon" class="modale-echantillon-img-l">
			<h3 class="title-modale-maquette-echantillon">Demande d'Echantillon</h3>
			<img src="assets/img/img-echantillon-jaune.png" alt="image d'un évantaille d'échantillon" class="modale-echantillon-img-r">
		</div>
		<p class="p-modale-maquette-echantillon">Nous traiterons votre demande sous 24 heures maximum.</p>
		<?php echo form_open_multipart('echantillon_controller/add_echantillon',['id' => 'form-echantillon']); ?>
			<div class="formulaire-maquette-echantillon">
				<!-- include message block -->
				<?php $this->load->view('partials/_messages'); ?>
				<!-- form start -->
				<input type="hidden" name="product_id" value="<?php echo $product->id; ?>">
				<div class="flex-column-left">
					<label class="label-form-modale">Denomination*</label>
					<div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-8 w-full div-form-contact">
						<input type="text" class="w-full focus:outline-none ms-regular fs-14" name="societe" placeholder="Nom de l'entreprise, Administration, Association ..." required>
					</div>
				</div>
				<div class="flex justify-center gap-10 w-full form-m-e-divs">
					<div class="flex-column-left">
						<label class="label-form-modale">Nom*</label>
						<div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-8 w-full div-form-contact">
							<input type="text" class="w-full focus:outline-none ms-regular fs-14" name="name" placeholder="Nom du Contact" required>
						</div>
					</div>
					<div class="flex-column-left">
						<label class="label-form-modale">Prénom*</label>
						<div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-8 w-full div-form-contact">
							<input type="text" class="w-full focus:outline-none ms-regular fs-14" name="prenom" placeholder="Prénom du Contact" required>
						</div>
					</div>
				</div>
				<div class="flex justify-center gap-10 w-full form-m-e-divs">
					<div class="flex-column-left">
						<label class="label-form-modale">Email*</label>
						<div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-8 w-full div-form-contact">
							<input type="email" class="w-full focus:outline-none ms-regular fs-14" name="mail" placeholder="Email du Contact" pattern="[^@\s]+@[^@\s]+\.[^@\s]+" required>
						</div>
					</div>
					<div class="flex-column-left">
						<label class="label-form-modale">Téléphone*</label>
						<div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-8 w-full div-form-contact">
							<input type="tel" class="w-full focus:outline-none ms-regular fs-14 mask-phone" name="phone" placeholder="N° pour vous joindre" required>
						</div>
					</div>
				</div>
				<div class="flex justify-center gap-10 w-full form-m-e-divs">
					<div class="flex-column-left w-full">
						<label class="label-form-modale">Adresse*</label>
						<div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-8 w-full div-form-contact">
							<input type="text" class="w-full focus:outline-none ms-regular fs-14" name="adresse" placeholder="Adresse de contact" required>
						</div>
					</div>
				</div>
				<div class="flex justify-center gap-10 w-full form-m-e-divs">
					<div class="flex-column-left">
						<label class="label-form-modale">Code Postal*</label>
						<div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-8 w-full div-form-contact">
							<input type="number" class="w-full focus:outline-none ms-regular fs-14" name="code_postal" placeholder="CP" required>
						</div>
					</div>
					<div class="flex-column-left">
						<label class="label-form-modale">Ville*</label>
						<div class="lg:flex justify-between items-center border-gray border rounded-full pl-4 pr-3 h-8 w-full div-form-contact">
							<input type="text" class="w-full focus:outline-none ms-regular fs-14" name="ville" placeholder="Ville" required>
						</div>
					</div>
				</div>
				<div style="position: absolute; left: -9999px;">
					<label for="website2">commentaire :</label>
					<input type="text" id="website2" name="website2" autocomplete="off">
				</div>
				<div class="flex justify-center gap-10 w-full form-m-e-divs">
					<div class="flex-column-left w-full">
						<label class="label-form-modale">Pays*</label>
						<select id="countries" name="pays" class="form-control form-placeholder-devis-country  max-width-form">
							<option value="" selected><?php echo trans("select_country"); ?></option>
							<?php foreach ($countries as $item): ?>
								<option value="<?php echo html_escape($item->name); ?>"><?php echo html_escape($item->name); ?></option>
							<?php endforeach; ?>
						</select required>
					</div>
				</div>
				<div class="flex-column-left comment-modale w-full">
					<label class="label-form-modale">Commentaire*</label>
					<div class="lg:flex justify-between items-center border-gray border rounded-2xl py-2 pl-4 pr-3 h-20 w-full div-form-contact">
						<textarea class="w-full h-full focus:outline-none resize-none ms-regular fs-14" name="comment" placeholder="Laissez-nous un complément d’informations :
							couleur souhaitée, capacité (clé USB), taille si textile…" required ><?php echo old('message'); ?></textarea>
					</div>
				</div>
					<?php generate_recaptcha('echantillon'); ?>
				<div class="flex justify-center w-full">
					<button type="submit" class="bg-blue py-1 rounded-full button-echantillon" id="submit-echantillon">
						Envoyer ma demande
					</button>
					<p class="display-none ms-regular fs-14 text-green text-confirmation-echantillon ">
					</p>
				</div>
			</div>
		<?php echo form_close(); ?>
	</div>
</div>
<script>
    $(document).ready(function () {

		const $formMaquette = $('#form-maquette');
        const $submitBtnMaquette = $('#submit-maquette');

        // Vérifie si le formulaire maquette est présent
        if ($formMaquette.length && $submitBtnMaquette.length) {
            $submitBtnMaquette.prop('disabled', true).addClass('cursor-not-allowed');
        }

		// Fonction appelée UNIQUEMENT par le reCAPTCHA du formulaire maquette
		
		const $formEchantillon = $('#form-echantillon');
        const $submitBtnEchantillon = $('#submit-echantillon');

        // Vérifie si le formulaire maquette est présent
        if ($formEchantillon.length && $submitBtnEchantillon.length) {
            $submitBtnEchantillon.prop('disabled', true).addClass('cursor-not-allowed');
        }

        setTimeout(function () {
            $(".product-video-preview").css("opacity", "1");
        }, 300);
        setTimeout(function () {
            $(".product-audio-preview").css("opacity", "1");
        }, 300);

		function selectButton($button) {
			var $currentSelected = $('.img-left-selected');
			if ($currentSelected.is($button)) return; // Si le bouton cliqué est déjà sélectionné, rien à faire

			var screenWidth = $(window).width();
    		var isMobile = screenWidth < 768; // ou tout autre seuil que vous utilisez pour le mode mobile
			$currentSelected.removeClass('img-left-selected');
			$button.addClass('img-left-selected');
			updateMainImageSrc();
			var buttonId = $button.attr('id');
			var imageNumber = parseInt(buttonId.replace('img-n', ''), 10);
			var newTranslationValue;
			if (isMobile) {
				// En mode mobile, chaque image fait 280px de large
				newTranslationValue = (imageNumber - 1) * 280;
			} else {
				if (imageNumber <= totalImages - 3) {
					newTranslationValue = (imageNumber - 1) * buttonHeightWithMargin;
				} else {
					newTranslationValue = stopHeight;
				}
			}
			$('.slider-content').css("transform", "translateY(-" + newTranslationValue + "px)");
			// Mise à jour de l'état actif des ronds
			$('.slider-dot').removeClass('active');
    		$('.slider-dot[data-image-number="' + imageNumber + '"]').addClass('active');
		}

		// Gestionnaire d'événements pour les clics sur les boutons
		$('.image-slider-left-vertical').on('click', function() {
			selectButton($(this));
		});

		var totalImages = <?php echo $nbimg; ?>;
		var scrollSensitivity = 70;
		var dragSensitivity = 100;

		var buttonHeightWithMargin = 113;
		var stopHeight = (totalImages - 4) * buttonHeightWithMargin;
		var bigImgProducts = <?php echo json_encode($bigImgProducts); ?>;
		var defaultImgProduct = <?php echo json_encode($defaultImgProduct); ?>;

		function updateMainImageSrc() {
			var $selectedImage = $('.img-left-selected');
			var selectedId = $selectedImage.attr('id');
			var imageNumber = parseInt(selectedId.replace('img-n', ''), 10);

			var $currentMainImage = $('.mainImage.imgSelected');
			var $newMainImage = $('.mainImage').eq(imageNumber - 1);

			$currentMainImage.removeClass('imgSelected').addClass('imgUnselected');
			$newMainImage.removeClass('imgUnselected').addClass('imgSelected');

		}

		function updateModalImageSrc(imageUrl) {
			// Extraire le numéro de l'image de l'URL
			var imgNumberPattern = /-(\d+)\.webp$/;
			var match = imageUrl.match(imgNumberPattern);
			if (match) {
				var imgNumber = parseInt(match[1], 10);
				var found = false;
				// Parcourir toutes les images de la modale
				$('.modal-content-img').each(function() {
					var modalImgSrc = $(this).attr('src');
					var modalMatch = modalImgSrc.match(imgNumberPattern);
					
					if (modalMatch && parseInt(modalMatch[1], 10) === imgNumber) {
						found = true;
						// Supprimer la classe imgModalSelected de toutes les images
						$('.modal-content-img').removeClass('imgModalSelected').addClass('imgModalUnselected');
						// Ajouter la classe imgModalSelected à l'image correspondante
						$(this).removeClass('imgModalUnselected').addClass('imgModalSelected');
						return false;
					}
				});
				if (!found) {
					console.warn("Image number " + imgNumber + " not found in modal images.");
				}
			} else {
				console.error("Invalid image URL format: " + imageUrl);
			}
		}

		$('.mainImage').on('click', function() {
			var imageUrl = $(this).attr('src');
			$('#modal-preview').css('display', 'block');
			updateModalImageSrc(imageUrl);
		});

		$('.image-right-top').on('click', function() {
			var imageUrl = $(this).find('img').attr('src');
			$('#modal-preview').css('display', 'block');
			updateModalImageSrc(imageUrl);
		});

		$('.image-right-bottom').on('click', function() {
			var $this = $(this);
			if ($this.find('.yt-placeholder').length > 0) {
				return;
			}
			var imageUrl = $(this).find('img').attr('src');
			$('#modal-preview').css('display', 'block');
			updateModalImageSrc(imageUrl);
		});

		$('.btn-echantillon').on('click', function() {
			$('#modale-maquette').css('display', 'none');
			$('#modale-echantillon').css('display', 'block');
		});

		$('.btn-maquette').on('click', function() {
			$('#modale-echantillon').css('display', 'none');
			$('#modale-maquette').css('display', 'block');
		});

		$('.btn-close-modale-m-e').on('click', function() {
			$('#modale-maquette').css('display', 'none');
			$('#modale-echantillon').css('display', 'none');
		});

		function showPrevImageMain() {
			var $currentSelectedMain = $('.mainImage.imgSelected');
			var $prevMainImage = $currentSelectedMain.prev('.mainImage');
			if ($prevMainImage.length === 0) {
				$prevMainImage = $('.mainImage').last();
			}
			$currentSelectedMain.removeClass('imgSelected').addClass('imgUnselected');
			$prevMainImage.removeClass('imgUnselected').addClass('imgSelected');

			var prevMainIndex = $prevMainImage.index('.mainImage');
			var $currentSelectedLeft = $('.img-left-selected');
			var $prevLeftImage = $('#img-n' + (prevMainIndex + 1));
			$currentSelectedLeft.removeClass('img-left-selected');
			$prevLeftImage.addClass('img-left-selected');

			scrollToSelectedImage(prevMainIndex + 1);
		}

		function showNextImageMain() {
			var $currentSelectedMain = $('.mainImage.imgSelected');
			var $nextMainImage = $currentSelectedMain.next('.mainImage');
			if ($nextMainImage.length === 0) {
				$nextMainImage = $('.mainImage').first();
			}
			$currentSelectedMain.removeClass('imgSelected').addClass('imgUnselected');
			$nextMainImage.removeClass('imgUnselected').addClass('imgSelected');

			var nextMainIndex = $nextMainImage.index('.mainImage');
			var $currentSelectedLeft = $('.img-left-selected');
			var $nextLeftImage = $('#img-n' + (nextMainIndex + 1));
			$currentSelectedLeft.removeClass('img-left-selected');
			$nextLeftImage.addClass('img-left-selected');

			scrollToSelectedImage(nextMainIndex + 1);
		}



		function showNextImage() {
			var $selectedImage = $('.imgModalSelected');
			var $nextImage = $selectedImage.next('.modal-content-img');
			if ($nextImage.length === 0) {
				$nextImage = $('.modal-content-img').first();
			}
			$selectedImage.removeClass('imgModalSelected').addClass('imgModalUnselected');
			$nextImage.removeClass('imgModalUnselected').addClass('imgModalSelected');
		}

		function showPrevImage() {
			var $selectedImage = $('.imgModalSelected');
			var $prevImage = $selectedImage.prev('.modal-content-img');
			if ($prevImage.length === 0) {
				$prevImage = $('.modal-content-img').last();
			}
			$selectedImage.removeClass('imgModalSelected').addClass('imgModalUnselected');
			$prevImage.removeClass('imgModalUnselected').addClass('imgModalSelected');
		}

		function moveImages(direction) {
			var $selectedImage = $('.img-left-selected');
			var selectedId = $selectedImage.attr('id');
			var imageNumber;
			var screenWidth = $(window).width();
    		var isMobile = screenWidth < 768;

			if (selectedId && selectedId.startsWith('img-n')) {
				imageNumber = parseInt(selectedId.replace('img-n', ''), 10);
			} else {
				console.warn("The selected image ID format is not as expected!");
				return;
			}

			if (direction === "up") {
				if (imageNumber > 1) imageNumber--;
			} else {
				if (imageNumber < totalImages) imageNumber++;
			}

			$selectedImage.removeClass('img-left-selected');
			$('#img-n' + imageNumber).addClass('img-left-selected');

			updateMainImageSrc();
		
			if (isMobile) {
				// Logique pour le mode mobile
				newTranslationValue = (imageNumber - 1) * 280;
				$('.slider-content').css("transform", "translateY(-" + newTranslationValue + "px)");
				// Mise à jour des dots
				$('.slider-dot').removeClass('active');
    			$('.slider-dot[data-image-number="' + imageNumber + '"]').addClass('active');
			} else {
				// Logique pour le mode non mobile
				if (imageNumber <= totalImages - 3) {
					newTranslationValue = (imageNumber - 1) * buttonHeightWithMargin;
				} else {
					newTranslationValue = stopHeight;
				}
				$('.slider-content').css("transform", "translateY(-" + newTranslationValue + "px)");
			}
		}

		$('#slider-arrow-top, #slider-arrow-bottom').on('click', function() {
			if ($(this).attr('disabled')) return;
			$(this).attr('disabled', 'disabled');
			var direction = $(this).is('#slider-arrow-top') ? "up" : "down";
			moveImages(direction);
			$('.slider-dot').removeClass('dot-active');
    		var imageNumber = 
    		$('.slider-dot[data-image-number="' + imageNumber + '"]').addClass('dot-active');
			setTimeout(() => $(this).removeAttr('disabled'), 200);
		});

		$('.slider-window').on('wheel', function(e) {
			e.preventDefault();
			if (Math.abs(e.originalEvent.deltaY) > scrollSensitivity) {
				var direction = e.originalEvent.deltaY > 0 ? "down" : "up";
				moveImages(direction);
			}
		});

		let isDragging = false;
		let startDragY;

		$('.slider-content').on('mousedown', function(e) {
			isDragging = true;
			startDragY = e.pageY;
		});

		$(document).on('mousemove', function(e) {
			if (!isDragging) return;
			let dy = e.pageY - startDragY;
			if (Math.abs(dy) > dragSensitivity) {
				let direction = dy > 0 ? "up" : "down";
				moveImages(direction);
				startDragY = e.pageY;
			}
		});

		$(document).on('mouseup', function() {
			isDragging = false;
		});

		$('.image-slider-left-vertical img').on('dragstart', function(e) {
			e.preventDefault();
		});

		// Helper function to convert a string to a URL-friendly slug
		function string_to_slug(str) {
			// Remplacer les apostrophes par des tirets
			str = str.replace(/'/g, '-');
			// Remplacer les slashs entourés par des espaces par des tirets
			str = str.replace(/\s\/\s/g, '-');
			// Remplacer les espaces par des tirets
			str = str.replace(/\s+/g, '-');
			// Enlever les accents
			str = str.normalize("NFD").replace(/[\u0300-\u036f]/g, "");
			// Enlever les caractères non alphanumériques
			str = str.replace(/[^a-zA-Z0-9\-]/g, '');
			// Convertir la chaîne en minuscules
			str = str.toLowerCase();
			return str;
		}

		function scrollToSelectedImageMain(imageNumber) {
			var screenWidth = $(window).width();
			var isMobile = screenWidth < 768;
			var newTranslationValue;

			if (isMobile) {
				newTranslationValue = (imageNumber - 1) * 280;
			} else {
				if (imageNumber <= totalImages - 3) {
					newTranslationValue = (imageNumber - 1) * buttonHeightWithMargin;
				} else {
					newTranslationValue = stopHeight;
				}
			}
			$('.slider-content').css("transform", "translateY(-" + newTranslationValue + "px)");
		}

		function scrollToSelectedImage() {
            var $selectedImage = $('.img-left-selected');
            var selectedId = $selectedImage.attr('id');
            var imageNumber = parseInt(selectedId.replace('img-n', ''), 10);

            var newTranslationValue;
            if (imageNumber <= totalImages - 4) {
                newTranslationValue = (imageNumber - 1) * buttonHeightWithMargin;
            } else {
                newTranslationValue = stopHeight;
            }

            $('.slider-content').css({
				'transition': 'transform 0.3s ease-in-out',
				'transform': 'translateY(-' + newTranslationValue + 'px)'
			});
        }

		$('.js-pastil-coloris').click(function(event) {
			var screenWidth = $(window).width();
			const $this = $(this);
			let colorName = $this.data('name').toLowerCase();
			colorName = string_to_slug(colorName);
			if (screenWidth < 768) { // Seulement en version mobile
				// Trouver et cliquer sur le dot correspondant
				$('.slider-dot').each(function() {
					var dotColor = $(this).data('color');
					if (dotColor === colorName) {
						$(this).click();
						return false; // Arrêter la boucle .each() une fois le dot trouvé
					}
				});
			}
			else{
				// Select photo in carousel
				$('.dots-container img').each(function() {
					if ($(this).attr('src').indexOf('-c-' + colorName + '-c-') >= 0) {
						$(this).parent().click();
					}
				});
				// Update main image
				$('.image-slider-left-vertical').each(function() {
					const imgSrc = $(this).find('img').attr('src');
					const colorPattern = new RegExp(`-c-${colorName}-c-`);
    				if (colorPattern.test(imgSrc)) {
						// Désélectionnez le bouton précédemment sélectionné
						$('.img-left-selected').removeClass('img-left-selected');

						// Sélectionnez le bouton qui correspond à la couleur cliquée
						$(this).addClass('img-left-selected');

						// Update the main image with the fade effect
						updateMainImageSrc();
						scrollToSelectedImage();

						// Pour arrêter .each() une fois que nous avons trouvé l'image correspondante
						return false;
					}
				});
				//update image in modal.
				$('.modal-content-img').each(function() {
					const imgSrc = $(this).attr('src');
					const colorPattern = new RegExp(`-c-${colorName}-c-`);
					if (colorPattern.test(imgSrc)) {
						// Désélectionnez l'image précédemment sélectionnée
						$('.imgModalSelected').addClass('imgModalUnselected');
						$('.imgModalSelected').removeClass('imgModalSelected');
						

						// Sélectionnez l'image qui correspond à la couleur cliquée
						$(this).addClass('imgModalSelected');
						return false;
					}
				});
			}
		});
	
		// Lorsque l'élément avec la classe 'close' est cliqué...
		$('.close').on('click', function() {
			// Masque la boîte modale
			$('#modal-preview').css('display', 'none');
		});

		// Lorsqu'on clique en dehors de l'image...
		$('#modal-preview').on('click', function(event) {
			if ($(event.target).is('.modal')) {
				// Masque la boîte modale
				$('#modal-preview').css('display', 'none');
			}
		});
		// lorsqu'on clique sur une des dots en dessous du slider
		$('.slider-dot').on('click', function() {
			var imageNumber = $(this).data('image-number');
			selectButton($('#img-n' + imageNumber));
		});
		// Initialiser la première dot comme active
		$('.slider-dot[data-image-number="1"]').addClass('active');
		
		var productId = <?php echo $product->id; ?>;
    	localStorage.setItem('lastproduct', productId);
		$('.prev-modal').on('click', function() {
			showPrevImage();
		});

		$('.next-modal').on('click', function() {
			showNextImage();
		});

		$('.prev-main').on('click', function() {
			showPrevImageMain();
		});

		$('.next-main').on('click', function() {
			showNextImageMain();
		});
	});
	function recaptchaCallbackMaquette() {
		const $formMaquette = $('#form-maquette');
		const $submitBtnMaquette = $('#submit-maquette');

		if ($formMaquette.length && $submitBtnMaquette.length) {
			$submitBtnMaquette.prop('disabled', false).removeClass('cursor-not-allowed');
		}
	}
	function recaptchaCallbackEchantillon() {
		const $formEchantillon = $('#form-echantillon');
		const $submitBtnEchantillon = $('#submit-echantillon');

		if ($formEchantillon.length && $submitBtnEchantillon.length) {
			$submitBtnEchantillon.prop('disabled', false).removeClass('cursor-not-allowed');
		}
	}
</script>

