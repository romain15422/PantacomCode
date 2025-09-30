<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<script>
		if (!window.Cookiebot) {
			var cb = document.createElement('script');

			cb.id = 'Cookiebot';
			cb.src = 'https://consent.cookiebot.com/uc.js';
			cb.setAttribute('data-cbid', 'e8c174db-872c-4d8b-aefe-44753804ff92');
			cb.setAttribute('data-blockingmode', 'auto');
			cb.type = 'text/javascript';

			var head = document.head || document.getElementsByTagName('head')[0];
    		head.insertBefore(cb, head.firstChild);
		}
	</script>
	<script>
		window.dataLayer = window.dataLayer || [];
		function gtag(){ dataLayer.push(arguments); }
		gtag('consent', 'default', {
		'analytics_storage': 'denied',
		'ad_storage'      : 'denied'
		});
  	</script>
	<?php if($_SERVER['SERVER_NAME'] == 'pantacom.fr' && !auth_check()): ?>
		<!-- Google Analytics - Global site tag (gtag.js) -->
		<script async src="https://www.googletagmanager.com/gtag/js?id=UA-167805662-1"></script>
		<script type="text/javascript">
			window.addEventListener('CookiebotOnAccept', function (e) {
				if (!Cookiebot.consent.statistics) return;
				window.dataLayer = window.dataLayer || [];
				function gtag(){dataLayer.push(arguments);}
				gtag('js', new Date());
				gtag('config', 'UA-167805662-1');
				gtag('config', 'AW-622484504');
			}, false);
		</script>

		<!-- Bing - Global site tag  -->
		<script type="text/javascript">
			window.addEventListener('CookiebotOnAccept', function (e) {
				if (!Cookiebot.consent.marketing) return;
				(function(w,d,t,r,u){
				var f,n,i;w[u]=w[u]||[],f=function(){
					var o={ti:"134595991"};o.q=w[u],w[u]=new UET(o),w[u].push("pageLoad")
				},n=d.createElement(t),n.src=r,n.async=1,n.onload=n.onreadystatechange=function(){
					var s=this.readyState;s&&s!=="loaded"&&s!=="complete"||(f(),n.onload=n.onreadystatechange=null)
				},i=d.getElementsByTagName(t)[0],i.parentNode.insertBefore(n,i)
				})(window,document,"script","//bat.bing.com/bat.js","uetq");
			}, false);
		</script>

		<!-- Linkedin - Global site tag -->
		<script type="text/javascript">
			window.addEventListener('CookiebotOnAccept', function (e) {
				if (!Cookiebot.consent.marketing) return;
				_linkedin_partner_id = "3446609";
				window._linkedin_data_partner_ids = window._linkedin_data_partner_ids || [];
				window._linkedin_data_partner_ids.push(_linkedin_partner_id);
			}, false);
		</script>
		<script type="text/javascript">
			window.addEventListener('CookiebotOnAccept', function (e) {
				if (!Cookiebot.consent.marketing) return;
				(function(l) {
					if (!l){window.lintrk = function(a,b){window.lintrk.q.push([a,b])};
					window.lintrk.q=[]}
					var s = document.getElementsByTagName("script")[0];
					var b = document.createElement("script");
					b.type = "text/javascript";b.async = true;
					b.src = "https://snap.licdn.com/li.lms-analytics/insight.min.js";
					s.parentNode.insertBefore(b, s);
				})(window.lintrk);
			}, false);
		</script>
	<?php endif ?>

	<?php if($_SERVER['SERVER_NAME'] == 'pantacom.fr' && !auth_check()): ?>
		<!-- Google Tag Manager -->
		<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
		new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
		j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
		'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
		})(window,document,'script','dataLayer','GTM-TRZJHWB');</script>
		<!-- End Google Tag Manager -->
	<?php endif ?>

	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title><?php echo xss_clean($title); ?></title>
	<meta name="description" content="<?php echo xss_clean($description); ?>"/>
	<?php /*<meta name="keywords" content="<?php echo xss_clean($keywords); ?>"/> */	?>
	<meta name="author" content="pantacom"/>
	<link rel="shortcut icon" type="image/png" href="<?php echo base_url(); ?>assets/img/favicon.png"/>
	<meta property="og:locale" content="fr-FR"/>
	<meta property="og:site_name" content="<?php echo xss_clean($general_settings->application_name); ?>"/>
	<?php if (isset($show_og_tags)): ?>
		<meta property="og:type" content="<?php echo $og_type; ?>"/>
		<meta property="og:title" content="<?php echo $og_title; ?>"/>
		<meta property="og:description" content="<?php echo $og_description; ?>"/>
		<meta property="og:url" content="<?php echo $og_url; ?>"/>
		<meta property="og:image" content="<?php echo $og_image; ?>"/>
		<meta property="og:image:width" content="<?php echo $og_width; ?>"/>
		<meta property="og:image:height" content="<?php echo $og_height; ?>"/>
		<meta property="article:author" content="pantacom"/>
		<?php /* <meta property="fb:app_id" content="<?php echo $this->general_settings->facebook_app_id; ?>"/> */	?>
			<?php if (!empty($og_tags)):
					foreach ($og_tags as $tag): ?>
					<meta property="article:tag" content="<?php echo $tag->tag; ?>"/>
					<?php endforeach;
			endif; ?>
		<meta property="article:published_time" content="<?php echo $og_published_time; ?>"/>
		<meta property="article:modified_time" content="<?php echo $og_modified_time; ?>"/>
		<meta name="twitter:card" content="summary_large_image"/>
		<meta name="twitter:site" content="@<?php echo xss_clean($general_settings->application_name); ?>"/>
		<meta name="twitter:creator" content="@pantacom"/>
		<meta name="twitter:title" content="<?php echo xss_clean($og_title); ?>"/>
		<meta name="twitter:description" content="<?php echo xss_clean($og_description); ?>"/>
		<meta name="twitter:image" content="<?php echo $og_image; ?>"/>
	<?php else: ?>
		<meta property="og:image" content="<?php echo get_logo($general_settings); ?>"/>
		<meta property="og:image:width" content="160"/>
		<meta property="og:image:height" content="60"/>
		<meta property="og:type" content="website"/>
		<meta property="og:title" content="<?php echo xss_clean($title); ?> - <?php echo xss_clean($settings->site_title); ?>"/>
		<meta property="og:description" content="<?php echo xss_clean($description); ?>"/>
		<meta property="og:url" content="<?php echo base_url(); ?>"/>
		<meta property="fb:app_id" content="<?php echo $this->general_settings->facebook_app_id; ?>"/>
		<meta name="twitter:card" content="summary_large_image"/>
		<meta name="twitter:site" content="@<?php echo xss_clean($general_settings->application_name); ?>"/>
		<meta name="twitter:title" content="<?php echo xss_clean($title); ?> - <?php echo xss_clean($settings->site_title); ?>"/>
		<meta name="twitter:description" content="<?php echo xss_clean($description); ?>"/>
	<?php endif; ?>

	<link rel="canonical" href="<?php echo current_url(); ?>"/>

	<?php if(isset($_GET['page'])): ?>
		<meta name=”robots” content=”noindex, follow” />
	<?php endif ?>

	<!-- Icons -->
	<link rel="preconnect" href="https://fonts.gstatic.com">
	<link rel="preconnect" href="https://fonts.googleapis.com" />
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/vendor/font-icons/css/font-icons.min.css"/>
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700&display=swap&subset=cyrillic,cyrillic-ext,greek,greek-ext,latin-ext,vietnamese" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>
	<link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="<?php echo base_url(); ?>assets/dist/pantacom.all.min.css"/>
	<script src="<?php echo base_url(); ?>assets/js/jquery-3.3.1.min.js"></script>
	<?php echo $general_settings->head_code; ?>
</head>
<body>

	<?php if($_SERVER['SERVER_NAME'] == 'pantacom.fr' && !auth_check()): ?>
			<!-- Google Tag Manager (noscript) -->
		<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TRZJHWB"
		height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
		<!-- End Google Tag Manager (noscript) -->
	<?php endif ?>

<div id="my-page">
<header id="header">

	<?php if ($this->auth_check): ?>
		<div style="position: fixed; top: 10px; left: 10px; z-index: 1;"><i style="color: red" class="icon-user"></i></div>
	<?php endif ?>

	<div class="main-menu">
		<div class="container-fluid">
			<div class="row">
				<div class="nav-top">
						<div class="align-items-center">
							<div class="nav-top-left">
								<ul id="top-nav-left">
									<li class="nav-item featured-2">
										<a href="https://edito.pantacom.fr" class="nav-link">
											Edito
										</a>
									</li>
									<li class="nav-item li-main-nav-right">
										<!--<a href="<?php /*echo lang_base_url(); */?>contact">
											<img alt="contact" src="/assets/img/phone.svg" /></i>+33 (0)2.55.40.41.42
										</a>-->
										<a href="#" class="js-trigger-popdal popdal-rappel blue" data-target=".popdal-rappel">
											On vous rappelle<img class="icone-phone"alt="On vous rappelle !" src="/assets/img/ringer.svg" /> 
										</a>
										<div class="popdal popdal-rappel">
											<div class="popdal-close"><i class="icon-close"></i></div>
											<form class="form-rappel" id="form-rappel-header">
												<div class="form-group">
													<input type="text" class="form-control form-input" name="prenom" maxlength="199" placeholder="Nom-Prénom">
												</div>
												<div class="form-group">
													<input type="text" class="form-control form-input" name="societe" maxlength="199" placeholder="Société" maxlength="199" minlength="1">
												</div>
												<div class="form-group">
													<input type="text" class="form-control form-input mask-phone" name="telephone" maxlength="199" placeholder="Téléphone*" minlength="10" required>
												</div>
												<div class="form-group">
													<div class="selectdiv">
														<select class="form-control form-input" name="preference">
															<option value="Le matin">Le matin</option>
															<option value="À la pause déjeuner">À la pause déjeuner</option>
															<option value="L’après midi">L’après midi</option>
															<option class="default-option-rappelez-moi" value="Pas de préférence" selected>Pas de préférence</option>
														</select>
													</div>
												</div>

												<div class="form-group">
													<input type="text" class="form-control form-input" name="commentaire" maxlength="199" placeholder="Commentaire">
												</div>
												<div style="position: absolute; left: -9999px;">
													<input type="text" id="website3" name="website3" autocomplete="off">
												</div>
												<div class="form-group text-center">
													<?php generate_recaptcha('rappel-header'); ?>
													<button type="submit" class="btn btn-md btn-custom" onclick="gtag_report_conversion_rappel()" id="btn-rappel-header">
														Rappelez-moi
													</button>
													<?php/* if($_SERVER['SERVER_NAME'] == 'pantacom.fr' && !auth_check()):*/ ?>
														<script>
															function gtag_report_conversion_rappel(url) {
																var callback_rappel = function () {
																if (typeof(url) != 'undefined') {
																	window.location = url;
																}
																};
																// Google Ads
																gtag('event', 'conversion', {
																	'send_to': 'AW-622484504/ck02CPSM1fACEJi46agC',
																	'event_callback': callback_rappel
																});

																// Bing Ads
																window.uetq = window.uetq || [];
																window.uetq.push('event', 'rappel', {'event_category': 'rappel', 'event_label': 'rappel', 'event_value': '1'});

																// Linkedin Ads
																window.lintrk('track', { conversion_id: 5237753 });
																return false;
															}
															$(document).ready(function () {
																const $formRappelHeader = $('#form-rappel-header');
																const $submitBtnRappelHeader = $('#btn-rappel-header');
																if ($formRappelHeader.length && $submitBtnRappelHeader.length) {
																	$submitBtnRappelHeader.prop('disabled', true).addClass('btn-disable-opacity cursor-not-allowed');
																}
															});
															function recaptchaCallbackRappelHeader() {
																const $formRappelHeader = $('#form-rappel-header');
																const $submitBtnRappelHeader = $('#btn-rappel-header');

																if ($formRappelHeader.length && $submitBtnRappelHeader.length) {
																	$submitBtnRappelHeader.prop('disabled', false).removeClass('btn-disable-opacity cursor-not-allowed');
																}
															}
														</script>
													<?php/* endif*/ ?>
												</div>
											</form>
										</div>
									</li>
								</ul>
								<div class="row-align-items-center">
									<div class="logo">
										<a href="<?php echo lang_base_url(); ?>"><img alt="Logo pantacom" src="/assets/img/logo-pantacom.svg" alt="logo"></a>
									</div>
								</div>
								<div id="nav-top-right">
									<!--<li class="nav-item li-main-nav-right">
										
									</li>-->
									<!--
									</li>-->
									

									<!--<li class="nav-item li-main-nav-right">
										<a href="<?php/* echo lang_base_url(); */?>">
											<i class="icon-envelope"></i> contact@pantacom.fr
										</a>
									</li>-->
									<div class="top-search-bar">
										<?php echo form_open(lang_base_url() . 'search', ['id' => 'form_validate_search', 'class' => 'form_search_main', 'method' => 'get']); ?>
											<input type="hidden" class="search_type_input" name="search_type" value="product">
											<input type="text" name="search" maxlength="300" pattern=".*\S+.*" id="input_search_pantacom" class="form-control input-search" value="<?php echo (!empty($filter_search)) ? $filter_search : ''; ?>" placeholder="À la recherche de mon Goodies..." required autocomplete="off">
											<button class="btn btn-default btn-search"><i class="icon-search"></i></button>
											<img class="search-baseline-ajax-loader" src="/assets/img/ajax-loader.gif"  alt="trois petits points"/>
										<?php echo form_close(); ?>
									</div>
									<div id="response_search_results" class="search-results-ajax">
									</div>
									<?php if (is_sale_active()): ?>
										<div class="nav-item nav-item-cart" style="text-align: center">
											<a href="#"  class="js-trigger-popdal"  data-target=".popdal-envies">
												<img alt="Mon devis" src="/assets/img/basket.svg" /><br />
											</a>
											<div class="popdal popdal-envies">
												<div class="popdal-close"><img id="close-popdal-envie" src="/assets/img/croix.svg" alt="img de croix pour fermer la modal"></div>
												<div class="popdal-cart-content"></div>
											</div>
										</div>
									<?php endif; ?>
								</div>
							</div>
					</div>
				</div>

				<div class="nav-main">
					<!--main navigation-->
					<?php $this->load->view("partials/_main_nav"); ?>
				</div>
			</div>
		</div>
	</div>

	<!-- Stickers -->
	<?php /*$this->load->view("partials/_sticker_nav");*/ ?>

	<div class="mobile-menu">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12 p-0">
					<div class="mobile-header-pack-tablette">
						<div class="mobile-header-meta">
							Des experts de l'Objet Média pour les professionnels
						</div>
						<div class="mobile-header">
							<div class="mobile-header-item mobile-header-item-icon">
								<a href="javascript:void(0)" class="btn-open-mobile-nav"><i class="icon-menu"></i></a>
							</div>
							<div class="mobile-menu-div">
								<div class="mobile-header-item mobile-header-item-logo">
									<a href="<?php echo lang_base_url(); ?>" class="mobile-logo"><img src="/assets/img/Logo-Seul-Bleu-Jaune-07.svg" alt="logo"></a>
								</div>
								<div class="top-search-bar mobile-search-form">
									<?php echo form_open(lang_base_url() . 'search', ['id' => 'form_validate_search_mobile', 'method' => 'get']); ?>
										<input type="hidden" class="search_type_input" name="search_type" value="product">
										<input type="text" name="search" maxlength="300" id="input_search_pantacom_mobile" pattern=".*\S+.*" class="form-control input-search" value="<?php echo (!empty($filter_search)) ? $filter_search : ''; ?>" placeholder="Votre recherche..." required>
										<button class="btn btn-default btn-search"><i class="icon-search"></i></button>
										<div class="search-results-ajax"></div>
									<?php echo form_close(); ?>
								</div>
							</div>
							<div class="tablette-menu">
								<div class="logo">
									<a href="<?php echo lang_base_url(); ?>" class="mobile-logo"><img alt="Logo pantacom" src="/assets/img/logo-pantacom.svg" alt="logo"></a>
								</div>
								<div class="top-search-bar">
									<?php echo form_open(lang_base_url() . 'search', ['id' => 'form_validate_search', 'class' => 'form_search_main', 'method' => 'get']); ?>
										<input type="hidden" class="search_type_input" name="search_type" value="product">
										<input type="text" name="search" maxlength="300" pattern=".*\S+.*" id="input_search_pantacom" class="form-control input-search" value="<?php echo (!empty($filter_search)) ? $filter_search : ''; ?>" placeholder="À la recherche de mon Goodies..." required autocomplete="off">
										<button class="btn btn-default btn-search"><i class="icon-search"></i></button>
										<img class="search-baseline-ajax-loader" src="/assets/img/ajax-loader.gif"  alt="trois petits points"/>
									<?php echo form_close(); ?>
								</div>
								<div id="response_search_results_tablette" class="search-results-ajax"></div>
							</div>
							<div class="mobile-header-item mobile-header-item-icon">
								<?php if (is_sale_active()): ?>
									<div class="cart-icon-mobile">
										<a href="<?php echo lang_base_url(); ?>cart/mes-envies" class="cart-link-mobile">
											<img alt="Mon devis" class="cart-icon-mobile-icon" src="/assets/img/basket.svg" />
											<?php $cart_product_count = get_cart_product_count(); ?>
											<?php if($cart_product_count > 0): ?>
												<span class="notification"><?php echo $cart_product_count; ?></span>
											<?php endif ?>
										</a>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
					<div class="sticker-nav-mobile-container">
						<?php $this->load->view("partials/_sticker_nav"); ?>
					</div>

				</div>

				

			</div>
		</div>
	</div>
</header>


<!--include mobile menu-->
<?php $this->load->view("partials/_mobile_nav"); ?>

<?php //var_dump($this->router->fetch_method()); die() ?>

<?php /* if(!in_array($this->router->fetch_method(), ['products', 'any', 'subcategory'])): ?>
	<?php $this->load->view("partials/_floating_nav"); ?>
<?php endif  */ ?>


<?php if (!$this->auth_check): ?>
	<!-- Login Modal -->
	<div class="modal fade" id="loginModal" role="dialog">
		<div class="modal-dialog modal-dialog-centered login-modal" role="document">
			<div class="modal-content">
				<div class="auth-box">
					<button type="button" class="close" data-dismiss="modal"><i class="icon-close"></i></button>
					<h4 class="title"><?php echo trans("login"); ?></h4>
					<!-- form start -->
					<form id="form_login" novalidate="novalidate">
						<div class="social-login-cnt">
							<?php $this->load->view("partials/_social_login", ["or_text" => trans("login_with_email")]); ?>
						</div>
						<!-- include message block -->
						<div id="result-login" class="font-size-13"></div>
						<div class="spinner display-none spinner-activation-login">
							<div class="bounce1"></div>
							<div class="bounce2"></div>
							<div class="bounce3"></div>
						</div>
						<div class="form-group">
							<input type="email" name="email" class="form-control auth-form-input" placeholder="<?php echo trans("email_address"); ?>" required>
						</div>
						<div class="form-group">
							<input type="password" name="password" class="form-control auth-form-input" placeholder="<?php echo trans("password"); ?>" minlength="4" required>
						</div>
						<div class="form-group text-right">
							<a href="<?php echo lang_base_url(); ?>forgot-password" class="link-forgot-password"><?php echo trans("forgot_password"); ?></a>
						</div>
						<div class="form-group">
							<button type="submit" class="btn btn-md btn-custom btn-block"><?php echo trans("login"); ?></button>
						</div>

						<p class="p-social-media m-0 m-t-5"><?php echo trans("dont_have_account"); ?>&nbsp;<a href="<?php echo lang_base_url(); ?>register" class="link"><?php echo trans("register"); ?></a></p>
					</form>
					<!-- form end -->
				</div>
			</div>
		</div>
	</div>
<?php endif; ?>
