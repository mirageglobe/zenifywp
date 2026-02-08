<?php
/**
 * Bottom menu template part
 *
 * @package zenifywp
 */

$recent_posts = get_posts( array( 'numberposts' => 10 ) );

if ( ! empty( $recent_posts ) ) : ?>
	<div class="menubox-bottom mt-4">
		<h3 class="texttiny bold"><?php esc_html_e( 'Other Posts', 'zenifywp' ); ?></h3>
		<div class="texttiny">
			<?php
			foreach ( $recent_posts as $post ) :
				setup_postdata( $post );
				?>
				<a href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>"><?php echo esc_html( mb_strimwidth( $post->post_title, 0, 30, '...' ) ); ?></a> &middot;
			<?php
			endforeach;
			wp_reset_postdata();
			?>
		</div>
	</div>
	<br>
<?php endif; ?>
