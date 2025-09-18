<?php
/**
 * The template for displaying the content.
 *
 * @package Ecommerce
 */

?>

<section class="panel panel-information">
	<div class="inner wow fadeInUp" data-wow-duration=".5s" data-wow-delay=".1s">
		<h1 class="w-custom"><?php the_title(); ?></h1>
		<div class="copy w-default w-custom-list">
			<?php the_content(); ?>
		</div>
	</div>
</section>