<?php
/**
 * Storefront engine room
 *
 * @package storefront
 */

/**
 * Assign the Storefront version to a var
 */
$theme              = wp_get_theme( 'storefront' );
$storefront_version = $theme['Version'];

/**
 * Set the content width based on the theme's design and stylesheet.
 */
if ( ! isset( $content_width ) ) {
	$content_width = 980; /* pixels */
}

$storefront = (object) array(
	'version'    => $storefront_version,

	/**
	 * Initialize all the things.
	 */
	'main'       => require 'inc/class-storefront.php',
	'customizer' => require 'inc/customizer/class-storefront-customizer.php',
);

require 'inc/storefront-functions.php';
require 'inc/storefront-template-hooks.php';
require 'inc/storefront-template-functions.php';
require 'inc/wordpress-shims.php';

if ( class_exists( 'Jetpack' ) ) {
	$storefront->jetpack = require 'inc/jetpack/class-storefront-jetpack.php';
}

if ( storefront_is_woocommerce_activated() ) {
	$storefront->woocommerce            = require 'inc/woocommerce/class-storefront-woocommerce.php';
	$storefront->woocommerce_customizer = require 'inc/woocommerce/class-storefront-woocommerce-customizer.php';

	require 'inc/woocommerce/class-storefront-woocommerce-adjacent-products.php';

	require 'inc/woocommerce/storefront-woocommerce-template-hooks.php';
	require 'inc/woocommerce/storefront-woocommerce-template-functions.php';
	require 'inc/woocommerce/storefront-woocommerce-functions.php';
}

if ( is_admin() ) {
	$storefront->admin = require 'inc/admin/class-storefront-admin.php';

	require 'inc/admin/class-storefront-plugin-install.php';
}

/**
 * NUX
 * Only load if wp version is 4.7.3 or above because of this issue;
 * https://core.trac.wordpress.org/ticket/39610?cversion=1&cnum_hist=2
 */
if ( version_compare( get_bloginfo( 'version' ), '4.7.3', '>=' ) && ( is_admin() || is_customize_preview() ) ) {
	require 'inc/nux/class-storefront-nux-admin.php';
	require 'inc/nux/class-storefront-nux-guided-tour.php';
	require 'inc/nux/class-storefront-nux-starter-content.php';
}

/**
 * Note: Do not add any custom code here. Please use a custom plugin so that your customizations aren't lost during updates.
 * https://github.com/woocommerce/theme-customisations
 */

function kinhho_calculate_sale_percent($product) {

    $max_percentage = 0; // Initialize $max_percentage here
    if (!$product->is_on_sale()) return;
    if ($product->is_type('simple')) {
        $max_percentage = (($product->get_regular_price() - $product->get_sale_price()) / $product->get_regular_price()) * 100;
    } elseif ($product->is_type('variable')) {
        foreach ($product->get_children() as $child_id) {
            $variation = wc_get_product($child_id);
            $price = $variation->get_regular_price();
            $sale = $variation->get_sale_price();
            $percentage = 0; // Initialize $percentage here
            
            if ($price != 0 && !empty($sale)) {
                $percentage = ($price - $sale) / $price * 100;
            }
            
            if ($percentage > $max_percentage) {
                $max_percentage = $percentage;
            }
        }
    }
    if ($product->is_type('grouped')) {
        return 0; // Skip grouped products
    }
	return intval($max_percentage);
}

// // Hook to display the sale percentage on both product pages and shop loop
// add_action('woocommerce_before_shop_loop_item_title', 'ts_show_sale_percentage', 25);
// add_action('woocommerce_before_single_product_summary', 'ts_show_sale_percentage', 25);
// function ts_show_sale_percentage() {
//     global $product;
//     $max_percentage = 0; // Initialize $max_percentage here
//     if (!$product->is_on_sale()) return;
//     if ($product->is_type('simple')) {
//         $max_percentage = (($product->get_regular_price() - $product->get_sale_price()) / $product->get_regular_price()) * 100;
//     } elseif ($product->is_type('variable')) {
//         foreach ($product->get_children() as $child_id) {
//             $variation = wc_get_product($child_id);
//             $price = $variation->get_regular_price();
//             $sale = $variation->get_sale_price();
//             $percentage = 0; // Initialize $percentage here
            
//             if ($price != 0 && !empty($sale)) {
//                 $percentage = ($price - $sale) / $price * 100;
//             }
            
//             if ($percentage > $max_percentage) {
//                 $max_percentage = $percentage;
//             }
//         }
//     }
//     if ($product->is_type('grouped')) {
//         return; // Skip grouped products
//     }
//     if ($max_percentage > 0) echo "<div class='sale-perc'>-" . round($max_percentage) . "%</div>";
// }

add_filter( 'woocommerce_show_page_title', '__return_false' );


// add_action('init', function() {
// 	if (isset($_GET["tester"])) {
// 		var_dump(WC()->template_path());
// 	}
// });

// Xóa text "Rated X out of 5"
remove_action( 'woocommerce_review_before_comment_meta', 'woocommerce_review_display_rating', 10 );

// Thêm lại cách hiển thị bằng icon sao
add_action( 'woocommerce_review_before_comment_meta', 'custom_review_display_rating', 10 );
function custom_review_display_rating() {
    if ( $rating = intval( get_comment_meta( get_comment_ID(), 'rating', true ) ) ) {
        echo '<div class="custom-star-rating">';
        for ( $i = 1; $i <= 5; $i++ ) {
            if ( $i <= $rating ) {
                echo '<i class="fa-solid fa-star" style="color:#ffcc00; margin-right:2px;"></i>';
            } else {
                echo '<i class="fa-regular fa-star" style="color:#ccc; margin-right:2px;"></i>';
            }
        }
        echo '</div>';
    }
}

add_filter( 'the_content', function( $content ) {
    if ( is_privacy_policy() && in_the_loop() && is_main_query() ) {
        return '<div class="container privacy-wrapper">' . $content . '</div>';
    }
    return $content;
});

add_filter( 'the_content', function( $content ) {
    if ( is_page('chinh-sach-van-van-chuyen') && in_the_loop() && is_main_query() ) {
        return '<div class="container shipping-policy-wrapper">' . $content . '</div>';
    }
    return $content;
});

add_filter( 'the_content', function( $content ) {
    if ( is_page('chinh-sach-hoan-tra') && in_the_loop() && is_main_query() ) {
        return '<div class="container return-policy-wrapper">' . $content . '</div>';
    }
    return $content;
});

add_filter( 'the_content', function( $content ) {
    if ( is_page('huong-dan-mua-hang') && in_the_loop() && is_main_query() ) {
        return '<div class="container return-policy-wrapper">' . $content . '</div>';
    }
    return $content;
});