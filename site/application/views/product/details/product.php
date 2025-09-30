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

<div class="row-product-details">
	<section class="bg-neutral pb-28 first-section-product">
		<nav class="nav-breadcrumbs" aria-label="breadcrumb">
			<ol class="breadcrumb breadcrumb-products">
				<li class="breadcrumb-item">
					<a href="<?php echo lang_base_url(); ?>"><?php echo trans("home"); ?></a>
				</li>
				<?php if(!empty($matchingParts)): ?>
                    <?php  $breadcrumbPath = ''; ?>
                    <?php if($isLanding): ?>
                        <?php $lastPart = ''; ?>
                        <?php $breadcrumbPath = '/lp/'. $landingCluster; ?>
                        <?php foreach($matchingParts as $key => $part):?>
                            <?php $breadcrumbPath .= '/' . $part; ?>
                            <?php $lastPart = $key; ?>
                        <?php endforeach; ?>
                        <li class="breadcrumb-item">
                            <a href="<?php echo $breadcrumbPath; ?>"><?php echo $lastPart; ?></a>
                        </li>
                    <?php else: ?>
                        <?php foreach($matchingParts as $key => $part):?>
                            <?php $breadcrumbPath .= '/' . $part; ?>
                            <li class="breadcrumb-item">
                                <a href="<?php echo $breadcrumbPath; ?>"><?php echo $key; ?></a>
                            </li>
                        <?php endforeach; ?>
                    <?php endif; ?>
                <?php else: ?>
                    <?php
                        $breadcrumbPath = ''; 
                        $slugs = [];
                    ?>
                    <?php foreach($parent_category as $category): ?>
                        <?php
                            $slugs[] = $category->slug;
                            $breadcrumbPath = '/';
                            $count = count($slugs);
                            if ($count >= 2) {
                                $breadcrumbPath .= $slugs[$count - 2] . '/';
                            }
                            $breadcrumbPath .= $slugs[$count - 1];
                        ?>
                        <li class="breadcrumb-item">
                            <a href="<?php echo $breadcrumbPath; ?>"><?php echo $category->name; ?></a>
                        </li>
                    <?php endforeach; ?>
				<?php endif; ?>		
			</ol>
		</nav>
		<div class="section_presentation_product">
			<?php $this->load->view("product/details/_preview"); ?>
			<?php $this->load->view("product/details/_product_details", ["product_colors" => $product_colors, 'input_form_suffix' => '']); ?>
		</div>
	</section>
	<?php $this->load->view("product/details/_description"); ?>
</div>
<div class="related-products">
	<div class="flex-1 flex flex-col justify-center items-center text-2xl text-blue w-full pt-20 pb-10">
		<div class="relative">
		<h3 class="ms-bold fs-33 title-slider-description">Recommandations</h3>
		<img src="assets/img/petal.svg"  alt="petal icon"class="absolute -right-5 -top-2"/>
		</div>
	</div>
	<div id="courousel-relativ-prod" class="owl-carousel product-slider banner-other-product">
		<!--print related posts-->
		<?php
		$count = 0;
        if (!empty($related_products)) {
            // Convertir en objet si $product est un tableau
            if (is_array($related_products)) {
                $related_products = json_decode(json_encode($related_products));
            }
        }
		foreach ($related_products as $item):
			if ($count < 10):
				if (!empty($item)):?>
					<div class="item col-product">
						<?php $this->load->view('product/_product_item', ['product' => $item]); ?>
					</div>
				<?php endif;
			endif;
			$count++;
		endforeach; ?>
	</div>
</div>
<div class="flex justify-center last-button-product">
    <a class="shadow-md hover:shadow-lg font-medium background-white border-blue border-2 rounded-full py-2 px-5 text-blue text-base hover:bg-blue hover:text-white transition-colors ms-medium" href="<?php echo generate_category_url($category, $this->category_model); ?>">Voir plus de produits</a>
</div>

<!-- include send message modal -->
<?php $this->load->view("partials/_modal_send_message", ["subject" => $product->title]); ?>
<script>
    $(".fb-comments").attr("data-href", window.location.href);
</script>
<?php
if ($general_settings->facebook_comment_status == 1) {
	echo $general_settings->facebook_comment;
} ?>

<script src="<?php echo base_url(); ?>assets/vendor/touchspin/jquery.bootstrap-touchspin.min.js"></script>
<script>
    $("#quantity_touchspin").TouchSpin({
        min: 1,
        max: <?php echo $product->quantity; ?>,
        verticalbuttons: true,
        verticalupclass: 'icon-arrow-up',
        verticaldownclass: 'icon-arrow-down'
    });
    $("#quantity_touchspin").change(function () {
        var count = $(this).val();
        $("#form_add_cart input[name='product_quantity']").val(count);
    });
    $("#quantity_touchspin_mobile").TouchSpin({
        min: 1,
        max: <?php echo $product->quantity; ?>,
        verticalbuttons: true,
        verticalupclass: 'icon-arrow-up',
        verticaldownclass: 'icon-arrow-down'
    });
    $("#quantity_touchspin_mobile").change(function () {
        var count = $(this).val();
        $("#form_add_cart_mobile input[name='product_quantity']").val(count);
    });
</script>

<!-- Plyr JS-->
<?php /*
<script src="<?php echo base_url(); ?>assets/vendor/plyr/plyr.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/plyr/plyr.polyfilled.min.js"></script>
<script>
    const player = new Plyr('#player');
    $(document).ajaxStop(function () {
        const player = new Plyr('#player');
    });
    const audio_player = new Plyr('#audio_player');
    $(document).ajaxStop(function () {
        const player = new Plyr('#audio_player');
    });
</script>
*/ ?>

<script>
    var categoryId = <?php echo $category->id; ?>;
    var categoryName = "<?php echo $category->name; ?>";
    if(Cookiebot.consent.preferences){
        localStorage.setItem('category_product', JSON.stringify(0));
        localStorage.setItem('category_product', JSON.stringify(categoryId));
        localStorage.setItem('category_product_name', JSON.stringify(0));
        localStorage.setItem('category_product_name', JSON.stringify(categoryName));
    }
    var categoryPonderation = [];
    var categoryPonderationName = [];
    categoryPonderation = sessionStorage.getItem('category_ponderation');
    categoryPonderationName = sessionStorage.getItem('category_ponderation_name');
    categoryPonderation = categoryPonderation ? JSON.parse(categoryPonderation) : [];
    categoryPonderationName = categoryPonderationName ? JSON.parse(categoryPonderationName) : [];
    categoryPonderation.push(categoryId);
    categoryPonderationName.push(categoryName);
    if (categoryPonderation.length > 5) {
        categoryPonderation.shift();
    }
    if (categoryPonderationName.length > 5) {
        categoryPonderationName.shift();
    }
    if(Cookiebot.consent.preferences){
        sessionStorage.setItem('category_ponderation', JSON.stringify(categoryPonderation));
        sessionStorage.setItem('category_ponderation_name', JSON.stringify(categoryPonderationName));
    }
	function onlyUnique(value, index, self) {
		return self.indexOf(value) === index;
	}

    $(function () {
        $('.product-description iframe').wrap('<div class="embed-responsive embed-responsive-16by9"></div>');
        $('.product-description iframe').addClass('embed-responsive-item');
        // Seen
        var seenCookie = $.cookie('seen');
        if(seenCookie) {
            seenCookie = seenCookie.split('-');
            seenCookie.push('<?php echo $product->x_studio_rfrence_web ?>')
            seenCookie = seenCookie.filter(onlyUnique)
            if(seenCookie.length >= 10) {
                seenCookie = seenCookie.slice(Math.max(seenCookie.length - 9, 1));
            }
            seenCookie = seenCookie.join('-');
        } else {
            seenCookie = '<?php echo $product->x_studio_rfrence_web ?>';
        }
        // set expiration time
        var date = new Date();
        var minutes = 30;
        date.setTime(date.getTime() + (minutes * 60 * 1000));
        $.cookie('seen', seenCookie, { expires: date });

    });
</script>