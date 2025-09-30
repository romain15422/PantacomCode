<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="theme-nav">
	<div class="container">
		<ul class="">
		
			<li class="nav-item <?php echo isset($slug) && $slug == 'blog' ? 'active' : '' ?>">
				<a href="/blog" class="nav-link dropdown-toggle">
					Blog
				</a>
			</li>
		</ul>
	</div>
</div>
