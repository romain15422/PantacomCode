<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php $stickers = get_stickers(); ?>
<div class="sticker-nav fixed-top">
	<div class="container">
		<ul class="nav navbar-nav mega-menu-right">
			<li class="nav-item">
				<a href="/nos-services" id="nav-mobile-nos-services" class="main-nav-right">
					Nos Services
				</a>
				<ul id="nav-mobile-dropdown-menu" class="dropdown-menu-right">
					<li>
						<img class="img-menu-deroulant" src="/assets/img/services/manutention-bleu.png" alt="">
						<a href="/nos-services/nos-missions">Nos missions</a>
					</li>
					<li>
						<img class="img-menu-deroulant" src="/assets/img/services/stockage-bleu.png" alt="">
						<a href="/nos-services/logistique">Logistique</a>
					</li>
					<li>
						<img class="img-menu-deroulant" src="/assets/img/services/studio-bleu.png" alt="">
						<a href="/nos-services/studio-graphique">Studio Graphique</a>
					</li>
					<li>
						<img class="img-menu-deroulant" src="/assets/img/services/eshop-bleu.png" alt="">
						<a href="/nos-services/votre-e-shop">Votre E-Shop</a>
					</li>
					<li>
						<img class="img-menu-deroulant" src="/assets/img/services/marquages-bleu.png" alt="">
						<a href="/techniques-de-marquage">Nos Marquages</a>
					</li>
					<li>
						<img class="img-menu-deroulant" src="/assets/img/services/conseils-bleu.png" alt="">
						<a href="/nos-services/nos-expertises">Conseils en <br>Communication</a>
					</li>
				</ul>
			</li>
			<li class="nav-item <?php echo isset($slug) && $slug == 'foire-aux-questions' ? 'active' : '' ?>">
				<a href="/foire-aux-questions" class="main-nav-right">
					FAQ
				</a>
			</li>
			<li class="nav-item <?php echo isset($slug) && $slug == 'notre-demarche-rse' ? 'active' : '' ?>">
				<a href="/notre-demarche-rse" class="main-nav-right">
					RSE
				</a>
			</li>
			<li class="nav-item <?php echo isset($slug) && $slug == 'contact' ? 'active' : '' ?>">
				<a href="/contact" class="main-nav-right">
					Contact
				</a>
			</li>
		</ul>
		<ul class="mega-menu-left">
			<?php foreach($stickers as $sticker): ?>
				<?php if($sticker->order == 0) {continue; } ?>
				<li class="sticker-nav-item <?php //echo isset($slug) && $slug == 'blog' ? 'active' : '' ?>" style="border-color: <?php echo $sticker->hex ?>">
					<a href="<?php echo $sticker->link ?>" onMouseOver="this.style.color='<?php echo $sticker->hex ?>'" onMouseOut="this.style.color='#222'">
						<img src="/uploads/stickers/<?php echo $sticker->icon_url ?>" />
						<div><?php echo $sticker->title ?></div>
					</a>
				</li>
			<?php endforeach ?>
		</ul>
	</div>
</div>
