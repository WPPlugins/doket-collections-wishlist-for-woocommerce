"use strict";

// for variation 
jQuery(function($) {
	
    $(document).on( 'reset_image' , function() {
        $(".woo-cll-add-coll-btn").removeClass( 'woo-same-msg' ).addClass( 'disable' );
        $( '.woocl-product-variable-product').hide();
    });
	
    // on variation select
    $(document).on('show_variation', function( event, variation ) {

    	$(".woo-cll-add-coll-btn").addClass( 'disable' );
    	$(".woo-cll-variable_id").val(variation.variation_id);	

    	// if variation is in stock then only enabled collection button
    	if( variation.is_in_stock && variation.is_purchasable ) {    		
	        $(".woo-cll-add-coll-btn").removeClass( 'disable woo-same-msg' );
    	}

        // Add class when in stock and product not purchasable
        if( variation.is_in_stock && ! variation.is_purchasable ) {
            $(".woo-cll-add-coll-btn").addClass( 'woo-same-msg' );            
        }

        // Hide all variation default
        $( '.woocl-product-variable-product' ).hide();

        // Check if variation and display element exists
        if( variation.variation_id && $( '.woocl-product-attribute-'+ variation.variation_id ).length > 0 ) {
            $( '.woocl-product-attribute-'+ variation.variation_id ).show();            
        }
    })
})