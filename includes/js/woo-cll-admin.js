"use strict";

jQuery( function( $ ) {

	// click on add product to show/hide add product to collection block
	$( document ).on( 'click', '.woo_cll_add_product', function() {

		$( '.woo_cll_msg_info' ).hide();
		jQuery('.woo-cll-popup-overlay').fadeIn();
        jQuery('.woo-cll-addpop-content').fadeIn();
	});

	// click on add product to show/hide add product to collection block
	$( document ).on( 'click', '.woo-cll-addpop-close-btn, .woo-cll-popup-overlay', function() {

		jQuery('.woo_cll_add_product_id').removeClass('select2-dropdown-open');
		jQuery('.select2-with-searchbox').fadeOut();
        jQuery('.select2-drop-mask').fadeOut();
		
		jQuery('.woo-cll-popup-overlay').fadeOut();
        jQuery('.woo-cll-addpop-content').fadeOut();
        
	});

	// click on add product to edited collection
	$( document ).on( 'click', '#woo_cll_add_product_this_coll', function() {

		var coll_id = $('#post_ID').val();
		var coll_productid = $(this).parents( '.woo-cll-addpop-content' ).find('#woo_cll_add_product_coll').val();

		if( coll_productid === '' || coll_productid === undefined || coll_productid === false ) {

			$('.woo-cll-addpop-content').find('.woo_cll_msg_info').removeClass( 'woocl-success' ).addClass( 'woocl-error' ).html( Woo_cll_Admin_Ajax.product_unselect ).show();
			return;
		}

		var data = { 
						action			: 'woo_cll_add_product_to_collection',
						coll_id			: coll_id,
						coll_productid	: coll_productid,
						html_type		: 'admin_side_meta',
						security        : Woo_cll_Admin_Ajax.add_product_nonce,
					};
		//ajax call to save data to database

		//hide add to collection button while process is running
		$('#woo_cll_add_product_this_coll').hide();

		//show loader while process is running
		$('.woo_cll_loader_img').show();
		
		//show adding text while process is running
		$('.woocl_adding_msg').show();

		$.post(Woo_cll_Admin_Ajax.ajaxurl,data,function(response) {
			
			//hide loader after process completed
			$('.woo_cll_loader_img').hide();
			
			//hide adding text when process is completed
			$('.woocl_adding_msg').hide();
			
			//show add to collection button when process is completed
			$('#woo_cll_add_product_this_coll').show();

			var response_data = JSON.parse(response);

			if( response_data.success ) {

				jQuery('.woo-cll-popup-overlay').fadeOut();
        		jQuery('.woo-cll-addpop-content').fadeOut();
        		
        		jQuery('#woo_cll_products_meta').find('div.inside').html(response_data.successhtml);

			} else if( response_data.error ) {
				$('.woo-cll-addpop-content').find('.woo_cll_msg_info').removeClass( 'woocl-success' ).addClass( 'woocl-error' ).html( response_data.error ).show();
			}
		});
	});

	$( document ).on( 'change' , '.woocl-checkall' , function () {
	    $( ".woo_cll_products_disc input:checkbox" ).prop('checked', $(this).prop("checked"));
	});

	// click on delete collection item ajax call
	$( document ).on( 'click', '.woo_cll_delete_coll_item', function( e ) {

		e.preventDefault();
		
		var main_wrap	= $( this ).parents( 'tr' );

		//get collection item id
		var coll_item_id	= main_wrap.find( '.woo_cll_coll_item_id' ).val();

		//Alert Message
		var confirm_res = confirm( Woo_cll_Admin_Ajax.confirm_delete );
		if( confirm_res ){

		    //delete collection Item
		    woo_cll_delete_coll_item( coll_item_id, main_wrap );
		}

	});

	// click on bulk delete collection item bulk ajax call
	$( document ).on( 'click', '.woo_cll_apply_button', function() {
		
		var bulk_select	= $(this).parent().find( '.woo_cll_bulk_select' ).val();

		if( bulk_select === 'delete' ) {//check if bulk delete selected

			//get collection item id
			var coll_items	= $( this ).parents( '.woo_cll_products_disc' ).find( 'tbody' );
			coll_items.find( 'input:checked' ).each(function()
			{
			    var coll_item_id =  $(this).siblings( '.woo_cll_coll_item_id' ).val()

			    //Get main wrap
			    var main_wrap	 = $(this).parents( 'tr' );

			    //delete collection Item
			    woo_cll_delete_coll_item( coll_item_id, main_wrap );
			});

		}
	});

});

//function for delete collection item with Ajax
function woo_cll_delete_coll_item( coll_item_id, main_wrap ) {

	var data = { 
					action 			:	'woo_cll_collection_item_delete',
					coll_item_id	:	coll_item_id,
					security        :   Woo_cll_Admin_Ajax.item_delete_nonce,
				};
				
	jQuery('table.woo_cll_products_disc').siblings('.woo_cll_add_product_spinner').addClass('is-active');
				
	//ajax call to save data to database
	jQuery.post(Woo_cll_Admin_Ajax.ajaxurl,data,function(response) {
		
		var response_data = JSON.parse(response);
		
		if( response_data.success ) {
			
			//remove collection item from display if success
			main_wrap.remove();

			if( jQuery( '.woo_cll_products_disc tbody tr' ).length === 0 ) {
				jQuery( '.woo_cll_products_disc tbody' ).html( '<tr valign="top"><td colspan="5">'+ Woo_cll_Admin_Ajax.no_item_found +'</td></tr>' );
			}
			//Get New Total Price
			jQuery( '.woo_cll_total_price' ).html( response_data.totalprice );
		}
		
		jQuery('table.woo_cll_products_disc').siblings('.woo_cll_add_product_spinner').removeClass('is-active');
	});	
}