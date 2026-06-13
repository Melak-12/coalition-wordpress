<?php
/**
 * Footer template.
 *
 * @package CoalitionTheme
 */
?>

	<footer id="colophon" class="site-footer">
		<div class="container">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'coalitiontheme' ); ?></p>
		</div>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>
