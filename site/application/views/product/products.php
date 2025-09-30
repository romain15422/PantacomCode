<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Wrapper -->
<div id="wrapper">
	<?php if(empty($_GET)): ?>
		<!-- main slider -->
		<?php if (!empty($slider_items) && $general_settings->index_slider == 1): ?>
		<div class="container-slider">
			<div class="section section-slider">
				<!-- main slider -->
				<?php $this->load->view("partials/_main_slider"); ?>
			</div>
		</div>
		<?php endif; ?>
	<?php endif; ?>
		<!-- form start -->
		<?php echo form_open(current_url(), ['id' => 'form-product-filters', 'method' => 'get']);
			$search = trim($this->input->get('search', TRUE));
			if (!empty($search)):?>
				<input type="hidden" name="search" value="<?php echo html_escape($search); ?>">
			<?php endif; ?>
			<div>
				<div class="product-list-header">				
					<?php if (!empty($category)): ?>
						<?php preg_match("/(<p[^>]*>(.*)<\/p>)/isU",$category->page_description,$matches); ?>
						<?php //if(!empty($matches)): ?>
							<div class="banner-category hide-for-mobile" style='background-image: url(<?php echo base_url(); ?><?php echo $category->banniere; ?>'>
								<div class="banner-category-img">
									<img src="<?php echo '/uploads/mega-nav/' . $category->slug . '.png' ?>" />
								</div>
								<div class="banner-category-content">
									<h1 class="banner-category-title ms-extrabold fs-40"><?php echo html_escape($category->name); ?></h1>
									<?php if ($category->page_description): ?>
										<div id="contenu-banniere" class="banner-category-description ms-regular fs-12"><?php echo $category->page_description; ?></div>
										<div id="lire-suite-banniere" class="lire-la-suite ms-semibold fs-11">Lire la suite...</div>
									<?php endif ?>
								</div>
							</div>
					<?php elseif(isset($fabrication) && $fabrication): ?>
						<div class="banner-category hide-for-mobile">
							<div class="banner-category-img">
								<img src="/assets/img/<?php echo $fabrication ?>.png" alt="">
							</div>
							<div class="banner-category-content">
								<?php preg_match("/(<p[^>]*>(.*)<\/p>)/isU",$page->page_content,$matches); ?>
								<div class="banner-category-description"><?php echo $matches[0] ?>
									<a class="lire-la-suite" href="#lire-la-suite">Lire la suite</a>
								</div>
								
							</div>
						</div>
					<?php else: ?>
						<h2 class="page-title product-list-title display-none"><?php echo trans("products"); ?></h2>
					<?php endif; ?>
					<?php if (!empty($category)): ?>
						<nav id="dynamic-nav">
							<?php foreach($children_categories as $children_category): ?>
								<li>
									<a href="<?php echo base_url(); ?><?php echo $children_category->slug; ?>" class="children-cat"><?php echo $this->category_model->get_category_name_by_lang_not_completed($children_category->id, 2); ?></a>
								</li>
							<?php endforeach; ?>
						</nav>
					<?php endif; ?>
					<!-- a repositionner dans product_list? -->
					<div class="container-filters">
						<div class="button-category-pondere"></div>
						<div class="product-sort-by">
							<span class="span-sort-by ms-medium fs-18"><?php echo trans("sort_by"); ?></span>
							<div class="dropdown sort-select">
								<button type="button" class="btn menu-button-sort" data-toggle="dropdown">
									<img src="/assets/img/fleche-bas.svg" alt="fleche qui pointe vers le bas du menu"/>
								</button>
								<div class="dropdown-menu">
									<button type="submit" id="btn_lowest_price" name="sort" value="lowest_price" class="dropdown-item"><?php echo trans("lowest_price"); ?></button>
									<button type="submit" id="btn_highest_price" name="sort" value="highest_price" class="dropdown-item"><?php echo trans("highest_price"); ?></button>
								</div>
							</div>
						</div>
						<button class="btn btn-filter-products-mobile" type="button" data-toggle="collapse" data-target="#collapseFilters" aria-expanded="false" aria-controls="collapseFilters">
							Filtrer les produits
						</button>
					</div>
				</div>
			</div>
			<?php $this->load->view('product/_product_list'); ?>
			<?php if (!empty($category)): ?>
				<?php if(!empty($category->text_for_products)):?>
					<div class="div-text-seo-cat">
						<div class="text-seo-cat">
							<?php echo $category->text_for_products; ?>
						</div>
						<div class="btn-text-seo-cat">Lire plus...</div>
					</div>
				<?php endif; ?>
			<?php endif; ?>
		<?php echo form_close(); ?>
		<?php if(isset($topWeekProducts) && !empty($topWeekProducts)):?>
			<?php if(empty($_GET)): ?>
				<div class="topweek-products">
					<h3 class="ms-regular fs-34 title-topweek">
						Articles les <span class="ms-bold relative">
							plus consultés <img src="assets/img/petales_blanche.svg"  alt="petal icon"class="petales"/>
						</span>
					</h3>
					<div class="owl-carousel product-slider" id="slider-topweek-product">
						<!--print related posts-->
						<?php
						$count = 0;
						foreach ($topWeekProducts as $item):
								$item = @(object)$item;
								if (!empty($item)):?>
									<?php $class = ($count % 2 == 0) ? 'product-paire' : 'product-impaire'; ?>
									<div class="item col-product <?php echo $class; ?>">
										<?php $this->load->view('product/_product_item', ['product' => $item]); ?>
									</div>
								<?php endif;
							$count++;
						endforeach; ?>
					</div>
				</div>
				<?php $this->load->view("partials/_edito"); ?>
				<article class="article-home">
					<p class="ms-regular fs-10">La société pantacom est située à <span class="ms-bold">Nantes</span> (44300), en Loire Atlantique. L’équipe est composée d'experts dans leur domaine. Nous sommes spécialisés dans l’<span class="ms-bold">objet de communication</span>, les <span class="ms-bold">goodies responsables</span>. Notre objectif est de proposer aux entreprises un catalogue avec 80% de nos produits issus d'une <span class="ms-bold">démarche RSE</span>. Un <span class="ms-bold">objet média</span> peut être éthique par sa provenance, son utilisation, sa fonction et avec une <span class="ms-bold">fabrication Française ou Européenne</span>. Notre rôle est de conseiller les professionnels en proposant des <span class="ms-bold">objets publicitaires durables</span> et <span class="ms-bold">éco-conçus</span> avec des <span class="ms-bold">matériaux recyclés, biologiques et responsables</span>.</p>
					<p class="ms-regular fs-10">La question de notre <span class="ms-bold">impact environnemental</span> est importante pour l’équipe. Nous avons décidé de réaliser un site en éco-conception, qui est un équilibre entre performance et utilisation des ressources.</p>
					<p class="ms-regular fs-10">Nous travaillons en partenariat avec des <span class="ms-bold">spécialistes de l’objet promotionnel</span> afin de vous proposer une <span class="ms-bold">personnalisation de qualité</span>. Pantacom est aussi membre de La Fédération Française des Professionnels de la Communication par l'Objet (2FPCO). Notre priorité est de créer une <span class="ms-bold">relation de confiance</span> en toute transparence, pour être au plus proche de nos clients.</p>
					<p class="ms-regular fs-10">La <span class="ms-bold">communication par l'objet</span> est un moyen efficace d'améliorer la visibilité et l'attractivité des entreprises. Que ce soit lors de salon ou juste en remerciement pour les collaborateurs ou clients, recevoir un <span class="ms-bold">goodies personnalisé</span> fait toujours plaisir.</p>
					<p class="ms-regular fs-10">Notre mentra : "PROPOSER LE BON PRODUIT, À LA BONNE ENTREPRISE, AU BON MOMENT"</p>
					<p class="ms-regular fs-10">Vous avez un projet pour un salon, une conférence, un welcome pack ou des <span class="ms-bold">cadeaux de fin d'année</span> ? Nous vous accompagnons du premier contact au suivi de la livraison pour trouver ensemble la meilleure solution pour votre projet.</p>
					<p class="ms-regular fs-10">Pourquoi choisir pantacom ?</p>
					<ul class="ul-article-home">
						<li class="ms-regular fs-10 li-article-home">Une <span class="ms-bold">équipe dynamique</span>, sympathique, heureuse et surtout réactive !</li>
						<li class="ms-regular fs-10 li-article-home">Des <span class="ms-bold">conseillers experts</span> dans leur domaine avec une expérience solide dans le <span class="ms-bold">monde de l'objet média</span>.</li>
						<li class="ms-regular fs-10 li-article-home">Des <span class="ms-bold">conseils sur-mesure</span> en fonction des projets et un <span class="ms-bold">suivi client irréprochable</span>.</li>
						<li class="ms-regular fs-10 li-article-home">Demandez-nous l'impossible et nous ferons tout ce qu'il faut pour le rendre possible.</li>
					</ul>
				</article>
			<?php endif; ?>
		<?php endif; ?>
		<!--<?php /*if(empty($_GET)): ?>
			<?php if(isset($text_index)): ?>
				<div class="banner-category" id="lire-la-suite">
					<div class="banner-category-content for-home">
						<div class="banner-category-description"><?php echo $text_index->page_content ?></div>
					</div>
				</div>
			<?php endif ?>
		<?php endif*/ ?>-->
		<!-- form end -->
	</div>
</div>
<!-- Wrapper End-->
<script>
	$(document).ready(function() {
		$("#lire-suite-banniere").click(function() {
			var $contenuBanniere = $("#contenu-banniere");
			if ($contenuBanniere.css("max-height") === "175px") {
				$contenuBanniere.css("max-height", "600px");
			} else {
				$contenuBanniere.css("max-height", "175px");
			}
		});
		if ($('#contenu-banniere').length) {
			if ($('#contenu-banniere')[0].scrollHeight > 175) {
				$('#lire-suite-banniere').show();
			}
		}
		// Obtenir les paramètres de l'URL
		var urlParams = new URLSearchParams(window.location.search);

		// Vérifier si le paramètre 'sort' est présent dans l'URL
		if(urlParams.has('sort')) {
			// Obtenir la valeur du paramètre 'sort'
			var sort = urlParams.get('sort');

			// Cacher toutes les divs par défaut
			$('#sort-button-croissant').addClass('display-none');
			$('#sort-button-decroissant').addClass('display-none');

			// Afficher la div correspondante en fonction de la valeur de 'sort'
			switch(sort) {
				case 'lowest_price':
					$('#sort-button-croissant').removeClass('display-none');
					break;
				case 'highest_price':
					$('#sort-button-decroissant').removeClass('display-none');
					break;
			}
		}
		var firstsProductsId = <?php echo isset($firsts_products_id) ? json_encode($firsts_products_id) : 'null'; ?>;
		if(firstsProductsId) {
			sessionStorage.setItem('first_products', JSON.stringify(firstsProductsId));
		}
		<?php if(isset($topWeekProducts) && !empty($topWeekProducts)):?>
			buttonPonderation();
		<?php endif; ?>
		<?php if(isset($category->id) && !empty($category->id) && $this->session->userdata('categoryPageReload')=== "true"): ?>
			var lastproduct = localStorage.getItem('lastproduct');
			var lastProductElement = $('[data-product-id="' + lastproduct + '"]');
			if (lastProductElement.length) {
				$('html, body').animate({
					scrollTop: lastProductElement.offset().top - ($(window).height() / 2)
				}, 300);
			}
		<?php endif; ?>
	});
	if ('scrollRestoration' in history) {
		history.scrollRestoration = 'manual';
	}
	window.addEventListener('pageshow', function(event) {
		window.scrollTo(0, 0);
	});
	$(document).on('sessionStorageChanged', function() {
		<?php if(isset($topWeekProducts) && !empty($topWeekProducts)):?>
			buttonPonderation();
		<?php endif; ?>
	});
	function buttonPonderation(){
		var categoriesPonderationName = JSON.parse(sessionStorage.getItem('category_ponderation_name'));
		var categoryPondere = '';
		var lastTwoPondere = false;
		var href = '';
		if (categoriesPonderationName && categoriesPonderationName.length >= 2) {
			let lastElement = categoriesPonderationName[categoriesPonderationName.length - 1];
			let secondLastElement = categoriesPonderationName[categoriesPonderationName.length - 2];
			if (lastElement === secondLastElement) {
				categoriePondere = lastElement;
				lastTwoPondere = true;
			}
		}

		if (lastTwoPondere === true) {
			var data = {
				name: categoriePondere
			};
			console.log(data);
			var url = base_url + 'home_controller/get_category_url';
			$.ajax({
				url: url,
				method: 'GET',
				data: data,
				dataType: 'json',
				success: function(response) {
					href = response;
					$('.button-category-pondere').html(`
						<div class="troisieme-cercle">
							<div class="deuxieme-cercle">
								<div class="premier-cercle">
									<a href="${href}" class="button-pondere">${categoriePondere}</a>
								</div>
							</div>
						</div>
					`);
					vibrationButton();
				},
				error: function(xhr, status, error) {
					console.error('Erreur lors de la récupération de l\'URL de la catégorie:', error);
				}
			});
		}
		else {
			$('.button-category-pondere').html('');
		}
	};
	function vibrationButton() {
		let repeatCount = 0;
		let maxRepeats = 3;
		let duration = 150;

		function animateVibration() {
			if (repeatCount < maxRepeats) {
				$('.premier-cercle').css('border-color', '#ffb71b');
				setTimeout(function() {
					$('.premier-cercle').css('border-color', 'transparent');
					$('.deuxieme-cercle').css('border-color', '#ffb71b');
				}, duration);
				setTimeout(function() {
					$('.deuxieme-cercle').css('border-color', 'transparent');
					$('.troisieme-cercle').css('border-color', '#ffb71b');
				}, 2 * duration);
				setTimeout(function() {
					$('.troisieme-cercle').css('border-color', 'transparent');
				}, 3 * duration);
				setTimeout(function() {
					repeatCount++;
					animateVibration();
				}, 4 * duration);
			}
		}
		animateVibration();
	};
</script>