<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Section: main -->
<section id="main-404">
    <img class='angle-404-gauche' src="assets/img/angle-404.svg" alt="image de coin de page qui ressemble a une vague">
    <div class="container">
        <div class="row">
            <div class="error-404">
                <h1>404 ERROR</h1>
                <p class="oups">OUPS !</p>
                <img class="img-404" src="/assets/img/img-404.svg" alt="des yeux en train de pleurer et une bouche triste">
                <div class="message-404">
                    <p>Désolé mais ce lien est <span class="semibold">introuvable !</span></p>
                    <p>Vérifiez le lien, si le lien est correct alors c'est que le produit n'est plus disponible.</p>
                    <p>Dirigez vous vers la <span class="semibold">page d'accueil</span> ou <span class="semibold">contactez nous</span> en cas de questions …</p>
                    <p>Pour <span class="semibold">rechercher un produit</span>, saisissez son nom dans le champ ci-dessous.</p>
                    <div class="search-bar-404">
                        <?php echo form_open(lang_base_url() . 'search', ['id' => 'form_validate_search', 'class' => 'form_search_main', 'method' => 'get']); ?>
                            <input type="hidden" class="search_type_input" name="search_type" value="product">
                            <input type="text" name="search" maxlength="300" pattern=".*\S+.*" id="input_search_pantacom2" class="form-control input-search" value="<?php echo (!empty($filter_search)) ? $filter_search : ''; ?>" placeholder="À la recherche de mon Goodies..." required autocomplete="off">
                            <button class="btn btn-default btn-search"><i class="icon-search"></i></button>
                            <img class="search-baseline-ajax-loader" src="/assets/img/ajax-loader.gif"  alt="trois petits points"/>
                        <?php echo form_close(); ?>
                    </div>
                </div>
                <a class="btn-404" href="<?php echo lang_base_url(); ?>">Retour à l'accueil</a>
                <a class="btn-404" href="/contact">Contactez-nous</a>
            </div>
        </div>
    </div>
    <div class="bottom-404">
        <a href="/foire-aux-questions">FAQ</a>
        <a href="/notre-demarche-rse">Démarche RSE</a>
        <a href="/la-team">Pant'Équipe</a>
    </div>
    <img class='angle-404-droite' src="assets/img/angle-404.svg" alt="image de coin de page qui ressemble a une vague">
</section>
<!-- /.Section: main -->

