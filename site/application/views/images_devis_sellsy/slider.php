<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
            fontFamily: { body: ["Montserrat", "sans-serif"] },
            colors: {
                blue: "#175A72",
                yellow: "#FFBB24",
                dark_yellow: "#FFA916",
                green: "#1AB91A",
                red: "#DF2F2F",
                dark_blue: "#003399",
                orange: "#FB8E0B",
                gray: "#D2D2D2",
                dark_gray: "#B8B8B8",
                light_gray: "#F1F1F1",
            },
            backgroundColor: {
                default: "#ffffff",
                paper: "#FFBB24",
                neutral: "#ECECEC",
            },
            textColor: {
                body: "#262626",
                heading: "#175A72",
            },
            boxShadow: {
                md: "0px 0px 10px rgba(38, 38, 38, 0.1)",
                lg: "0px 0px 10px rgba(38, 38, 38, 0.2)",
                xl: "0px 0px 10px rgba(38, 38, 38, 0.3)",
            },
            },
        },
    };
</script>
<?php $firstimg = null; ?>
<?php $secondimg = null; ?>
<?php $thirdimg = null; ?>
<?php $nbimg = null; ?>
<?php $bigImgProducts = []; ?>
<?php $defaultImgProduct = []; ?>
<div class="div-img-btn-preview slider-img-devis">
	<div class="preview-images-products">
		<!-- slider gauche -->
		<div class="slider-left-vertical">
			<button id="slider-arrow-top">
            <img src="<?= base_url('assets/img/slider_fleche_up.svg') ?>" alt="fleche slider up">
			</button>
			<div class="slider-window">
				<div class="slider-content">
					<?php if (!empty($images)):?>
						<?php $i = 1;?>
						<?php $nbimg = count($images); ?>
						<?php foreach ($images as $image): ?>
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
								<img src="<?php echo $image['url']; ?>" alt="image produit personnalisable">
							</button>
							<?php $i++; ?>
						<?php endforeach;?>
					<?php endif; ?>
				</div>
			</div>
			<button id="slider-arrow-bottom">
				<img src="<?= base_url('assets/img/slider_fleche_down.svg') ?>" alt="fleche slider down">
			</button>
		</div>
		<!-- image du slider actuelle en plus gros -->
		<div class="image-product-mid">
			<?php if (!empty($images)):?>
				<?php $isFirst = true; ?>
				<?php foreach ($images as $image): ?>
					<?php if ($isFirst): ?>
						<img class="mainImage imgSelected" src="<?php echo $image['url']; ?>" alt="image du produit">
						<?php $isFirst = false; ?>
					<?php else: ?>
						<img class="mainImage imgUnselected" src="<?php echo $image['url']; ?>" alt="image du produit">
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
					<?php if($nbimg < 2): ?>
						<img src="<?php echo $firstimg['url'];?>" alt="image du produit">
					<?php else: ?>
						<img src="<?php echo $secondimg['url']; ?>" alt="image du produit"/>
					<?php endif; ?>
				</div>
				<div class="flex-shrink-0 bg-white rounded-2xl w-[210px] h-[210px] flex items-center justify-center shadow-md image-right-bottom">
					<?php if($nbimg < 3): ?>
						<img src=" <?php echo $firstimg['url']; ?>" alt="image du produit">
					<?php else:?>
						<img src="<?php echo $thirdimg['url']; ?>" alt="image du produit"/>
					<?php endif; ?>	
				</div>
			</div>
		</div>
		<div id="modal-preview" class="modal">
			<span class="close">&times;</span>
			<div class="modal-content-container">
				<?php $isFirst = true; ?>
				<?php foreach ($images as $image): ?>
					<?php if ($isFirst): ?>
						<img class="modal-content-img imgModalSelected" src="<?php echo $image['url']; ?>" alt="Product Image">
						<?php $isFirst = false; ?>
					<?php else: ?>
						<img class="modal-content-img imgModalUnselected" src="<?php echo $image['url']; ?>" alt="Product Image">
					<?php endif; ?>
				<?php endforeach; ?>
				<button class="prev-modal"><i class="icon-arrow-slider-left random-arrow-prev" aria-hidden="true"></i></button>
				<button class="next-modal"><i class="icon-arrow-slider-right random-arrow-next" aria-hidden="true"></i></button>
			</div>
		</div>
	</div>
	<button id="download-images" class="btn-download-images">
    	Télécharger les images
	</button>
</div>
<script>
    $(document).ready(function () {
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
		var bigImgProducts = <?php echo json_encode($images); ?>;
	    var defaultImgProduct = <?php echo json_encode($images); ?>;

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
			var imageUrl = $(this).find('img').attr('src');
			$('#modal-preview').css('display', 'block');
			updateModalImageSrc(imageUrl);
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


		$("#download-images").on("click", function() {
			let id_slider = "<?= $id_slider ?>";
			if (!id_slider) {
				console.log("L'ID du slider est introuvable !");
				return;
			}
			data = {
				"id_slider": id_slider
			};
			data[csfr_token_name] = $.cookie(csfr_cookie_name);
			$.ajax({
				url: base_url + 'download/images-devis',
				type: "GET",
				data: data,
				xhrFields: {
					responseType: 'blob'
				},
				success: function(response, status, xhr) {
					let disposition = xhr.getResponseHeader("Content-Disposition");
					if (!disposition) {
						console.error("❌ Aucune en-tête Content-Disposition trouvée !");
						alert("Erreur : Impossible de récupérer le fichier ZIP !");
						return;
					}

					let filename = disposition.split("filename=")[1].replace(/['"]/g, '');
					let blob = new Blob([response], { type: "application/zip" });

					let link = document.createElement("a");
					link.href = window.URL.createObjectURL(blob);
					link.download = filename;
					document.body.appendChild(link);
					link.click();
					document.body.removeChild(link);
				},
				error: function(xhr, status, error) {
					try {
						let errorResponse = JSON.parse(xhr.responseText);
						console.error("🚨 Erreur JSON du serveur:", errorResponse);
						alert("Erreur : " + errorResponse.error);
					} catch (e) {
						console.error("❌ Impossible de parser la réponse du serveur !");
						alert("Erreur inattendue. Consultez la console.");
					}
				}
			});
		});
	});
</script>