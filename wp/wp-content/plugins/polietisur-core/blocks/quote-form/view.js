( function () {
	'use strict';

	function initQuoteForm( root ) {
		var form = root.querySelector( '.pol-quote-form' );
		if ( ! form ) {
			return;
		}

		var restUrl = root.getAttribute( 'data-rest-url' ) || '/wp-json/polietisur/v1/quote';
		var restNonce = root.getAttribute( 'data-rest-nonce' ) || '';
		var slugMap = {};
		try {
			slugMap = JSON.parse( root.getAttribute( 'data-slug-map' ) || '{}' );
		} catch ( err ) {
			slugMap = {};
		}

		var productSelect = form.querySelector( '#quote-product' );
		var specsInput = form.querySelector( '#quote-specs' );
		var statusBox = form.querySelector( '.pol-form-status' );
		var submitBtn = form.querySelector( 'button[type="submit"]' );
		var defaultBtnLabel = submitBtn ? submitBtn.textContent : 'Enviar solicitud de cotización';

		function showStatus( message, isError ) {
			if ( ! statusBox ) {
				return;
			}
			statusBox.hidden = false;
			statusBox.classList.toggle( 'pol-form-status--error', Boolean( isError ) );
			statusBox.textContent = message;
		}

		function prefillFromQuery() {
			if ( ! window.URLSearchParams ) {
				return;
			}
			var params = new URLSearchParams( window.location.search );
			var slug = params.get( 'producto' );
			var sizeParam = params.get( 'medida' );

			if ( ! slug || ! slugMap[ slug ] ) {
				return;
			}

			var entry = slugMap[ slug ];
			if ( productSelect && entry.name ) {
				var matched = false;
				Array.prototype.slice.call( productSelect.options ).forEach( function ( opt ) {
					if ( opt.value === entry.name ) {
						productSelect.value = entry.name;
						matched = true;
					}
				} );
				if ( ! matched ) {
					productSelect.value = 'Otro / Desarrollo especial';
				}
			}

			if ( specsInput && ! specsInput.value.trim() ) {
				specsInput.value = sizeParam
					? 'Medida ' + sizeParam + ' — bulto de 20 rollos'
					: entry.specs || '';
			}

			form.classList.add( 'is-highlighted' );
			window.setTimeout( function () {
				form.classList.remove( 'is-highlighted' );
			}, 1800 );
		}

		prefillFromQuery();

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();
			if ( ! form.checkValidity() ) {
				form.reportValidity();
				return;
			}

			var formData = new FormData( form );
			var payload = {
				name: String( formData.get( 'name' ) || '' ).trim(),
				company: String( formData.get( 'company' ) || '' ).trim(),
				email: String( formData.get( 'email' ) || '' ).trim(),
				phone: String( formData.get( 'phone' ) || '' ).trim(),
				product: String( formData.get( 'product' ) || '' ).trim(),
				specs: String( formData.get( 'specs' ) || '' ).trim(),
				quantity: String( formData.get( 'quantity' ) || '' ).trim(),
				frequency: String( formData.get( 'frequency' ) || '' ).trim(),
				city: String( formData.get( 'city' ) || '' ).trim(),
				notes: String( formData.get( 'notes' ) || '' ).trim(),
				website: String( formData.get( 'website' ) || '' ).trim(),
			};

			if ( submitBtn ) {
				submitBtn.disabled = true;
				submitBtn.textContent = 'Enviando...';
			}

			fetch( restUrl, {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json',
					'X-WP-Nonce': restNonce,
				},
				body: JSON.stringify( payload ),
			} )
				.then( function ( response ) {
					return response.json().then( function ( body ) {
						return { ok: response.ok, body: body };
					} );
				} )
				.then( function ( result ) {
					if ( result.ok && result.body && result.body.ok ) {
						showStatus( result.body.message || '¡Gracias! Recibimos tu solicitud.', false );
						form.reset();
					} else {
						var errMsg = ( result.body && result.body.message ) || 'No fue posible enviar tu solicitud.';
						showStatus( errMsg, true );
					}
				} )
				.catch( function () {
					showStatus( 'Error de conexión al enviar tu solicitud. Por favor intenta de nuevo o escríbenos por WhatsApp.', true );
				} )
				.finally( function () {
					if ( submitBtn ) {
						submitBtn.disabled = false;
						submitBtn.textContent = defaultBtnLabel;
					}
				} );
		} );
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		document.querySelectorAll( '[data-pol-block="quote-form"]' ).forEach( initQuoteForm );
	} );
} )();
