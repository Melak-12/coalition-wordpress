<?php
/**
 * Header template.
 *
 * @package CoalitionTheme
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
	<a class="screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'coalitiontheme' ); ?></a>

	<div class="topbar">
		<div class="container topbar__inner">
			<div class="topbar__left">
				<?php
				$phone = coalitiontheme_get_setting( 'phone_number' );
				if ( $phone ) :
					?>
					<span class="brown"><?php esc_html_e( 'Call us now!', 'coalitiontheme' ); ?></span>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $phone ) ); ?>" class="white">
						<?php echo esc_html( $phone ); ?>
					</a>
				<?php endif; ?>
			</div>
			<div class="topbar__right">
				<a href="#" class="brown"><?php esc_html_e( 'Login', 'coalitiontheme' ); ?></a>
				<a href="#" class="white"><?php esc_html_e( 'Sign Up', 'coalitiontheme' ); ?></a>
			</div>
		</div>
	</div>

	<header id="masthead" class="site-header">
		<div class="container">
			<div class="site-branding">
				<div class="site-branding__logo">
					<?php
					$logo_url = coalitiontheme_get_logo_url();
					if ( $logo_url ) :
						?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
							<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php bloginfo( 'name' ); ?>" />
						</a>
					<?php elseif ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<?php
						if ( is_front_page() && is_home() ) :
							?>
							<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
							<?php
						else :
							?>
							<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
							<?php
						endif;
						?>
					<?php endif; ?>
				</div>

				<nav id="site-navigation" class="main-navigation" aria-label="<?php esc_attr_e( 'Primary Menu', 'coalitiontheme' ); ?>">
					<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false">
						<?php esc_html_e( 'Menu', 'coalitiontheme' ); ?>
					</button>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'menu_id'        => 'primary-menu',
							'container'      => false,
							'fallback_cb'    => 'coalitiontheme_fallback_menu',
						)
					);
					?>
				</nav>
			</div>
		</div>
	</header>
