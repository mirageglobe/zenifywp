<?php
/**
 * Side menu template part
 *
 * @package zenifywp
 */
?>

<div class="collapse navbar-collapse" id="bsnavbar-collapse">
	<?php
	wp_nav_menu( array(
		'theme_location' => 'menu-1',
		'container'      => false,
		'menu_class'     => 'nav nav-pills nav-stacked',
		'fallback_cb'    => 'wp_page_menu',
	) );
	?>
</div>

<div class="site-sidebar">
	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<ul id="sidebar">
			<?php dynamic_sidebar( 'sidebar-1' ); ?>
		</ul>
	<?php endif; ?>
</div>
