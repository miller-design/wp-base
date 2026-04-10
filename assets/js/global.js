/**
 * global.js — MadeByJack
 *
 * Loaded deferred on every page. Keep this file lean.
 * Block-specific JS lives in /blocks/<block>/script.js.
 */

( () => {
	'use strict';

	/**
	 * Utility: run callback after DOM is ready.
	 *
	 * @param {Function} fn
	 */
	function ready( fn ) {
		if ( document.readyState !== 'loading' ) {
			fn();
		} else {
			document.addEventListener( 'DOMContentLoaded', fn, { once: true } );
		}
	}

	ready( () => {
		// Example: mark <body> as JS-enhanced.
		document.body.classList.add( 'js-ready' );
	} );

} )();
