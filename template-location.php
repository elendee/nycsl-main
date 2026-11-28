<?php
/**
 * Template Name: Location
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package nycsl-main
 */

get_header();
?>

	<main id="primary" class="site-main">

		<?php
		while ( have_posts() ) :
			the_post();

			get_template_part( 'template-parts/content', get_post_type() );

			the_post_navigation(
				array(
					'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'nycsl-main' ) . '</span> <span class="nav-title">%title</span>',
					'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'nycsl-main' ) . '</span> <span class="nav-title">%title</span>',
				)
			);

			// If comments are open or we have at least one comment, load up the comment template.
			if ( comments_open() || get_comments_number() ) :
				comments_template();
			endif;

		endwhile; // End of the loop.
		?>

		<div class='nycsl-contain'>

			<div class='nycsl-constrain'>

				<?php
					$location_name = get_field('location_name');
					$location_desc = get_field('location_desc');
					$location_url = get_field('location_url');
					echo '<div class="nycsl-location">';
					if( $location_name ){
						echo '<h3>Location:</h3>';
						echo '<div>' . esc_html($location_name) . '</div>';
					}
					if( $location_desc ){
						echo '<div class="description">' . wp_kses_post($location_desc) . '</div>';
					}
					if( $location_url ){
					    echo '<div class="google-map">' . $location_url . '</div>';
					}
					echo '</div>';
				?>

			</div>

		</div>

	</main><!-- #main -->

<?php
get_sidebar();
get_footer();
