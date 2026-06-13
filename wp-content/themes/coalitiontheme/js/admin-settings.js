/**
 * Media uploader for theme settings logo field.
 */
( function( $ ) {
	$( document ).on( 'click', '.coalition-upload-logo', function( e ) {
		e.preventDefault();

		const targetId = $( this ).data( 'target' );
		const input = $( '#' + targetId );
		const preview = $( '#' + targetId + '_preview' );

		const frame = wp.media( {
			title: 'Select Logo',
			button: { text: 'Use this logo' },
			multiple: false,
		} );

		frame.on( 'select', function() {
			const attachment = frame.state().get( 'selection' ).first().toJSON();
			input.val( attachment.id );
			preview.html( '<img src="' + attachment.url + '" style="max-width:200px;height:auto;" alt="" />' );
		} );

		frame.open();
	} );

	$( document ).on( 'click', '.coalition-remove-logo', function( e ) {
		e.preventDefault();

		const targetId = $( this ).data( 'target' );
		$( '#' + targetId ).val( '' );
		$( '#' + targetId + '_preview' ).html( '' );
	} );
}( jQuery ) );
