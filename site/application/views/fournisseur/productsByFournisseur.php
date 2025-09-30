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
<!-- Wrapper -->
<div id="wrapper" class="wrapper-fp">
<?php if ($fournisseur_content): ?>
    <div class="banner-category hide-for-mobile" style='background-image: url(<?php echo base_url(); ?>uploads/category/<?php echo $banniere; ?>'>
        <div class="banner-category-content">
            <h1 class="banner-category-title ms-extrabold fs-25"><?php echo html_escape($title); ?></h1>
            <div id="contenu-banniere" class="banner-category-description ms-regular fs-12"><?php echo $fournisseur_content; ?></div>
            <div id="lire-suite-banniere" class="lire-la-suite ms-semibold fs-11">Lire la suite...</div>
        </div>
    </div>
<?php endif ?>
    <div class="container container-fp">
        <div class="list-product-landing">
            <?php foreach($products as $product): ?>
                <div class="col-6 col-sm-6 col-md-4 col-lg-3 col-product">
                    <?php $this->load->view('product/_product_item', ['product' => $product]); ?>
                </div>
            <?php endforeach ?>
            <img class="ajax-loader" src="/assets/img/ajax-loader.gif"  alt="trois petits points"/>
        </div>
        <?php if(count($products)== 24): ?>
            <div class="flex justify-center my-16">
                <div class="shadow-md hover:shadow-lg rounded-full border-2 border-yellow background-white group hover:bg-yellow w-14 h-14 transition-all cursor-pointer" id="add-more-product">
                    <ion-icon name="add-outline" class="w-full h-full text-yellow group-hover:text-white transition-colors"></ion-icon>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<!-- Wrapper End-->
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<script>
     $(document).ready(function () {
        $(function(){
            $('.page-text-content iframe').wrap('<div class="embed-responsive embed-responsive-16by9"></div>');
            $('.page-text-content iframe').addClass('embed-responsive-item');
        });
        var offset = 24;
        var id = "<?php echo $fournisseur_id;?>";
        $('#add-more-product').on('click', function() {
            $.ajax({
            url:  base_url + 'product_controller/get_more_products/'+ id + '/' + offset,
                type: 'GET',
                beforeSend: function() {
                    $('#add-more-product').hide(); // Cache le +
                    $('.ajax-loader').show(); // Montre le loader
                },
                success: function(data) {
                    $('.ajax-loader').hide(); // Cache le loader
                    // Compter le nombre de produits retournés
                    var count = $(data).filter('.col-product').length;

                    // Si moins de 24 produits sont retournés, ne montre pas le bouton
                    if (count < 24) {
                        $('#add-more-product').hide();
                    } else {
                        $('#add-more-product').show(); // Sinon, montre le bouton
                        offset += 24;
                    }
                    $('.list-product-landing').append(data);  // Ajoutez le rendu HTML directement
                }
            });
        });
        $("#lire-suite-banniere").click(function() {
			var $contenuBanniere = $("#contenu-banniere");
			if ($contenuBanniere.css("max-height") === "175px") {
				$contenuBanniere.css("max-height", "750px");
			} else {
				$contenuBanniere.css("max-height", "175px");
			}
		});
		if ($('#contenu-banniere')[0].scrollHeight > 175) {
			$('#lire-suite-banniere').show();
		}
    });
</script>