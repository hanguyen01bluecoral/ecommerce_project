<?php
/**
 * Single Product Thumbnails
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/product-thumbnails.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://woocommerce.com/document/template-structure/
 * @package     WooCommerce\Templates
 * @version     9.8.0
 */

defined( 'ABSPATH' ) || exit;

// Note: `wc_get_gallery_image_html` was added in WC 3.3.2 and did not exist prior. This check protects against theme overrides being used on older versions of WC.
if ( ! function_exists( 'wc_get_gallery_image_html' ) ) {
	return;
}

global $product;

if ( ! $product || ! $product instanceof WC_Product ) {
	return '';
}

$attachment_ids = $product->get_gallery_image_ids();

if ( $attachment_ids && $product->get_image_id() ) { ?>
	<div class="product-thumb glide" id="thumb-glide">
    	<div class="glide__track" data-glide-el="track">
        	<div class="thumb-details">
				<?php foreach ( $attachment_ids as $key => $attachment_id ) {
					/**
					* Filter product image thumbnail HTML string.
					*
					* @since 1.6.4
					*
					* @param string $html          Product image thumbnail HTML string.
					* @param int    $attachment_id Attachment ID.
					*/
					$image_url = wp_get_attachment_image_url( $attachment_id, 'full' ); 
					// var_dump(apply_filters( 'woocommerce_single_product_image_thumbnail_html', wc_get_gallery_image_html( $attachment_id, false, $key ), $attachment_id ));
					// echo apply_filters( 'woocommerce_single_product_image_thumbnail_html', wc_get_gallery_image_html( $attachment_id, false, $key ), $attachment_id ); // PHPCS:Ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
						<div class="thum-product-single">
							<img src="<?php echo esc_url(@$image_url); ?>" alt="">
						</div>
					<?php
				} ?>
			</div> 
			<div class="glide__arrows" data-glide-el="controls">
				<button class="glide__arrow glide__arrow--left" data-glide-dir="<">
					<i class="bi bi-chevron-left"></i>
				</button>
				<button class="glide__arrow glide__arrow--right" data-glide-dir=">">
					<i class="bi bi-chevron-right"></i>
				</button>
    		</div>
		</div>
	</div> 
<?php
}
