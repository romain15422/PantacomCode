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
<section class="banniere-title-marquage">
  <div class="relative">
    <img class="img-banner" src="<?php echo base_url().$marquage->banniere_title; ?>" alt="cover <?php echo $marquage->title; ?> img" />
    <h1 class="uppercase absolute top-1/2 left-1/2 text-white -translate-x-1/2 -translate-y-1/2 text-2xl md:text-6xl border-4 border-white rounded-full py-2 px-9 font-bold h1-marquage">
      <?php echo $marquage->title; ?>
    </h1>
  </div>
</section>
<!-- End of Banner -->
<section id="second-section-marquage" class="flex flex-col items-center p-10 md:p-20 container mx-auto">
  <!-- Content -->
  <div class="flex flex-col lg:flex-row pt-10 gap-10 first-div-second-section">
    <img src="<?php echo base_url().$marquage->icone; ?>" alt="<?php echo $marquage->title; ?> img" class="object-contain h-48"/>
    <div class="text-blue text-lg leading-6 text-marquage" style="font-family: Montserrat-regular">
      <?php echo $marquage->marquage_content; ?>
    </div>
  </div>
  <!-- End of Content -->
  <div class="flex flex-col lg:flex-row items-center justify-between gap-10 pt-20 container mx-auto">
    <!-- Avatanges / Inconvenients -->
    <div id='atout-contrainte' class="flex flex-col lg:flex-row justify-between items-center md:items-stretch shadow-md rounded-2xl px-16 py-6 gap-12 h-max lg-h-70 w-full">
      <!-- Avantages -->
      <div class="flex flex-col gap-2 w-full">
        <div class="flex items-center gap-3 pb-3">
          <ion-icon name="add-circle" class="text-[#6EC45E] w-8 h-8 md:w-14 md:h-14"></ion-icon>
          <span class="text-[#4A4949] font-semibold text-xl md:text-3xl">Atouts</span>
        </div>
        <div class="font-medium text-[#4A4949] text-sm text-atouts-contraintes" style="font-family: Montserrat-regular">
          <?php echo $marquage->atout; ?>
        </div>
      </div>
      <!-- End of Avantages -->
      <!-- Inconvenients -->
      <div class="flex flex-col gap-2 w-full">
        <div class="flex items-center gap-3 pb-3" style="padding-top: 5px">
          <img src="../assets/img/picto_-.svg" alt="cercle rouge avec une barre horizontal blanche au centre" style="width: 45px;"/>
          <span class="text-[#4A4949] font-semibold text-xl md:text-3xl">Contraintes</span>
        </div>
        <div class="font-medium text-[#4A4949] text-sm text-atouts-contraintes" style="font-family: Montserrat-regular">
          <?php echo $marquage->contrainte; ?>
        </div>
      </div>
      <!-- End of Inconvenients -->
    </div>
    <!-- End of Avatanges / Inconvenients -->
    <!-- Adapt product -->
    <div id="div-produit-adapte" class="flex flex-col gap-2 shadow-md rounded-2xl px-8 py-6 h-max lg-h-70 w-6/1">
      <div class="flex items-center gap-3 pb-3">
        <img src="<?php echo base_url().$marquage->icone_produit_adapte; ?>" alt="icone des produits adaptés" class="w-8 h-8 md:w-14 md:h-14"/>
        <span class="text-[#4A4949] font-semibold text-xl md:text-3xl">Les produits adaptés</span>
      </div>
      <div class="font-medium text-[#4A4949] text-sm text-atouts-contraintes" style="font-family: Montserrat-regular">
        <?php echo $marquage->produit_adapte; ?>
      </div>
    </div>
    <!-- End Adapt product -->
  </div>
</section>
<?php if(!empty($marquage->video) || $marquage->video !== null):?>
  <section>
    <div class="w-full flex items-center justify-center video-marquage display-video-big">
      <div class="yt-placeholder" width="1257" height="707" data-videourl="https://www.youtube-nocookie.com/embed/<?php echo $marquage->video;?>?autoplay=1">
        <img src="/assets/img/pantacom_playeryoutube.png" alt="Aperçu vidéo">
      </div>
    </div>
    <div class="w-full flex items-center justify-center video-marquage display-video-medium">
      <div class="yt-placeholder" width="503" height="283" data-videourl="https://www.youtube-nocookie.com/embed/<?php echo $marquage->video;?>?autoplay=1">
        <img src="/assets/img/pantacom_playeryoutube.png" alt="Aperçu vidéo">
      </div>
    </div>
    <div class="w-full flex items-center justify-center video-marquage display-video-small">
      <div class="yt-placeholder" width="314" height="176" data-videourl="https://www.youtube-nocookie.com/embed/<?php echo $marquage->video;?>?autoplay=1">
        <img src="/assets/img/pantacom_playeryoutube.png" alt="Aperçu vidéo">
      </div>
    </div>
  </section>
<?php endif; ?>
<section class="pt-20 section-bottom-marquage">
  <!-- Title -->
  <div class="flex-1 flex flex-col justify-center items-center text-2xl text-blue w-full">
    <span class="text-xl md:text-3xl"><?php echo $marquage->title; ?></span>
    <div class="relative">
      <span class="font-bold md:text-4xl text-2xl">Produits associés</span>
      <img src="<?php echo base_url().'assets/img/petal.svg'?>" alt="petal icon" class="absolute -right-5 -top-2"/>
    </div>
  </div>
  <!-- End of Title -->
  <!-- Product card -->
  <div class="list-product-marquage">
    <?php foreach($products as $product): ?>
      <div class="col-6 col-sm-6 col-md-4 col-lg-3 col-product">
        <?php $this->load->view('product/_product_item', ['product' => $product, 'promoted_badge' => false]); ?>
      </div>
    <?php endforeach ?>
    <img class="ajax-loader" src="/assets/img/ajax-loader.gif"  alt="trois petits points"/>
  </div>
  <!-- End of Product card -->
  <!-- More -->
  <?php if($total_products > 4):?>
    <div class="flex justify-center">
      <button class=" ms-medium shadow-md hover:shadow-lg font-medium background-white border-blue border-2 rounded-full py-2 px-5 text-blue text-base hover:bg-blue hover:text-white transition-colors" id="add-more-product">
        Voir plus de produits
      </button>
    </div>
  <?php endif; ?>
  <!-- End of More -->
</section>
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
<script>
  $(document).ready(function () {
    var offset = 2;
    var id = "<?php echo $marquage->id;?>";
    var totalProducts = <?php echo $total_products; ?>; // Obtenez le total de produits depuis PHP
    var displayedProductsCount = $('.col-product').length; // Obtenez le nombre actuel de produits affichés
    $('#add-more-product').on('click', function() {
      $.ajax({
        url:  base_url + 'marquage_controller/get_more_products_by_marquageId/'+ id + '/' + offset,
        type: 'GET',
        beforeSend: function() {
          $('#add-more-product').hide(); // Cache le +
          $('.ajax-loader').show(); // Montre le loader
        },
        success: function(data) {
          $('.ajax-loader').hide(); // Cache le loader
          $('.list-product-marquage').append(data);  // Ajoutez le rendu HTML directement
          displayedProductsCount += $(data).filter('.col-product').length; // Mettez à jour le nombre de produits affichés
          // Si le nombre de produits affichés est égal ou supérieur au total des produits, cachez le bouton
          if (displayedProductsCount >= totalProducts) {
              $('#add-more-product').hide();
          } else {
              $('#add-more-product').show(); // Sinon, montrez le bouton
          }
          offset ++;
        }
      });
    });
  });
</script>
