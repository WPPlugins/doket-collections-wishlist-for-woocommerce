"use strict";

jQuery( function( $ ) {
	//Call to iphonestyle jquery
	woocl_initialize_iphoneStyle();

	//Click on save button on quick edit
  $( document ).on( 'click' , '.save', $('body.post-type-woo_cll_collections #inline-edit') , function() {
  		setTimeout(function() {
			woocl_initialize_iphoneStyle();
		},1000);
	});

	//Function to initialize iphone style
	function woocl_initialize_iphoneStyle() {
		var onchange_checkbox = (jQuery('.woocl_featuredbtn')).iphoneStyle({
		    onChange: function(elem, value) { 
		    	var featured = 'no';
		    	if( value == true){
		    		featured = 'yes';
		    	}

		    	var id = jQuery(elem).attr('id');
		    	var res = id.split("_"); 
		    	id = res[2];    	

		    	var data = { 
					action 		:	'woo_cll_create_featured_collection',
					post_id		:	id,
					woo_cll_featured		:	featured,
					nonce       : Woo_cll_Featured_Ajax.featured_nonce,
				};

		    	$.ajax({		    		
		              type: "POST",
		              url: Woo_cll_Featured_Ajax.ajaxurl,
		             // data: 'post_id='+id+'&woo_cll_featured='+featured,
		              data: data,
		              success: function(msg) {
			                  
		               }
		        });    	
		    }
		  });
	}
});