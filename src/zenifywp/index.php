<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package zenifywp
 */

get_header();

get_template_part( 'menuboxtop' ); 
?>

<main id="primary" class="site-main container">

	<div id="content-area" class="row">
		<div class="col-md-9 main-content">
			<?php get_template_part( 'content' ); ?>
		</div>
		
		<div class="col-md-3 page-sidebar">
			<nav class="page-navigation" aria-label="<?php esc_attr_e( 'Page Navigation', 'zenifywp' ); ?>">
				<ul class="page-links">
					<?php
					wp_list_pages( array(
						'title_li' => '',
						'sort_column' => 'menu_order, post_title',
					) );
					?>
				</ul>
			</nav>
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
