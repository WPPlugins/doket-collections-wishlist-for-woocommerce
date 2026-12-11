"use strict";

jQuery( function( $ ) {
	
	//mouseout event
	$( document ).on( 'mouseleave' , '.woocl-hoverbox' , function() {
	  	$( '.woocl-hoverbox' ).hide();
	});
	
	//click on Item delte buton
	$( document ).on( 'click', '.woocl-delete-button', function() {
		
		$( this ).parent().find( '.woocl-hoverbox' ).fadeIn();
	});
	
	// click on collection item delete cancel or close button
	$( document ).on( 'click', '.woocl-cancelbtn , .woocl-hoverbox', function() {
		
		$( '.woocl-hoverbox' ).hide();
		
		$( 'html' ).removeClass( 'woocl-prevent-scroll' );
		$( 'body' ).removeClass( 'woocl-prevent-scroll' );
	});
	
	// delete collection item ajax call
	$( document ).on( 'click', '.woocl-remove-coll-item', function() {
		
		//Get collection item block
		var coll_item_block	= jQuery( this ).parents( '.woocl-item-block' );
		
		//get collection item id
		var coll_item_id	= coll_item_block.find( '.woocl-coll-item-id' ).val();
		
		var data = { 
						action 			:	'woo_cll_collection_item_delete',
						coll_item_id	:	coll_item_id,
						security        :   Woo_cll_Public_Ajax.item_delete_nonce,
					};
		
		//ajax call to save data to database
		$.post( Woo_cll_Public_Ajax.ajaxurl, data, function( response ) {
			
			var response_data = JSON.parse( response );
			
			if( response_data.success ) {
				
				coll_item_block.find('.woocl-delete-success').fadeIn();
				
			} else if( response_data.error ) {
				

			}
			
		});	
		
	});
	 
    // click on Collection delete link   
	$(document).on('click', '.woocl-delete', function() {
		
		$('.woocl-delete-middlepart').show();
		$('.woocl-overlay').show();
		$('.woocl-modal-delete-inwrapper').show();
		$('html').addClass('woocl-prevent-scroll');
		$('body').addClass('woocl-prevent-scroll');
		
	});

	// click on collection delete popup cancel button or close button
	$(document).on('click', '.woocl-closer,.woocl-cancel , .woocl-overlay', function() {
		
		$('.woocl-overlay').hide();
		$('.woocl-delete-middlepart').hide(); 
		$('.woocl-modal-delete-inwrapper').hide();
		$('html').removeClass('woocl-prevent-scroll');
		$('body').removeClass('woocl-prevent-scroll');
		
	});	

	// click on "yes,delete" button ajax call to remove item
 	$(document).on('click', '#woocl-coll-delete', function() {

		//get collection id
		var coll_id = $('.woocl-coll_id').val();

		//hide text & show loader while process is running
		$( '#woocl-coll-delete' ).hide();
		$( '.woo_cll_loader' ).show();

		var data = { 
						action 		:	'woo_cll_collection_delete',
						coll_id		:	coll_id,
						woo_cll_delete_nonce   	: 	Woo_cll_Public_Ajax.woo_cll_delete_nonce // Add nonce here
					};
		//ajax call to save data to database
		
		$.post(Woo_cll_Public_Ajax.ajaxurl,data,function(response) {
			
			var response_data = JSON.parse(response);

			//show text & hide loader when process is end
			$( '.woo_cll_loader' ).hide();
			$( '#woocl-coll-delete' ).show();

			if( response_data.success ) {
				
				$('.woocl-delete-middlepart').show();
				$('.woocl-overlay').show();
				$('.woocl-modal-delete-inwrapper').show();
				$('html').addClass('woocl-prevent-scroll');
				$('body').addClass('woocl-prevent-scroll');
				
				// redirect page on collection list
				window.location.replace( response_data.successurl );
				
			} else if( response_data.error ) {
				

			}
			
		});	
		
	});
	
	//click on Make cover image button
	$(document).on('click', '.woocl-coverimage', function() {
		
		//get product url
		var product_imgurl  = jQuery( this ).siblings( '.woocl-product-imgurl' ).val();
		
		//get collectoion item id
		var coll_item_id 	= jQuery( this ).siblings( '.woocl-coll-item-id' ).val();
		
		//get item product id
		var product_id 		= jQuery( this ).siblings( '.woo-cll-product_id' ).val();
		
		// replace hidden & img srg values
		$( '.woocl-coverimg' ).attr( 'src', product_imgurl );
		$( '.woocl-product-id' ).attr( 'value', product_id );
		$( '.woocl-coll_item_id' ).attr( 'value', coll_item_id );
		
		$( '.woocl-image-middlepart' ).show();
		$( '.woocl-overlay' ).show();
		$( '.woocl-modal-image-inwrapper' ).show();
		$( 'html' ).addClass( 'woocl-prevent-scroll' );
		$( 'body' ).addClass( 'woocl-prevent-scroll' );
	});
	
	//click on Make cover popup  Cancel or close button
	$( document ).on( 'click', '.woocl-closer,.woocl-cancel , .woocl-overlay', function() {
		
		$( '.woocl-overlay' ).hide();
		$( '.woocl-image-middlepart' ).hide(); 
		$( '.woocl-modal-image-inwrapper' ).hide();
		$( 'html' ).removeClass( 'woocl-prevent-scroll' );
		$( 'body' ).removeClass( 'woocl-prevent-scroll' );
	});
	
	//Change collection Cover Image ajax call
	$( document ).on('click', '#woocl-coll-cover-img', function() {
		
		//Get collection id, product id
		var coll_id			= $( '.woocl-coll-id' ).val();
		var product_id		= $( '.woocl-product-id' ).val();
		var coll_item_id	= $( '.woocl-coll_item_id' ).val();
		
		//hide text & show loader while process is running
		$( '#woocl-coll-cover-img' ).hide();
		$( '.woo_cll_loader' ).show();
		
		var data = { 
						action			: 'woo_cll_collection_coverimg_update',
						coll_id			: coll_id,
						product_id		: product_id,
						coll_item_id	: coll_item_id,
						security        : Woo_cll_Public_Ajax.coverimg_update_nonce,
					};
		
		//ajax call to save data to database
		$.post( Woo_cll_Public_Ajax.ajaxurl, data, function( response ) {
			
			var response_data = JSON.parse( response );
			
			//show text & hide loader when process is end
			$( '.woo_cll_loader' ).hide();
			$( '#woocl-coll-cover-img' ).show();
			
			if( response_data.success ) {
				
				$( '.woocl-overlay' ).hide();
				$( '.woocl-image-middlepart' ).hide();
				$( '.woocl-modal-image-inwrapper' ).hide();
				$( 'html' ).removeClass( 'woocl-prevent-scroll' );
				$( 'body' ).removeClass( 'woocl-prevent-scroll' );
				
				location.reload();
				
			} else if( response_data.error ) {
				
			}
		});
	});
	
	// clcik on make collection public / private link
	$(document).on('click', '.woocl-pr-text', function() {
		
		$( '.woocl-middlepart' ).show();
		$( '.woocl-overlay' ).show();
		$( '.woocl-modal-inwrapper' ).show();
		$( 'html' ).addClass( 'woocl-prevent-scroll' );
		$( 'body' ).addClass( 'woocl-prevent-scroll' );
	});
	
	//click on make collection public / private popup cancel or close button
	$( document ).on( 'click', '.woocl-closer,.woocl-cancel , .overlay', function() {
		
		$( '.overlay' ).hide();
		$( '.woocl-middlepart' ).hide(); 
		$( '.woocl-modal-inwrapper' ).hide();
		$( 'html' ).removeClass( 'woocl-prevent-scroll' );
		$( 'body' ).removeClass( 'woocl-prevent-scroll' );
	});
	
	
	//Update collection details with Ajax and make redirection
	$(document).on('click', '#woocl-update-collection', function() {

		var is_tinyMCE_active = false;
		if ( typeof tinyMCE !== 'undefined' ) {
			is_tinyMCE_active = true;	
		}
		if(is_tinyMCE_active) {
			var content;
		    var inputid = 'woocl_coll_desc';
		    var editor = tinyMCE.get(inputid);
		    var textArea = jQuery('textarea#' + inputid);    
		    if (textArea.length>0 && textArea.is(':visible')) {
		        content = textArea.val();        
		    } else {
		        content = editor.getContent();
		    } 

		    $("textarea#woocl_coll_desc").val(content);
		}
		//Get collection form data
		var coll_data			= $( '.woocl-edit-form' ).serialize();
		
		var data = { 
						action 			:	'woo_cll_collection_update',
						coll_data		:	coll_data,
						security        :   Woo_cll_Public_Ajax.collection_update_nonce,
					};
		//ajax call to save data to database
		
		// hide done edit button while process running
		$('#woocl-update-collection').hide();
		
		//show loader while process is running
		$('#woo_cll_update_loader').show();
		
		//show adding text while process is running
		$('.woo_cll_update_msg').show();
		
		$.post(Woo_cll_Public_Ajax.ajaxurl,data,function(response) {

			//hide loader after process completed
			$('#woo_cll_update_loader').hide();
			
			//hide adding text when process is completed
			$('.woo_cll_update_msg').hide();
			
			//show add to done edit button when process is completed
			$('#woocl-update-collection').show();
			
			var response_data = JSON.parse(response);
			
			if( response_data.success ) {
					
				$('.woocl-overlay').hide();
				$('.woocl-image-middlepart').hide(); 
				$('.woocl-modal-image-inwrapper').hide();
				$('html').removeClass('woocl-prevent-scroll');
				$('body').removeClass('woocl-prevent-scroll');
				
				// redirect page
				window.location.replace( response_data.successurl );
				
			} else if( response_data.error ) {
				

			}
			
		});	
		
	});
	
	//Click on load more button for collection
	$(document).on('click', '.woocl_load_more', function() {
		
		//Hide Load more button & show loader while processing
		jQuery('.woocl_load_more').hide();
		jQuery('.woo_cll_loader').show();

		var current_page		= jQuery('.woocl_load_more').attr('data-pagi');
			
		if( jQuery('.no-collection-loop').is(":visible") ) {
	
			return false;
		}
		
		woocl_call_ajax_collection( '.woocl_load_more', current_page );
		
	});
	

	$( "#woo-collection-loop-loader").on( "inview",function(event,visible){
    	
    	if( visible === true ){
    		
    		jQuery('#woo-collection-loop-loader img').show();
			var current_page		= jQuery('#woo-collection-loop-loader').attr('data-pagi');
			
			if( jQuery('.no-collection-loop').is(":visible") ) {
		
				jQuery('#woo-collection-loop-loader img').hide();
				return false;
			}
			
			woocl_call_ajax_collection( '#woo-collection-loop-loader', current_page );
    	}
    });
	
	//Click on load more button for collection items
	$(document).on('click', '.woocl_load_more_item', function() {
		
		var is_ajax				= jQuery('.woocl_load_more_item').attr('data-is_ajax');
		if( parseInt( is_ajax, 10 ) === 2 ){
			
			return false;    			
		}
		jQuery('.woocl_load_more_item').attr('data-is_ajax','2');

		//Hide Load more button & show loader while processing
		jQuery('.woocl_load_more_item').hide();
		jQuery('.woo_cll_loader').show();

		var current_page		= jQuery('.woocl_load_more_item').attr('data-pagi');
		var woocl_coll_id		= jQuery('#woocl-coll-id').val();
		
		if( jQuery('.no-collection-loop').is(":visible") ) {
			return false;
		}
		
		woocl_call_ajax_collection_items( '.woocl_load_more_item', woocl_coll_id, current_page );		
	});
	  
 
	$( "#woo-collection-item-loop-loader" ).on( "inview", function(event,visible){
    	
    	if( visible === true ){
    		
    		var is_ajax				= jQuery('#woo-collection-item-loop-loader').attr('data-is_ajax');
    		if( parseInt( is_ajax, 10 ) === 2 ){
    			
    			return false;    			
    		}
    		jQuery('#woo-collection-item-loop-loader').attr('data-is_ajax','2');
    		
    		jQuery('#woo-collection-item-loop-loader img').show();
			var current_page		= jQuery('#woo-collection-item-loop-loader').attr('data-pagi');
			var woocl_coll_id		= jQuery('#woocl-coll-id').val();
			
			if( jQuery('.no-collection-loop').is(":visible") ) {
				
				jQuery('#woo-collection-item-loop-loader img').hide();
				return false;
			}
			
			woocl_call_ajax_collection_items( '#woo-collection-item-loop-loader', woocl_coll_id, current_page );
    	}
    });

	//Change sorting options
	$(document).on( 'change', '#woocl-coll-sorting', function() {
		this.form.submit();
	});

    //function for call ajax to collection pagination
	function woocl_call_ajax_collection( load_more_wrap, current_page ) {

		//Get Author of collections
		var data_author = $( load_more_wrap ).attr( 'data-author' );

		//Get sort field value
		var order 	= jQuery( '#woocl-coll-sorting' ).val();
		var cat_ids = jQuery( '#woocl-categories' ).val();

		var data = {
						action			:	'woo_cll_get_loop_content',
						security		:	Woo_cll_Public_Ajax.loop_content_nonce,
						current_page	:	current_page,
						data_author		:	data_author,
						sort			:	order,
						cat_ids			:	cat_ids,
					};
		
		jQuery.post(Woo_cll_Public_Ajax.ajaxurl,data,function(response) {

			//Show Load more button & Hide loader while processing
			jQuery('.woo_cll_loader').hide();
			jQuery( load_more_wrap + ' img' ).hide();
			jQuery('.woocl_load_more').show();

			var no_collection_html = jQuery('.no-collection-loop').html();
			jQuery(".woocl-collections-gallery").append(response);
			
			if( no_collection_html !== 'No Collection Found.' ) {
				jQuery(load_more_wrap).attr('data-pagi',parseInt(current_page)+1);
			}
			
			var current_page_check		= jQuery(load_more_wrap).attr( 'data-pagi' );
			
			if( current_page_check >= 1 ) {
				jQuery('.no-collection-loop').html('');
			}
			
			//Add No More Collection Button
			var woocl_total_pages	= jQuery('.woocl-total-pages').val();
			var woocl_curr_page		= jQuery('.woocl-curr-page').val();
			
			if( parseInt( woocl_total_pages, 10 ) === parseInt( woocl_curr_page, 10 ) ) {
				
				jQuery( '.woocl-collections-gallery' ).append( '<div class="no-more-collection">'+Woo_cll_Public_Ajax.no_more_coll+'</div>' );

				//load more wrap disabled when no any collection
				jQuery( '.woocl_load_more_wrap' ).hide();

				jQuery( ".no-more-collection" ).fadeOut( 2000, function() {
					jQuery( '.no-more-collection' ).remove();
				});
			}
			woocl_curr_page++;
			jQuery('.woocl-curr-page').val( woocl_curr_page );

			woocl_resize_layout();//Resize collection layout
	    });
	}
	
    //function for call ajax to collection items pagination
	function woocl_call_ajax_collection_items( load_more_wrap, woocl_coll_id, current_page ) {

		//Get sort field value
		var order 	= jQuery( '#woocl-coll-sorting' ).val();

		var data = {
						action			:	'woo_cll_item_get_loop_content',
						security		:	Woo_cll_Public_Ajax.item_loop_content_nonce,
						current_page	:	current_page,
						woocl_coll_id	:	woocl_coll_id,
						sort			:	order,
					};
		
		jQuery.post(Woo_cll_Public_Ajax.ajaxurl,data,function(response) {
			
			//Show Load more button & Hide loader while processing
			jQuery('.woo_cll_loader').hide();
			jQuery( load_more_wrap + ' img' ).hide();
			jQuery('.woocl_load_more_item').show();

			jQuery(load_more_wrap).attr('data-is_ajax','1');
			var no_collection_html = jQuery('.no-collection-loop').html();
			jQuery(".woocl-collections").append(response);
			
			if( no_collection_html !== 'No Collection Item Found.' ) {
				jQuery(load_more_wrap).attr('data-pagi',parseInt(current_page)+1);
			}
			
			var current_page_check		= jQuery(load_more_wrap).attr( 'data-pagi' );
			
			if( current_page_check >= 1 ) {
	    		
				jQuery('.no-collection-loop').html('');
			}

			
			//Add No More Collection Button
			var woocl_item_total_pages	= jQuery('.woocl-item-total-pages').val();
			var woocl_item_curr_page	= jQuery('.woocl-item-curr-page').val();
			
			if( parseInt( woocl_item_total_pages, 10 ) === parseInt( woocl_item_curr_page, 10 ) ) {
				
				jQuery( '.woocl-collections' ).append( '<div class="no-more-coll-item">'+Woo_cll_Public_Ajax.no_more_coll_item+'</div>' );

				//load more wrap disabled when no any collection items
				jQuery( '.woocl_load_more_wrap' ).hide();

				jQuery( ".no-more-coll-item" ).fadeOut( 2000, function() {
					jQuery( '.no-more-coll-item' ).remove();
				});
			}
			woocl_item_curr_page++;
			jQuery('.woocl-item-curr-page').val( woocl_item_curr_page );
			
			woocl_resize_layout();//Resize collection layout
	    });
	}
	
	$( function() {
		woocl_resize_layout();//Resize collection layout
	});
	
	$( window ).resize(function () {
		woocl_resize_layout();//Resize collection layout
	});

	/* Function for resized collection layout */
	function woocl_resize_layout() {
   
		var width	= $( ".woocl-cv-body" ).width();
		$( ".woocl-cv-body" ).css( "height", width );
		
		var width1	= $( ".woocl-cv-imgwrp" ).width();
		$( ".woocl-cv-imgwrp" ).css( "height", width1 );
		
		var product_image	= $( ".pro-col-3" ).width();
		$( ".pro-col-3" ).css( "height", product_image );
		$( ".woocl-coll_img1" ).css( "height", product_image );
		
		var product_image1	= $( ".woocl-click-image" ).width();
		$( ".woocl-click-image" ).css( "height", product_image1 );
	}

});