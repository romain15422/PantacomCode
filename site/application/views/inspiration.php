<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!-- Wrapper -->
<div id="wrapper" class="index-wrapper">

	<div class="container">

		<div class="banner">
			<div class="banner-content">
				<div class="banner-description read-more"><?php echo $page->page_content ?></div>
			</div>
		</div>

		<?php $widths = [1, 2, 3, 2, 1, 3, 1, 2, 3, 1, 2, 2, 3, 2, 1, 2]; ?>

		<div class="grid-container" style="">
			<?php $n=0; foreach($users as $user): $n++ ?>
				<a href="<?php echo lang_base_url() . 'favorites' . '/' . $user->slug; ?>" class="grid-item grid-item--height<?php echo array_pop($widths) ?>" style="background: url('<?php echo get_user_avatar_large($user); ?>')">
					<div class="grid-item-label"><?php echo html_escape($user->username); ?></div>
				</a>
			<?php endforeach ?>
		</div>

	</div>
</div>
<!-- Wrapper End-->
