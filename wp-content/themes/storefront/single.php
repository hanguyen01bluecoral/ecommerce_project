<?php
/**
 * The template for displaying all single posts.
 *
 * @package storefront
 */

get_header(); ?>

	<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'content', get_post_type() );

		endwhile; // End of the loop.
	?>

<?php

get_footer();
