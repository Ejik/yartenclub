<?php
/**
 * The main template file (blank starter)
 */
get_header();
?>

<main class="site-main">
	<div class="container content-wrap">

		<div class="content-area">
			<?php if ( have_posts() ) : ?>

				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
						 <?php if(has_post_thumbnail()) { the_post_thumbnail('large'); } ?>
						<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
						<?php the_excerpt(); ?>
					</article>
				<?php endwhile; ?>

				<?php the_posts_pagination(); ?>

			<?php else : ?>

				<p><?php esc_html_e( 'Контента пока нет.', 'club-blank' ); ?></p>

			<?php endif; ?>
		</div>

		<?php get_sidebar(); ?>

	</div>
</main>

<?php
get_footer();
