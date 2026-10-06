/**
 * Tienda Norte – interacciones mínimas, sin dependencias.
 */
( function () {
	'use strict';

	// Galería: las miniaturas cambian la imagen principal.
	document.querySelectorAll( '[data-tn-gallery]' ).forEach( function ( gallery ) {
		var main = gallery.querySelector( '[data-tn-gallery-main]' );
		if ( ! main ) {
			return;
		}
		gallery.querySelectorAll( '.tn-gallery__thumb' ).forEach( function ( thumb ) {
			thumb.addEventListener( 'click', function () {
				if ( ! thumb.dataset.src ) {
					return;
				}
				main.removeAttribute( 'srcset' );
				main.src = thumb.dataset.src;
				gallery.querySelectorAll( '.tn-gallery__thumb' ).forEach( function ( t ) {
					t.classList.toggle( 'is-active', t === thumb );
				} );
			} );
		} );
	} );

	// Formulario contra entrega: total en vivo según cantidad y opción.
	var form = document.querySelector( '.tn-cod[data-price]' );
	if ( form ) {
		var totalEl = form.querySelector( '[data-tn-total]' );
		var qty = form.querySelector( '[name="quantity"]' );
		var variation = form.querySelector( '[name="variation_id"]' );
		// Mismo formato que WooCommerce en COP: $179.800
		var num = new Intl.NumberFormat( 'es-CO', { maximumFractionDigits: 0 } );
		var fmt = { format: function ( n ) { return '$' + num.format( n ); } };

		var update = function () {
			var price = parseFloat( form.dataset.price ) || 0;
			if ( variation && variation.selectedOptions[ 0 ] && variation.selectedOptions[ 0 ].dataset.price ) {
				price = parseFloat( variation.selectedOptions[ 0 ].dataset.price ) || price;
			}
			if ( totalEl ) {
				totalEl.textContent = fmt.format( price * ( parseInt( qty && qty.value, 10 ) || 1 ) );
			}
		};
		[ qty, variation ].forEach( function ( el ) {
			if ( el ) {
				el.addEventListener( 'change', update );
			}
		} );

		// Validación nativa con mensajes en español y un solo envío.
		form.addEventListener( 'submit', function ( event ) {
			if ( ! form.checkValidity() ) {
				event.preventDefault();
				var first = form.querySelector( ':invalid' );
				if ( first ) {
					first.focus();
					first.reportValidity();
				}
				return;
			}
			var button = form.querySelector( 'button[type="submit"]' );
			if ( button ) {
				button.disabled = true;
				button.textContent = 'Enviando pedido…';
			}
		} );
		form.querySelectorAll( 'input, select' ).forEach( function ( field ) {
			field.addEventListener( 'invalid', function () {
				if ( field.validity.valueMissing ) {
					field.setCustomValidity( 'Este dato es necesario para entregarte el pedido.' );
				} else if ( field.name === 'phone' ) {
					field.setCustomValidity( 'Escribe un celular de 10 dígitos que empiece por 3.' );
				}
			} );
			field.addEventListener( 'input', function () {
				field.setCustomValidity( '' );
			} );
		} );
	}

	// Barra de compra fija: visible mientras el formulario no está en pantalla.
	var bar = document.querySelector( '[data-tn-buybar]' );
	var target = document.getElementById( 'pedido' ) || document.querySelector( '.tn-product__info' );
	if ( bar && target && 'IntersectionObserver' in window ) {
		new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				bar.classList.toggle( 'is-visible', ! entry.isIntersecting );
			} );
		} ).observe( target );
	} else if ( bar ) {
		bar.classList.add( 'is-visible' );
	}
}() );
