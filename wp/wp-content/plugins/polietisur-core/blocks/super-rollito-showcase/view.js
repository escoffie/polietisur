( function () {
	'use strict';

	function initShowcase( root ) {
		var rawConfig = root.getAttribute( 'data-rollito-config' );
		if ( ! rawConfig ) {
			return;
		}

		var config;
		try {
			config = JSON.parse( rawConfig );
		} catch ( err ) {
			return;
		}

		var presets = config.presets || {};
		var contactUrl = config.contactUrl || '/contacto/';
		var sizeButtons = root.querySelectorAll( '[data-rollito-size]' );
		var heroImg = root.querySelector( '[data-rollito-hero-img]' );
		var heroBadge = root.querySelector( '[data-rollito-hero-badge]' );
		var negroImg = root.querySelector( '[data-rollito-img="negro"]' );
		var doradoImg = root.querySelector( '[data-rollito-img="dorado"]' );
		var negroCount = root.querySelector( '[data-rollito-count="negro"]' );
		var doradoCount = root.querySelector( '[data-rollito-count="dorado"]' );
		var quoteLinks = root.querySelectorAll( '[data-rollito-quote-link]' );

		function buildQuoteUrl( variant, sizeKey ) {
			try {
				var url = new URL( contactUrl, window.location.origin );
				url.searchParams.set( 'producto', variant );
				url.searchParams.set( 'medida', sizeKey );
				return url.toString();
			} catch ( err ) {
				var sep = contactUrl.indexOf( '?' ) === -1 ? '?' : '&';
				return contactUrl + sep + 'producto=' + encodeURIComponent( variant ) + '&medida=' + encodeURIComponent( sizeKey );
			}
		}

		function applySize( sizeKey ) {
			var cfg = presets[ sizeKey ];
			if ( ! cfg ) {
				return;
			}

			sizeButtons.forEach( function ( btn ) {
				btn.setAttribute( 'aria-pressed', String( btn.getAttribute( 'data-rollito-size' ) === sizeKey ) );
			} );

			if ( heroImg ) {
				heroImg.src = cfg.duoSrc;
				heroImg.alt = cfg.duoAlt;
			}
			if ( heroBadge ) {
				heroBadge.textContent = cfg.label;
			}
			if ( negroImg ) {
				negroImg.src = cfg.negroSrc;
			}
			if ( doradoImg ) {
				doradoImg.src = cfg.doradoSrc;
			}
			if ( negroCount ) {
				negroCount.textContent = cfg.countText;
			}
			if ( doradoCount ) {
				doradoCount.textContent = cfg.countText;
			}

			quoteLinks.forEach( function ( link ) {
				var variant = link.getAttribute( 'data-rollito-quote-link' ) || 'super-rollito-negro';
				link.href = buildQuoteUrl( variant, sizeKey );
			} );
		}

		sizeButtons.forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				applySize( btn.getAttribute( 'data-rollito-size' ) || '60x90' );
			} );
		} );

		applySize( '60x90' );
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		document.querySelectorAll( '[data-pol-block="super-rollito-showcase"]' ).forEach( initShowcase );
	} );
} )();
