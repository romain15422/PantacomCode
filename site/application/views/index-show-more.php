<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php foreach ($products as $productArray): ?>
    <?php
    // Convertir le tableau associatif en objet stdClass
    $product = (object) $productArray['_source'];

    // Initialiser x_studio_rfrence_pantacom si non défini ou vide
    if (!isset($product->x_studio_rfrence_pantacom) || empty($product->x_studio_rfrence_pantacom)) {
        $product->x_studio_rfrence_pantacom = $product->ref_interne;
    }
    ?>
    <div class="col-6 col-sm-6 col-md-4 col-lg-3 col-product">
        <?php $this->load->view('product/_product_item', ['product' => $product, 'promoted_badge' => false]); ?>
    </div>
<?php endforeach; ?>
