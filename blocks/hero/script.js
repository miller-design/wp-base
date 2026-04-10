/**
 * Hero block — script.js
 *
 * Loaded only on pages that include this block (WordPress handles
 * conditional enqueueing via block.json "script" field).
 */

( () => {
	'use strict';

	const heroes = document.querySelectorAll( '.hero' );

	if ( ! heroes.length ) return;

	heroes.forEach( ( hero ) => {
		// Example: simple scroll-based parallax on the background image.
		const media = hero.querySelector( '.hero__media img' );
		if ( ! media ) return;

		const update = () => {
			const rect   = hero.getBoundingClientRect();
			const factor = rect.top / window.innerHeight;
			media.style.transform = `translateY( ${ factor * 30 }px )`;
		};

		window.addEventListener( 'scroll', update, { passive: true } );
		update();
	} );

} )();
