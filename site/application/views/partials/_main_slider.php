<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div id="main-slider" class="owl-carousel main-slider">
    <?php $linkCount = 1; ?>
    <?php $linkPosition = 1; ?>
    <?php foreach ($slider_items as $item): ?>
        <div class="item-slide <?php echo $item->item_order == 1 ?'first-slide' : ''?>" style="background-image:url(<?php echo base_url() . $item->image; ?>)" <?php if(!empty($item->link)): ?> onclick="location.href='<?php echo $item->link; ?>'" <?php endif; ?>>
            <?php if($item->display_tiles == "true"):?>
                <?php switch($item->position){
                    case "onright":
                        echo '<div class="tile-right">';
                        break;
                    case "onleft":
                        echo '<div class="tile-left">';
                        break;
                    default:
                        echo '<div class="item-tile">';
                        break;
                } ?>
                    <?php foreach ($tiles_items as $tile): ?>
                        <?php if ($tile->item_order == $linkCount): ?>
                            <?php if ($linkPosition === 2): ?>
                                <div class="tiles-middle">
                            <?php endif; ?>
                                <a href="<?php echo $tile->link; ?>" class="tile <?php echo $linkCount === 2 || $linkCount === 3 ? 'small-tile-img' : 'tile-img' ?>" style="background-image:url(<?php echo $linkCount === 2 || $linkCount === 3 ? $tile->image_small : $tile->image; ?>); background-position: center; <?php echo $linkCount === 2 || $linkCount === 3 ? 'background-size:contain;' : '' ?>">
                                    <span class="tile-title"><?php echo $tile->title; ?></span>
                                    <span class="tile-button">Voir collection</span>
                                </a>
                            <?php if ($linkPosition === 3 || $item->position == "onright" || $item->position == "onleft"): ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($linkPosition % 4 === 0 || $item->position == "onright" || $item->position == "onleft"): ?>
                                <?php $linkPosition = 1; ?>
                                <?php $linkCount++; ?>
                                <?php break; ?>
                            <?php endif; ?>
                            <?php $linkCount++; ?>
                            <?php $linkPosition++; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif;?>
        </div>
    <?php endforeach; ?>
</div>

