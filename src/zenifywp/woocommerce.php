<?php
/**
 * WooCommerce compatibility template
 *
 * @link https://woocommerce.com/document/third-party-custom-theme-compatibility/
 *
 * @package zenifywp
 */

get_header();

get_template_part( 'menuboxtop' ); 
?>

<main id="primary" class="site-main container">

	<div class="row">
		<div class="col-md-12 zen-searchform text-right texttiny">
			<?php get_search_form(); ?>
		</div>
	</div>

	<div id="content-area" class="row">
		<div class="col-md-10 col-md-offset-1">
			<?php woocommerce_content(); ?>
		</div>
	</div>

	<div class="row">
		<div class="col-md-12">
			<?php get_template_part( 'menuboxbottom' ); ?>
		</div>
	</div>

</main><!-- #primary -->

<?php
get_footer();
