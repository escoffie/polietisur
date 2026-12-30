( function () {
	'use strict';

	function initCatalog( root ) {
		var buttons = root.querySelectorAll( '[data-filter]' );
		var cards = root.querySelectorAll( '[data-product-category]' );
		var countEl = root.querySelector( '[data-catalog-count]' );

		function applyFilter( category ) {
			var visible = 0;
			cards.forEach( function ( card ) {
				var rawCats = ( card.getAttribute( 'data-product-category' ) || '' ).trim();
				var cats = rawCats ? rawCats.split( /\s+/ ) : [];
				var match = category === 'all' || cats.indexOf( category ) !== -1;
				card.hidden = ! match;
				if ( match ) {
					visible += 1;
				}
			} );

			buttons.forEach( function ( btn ) {
				var active = btn.getAttribute( 'data-filter' ) === category;
				btn.setAttribute( 'aria-pressed', String( active ) );
			} );

			if ( countEl ) {
				countEl.textContent = 'Mostrando ' + visible + ' de ' + cards.length + ' líneas de producto';
			}
		}

		buttons.forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				applyFilter( btn.getAttribute( 'data-filter' ) || 'all' );
			} );
		} );

		applyFilter( 'all' );
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		document.querySelectorAll( '[data-pol-block="product-catalog"]' ).forEach( initCatalog );
	} );
} )();
