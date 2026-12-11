/**
 * Social Share Scripts
 *
 * Handles the share popup windows and the copy link button.
 *
 * @package WPWeb WooCommerce Collections
 * @since 1.0.8
 */
jQuery( document ).ready( function( $ ) {

	var settings = ( typeof Woo_cll_Social !== 'undefined' ) ? Woo_cll_Social : {};

	/**
	 * Phone or tablet, used to pick the address of the networks which serve
	 * one for the app and one for the web ( WhatsApp ).
	 */
	function wooClIsTouchDevice() {

		// phone reported by the browser itself, when the hint is available
		if ( navigator.userAgentData && navigator.userAgentData.mobile ) {
			return true;
		}

		if ( ! window.matchMedia ) {
			return false;
		}

		var coarsePointer	= window.matchMedia( '(pointer: coarse)' ).matches, // finger is the main pointer
			touchScreen		= navigator.maxTouchPoints > 0 || 'ontouchstart' in window;

		return coarsePointer && touchScreen;
	}

	/**
	 * Point the networks which serve two addresses at the right one.
	 *
	 * WhatsApp is the one which needs it: api.whatsapp.com hands the message
	 * over to the app on a phone, while a computer belongs on WhatsApp Web.
	 * The server already picked one out of the user agent, this corrects it
	 * from the browser itself, which also survives a cached page.
	 */
	$( '.woocl-share-link[data-woocl-desktop-url]' ).each( function() {

		var link	= $( this ),
			wanted	= wooClIsTouchDevice() ? link.data( 'wooclMobileUrl' ) : link.data( 'wooclDesktopUrl' );

		if ( wanted && link.attr( 'href' ) !== wanted ) {
			link.attr( 'href', wanted );
		}
	} );

	/**
	 * Opens a share url in a small centered window. Returns false when the
	 * browser blocked the popup, so the caller can fall back to the plain link.
	 */
	function wooClOpenPopup( url ) {

		var width  = 600,
			height = 520,
			left   = Math.max( 0, ( window.screen.width - width ) / 2 ),
			top    = Math.max( 0, ( window.screen.height - height ) / 2 ),
			popup  = window.open(
				url,
				'woocl-share',
				'width=' + width + ',height=' + height + ',left=' + left + ',top=' + top + ',scrollbars=yes,resizable=yes'
			);

		if ( ! popup ) {
			return false;
		}

		popup.focus();

		return true;
	}

	// open the share url in a small centered window ( networks which support it )
	$( document ).on( 'click', '.woocl-share-link[data-woocl-popup="1"]', function( e ) {

		// let the link behave normally when the popup is blocked
		if ( wooClOpenPopup( $( this ).attr( 'href' ) ) ) {
			e.preventDefault();
		}
	} );

	// copy the collection link to the clipboard
	$( document ).on( 'click', '.woocl-copy-link', function( e ) {

		e.preventDefault();

		var button = $( this ),
			url    = button.data( 'wooclUrl' ) || button.attr( 'href' );

		wooClCopyToClipboard( url ).then( function() {
			wooClFlashLabel( button, settings.copied || 'Copied!' );
		} ).catch( function() {
			wooClFlashLabel( button, settings.copy_failed || 'Press Ctrl+C to copy' );
		} );
	} );

	/**
	 * Copies a string, using the clipboard API when it is available and a
	 * hidden field on the older browsers.
	 */
	function wooClCopyToClipboard( text ) {

		if ( navigator.clipboard && window.isSecureContext ) {
			return navigator.clipboard.writeText( text );
		}

		return new Promise( function( resolve, reject ) {

			var field = $( '<textarea />', {
				val : text,
				css : { position : 'fixed', top : '-1000px', opacity : 0 }
			} ).appendTo( 'body' );

			field.get( 0 ).select();

			try {
				document.execCommand( 'copy' ) ? resolve() : reject();
			} catch ( error ) {
				reject();
			}

			field.remove();
		} );
	}

	/**
	 * Shows a short confirmation on the button and restores the original label.
	 */
	function wooClFlashLabel( button, message ) {

		var label = button.find( '.woocl-btn-label' );

		if ( label.data( 'wooclLabel' ) === undefined ) {
			label.data( 'wooclLabel', label.text() );
		}

		clearTimeout( label.data( 'wooclTimer' ) );

		label.text( message );
		button.addClass( 'woocl-share-copied' );

		label.data( 'wooclTimer', setTimeout( function() {
			label.text( label.data( 'wooclLabel' ) );
			button.removeClass( 'woocl-share-copied' );
		}, 2000 ) );
	}
} );
