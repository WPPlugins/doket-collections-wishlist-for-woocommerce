  "use strict";

// Start Shortcodes Click
(function() {
tinymce.create('tinymce.plugins.woo_cll_coll_shortcodes', {
    init : function(ed, url) {
    	
        ed.addButton('woo_cll_coll_shortcodes', {
            title : 'Woo Collections',
            image : url+'/images/collection-dark.png',
            onclick : function() {

				//remember the editor the button was clicked in (also the Gutenberg Classic block),
				//so the shortcode is inserted there and not in the main post editor
				window.woo_cll_active_editor = ed;

				jQuery('.woo-cll-popup-overlay').fadeIn();
                jQuery('.woo-cll-popup-content').fadeIn();
                
                jQuery('.woo-cll-shortcodes-options').hide();
                
                jQuery('#woo_cll_shortcode').change();
                 
                jQuery('#woo_cll_add_to_collection_text').val("Add to Collection");

                jQuery('#woo_cll_featured_colls_title').val("Featured Collections");
                jQuery('#woo_cll_no_of_coll').val("10");
				
				jQuery('#woo_cll_my_colls_title').val("My Collections");
				jQuery('#woo_cll_per_page_collection').val(3);
				jQuery('#woo_cll_show_all_colls_count').prop( 'checked', true );
				jQuery('#woo_cll_show_all_colls_link').prop( 'checked', true );
				
				jQuery("html, body").animate({ scrollTop: 0 });
				}
        });
    },
    createControl : function(n, cm) {
        return null;
    },
});

tinymce.PluginManager.add('woo_cll_coll_shortcodes', tinymce.plugins.woo_cll_coll_shortcodes);
})();
  
// JavaScript Document
jQuery( function( $ ) {
	
	jQuery( document ).on('click', '.woo-cll-popup-close-button, .woo-cll-popup-overlay', function () {
		jQuery('.woo-cll-popup-overlay').fadeOut();
		jQuery('.woo-cll-popup-content').fadeOut();
		
	});
	jQuery( document ).on('click', '#woo_cll_insert_shortcode', function () {
		
		var wooclshortcode  = jQuery('#woo_cll_shortcode').val();
		var wooclshortcodestr 	= '';
		if( wooclshortcode == '' ) {
			jQuery('.woo-cll-popup-error').fadeIn();
			return false;
		} else {
			jQuery('.woo-cll-popup-error').hide();
				
				switch(wooclshortcode) {

					case 'woo_cll_add_to_collection' 		:
					
										var id  	= jQuery('#woo_cll_add_to_collection_id').val();
										var text  	= jQuery('#woo_cll_add_to_collection_text').val();
										var type	= jQuery('#woo_cll_add_to_collection_type').val();
										var icon	= jQuery('#woo_cll_add_to_collection_link_icon').val();
										
										wooclshortcodestr	+= '['+wooclshortcode;
										
										if( id != '' ) {
											wooclshortcodestr	+= ' id="'+id+'"';
										}

										if( text != '' ) {
											wooclshortcodestr	+= ' text="'+text+'"';
										}

										if( type != '' ) {
											wooclshortcodestr	+= ' type="'+type+'"';
										}

										if( icon != '' ) {
											wooclshortcodestr	+= ' icon="'+icon+'"';
										}
										
										wooclshortcodestr	+= '][/'+wooclshortcode+']';
										
										break;
					case 'woo_cll_collections' 		:
										wooclshortcodestr	+= '['+wooclshortcode+'][/'+wooclshortcode+']';
										break;
					case 'woo_cll_featured_collections' 		:
					
										var featured_title  = jQuery('#woo_cll_featured_colls_title').val();
										var no_of_colls  	= jQuery('#woo_cll_no_of_coll').val();
										
										wooclshortcodestr	+= '['+wooclshortcode;
										
										if( featured_title != '' ) {
											wooclshortcodestr	+= ' fcolls_title="'+featured_title+'"';
										}

										if( no_of_colls != '' ) {
											wooclshortcodestr	+= ' no_of_colls="'+no_of_colls+'"';
										}
										
										wooclshortcodestr	+= '][/'+wooclshortcode+']';
										
										break;
										
					case 'woo_cll_my_collections' 		:
					
										var colls_title = jQuery('#woo_cll_my_colls_title').val();
										var per_page	= jQuery('#woo_cll_per_page_collection').val();
										var show_counts	= jQuery('#woo_cll_show_all_colls_count');
										var show_link	= jQuery('#woo_cll_show_all_colls_link');
										
										wooclshortcodestr	+= '['+wooclshortcode;
										
										wooclshortcodestr	+= ' collection_title="'+colls_title+'"'; 
										
										if( show_counts.is(":checked") ) {
											wooclshortcodestr	+= ' show_count="true"';
										}
										
										if( show_link.is(":checked") ) {
											wooclshortcodestr	+= ' enable_see_all="true"';
										}
										
										wooclshortcodestr	+= '][/'+wooclshortcode+']';
										
										break;
								
					default:break;
				}
			 	 
				var woo_cll_editor = window.woo_cll_active_editor;

				if( woo_cll_editor && ! woo_cll_editor.removed ) {
					//insert into the editor that opened the popup (classic editor or Gutenberg Classic block)
					woo_cll_editor.focus();
					woo_cll_editor.insertContent( wooclshortcodestr );
				} else if( typeof window.send_to_editor === 'function' ) {
					window.send_to_editor( wooclshortcodestr );
				}

		  		jQuery('.woo-cll-popup-overlay').fadeOut();
				jQuery('.woo-cll-popup-content').fadeOut();
		}
	});
	jQuery( document ).on('change','#woo_cll_shortcode',function() {
		
		var wooclshortcode = jQuery(this).val();
		jQuery('.woo-cll-shortcodes-options').hide();
		switch(wooclshortcode) {
			case 'woo_cll_add_to_collection' 	:
								jQuery('#woo_cll_add_to_collection_wrap').show();
								break;

			case 'woo_cll_featured_collections' 	:
								jQuery('#woo_cll_featured_coll_wrap').show();
								break;

			case 'woo_cll_my_collections' 	:
								jQuery('#woo_cll_my_collections_wrap').show();
								break;							
			default:break;
		}
	});
});