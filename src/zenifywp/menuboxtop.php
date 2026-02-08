<?php
/**
 * Top menu template part
 *
 * @package zenifywp
 */

$layout = get_option( 'zwp_menu_layout_setting', 'top' );
?>

<nav class="navbar navbar-default navbar-fixed-top top-bar">
	<div class="container">
		<div class="navbar-header">
			<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#zenifywp-navbar-collapse" aria-expanded="false">
				<span class="sr-only">Toggle navigation</span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
				<span class="icon-bar"></span>
			</button>
			
			<div class="logo-section navbar-brand-container">
				<?php if ( has_custom_logo() ) : ?>
					<div class="navbar-brand-custom">
						<?php the_custom_logo(); ?>
					</div>
				<?php else : ?>
					<a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
						<img src="<?php echo esc_url( get_template_directory_uri() . '/library/images/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" style="max-width: 50px !important; height: auto !important;">
					</a>
				<?php endif; ?>
				<a class="site-title navbar-text" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a>
			</div>
		</div>

		<div class="collapse navbar-collapse" id="zenifywp-navbar-collapse">
			<div class="zen-menu-container">
				<?php
				wp_nav_menu( array(
					'theme_location' => 'menu-1',
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'nav navbar-nav',
					'container'      => false,
					'fallback_cb'    => 'zenifywp_menu_fallback',
					'walker'         => new ZenifyWP_Bootstrap_Nav_Walker(),
				) );
				?>
			</div>
			
			<div class="nav navbar-nav navbar-right controls-section">
				<form class="navbar-form navbar-left" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<div class="form-group">
						<input type="text" class="form-control" placeholder="<?php echo esc_attr_x( 'Search &hellip;', 'placeholder', 'zenifywp' ); ?>" value="<?php echo get_search_query(); ?>" name="s">
					</div>
					<button type="submit" class="btn btn-default"><?php echo esc_html_x( 'Search', 'submit button', 'zenifywp' ); ?></button>
				</form>
				<button id="dark-mode-toggle" class="btn btn-link navbar-btn" title="Toggle Dark Mode"><i class="fa fa-moon-o"></i></button>
			</div>
		</div>
	</div>
</nav>
