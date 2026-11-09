/**
 * Live preview for brand colors, site title and tagline.
 */
( function ( api ) {
	'use strict';

	[ 'sand', 'cream', 'olive', 'forest', 'moss', 'earth' ].forEach( function ( slug ) {
		api( 'sagefield_color_' + slug, function ( value ) {
			value.bind( function ( to ) {
				document.documentElement.style.setProperty( '--sf-' + slug, to );
			} );
		} );
	} );

	api( 'blogname', function ( value ) {
		value.bind( function ( to ) {
			document.querySelectorAll( '.sf-brand__name' ).forEach( function ( el ) {
				el.textContent = to;
			} );
		} );
	} );
	api( 'blogdescription', function ( value ) {
		value.bind( function ( to ) {
			document.querySelectorAll( '.sf-brand__tagline' ).forEach( function ( el ) {
				el.textContent = to;
			} );
		} );
	} );
}( wp.customize ) );
