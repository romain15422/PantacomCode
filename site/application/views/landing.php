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
<div id="wrapper-landing">
    <div class="banner-category hide-for-mobile" style='background-image: url(<?php echo base_url(); ?>uploads/category/<?php echo $banniere; ?>'>
        <div class="banner-category-img">
            <?php if(!empty($landing->icone_landing)): ?>
                <img src="<?php echo base_url() . $landing->icone_landing; ?>" alt="icone du landing <?php echo $landing->cluster; ?>">
            <?php else: ?>
                <img src="<?php echo base_url(); ?><?php echo $logo; ?>" alt="icone de <?php echo $landing->cluster; ?>" />
            <?php endif; ?>
        </div>
        <div class="banner-category-content">
            <h1 class="banner-category-title ms-extrabold fs-25"><?php echo html_escape($landing->title); ?></h1>
            <?php if ($landing->landing_content): ?>
                <div id="contenu-banniere" class="banner-category-description ms-regular fs-12"><?php echo $landing->landing_content; ?></div>
                <div id="lire-suite-banniere" class="lire-la-suite ms-semibold fs-11">Lire la suite...</div>
            <?php endif ?>
        </div>
    </div>
    <div class="blog-content post-content">
        <nav class="nav-breadcrumb-landing" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo lang_base_url(); ?>"><?php echo trans("home"); ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo html_escape($landing->title); ?></li>
            </ol>
        </nav>
    </div>
    
    <div class="sticky-menu-landing">
        <div class="arrow left-arrow" id="slide-left">
            <img src="/assets/img/flechesliderl.svg" alt="fleche gauche du slider">
        </div>
        <div class="arrow right-arrow" id="slide-right">
            <img src="/assets/img/flechesliderr.svg" alt="fleche droite du slider">
        </div>
        <div class="menu-categories-wrapper">
            <div class="menu-categories">
                <?php foreach($products_categories as $category): ?>
                    <?php if(in_array($category->id, $categories_principal, false)): ?>
                        <div class="menu-categorie">
                            <a class="btn-menu-categories" href="/<?php echo generate_category_url($category, $this->category_model); ?>/<?php echo generate_url_from_landing($landing->landing_type , $landing->slug); ?>"><?php echo html_escape($category->name); ?></a>
                            <div class="menu-souscategorie">
                                <?php   
                                    $subcategories = get_subcategories_by_parent_id($category->id);
                                    $subcategoriesId = [];
                                    foreach($subcategories as $subcatagory){
                                        $subcategoriesId[] = $subcatagory->id;
                                    }
                                ?>
                                <?php if (!empty($subcategories)): ?>
                                    <ul class="list-souscategorie">
                                        <?php foreach ($products_categories as $subcategory): ?>
                                            <?php if(in_array($subcategory->id, $subcategoriesId, false)): ?>
                                                <li class="lien-souscategorie">
                                                    <a href="/<?php echo generate_category_url($subcategory, $this->category_model, $category->slug); ?>/<?php echo generate_url_from_landing($landing->landing_type , $landing->slug); ?>">
                                                        <?php echo html_escape($subcategory->name); ?>
                                                    </a>
                                                    <?php   
                                                        $thirdcategories = get_subcategories_by_parent_id($subcategory->id);
                                                        $thirdcategoriesId = [];
                                                        foreach($thirdcategories as  $thirdcatagory){
                                                            $thirdcategoriesId[] = $thirdcatagory->id;
                                                        }
                                                    ?>
                                                    <?php if (!empty($thirdcategories)): ?>
                                                        <ul class="list-thirdcategorie">
                                                            <?php foreach ($products_categories as $thirdcategory): ?>
                                                                <?php if(in_array($thirdcategory->id, $thirdcategoriesId, false)): ?>
                                                                    <li class="lien-thirdcategorie">
                                                                        <a href="/<?php echo generate_category_url($thirdcategory, $this->category_model, $subcategory->slug); ?>/<?php echo generate_url_from_landing($landing->landing_type , $landing->slug); ?>">
                                                                            <?php echo html_escape($thirdcategory->name); ?>
                                                                        </a>
                                                                    </li>
                                                                <?php endif; ?>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    <?php endif; ?>
                                                </li>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    
    <div class="container container-landing">
        <div class="list-product-landing">
             <!-- Les produits sont affichés ici -->
            <img class="ajax-loader" src="/assets/img/ajax-loader.gif"  alt="trois petits points"/>
        </div>
        <div class="flex justify-center my-16">
            <div class="shadow-md hover:shadow-lg rounded-full border-2 border-yellow background-white group hover:bg-yellow w-14 h-14 transition-all cursor-pointer" id="add-more-product">
                <ion-icon name="add-outline" class="w-full h-full text-yellow group-hover:text-white transition-colors"></ion-icon>
            </div>
        </div>
    </div>
</div>
<!-- Wrapper End-->
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<script>
    $(document).ready(function () {
        var slug = '<?php echo $slug; ?>';
        var localProducts = localStorage.products;
        var localSlug = localStorage.getItem('slug');
        var currentPage = localStorage.getItem('current_page') || 1;
        var offset = 0;
        var endIndex = currentPage * 24;

        if (localProducts && localSlug === slug) {
            var products = JSON.parse(localProducts);
            var isReload = 'true';
            localStorage.setItem('reload', isReload);
        } else {
            localStorage.setItem('current_page', 1);
            var currentPage = localStorage.getItem('current_page');
            var isReload = 'false';
            localStorage.setItem('reload', isReload);
            var productIds = <?php echo json_encode($products); ?>;
            localStorage.setItem('products', JSON.stringify(productIds));
            products = productIds;
            localStorage.setItem('slug', slug);
            localSlug = localStorage.getItem('slug');
        }

        $(function(){
            $('.page-text-content iframe').wrap('<div class="embed-responsive embed-responsive-16by9"></div>');
            $('.page-text-content iframe').addClass('embed-responsive-item');
        });
        var totalProducts = products.length;
        var lastproduct = localStorage.getItem('lastproduct');
        var isRequestPending = false;
        async function loadMoreProducts() {
            endIndex = (endIndex > products.length) ? products.length : currentPage * 24;
            var productsToSend = products.slice(offset, endIndex);
            var data = {
                products: productsToSend,
            };
            var url = base_url + 'home_controller/get_more_products';
            $.ajax({
                url: url,
                type: 'GET',
                data: data,
                beforeSend: function() {
                    $('#add-more-product').hide();
                    $('.ajax-loader').show();
                },
                success: function(response, status, xhr){
                    $('.list-product-landing').append(response);
                    $('.ajax-loader').hide();
                    offset = endIndex;
                    if (offset < totalProducts) {
                        $('#add-more-product').show();
                    } else {
                        $('#add-more-product').hide();
                    }
                    if(isReload === 'true'){
                        var lastProductElement = $('[data-product-id="' + lastproduct + '"]');
                        if (lastProductElement.length) {
                            $('html, body').animate({
                                scrollTop: lastProductElement.offset().top - ($(window).height() / 2)
                            }, 300);
                        }
                    }
                    isReload = 'false';
                },
                error: function(xhr, status, error) {
                    console.error("AJAX request failed: ", status, error);
                }
            });
        }

        $('#add-more-product').on('click', function() {
            currentPage++;
            loadMoreProducts();
            localStorage.setItem('current_page', currentPage);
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

        loadMoreProducts()
    });
</script>
