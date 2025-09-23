<?php
/**
 * The template used for displaying page content in page.php
 *
 * @package storefront
 */
?>

<!-- ! single blog start -->
<section class="single-blog">
    <div class="container">
        <article>
            <figure>
                <a href="#">
                    <img src="<?php echo get_the_post_thumbnail_url( get_the_ID(), 'full' );?>" alt="<?php echo get_the_title(); ?>">
                </a>
            </figure>
            <div class="blog-wrapper">
                <div class="blog-meta">
                    <div class="blog-category">
                        <a href="#">
                            COLLECTION
                        </a>
                    </div>
                    <div class="blog-date">
                        <a href="#">
                            <?php echo get_the_date('F d, Y'); ?>
                        </a>
                    </div>
                    <?php 
                        $terms = get_the_terms(get_the_ID(), 'category'); 
                    ?>
                    <div class="blog-tags">
                        <?php foreach ($terms as $index_j => $term_item) : ?>
                            <?php if ($index_j > 0) : ?>
                            , 
                            <?php endif; ?>
                        <a href="<?php echo get_category_link($term_item->term_id); ?>"><?php echo $term_item->name; ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <h1 class="blog-title">
                    <?php echo get_the_title(); ?>
                </h1>
                <div class="blog-content">
                    <?php the_content(); ?>
                </div>
            </div>
        </article>
        <div class="tab-panel-reviews">
            <h3><?php echo count(get_comments()) ?> reviews for <?php echo get_the_title(); ?>
            </h3>
            <?php  foreach (get_comments() as $comment): ?>
                <div><?php echo $comment->comment_author; ?> said: "<?php echo $comment->comment_content; ?>".</div>
                <?php endforeach; ?>
            <?php comments_template(); ?>   
            <!-- <div class="comments">
                <ol class="comment-list">
                    <li class="comment-item">
                        <div class="comment-avatar">
                            <img src="img/avatars/avatar1.jpg" alt="">
                        </div>
                        <div class="comment-text">
                            <ul class="comment-stars">
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-half"></i>
                                </li>
                            </ul>
                            <div class="comment-meta">
                                <strong>admin</strong>
                                <span>-</span>
                                <time>April 23, 2022</time>
                            </div>
                            <div class="comment-description">
                                <p>
                                    Sed perspiciatis unde omnis iste natus error sit voluptatem
                                    accusantium doloremque laudantium.
                                </p>
                            </div>
                        </div>
                    </li>
                    <li class="comment-item">
                        <div class="comment-avatar">
                            <img src="img/avatars/avatar1.jpg" alt="">
                        </div>
                        <div class="comment-text">
                            <ul class="comment-stars">
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-fill"></i>
                                </li>
                                <li>
                                    <i class="bi bi-star-half"></i>
                                </li>
                            </ul>
                            <div class="comment-meta">
                                <strong>admin</strong>
                                <span>-</span>
                                <time>April 23, 2022</time>
                            </div>
                            <div class="comment-description">
                                <p>
                                    Sed perspiciatis unde omnis iste natus error sit voluptatem
                                    accusantium doloremque laudantium.
                                </p>
                            </div>
                        </div>
                    </li>
                </ol>
            </div> -->
            <!-- review form start -->
            <!-- <div class="review-form-wrapper">
                <h2>Add a review
                </h2>
                <form action="" class="comment-form">
                    <p class="comment-notes">
                        Your email address will not be published. Required fields are marked with
                        <span class="required">*</span>
                    </p>
                    <div class="comment-form-rating">
                        <label>
                            Your rating
                            <span class="required">*</span>
                        </label>
                        <div class="stars">
                            <a href="#" class="star">
                                <i class="i bi-star-fill"></i>
                            </a>
                            <a href="#" class="star">
                                <i class="i bi-star-fill"></i>
                                <i class="i bi-star-fill"></i>
                            </a>
                            <a href="#" class="star">
                                <i class="i bi-star-fill"></i>
                                <i class="i bi-star-fill"></i>
                                <i class="i bi-star-fill"></i>
                            </a>
                            <a href="#" class="star">
                                <i class="i bi-star-fill"></i>
                                <i class="i bi-star-fill"></i>
                                <i class="i bi-star-fill"></i>
                                <i class="i bi-star-fill"></i>
                            </a>
                            <a href="#" class="star">
                                <i class="i bi-star-fill"></i>
                                <i class="i bi-star-fill"></i>
                                <i class="i bi-star-fill"></i>
                                <i class="i bi-star-fill"></i>
                                <i class="i bi-star-fill"></i>
                            </a>
                        </div>
                    </div>
                    <div class="comment-form-comment form-comment">
                        <label for="form-review">
                            Your review
                            <span class="required">*</span>
                        </label>
                        <textarea cols="50" rows="10" id="form-review">

                        </textarea>
                    </div>
                    <div class="comment-form-author form-comment">
                        <label for="name">Name
                            <span class="required">*</span>
                        </label>
                        <input type="text" id="name">
                    </div>
                    <div class="comment-form-email form-comment">
                        <label for="email">Email
                            <span class="required">*</span>
                        </label>
                        <input type="email" id="email">
                    </div>
                    <div class="comment-form-cookie">
                        <input type="checkbox" id="cookie">
                        <label for="cookie">
                            Save my name, email, and website in this browser for the next time I
                            comment.
                            <span class="required">*</span>
                        </label>
                    </div>
                    <div class="form-submit">
                        <input class="btn btn-submit" type="submit" value="Send">
                    </div>

                </form>

            </div> -->
            <!-- review form end -->
        </div>
    </div>
</section>
<!-- ! single blog end -->

<?php get_template_part('template-parts/policy', ''); ?>
