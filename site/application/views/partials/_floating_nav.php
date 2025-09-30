<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="floating-nav">
  <ul>
    <?php foreach ($parent_categories as $category): ?>
      <li class="mega-nav-menu-item" data-category-id="<?php echo $category->id; ?>">
        <a href="<?php echo generate_category_url($category); ?>">
          <?php if(!empty($category->image_1)): ?>
            <img class="category-icon" src="/<?php echo $category->image_1 ?>" alt="">
          <?php endif ?>
          <span><?php echo html_escape(get_category_name_by_lang($category->id, $this->selected_lang->id)); ?></span>
          <i class="icon-arrow-down"></i>
        </a>

        <ul>
          <?php $subcategories = get_subcategories_by_parent_id($category->id);
          if (!empty($subcategories)):?>
            <?php
            $count = 0;
            foreach ($subcategories as $subcategory): ?>
            <?php $third_categories = get_subcategories_by_parent_id($subcategory->id) ?>
              <li>
                <a class="" href="<?php echo generate_category_url($subcategory); ?>">
                  <?php echo $subcategory->name ?>
                  <?php if (!empty($third_categories)): ?>
                    <i class="icon-arrow-down"></i>
                  <?php endif ?>
                </a>

                <?php if (!empty($third_categories)): ?>
                  <ul class="">
                    <?php foreach ($third_categories as $item): ?>
                      <li class="">
                        <a href="<?php echo generate_category_url($item); ?>">
                          <?php echo html_escape($item->name); ?>
                        </a>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                <?php endif; ?>
              </li>
            <?php endforeach ?>
          <?php endif ?>
        </ul>
      </li>
    <?php endforeach; ?>
  </ul>
</div>
