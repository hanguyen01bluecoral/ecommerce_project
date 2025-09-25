<?php
/**
 * The template for displaying search results pages.
 *
 * @package storefront
 */
global $wp_query;
get_header(); ?>

	<section class="search-result container">
        <div class="search-head">
            <p class="search-head-title">SEARCH</p>
            <div class="search-page">
				<form action="/" method="GET">
					<input type="text" class="search-input" name="s" value="<?php echo get_search_query(); ?>"/>
					<button style="background-color: transparent; position: absolute; right: 40px;">
						<svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 36 36" fill="none">
							<path d="M29.2492 9V22.5H9.46499L13.1707 18.7965L11.58 17.2035L5.96174 22.8217C5.75095 23.036 5.63281 23.3245 5.63281 23.625C5.63281 23.9255 5.75095 24.214 5.96174 24.4283L11.58 30.0465L13.1707 28.4535L9.46499 24.75H29.2492C29.846 24.75 30.4183 24.5129 30.8402 24.091C31.2622 23.669 31.4992 23.0967 31.4992 22.5V9H29.2492Z" fill="black" fill-opacity="0.9"></path>
						</svg>
					</button>
				</form>
            </div>
        </div>
        <div class="search-result">
            <p class="result-title">We found <?php echo $wp_query->post_count; ?> results for “<?php echo get_search_query(); ?>”</p>
			<?php if ( have_posts() ) : ?>

					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content', 'search' );
					endwhile;

				else :

					get_template_part( 'content', 'none' );

				endif;
			
			?>			
        </div>
    </section>	

<?php
get_footer();
