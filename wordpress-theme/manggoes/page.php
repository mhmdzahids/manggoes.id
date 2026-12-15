<?php
/**
 * Standard Page Template
 *
 * @package Manggoes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
get_template_part( 'template-parts/inner-nav' );
?>
<main id="mg-main" class="mg-wp-singular">
	<div class="mg-container">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'mg-wp-article' ); ?>>
				<h1 class="mg-wp-article__title"><?php the_title(); ?></h1>
				<div class="mg-wp-article__content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_template_part( 'template-parts/section', 'kontak' );
get_footer();
