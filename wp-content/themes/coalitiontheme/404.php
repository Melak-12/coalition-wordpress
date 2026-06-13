<?php
/**
 * 404 template.
 *
 * @package CoalitionTheme
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="container">
		<section class="error-404 not-found">
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( 'Oops! That page can&rsquo;t be found.', 'coalitiontheme' ); ?></h1>
			</header>
			<div class="page-content">
				<p><?php esc_html_e( 'It looks like nothing was found at this location.', 'coalitiontheme' ); ?></p>
				<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to Homepage', 'coalitiontheme' ); ?></a></p>
			</div>
		</section>
	</div>
</main>

<?php
get_footer();
