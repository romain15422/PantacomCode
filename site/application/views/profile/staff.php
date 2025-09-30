<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- Wrapper -->
<div id="wrapper">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="nav-breadcrumb" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?php echo lang_base_url(); ?>"><?php echo trans("home"); ?></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Staff</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-12">

								<!--Check auth-->
								<?php if (auth_check()): ?>
									<?php echo $this->auth_user->email ?>
									<br />
									<br />
									<a href="<?php echo base_url(); ?>logout" class="logout">
										<i class="icon-logout"></i>
										<?php echo trans("logout"); ?>
									</a>
									<br />
									<br />
									<a href="<?php echo lang_base_url(); ?>settings/update-profile">
										<i class="icon-settings"></i>
										Réglages
									</a><br />
									<br />
									<?php if($this->auth_user->role == "admin" || $this->auth_user->email == 'communication@pantacom.fr'): ?>
										<a href="<?php echo lang_base_url(); ?>admin">
											<i class="icon-settings"></i>
											Back office site
										</a>
									<?php endif ?>

								<?php else : ?>
									<a href="javascript:void(0)" data-toggle="modal" data-target="#loginModal"><?php echo trans("login"); ?></a>
								<?php endif ?>

            </div>
        </div>
    </div>
</div>
<!-- Wrapper End-->
