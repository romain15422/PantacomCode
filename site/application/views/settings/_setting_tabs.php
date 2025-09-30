<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="profile-tabs">
    <ul class="nav">
        <li class="nav-item <?php echo ($active_tab == 'update_profile') ? 'active' : ''; ?>">
            <a class="nav-link" href="<?php echo lang_base_url(); ?>settings">
                <span>Paramètres du profil</span>
            </a>
        </li>
        <?php if (is_user_vendor()): ?>
            <li class="nav-item <?php echo ($active_tab == 'shop_settings') ? 'active' : ''; ?>">
                <a class="nav-link" href="<?php echo lang_base_url(); ?>settings/shop-settings">
                    <span>Présentation</span>
                </a>
            </li>
        <?php endif; ?>
        <?php /*
        <li class="nav-item <?php echo ($active_tab == 'contact_informations') ? 'active' : ''; ?>">
            <a class="nav-link" href="<?php echo lang_base_url(); ?>settings/contact-informations">
                <span><?php echo trans("contact_informations"); ?></span>
            </a>
        </li>
        <li class="nav-item <?php echo ($active_tab == 'shipping_address') ? 'active' : ''; ?>">
            <a class="nav-link" href="<?php echo lang_base_url(); ?>settings/shipping-address">
                <span><?php echo trans("shipping_address"); ?></span>
            </a>
        </li>
        <li class="nav-item <?php echo ($active_tab == 'social_media') ? 'active' : ''; ?>">
            <a class="nav-link" href="<?php echo lang_base_url(); ?>settings/social-media">
                <span><?php echo trans("social_media"); ?></span>
            </a>
        </li>
        */  ?>
        <li class="nav-item <?php echo ($active_tab == 'change_password') ? 'active' : ''; ?>">
            <a class="nav-link" href="<?php echo lang_base_url(); ?>settings/change-password">
                <span><?php echo trans("change_password"); ?></span>
            </a>
        </li>
    </ul>
</div>
