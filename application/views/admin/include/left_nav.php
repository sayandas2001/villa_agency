<div class="sidebar-menu">
	<div class="sidebar-header">
		<div class="logo">
			<a href="<?php echo admin_url(); ?>dashboard"><img src="<?php echo assets_url(); ?>user/img/villa_logo.webp" alt="logo"></a>
		</div>
	</div>
	<div class="main-menu">
		<div class="menu-inner">
			<nav>
				<ul class="metismenu" id="menu">
					<?php $nav_controller_name=$this->router->fetch_class(); ?>
					
					<li <?php if($nav_controller_name=="dashboard"){ ?>class="active"<?php } ?>>
						<a href="<?php echo admin_url(); ?>dashboard"><i class="ti-dashboard"></i> <span>dashboard</span></a>
					</li>

					<li <?php if($nav_controller_name=="manager"){ ?>class="active"<?php } ?>>
						<a href="<?php echo admin_url(); ?>manager"><i class="ti-receipt"></i> <span>Manager</span></a>
					</li>

					<li <?php if($nav_controller_name=="banner"){ ?>class="active"<?php } ?>>
						<a href="<?php echo admin_url(); ?>banner"><i class="ti-receipt"></i> <span>Banner</span></a>
					</li>
					<li <?php if($nav_controller_name=="feature"){ ?>class="active"<?php } ?>>
						<a href="<?php echo admin_url(); ?>feature/fixed_content"><i class="ti-receipt"></i> <span>Feature Fixed Content</span></a>
					</li>
					<li <?php if($nav_controller_name=="feature"){ ?>class="active"<?php } ?>>
						<a href="<?php echo admin_url(); ?>feature"><i class="ti-receipt"></i> <span>Feature Listing</span></a>
					<li <?php if($nav_controller_name=="property"){ ?>class="active"<?php } ?>>
						<a href="<?php echo admin_url(); ?>property"><i class="ti-receipt"></i> <span>Property</span></a>
					</li>
					<li <?php if($nav_controller_name=="propertyspace"){ ?>class="active"<?php } ?>>
						<a href="<?php echo admin_url(); ?>propertyspace"><i class="ti-receipt"></i> <span>Property Space</span></a>
					</li>
					<li <?php if($nav_controller_name=="contact"){ ?>class="active"<?php } ?>>
						<a href="<?php echo admin_url(); ?>contact/fixed_contact"><i class="ti-receipt"></i> <span>Contact Us</span></a>
					</li>
				</ul>
			</nav>
		</div>
	</div>
</div>
