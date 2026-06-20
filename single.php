<?php
/**
 * The template for displaying single posts (blank starter)
 */
get_header();
?>

<main class="site-main">
	<div class="container content-wrap">

		<div class="content-area">
			<?php while ( have_posts() ) : the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
					<h1><?php the_title(); ?></h1>
					<?php if ( has_post_thumbnail() ) : ?>
						<?php the_post_thumbnail( 'large' ); ?>
					<?php endif; ?>
					<?php the_content(); ?>
					<?php the_tags( '<p class="post-tags">', ', ', '</p>' ); ?>
				</article>
			<?php endwhile; ?>
		</div>

		<?php get_sidebar(); ?>

	</div>
</main>

<?php
get_footer();
