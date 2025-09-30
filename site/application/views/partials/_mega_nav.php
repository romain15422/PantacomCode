<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="mega-nav-container">
  <div class="container-meganav">
    <div class="close-mega-nav-container">
      x
    </div>
    <div class="col-sm-3" style="padding-right: 0">
      <div class="mega-nav-menu">
        <ul class="ul-meganav">
          <?php foreach ($parent_categories as $category): ?>
            <li class="mega-nav-menu-item" data-category-id="<?php echo $category->id; ?>" data-image="<?php echo '/uploads/mega-nav/' . $category->slug . '.png' ?>">
              <a href="/<?php echo generate_category_url($category, $this->category_model); ?>">
                <?php if(!empty($category->image_1)): ?>
                  <img class="category-icon" src="/<?php echo $category->image_1 ?>" alt="<?php echo $category->title_meta_tag ?>">
                <?php endif ?>
                <span><?php echo html_escape(get_category_name_by_lang($category->id, $this->selected_lang->id)); ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
    <div class="panel-meganav background-img-panel">
      <div class="mega-nav-panel">
          <?php foreach ($parent_categories as $category): ?>
            <div class="mega-nav-panel-category mega-nav-panel-category-<?php echo $category->id; ?>">
              <div class="row">
                <?php $subcategories = get_subcategories_by_parent_id($category->id);
                if (!empty($subcategories)):?>
                  <?php
                  $count = 0;
                  foreach ($subcategories as $subcategory): ?>
                    <div class="col-sm-4">
                      <div class="mega-nav-panel-container">
                        <a class="mega-nav-panel-title" href="/<?php echo generate_category_url($subcategory, $this->category_model, $category->slug); ?>" data-image="<?php echo '/uploads/mega-nav/' . $subcategory->slug . '.png' ?>">
                          <img src="/<?php echo $subcategory->image_1 ?>" alt="<?php echo $subcategory->title_meta_tag ?>" />
                          <?php echo $subcategory->name ?>
                        </a>
                        <?php $third_categories = get_subcategories_by_parent_id($subcategory->id);
                        if (!empty($third_categories)): ?>
                          <ul>
                            <?php foreach ($third_categories as $item): ?>
                              <li class="mega-nav-panel-item">
                                <a href="/<?php echo generate_category_url($item, $this->category_model, $category->slug); ?>" data-image="<?php echo '/uploads/mega-nav/' . $item->slug . '.png' ?>">
                                  <img src="/<?php echo $item->image_1 ?>" alt="<?php echo $item->title_meta_tag ?>" />
                                  <?php echo html_escape($item->name); ?>
                                </a>
                              </li>
                            <?php endforeach; ?>
                          </ul>
                        <?php endif; ?>
                      </div>
                    </div>
                    <?php if($count % 2 == 1): ?>
                      <div class="w-100"></div>
                    <?php endif ?>
                    <?php
                    $count++;
                  endforeach; ?>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach ?>
      </div>
    </div>
  </div>
</div>
