<?php
/**
 * Template part for displaying content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package zenifywp
 */

// Sidebar logic removed to prevent duplication with index.php
?>

<div id="primary-content" class="entry-content-wrapper">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> role="article" itemscope itemtype="http://schema.org/BlogPosting">
				<header class="entry-header">
					<?php if ( is_singular() ) : ?>
						<?php the_title( '<h1 class="entry-title texttitle">', '</h1>' ); ?>
					<?php else : ?>
						<?php the_title( sprintf( '<h2 class="entry-title texttitle"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
					<?php endif; ?>

					<?php if ( 'post' === get_post_type() ) : ?>
						<div class="entry-meta texttiny">
							<span class="posted-on">
								<i class="fa fa-clock-o"></i> <?php echo esc_html( get_the_date() ); ?>
							</span>
						</div>
					<?php endif; ?>
				</header><!-- .entry-header -->

				<div class="entry-content text">
					<?php
					if ( has_post_thumbnail() ) {
						the_post_thumbnail( 'full', array( 'class' => 'img-responsive aligncenter' ) );
					}

					if ( is_singular() ) {
						the_content();
					} else {
						the_excerpt();
					}

					wp_link_pages( array(
						'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'zenifywp' ),
						'after'  => '</div>',
					) );
					?>
				</div><!-- .entry-content -->

				<?php if ( is_singular() ) : ?>
					<footer class="entry-footer texttiny">
						<hr>
						<div class="row">
							<div class="col-sm-6">
								<?php previous_post_link( '<i class="fa fa-arrow-circle-o-left"></i> %link' ); ?>
							</div>
							<div class="col-sm-6 text-right">
								<?php next_post_link( '%link <i class="fa fa-arrow-circle-o-right"></i>' ); ?>
							</div>
						</div>
						
						<div class="entry-meta-bottom mt-3">
							<?php if ( 'show' === get_option( 'zwp_menu_show_author_setting', 'show' ) ) : ?>
								<span class="byline">
									<i class="fa fa-user"></i> <?php the_author(); ?>
								</span>
							<?php endif; ?>
							
							<span class="tags-links">
								<?php the_tags( '<i class="fa fa-tags"></i> ', ', ' ); ?>
							</span>
						</div>

						<?php 
						if ( comments_open() || get_comments_number() ) :
							comments_template();
						endif;
						?>
					</footer><!-- .entry-footer -->
				<?php endif; ?>
			</article><!-- #post-<?php the_ID(); ?> -->
		<?php endwhile; ?>
	<?php else : ?>
		<section class="no-results not-found">
			<header class="page-header">
				<h1 class="page-title texttitle"><?php esc_html_e( 'Nothing Found', 'zenifywp' ); ?></h1>
			</header>
			<div class="page-content text">
				<p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'zenifywp' ); ?></p>
				<?php get_search_form(); ?>
			</div>
		</section>
	<?php endif; ?>
</div>


