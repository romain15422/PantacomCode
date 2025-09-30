<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Wrapper -->
<div id="wrapper" class="index-wrapper">

	<!-- main slider -->
	<!--<div class="container-slider">
		<?php/* if (!empty($slider_items) && $general_settings->index_slider == 1): ?>
			<div class="section section-slider">
				<?php $this->load->view("partials/_main_slider"); ?>
			</div>
		<?php endif; */?>
	</div>-->

	<!-- main texte -->
	<div class="container">
		<h1 class="index-title"><?php echo html_escape($settings->site_title); ?></h1>
		<div class="row-custom row-bn">
			<?php $this->load->view("partials/_ad_spaces", ["ad_space" => "index_1", "class" => ""]); ?>
		</div>
		<div class="banner-category hide-for-mobile">
			<div class="banner-category-content for-home">
				<?php preg_match("/(<p[^>]*>(.*)<\/p>)/isU",$text_index->page_content,$matches); ?>
				<div class="banner-category-description"><?php echo $matches[0] ?>
					<a class="lire-la-suite" href="#lire-la-suite">Lire la suite</a>
				</div>
			</div>
		</div>

		<!-- Banner -->
		<?php if(!empty($banners)): ?>
			<?php $this->load->view("partials/_banners_sliders"); ?>
		<?php endif ?>



		<div class="section section-latest-products">
			<div class="clearfix"></div>
			<div class="row row-product">
				<!--print products-->
				<?php $n = 0; $rand = rand(1, 22); ?>
				<?php foreach ($products as $product): $n++ ?>
					<?php if($n == $rand):

						$items = [
							['bagagerie-et-textile', 'Bagagerie et textile'],
							['art-de-la-table', 'Art de la table'],
							['art-de-vivre-a-la-francaise', 'Art de vivre à la française'],
							['fabrication-sur-mesure', 'Fabrication sur mesure'],
							['high-tech', 'High tech'],
							['pour-la-planete', 'Pour la planète'],
							['temps-forts-de-lannee', 'Temps forts de l\'année']
						];
						$item = $items[array_rand($items)];
						?>
						<div class="col-6 col-sm-6 col-md-4 col-lg-3 col-product">
							<a class="product-item-link" href="<?php echo $item[0] ?>">
								<div class="mask"></div>
								<span><?php echo $item[1] ?></span>
							</a>
						</div>
					<?php endif ?>
					<div class="col-6 col-sm-6 col-md-4 col-lg-3 col-product">
						<?php $product = get_product($product['_id']); ?>
						<?php $this->load->view('product/_product_item', ['product' => $product, 'promoted_badge' => false]); ?>
					</div>
				<?php endforeach; ?>

			</div>

			<div class="product-list-show-more">
				<a href="show_more_article" class="show_more_article" id="paginate-show-more">
					<i class="icon-arrow-down"></i>  Afficher plus d'Objets de communication <i class="icon-arrow-down"></i>
				</a>
				<img class="ajax-loader" src="/assets/img/ajax-loader.gif" alt="trois petits points"/>
				<input type="hidden" id="paginate-offset" value="1" />
			</div>

			<?php /*
			<div class="product-list-pagination">
				<div class="float-right">
					<ul class="pagination pagination-numeric">
						<li class="page-num <?php if($par_page == 50) echo 'active' ?>"><a href="<?php echo lang_base_url()  ?>/?page=<?php echo $pagination['current_page'] ?>&par_page=50" >50</a></li>
						<li class="page-num <?php if($par_page == 100) echo 'active' ?>"><a href="<?php echo lang_base_url()  ?>/?page=<?php echo $pagination['current_page'] ?>&par_page=100" >100</a></li>
						<li class="page-num <?php if($par_page == 150) echo 'active' ?>"><a href="<?php echo lang_base_url()  ?>/?page=<?php echo $pagination['current_page'] ?>&par_page=150" >150</a></li>
					</ul>
				</div>
			</div>


			<div class="product-list-pagination">
				<div class="float-right">
					<?php echo $this->pagination->create_links(); ?>
				</div>
			</div>
			*/ ?>

			<div class="clearfix"></div>

			<div class="banner-category" id="lire-la-suite">
				<div class="banner-category-content for-home">
					<div class="banner-category-description"><?php echo $text_index->page_content ?></div>
				</div>
			</div>


		</div>

		<?php /*
		<div class="row-custom row-bn">
			<!--Include banner-->
			<?php $this->load->view("partials/_ad_spaces", ["ad_space" => "index_2", "class" => ""]); ?>
		</div>

		<?php if ($general_settings->index_blog_slider == 1 && !empty($blog_slider_posts)): ?>
			<div class="col-12 section section-blog m-0">
				<h3 class="title"><?php echo trans("latest_blog_posts"); ?></h3>
				<p class="title-exp"><?php echo trans("latest_blog_posts_exp"); ?></p>
				<div class="row-custom">
					<!-- main slider -->
					<?php $this->load->view("blog/_blog_slider", ['blog_slider_posts' => $blog_slider_posts]); ?>
				</div>
			</div>
		<?php endif; ?>
		*/ ?>


	</div>
</div>
<!-- Wrapper End-->
