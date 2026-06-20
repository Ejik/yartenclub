<?php
/**
 * The footer for our theme
 */
?>
	<footer class="site-footer">
		<div class="container">
			<?php if ( is_active_sidebar( 'footer-tags' ) ) : ?>
				<?php dynamic_sidebar( 'footer-tags' ); ?>
			<?php endif; ?>
			<p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
		</div>
	</footer>

<?php wp_footer(); ?>
</body>
</html>
