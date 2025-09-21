<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 * Learn more: https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package storefront
 */

get_header(); 

$category = get_queried_object();

?>

<!-- ! blogs start  -->
    <section class="blogs blog-page">
        <div class="container">
            <div class="section-title">
                <h2><?php echo $category->name; ?></h2>
                <p><?php echo $category->description; ?></p>
            </div>
            <ul class="blog-list">
                <?php while (have_posts()) : the_post(); 
                    $featured_image = get_the_post_thumbnail_url( get_the_ID(), 'medium' );
                ?>
                <li class="blog-item">
                    <a href="<?php echo get_permalink(); ?>" class="blog-image">
                        <img src="<?php echo esc_url($featured_image); ?>" alt="<?php echo get_the_title(); ?>" />
                    </a>
                    <div class="blog-info">
                        <div class="blog-info-top">
                            <span><?php echo get_the_date("d M, Y"); ?></span>
                            -
                            <span>0 Comments</span>
                        </div>
                        <div class="blog-info-center">
                            <a href="#"><?php echo get_the_title(); ?></a>
                        </div>
                        <div class="blog-info-bottom">
                            <a href="<?php echo get_permalink(); ?>">Đọc thêm</a>
                        </div>
                    </div>
                </li>
                <?php endwhile; wp_reset_postdata(); ?>
            </ul>
        </div>
    </section>
    <!-- ! blogs end -->
<?php
get_footer();
