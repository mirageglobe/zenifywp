<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package zenifywp
 */

?>
	<footer id="colophon" class="site-footer container">
		<hr>
		<div class="row">
			<div class="col-md-6 texttiny">
				<p>
					&copy; <?php echo date('Y'); ?>
					&middot;
					<i class="fa fa-home"></i> <?php bloginfo( 'name' ); ?>
					&middot;
					<i class="fa fa-globe"></i> <?php esc_html_e( 'using', 'zenifywp' ); ?>
					<a href="https://github.com/mirageglobe/zenifywp"><?php esc_html_e( 'zenifywp theme', 'zenifywp' ); ?></a>
					<?php esc_html_e( 'by', 'zenifywp' ); ?> <a href="https://www.mirageglobe.com">www.mirageglobe.com</a>
				</p>
			</div>
			<div class="col-md-6 text-right texttiny">
				<p>
					&middot; <i class="fa fa-rss"></i> <a href="<?php bloginfo( 'rss2_url' ); ?>"><?php esc_html_e( 'RSS Feed', 'zenifywp' ); ?></a>
					&middot; <span class="version">v<?php echo esc_html( wp_get_theme()->get( 'Version' ) ); ?></span>
				</p>
			</div>
		</div>
	</footer><!-- #colophon -->

	<?php wp_footer(); ?>

</body>
</html>
