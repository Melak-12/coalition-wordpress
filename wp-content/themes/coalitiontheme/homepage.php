<?php
/**
 * Homepage template.
 *
 * Template Name: Homepage
 *
 * @package CoalitionTheme
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="container">
		<?php coalitiontheme_breadcrumbs(); ?>

		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="entry-header">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
				</header>

				<div class="entry-content page-content">
					<?php the_content(); ?>
				</div>
			</article>
			<?php
		endwhile;
		?>

		<div class="contact-widgets">
			<div class="widget-area widget-area--left">
				<?php if ( is_active_sidebar( 'contact-left' ) ) : ?>
					<?php dynamic_sidebar( 'contact-left' ); ?>
				<?php else : ?>
					<section class="widget contact-info-block">
						<h2 class="widget-title"><?php esc_html_e( 'Coalition Skills Test', 'coalitiontheme' ); ?></h2>
						<div class="textwidget info-body">
							<?php
							$address = coalitiontheme_get_setting( 'address' );
							if ( $address ) :
								echo '<p>' . nl2br( esc_html( $address ) ) . '</p>';
							endif;

							$phone = coalitiontheme_get_setting( 'phone_number' );
							$fax   = coalitiontheme_get_setting( 'fax_number' );

							if ( $phone ) :
								echo '<p>' . esc_html__( 'Phone:', 'coalitiontheme' ) . ' ' . esc_html( $phone ) . '</p>';
							endif;

							if ( $fax ) :
								echo '<p>' . esc_html__( 'Fax:', 'coalitiontheme' ) . ' ' . esc_html( $fax ) . '</p>';
							endif;

							coalitiontheme_social_links();
							?>
						</div>
					</section>
				<?php endif; ?>
			</div>

			<div class="widget-area widget-area--right">
				<?php if ( is_active_sidebar( 'contact-right' ) ) : ?>
					<?php dynamic_sidebar( 'contact-right' ); ?>
				<?php endif; ?>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
