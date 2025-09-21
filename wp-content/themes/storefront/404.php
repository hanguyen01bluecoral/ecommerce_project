<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @package storefront
 */

get_header(); ?>

	<p>404 page!</p>
	<a href="<?php echo get_home_url(null, '/'); ?>">Trở về trang chủ!</a>
<?php
get_footer();
