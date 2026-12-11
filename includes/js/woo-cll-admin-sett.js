"use strict";

jQuery( function( $ ) {
	//Hide all hidden declare from settings
	jQuery( '.woocl-hidden-field' ).parents( 'tr' ).hide();

	// Change button text preview
	jQuery( document ).on( 'keyup', '#woo_cll_add_to_collection_btn_text', function() {
		var button_text = jQuery(this).val().replace( '{no_of_collections}', 0 );
		jQuery( '#woo_cll_add_to_collection_btn_preview .show_dropbox span.woocl-btn-label' ).html( button_text );
	});

	// Change button type preview
	jQuery( document ).on( 'change', '#woo_cll_add_to_collection_btn_type', function() {

		//Get button type
		var button_type = jQuery(this).val();

		//Change classes based on choosed
		if( button_type === 'default' ) {
			jQuery( '#woo_cll_add_to_collection_btn_preview .show_dropbox' ).removeClass( 'woocl-button' ).addClass( 'alt button' );
		} else if( button_type === 'button' ) {
			jQuery( '#woo_cll_add_to_collection_btn_preview .show_dropbox' ).removeClass( 'alt button' ).addClass( 'woocl-button' );
		} else {
			jQuery( '#woo_cll_add_to_collection_btn_preview .show_dropbox' ).removeClass('alt button woocl-button');
		}
	});

	// Change button icon preview
	jQuery( document ).on( 'change', '#woo_cll_add_to_collection_link_icon', function() {

		//Get button icon
		var button_icon = jQuery(this).val();
		jQuery( '#woo_cll_add_to_collection_btn_preview .show_dropbox i' ).attr( 'class', button_icon +' woocl-left' );
	});
});
