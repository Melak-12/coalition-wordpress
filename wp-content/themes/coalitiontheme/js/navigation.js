/**
 * Navigation toggle for mobile menu.
 */
( function() {
	const siteNavigation = document.getElementById( 'site-navigation' );

	if ( ! siteNavigation ) {
		return;
	}

	const button = siteNavigation.querySelector( '.menu-toggle' );

	if ( ! button ) {
		return;
	}

	button.addEventListener( 'click', function() {
		siteNavigation.classList.toggle( 'toggled' );
		const expanded = button.getAttribute( 'aria-expanded' ) === 'true';
		button.setAttribute( 'aria-expanded', expanded ? 'false' : 'true' );
	} );
}() );
