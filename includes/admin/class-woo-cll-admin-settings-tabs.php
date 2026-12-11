<?php
// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! class_exists( 'Woo_Cll_Settings_Tabs' ) ) :

/**
 * Setting page Class
 * 
 * Handles Settings page functionality of plugin
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.1.5
 */
class Woo_Cll_Settings_Tabs extends WC_Settings_Page {

	public $model;


	/**
	 * Constructor
	 * 
	 * Handles to add hooks for adding settings
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.1.5
	 */
	public function __construct() {

		global $woo_cll_model; // Declare global variables

		$this->id    	= 'woo-cll-settings'; // Get id
		$this->label 	= woo_cll_get_label_plural();// Get tab label
		$this->model 	= $woo_cll_model; // Declare variable $this->model

		// Add filter for adding tab
		add_filter( 'woocommerce_settings_tabs_array', array( $this, 'add_settings_page' ), 20 );

		// Add action to show output
		add_action( 'woocommerce_settings_' . $this->id, array( $this, 'woo_cll_output' ) );

		// Add action for saving data
		add_action( 'woocommerce_settings_save_' . $this->id, array( $this, 'woo_cll_save' ) );

		// Add action for adding sections
		add_action( 'woocommerce_sections_' . $this->id, array( $this, 'output_sections' ) );

		// Add a custom field types
		add_action( 'woocommerce_admin_field_woo_cll_multiselect', array( $this, 'woo_cll_admin_field_woo_cll_multiselect' ) );
		add_action( 'woocommerce_admin_field_woo_cll_button_preview', array( $this, 'woo_cll_admin_field_woo_cll_button_preview' ) );

		// Add filters to sanitize the options which need a default value, WooCommerce runs them while it saves the settings
		foreach ( array( 'woo_cll_add_to_collection_btn_text', 'woo_cll_pagination_options', 'woo_cll_no_of_col_items_list', 'woo_cll_no_of_my_collection_items', 'woo_cll_view_collection_text', 'woo_cll_edit_collection_text', 'woo_cll_collection_author_text' ) as $option_id ) {
			add_filter( 'woocommerce_admin_settings_sanitize_option_' . $option_id, array( $this, 'woo_cll_sanitize_option' ), 10, 2 );
		}

	}

	/**
	 * Add woo_cll_multiselect type Setting
	 * 
	 * Handles to add woo_cll_multiselect field
	 * type for admin side
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.1.5
	 */
	public function woo_cll_admin_field_woo_cll_multiselect ( $field ) {

		if ( isset( $field['title'] ) && isset( $field['id'] ) && ! empty( $field['val'] ) ) {

			$available_fields = $field['val'];
			
			wp_enqueue_script('jquery');
			
			$file_val		= get_option( $field['id'] );
			
			echo '<tr valign="top">';
			echo '<th scope="row" class="titledesc">';
			echo '<label for="' . esc_attr( $field['id'] ) . '">' . wp_kses_post( $field['title'] ) . '</label>';
			echo '</th><td class="forminp forminp-multiselect woo-cll-disable-add-collection-btn"><fieldset>';
			echo '<select multiple name="' . esc_attr( $field['id']  ) . '[]" id="' . esc_attr( $field['id']  ) . '" class="'. esc_attr( $field['class']  ) . '">';
			foreach ( $available_fields as $available_field_key => $available_field_val ) {
				echo '<option value="' . esc_attr( $available_field_key ) . '"';
				if ( !empty( $file_val ) && in_array( $available_field_key, $file_val ) ) {
					echo ' selected = "selected"';
				}
				echo ' >' . esc_html( $available_field_val ) . '</option>';
			}
			echo '</select></label></fieldset>';
			echo '<span class="description">' . wp_kses_post( $field['desc'] ) . '</span></td>';
		}
	}

	/**
	 * Add woo_cll_button_preview type to Display add to collection button preview
	 * 
	 * Handles to add button_preview field
	 * type for admin side
	 * 
	 * @package WPWeb WooCommerce Collections
 	 * @since 1.1.5
	 */
	public function woo_cll_admin_field_woo_cll_button_preview( $field ) {

		if ( isset( $field['title'] ) && isset( $field['id'] ) ) : ?>
			<tr valign="top">
				<th scope="row" class="titledesc">
					<label for="<?php echo esc_attr( $field['id'] ); ?>"><?php echo wp_kses_post( $field['title'] ); ?></label>
				</th>
				<td id="<?php echo esc_attr( $field['id'] ); ?>" class="forminp forminp-text">
					<?php
					// Get button class based on option
					$button_type = get_option( 'woo_cll_add_to_collection_btn_type' );
					if( $button_type == 'default' ) {
						$button_class = 'alt button';
					} else if( $button_type == 'button' ) {
						$button_class = 'woocl-button';
					}

					//create add to collection button
					do_action( 'woo_cll_add_to_collection_button', array(
						'variation_class'		=> '',
						'button_class'			=> !empty( $button_class ) ? $button_class : '',
						'add_to_coll_btn'		=> str_replace( '{no_of_collections}', 0, get_option( 'woo_cll_add_to_collection_btn_text' ) ),
						'add_to_coll_btnicon'	=> get_option( 'woo_cll_add_to_collection_link_icon' ),
						'icon_position'			=> 'left',
					));?>
				</td>
			</tr><?php
		endif;
	}


	/**
	 * Handles to add sections for Settings tab
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.1.5
	 */
	public function get_sections() {

		// Create array
		$sections = array(
			''          				=> esc_html__( 'General Settings', 'doket-collections-wishlist-for-woocommerce' ),
			'woo_cll_display_settings'  		=> esc_html__( 'Display Settings', 'doket-collections-wishlist-for-woocommerce' ),
			'woo_cll_misc_settings'  		=> esc_html__( 'Misc Settings', 'doket-collections-wishlist-for-woocommerce' ),
		);

		return apply_filters( 'woo_cll_setting_sections', $sections );
	}

	/**
	 * Handles to output data
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.1.5
	 */
	public function woo_cll_output() {

		// Get global variable
		global $current_section;

		// Get settings for current section
		$settings = $this->get_settings( $current_section );

		WC_Admin_Settings::output_fields( $settings );
	}

	/**
	 * Sanitize Settings
	 *
	 * Handles to set the default value of the options which can not be
	 * empty. WooCommerce verifies the settings nonce and unslashes the
	 * value before this filter runs.
	 *
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function woo_cll_sanitize_option( $value, $option ) {

		if( is_null( $value ) ) { //field is not in the saved form
			return $value;
		}

		$option_id = isset( $option['id'] ) ? $option['id'] : '';

		switch ( $option_id ) {

			case 'woo_cll_add_to_collection_btn_text' : //default value set to add to collection button
				return empty( $value ) ? esc_html__( 'Add to Collections', 'doket-collections-wishlist-for-woocommerce' ) : $value;

			case 'woo_cll_pagination_options' : //if per page is empty then set default per page
				return intval( $value ) ? $value : WOO_CLL_POST_PER_PAGE;

			case 'woo_cll_no_of_col_items_list' : //if column per page is empty then set default
				return intval( $value ) ? $value : WOO_CLL_NUM_COL_COLL_LIST;

			case 'woo_cll_no_of_my_collection_items' : //if no of my collections is empty then set default
				return intval( $value ) ? $value : WOO_CLL_NO_OF_MY_COLLECTION_ITEMS;

			//the endpoints are url slugs, so they are saved the way the rewrite rules use them
			case 'woo_cll_view_collection_text' :
				$value = sanitize_title( $value );
				return empty( $value ) ? WOO_CLL_DEFAULT_VIEW : $value;

			case 'woo_cll_edit_collection_text' :
				$value = sanitize_title( $value );
				return empty( $value ) ? WOO_CLL_DEFAULT_EDIT : $value;

			case 'woo_cll_collection_author_text' :
				$value = sanitize_title( $value );
				return empty( $value ) ? WOO_CLL_DEFAULT_AUTHOR : $value;
		}

		return $value;
	}

	/**
	 * Handles to save data
	 *
	 * @package WPWeb WooCommerce Collections
	 * @since 1.1.5
	 */
	public function woo_cll_save() {

		global $current_section;

		//the default values are set in woo_cll_sanitize_option()
		$settings = $this->get_settings( $current_section );
		WC_Admin_Settings::save_fields( $settings );
	}

	/**
	 * Handles to get setting
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.1.5
	 */
	public function get_settings( $current_section = '' ) {

		//Get Pagination options
		$cl_pagination_options	= get_option('woo_cll_pagination_options');
		$cl_pagination_options	= ( trim( $cl_pagination_options ) != '' && is_numeric( $cl_pagination_options ) ) ? $cl_pagination_options : WOO_CLL_POST_PER_PAGE;

		$icons	= array(
			'' 				=> esc_html__( 'None', 'doket-collections-wishlist-for-woocommerce' ),
			'fa fa-star' 	=> esc_html__( 'Star', 'doket-collections-wishlist-for-woocommerce' ),
			'fa fa-gift' 	=> esc_html__( 'Present', 'doket-collections-wishlist-for-woocommerce' ),
			'fa fa-plus' 	=> esc_html__( 'Add', 'doket-collections-wishlist-for-woocommerce' ),
			'fa fa-bookmark'=> esc_html__( 'Bookmark', 'doket-collections-wishlist-for-woocommerce' ),
			'fa fa-heart' 	=> esc_html__( 'Heart', 'doket-collections-wishlist-for-woocommerce' )
		);
		
		// Declare Sortable options array
		$sort_optns = array(
			'menu_order title-asc'	=> esc_html__( 'Custom Ordering + Title ( ASC )', 'doket-collections-wishlist-for-woocommerce' ),
			'menu_order title-desc'	=> esc_html__( 'Custom Ordering + Title ( DESC )', 'doket-collections-wishlist-for-woocommerce' ),
			'date-asc'		=> esc_html__( 'Date ( ASC )', 'doket-collections-wishlist-for-woocommerce' ),
			'date-desc'		=> esc_html__( 'Date ( DESC )', 'doket-collections-wishlist-for-woocommerce' ),
			'title-asc'		=> esc_html__( 'Title ( ASC )', 'doket-collections-wishlist-for-woocommerce' ),
			'title-desc'	=> esc_html__( 'Title ( DESC )', 'doket-collections-wishlist-for-woocommerce' ),
		);
		
		//Get columns details
		$columns 		= array();
		$max_columns	= woo_cll_get_max_listing_columns();
		if( $max_columns > 2 ) {
			for( $itr = 2; $itr <= $max_columns; $itr++ ) {
				/* translators: %s: Number of columns */
				$columns[$itr]	= sprintf( esc_html__( '%s columns', 'doket-collections-wishlist-for-woocommerce' ), $itr );
			}
		}

		// If collection settings are selected
		if ( 'woo_cll_display_settings' == $current_section ) {

			$settings = array(
			
				array( 
					'name'	=>	sprintf( esc_html__( 'Display Settings', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ),
					'type'	=>	'title',
					'desc'	=>	'',
					'id'	=>	'woo_cll_display_settings'
				),
				array(
					'id'		=> 'woo_cll_pagination_options',
					'name'		=> esc_html__( 'Items Per Page', 'doket-collections-wishlist-for-woocommerce' ),
					/* translators: 1: Opening paragraph tag, 2: Collection label, plural, 3: Collection label, singular, 4: Closing paragraph tag */
					'desc'		=> sprintf( esc_html__( '%1$sEnter number of "%2$s / %3$s" items you want to display per page. Leave it empty for unlimited.%4$s', 'doket-collections-wishlist-for-woocommerce' ), '<p class="description">', woo_cll_get_label_plural(), woo_cll_get_label_singular(), '</p>' ),
					'type'		=> 'text',
					'class'		=> 'small-text',
					'desc_tip'	=> ''
				),
				array(
					'id'		=> 'woo_cll_no_of_col_items_list',
					'name'		=> esc_html__( 'Grid Column', 'doket-collections-wishlist-for-woocommerce' ),
					/* translators: 1: Opening paragraph tag, 2: Collection label, plural, 3: Collection label, singular, 4: Closing paragraph tag */
					'desc'		=> sprintf( esc_html__( '%1$sSelect number of columns for "%2$s listing / %3$s items" page.%4$s', 'doket-collections-wishlist-for-woocommerce' ), '<p class="description">', woo_cll_get_label_plural(), woo_cll_get_label_singular(), '</p>' ),
					'type'		=> 'select',
					'class'		=> 'small-text',
					'desc_tip'	=> '',
					'default' 	=> '3',
					'options' 	=> $columns,
                    'css'       => 'padding: 0px 6px;'
				),
				array(
					'id'		=> 'woo_cll_no_of_my_collection_items',
					/* translators: %s: Collection label, plural */
					'name'		=> sprintf( esc_html__( 'Number of My %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ),
					/* translators: 1: Opening paragraph tag, 2: Collection label, plural (lowercase), 3: Opening strong tag, 4: Closing strong tag, 5: Closing paragraph tag */
					'desc'		=> sprintf( esc_html__( '%1$sEnter number of %2$s you want to display on %3$s"My Account page"%4$s. Leave it empty for unlimited.%5$s', 'doket-collections-wishlist-for-woocommerce' ), '<p class="description">', woo_cll_get_label_plural(true),'<strong>','</strong>', '</p>' ),
					'type'		=> 'text',
					'class'		=> 'small-text',
					'desc_tip'	=> ''
				),
				array(
					'id'		=> 'woo_cll_collection_subtitle_text',
					/* translators: %s: Collection label, singular */
					'name'		=> sprintf( esc_html__( '%s Sub Title Text', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ),
					/* translators: 1: Collection label, singular (lowercase), 2: Opening paragraph tag */
					'desc'		=> sprintf( esc_html__( '%2$sEnter the %1$s sub title which you want to display on view %1$s page below the %1$s title. Available template tag are :', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular(true), '<p class="description">' )
						.'<br /><code>{total_price}</code> - '.sprintf( esc_html__( 'display the total price', 'doket-collections-wishlist-for-woocommerce' ) )
						.'<br /><code>{total_items}</code> - '.sprintf( esc_html__( 'display the no of items', 'doket-collections-wishlist-for-woocommerce' ) ).'</p>',
					'type'		=> 'text',
					'class'		=> 'small-text',
					'desc_tip'	=> ''
				),
				
				array(
					'id'		=> 'woo_cll_enable_editor_coll_desc',
					/* translators: %s: Collection label, plural */
					'name'		=> sprintf( esc_html__( 'Enable Editor On %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ),
					'desc'		=> '',
					'type'		=> 'checkbox',
					/* translators: %s: Collection label, singular */
					'desc_tip'	=> sprintf( esc_html__( 'Check this box if you want to enable tinyMCE editor for adding description field on edit %s page.','doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() )
				),
				array(
	                /* translators: %s: Collection label, plural */
	                'name' 			=> sprintf( esc_html__( 'Display My %s On', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ),
	                /* translators: 1: Collection label, plural, 2: Opening strong tag, 3: Closing strong tag */
	                'desc' 			=> sprintf( esc_html__( 'Check this box to display My %1$s on WooCommerce %2$s"My Account page"%3$s.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural(),'<strong>','</strong>' ),
					'id' 			=> 'woo_cll_enable_woo_myaccount_page',
	                'std' 			=> 'yes',
	                'default' 		=> 'yes',
	                'type' 			=> 'checkbox',
		        ),
		    );

	        $settings = apply_filters( 'woo_cll_before_seaching_display_settings', $settings );

			$settings_2 = array(
				array(
					'type' 	=> 'sectionend',
					'id' 	=> 'woo_cll_display_settings'
				),
				array( 
					'name'	=>	sprintf( esc_html__( 'Searching & Sorting Settings', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ),
					'type'	=>	'title',
					'desc'	=>	'',
					'id'	=>	'woo_cll_search_and_sort_settings'
				),
				array(
					'id'		=> 'woo_cll_enable_sorting_on_collections',
					/* translators: %s: Collection label, plural */
					'name'		=> sprintf( esc_html__( 'Enable %s Sorting', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ),
					'desc'		=> '',
					'type'		=> 'checkbox',
					/* translators: %s: Collection label, plural (lowercase) */
					'desc_tip'	=> sprintf( esc_html__( 'Check this box if you want to enable the sorting options on "%s listing page".','doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural(true) )
				),
				array(
					'id'		=> 'woo_cll_sort_collection_by',
					/* translators: %s: Collection label, singular */
					'name'		=> sprintf( esc_html__( 'Default %s Sorting', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ),
					/* translators: 1: Opening paragraph tag, 2: Collection label, plural (lowercase), 3: Closing paragraph tag */
					'desc'		=> sprintf( esc_html__( '%1$sThis controls the default sort order of the %2$s.%3$s','doket-collections-wishlist-for-woocommerce'), '<p class="description">', woo_cll_get_label_plural(true), '</p>' ),
					'type'		=> 'select',
					'class'		=> '',
				    'std' 		=> 'date-asc',
					'default' 	=> 'date-asc',
					'options' 	=> $sort_optns									
				),
				array(
					'id'		=> 'woo_cll_enable_sorting_on_collection_items',
					/* translators: %s: Collection label, singular */
					'name'		=> sprintf( esc_html__( 'Enable %s item(s) Sorting', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ),
					'desc'		=> '',
					'type'		=> 'checkbox',
					/* translators: %s: Collection label, singular */
					'desc_tip'	=> sprintf( esc_html__( 'Check this box if you want to enable sorting options on %s item(s) listing page.','doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() )
				),
				array(
					'id'		=> 'woo_cll_sort_collection_item_by',
					/* translators: %s: Collection label, singular */
					'name'		=> sprintf( esc_html__( 'Default %s Items Sorting', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ),
					/* translators: 1: Opening paragraph tag, 2: Collection label, singular (lowercase), 3: Closing paragraph tag */
					'desc'		=> sprintf( esc_html__( '%1$sThis controls the default sort order of the %2$s items.%3$s','doket-collections-wishlist-for-woocommerce'), '<p class="description">', woo_cll_get_label_singular(true), '</p>' ),
					'type'		=> 'select',
					'class'		=> '',
				    'std' 		=> 'date-asc',
					'default' 	=> 'date-asc',
					'options' 	=> $sort_optns
				),
				array(
					'type' 	=> 'sectionend',
					'id' 	=> 'woo_cll_search_and_sort_settings'
				),
				array( 
					'name'	=>	sprintf( esc_html__( 'Button Settings', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ),
					'type'	=>	'title',
					'desc'	=>	'',
					'id'	=>	'woo_cll_collection_button_settings'
				),
				
				array(
					'id'		=> 'woo_cll_add_to_collection_btn_text',
					'name'		=> esc_html__( 'Button / Link Text', 'doket-collections-wishlist-for-woocommerce' ),
					/* translators: 1: Opening paragraph tag, 2: Collection label, singular, 3: Collection label, singular; in the next text, %s: Collection label, plural */
					'desc'		=> sprintf( esc_html__('%1$sAdd custom text for "Add to %2$s" button. Default is: Add to %3$s. Available template tag is :','doket-collections-wishlist-for-woocommerce'), '<p class="description">', woo_cll_get_label_singular(), woo_cll_get_label_singular() ) .'<br /><code>{no_of_collections}</code> - '.sprintf( esc_html__( 'display the no of %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ).'</p>',
					'type'		=> 'text',
					'class'		=> '',
				    'std' 		=> esc_html__( 'Add to Collections', 'doket-collections-wishlist-for-woocommerce' ),
					'default' 	=> esc_html__( 'Add to Collections', 'doket-collections-wishlist-for-woocommerce' ),
				),
				array(
					'id'		=> 'woo_cll_add_to_collection_btn_type',
					'name'		=> esc_html__( 'Button / Link Type', 'doket-collections-wishlist-for-woocommerce' ),
					/* translators: 1: Opening paragraph tag, 2: Collection label, singular (lowercase) */
					'desc'		=> sprintf( esc_html__('%1$sHere you can select a "add to %2$s" button/link type.','doket-collections-wishlist-for-woocommerce'), '<p class="description">', woo_cll_get_label_singular(true), '</p>' ),
					'type'		=> 'select',
					'class'		=> '',
				    'std' 		=> 'button',
					'default' 	=> 'button',
					'options' 	=> array(  'default' => esc_html__( 'Default', 'doket-collections-wishlist-for-woocommerce' ),  'button' => esc_html__( 'Button', 'doket-collections-wishlist-for-woocommerce' ), 'link' => esc_html__( 'Link', 'doket-collections-wishlist-for-woocommerce' ) )	
				),
				array(
					'id'		=> 'woo_cll_add_to_collection_link_icon',
					'name'		=> esc_html__( 'Icon', 'doket-collections-wishlist-for-woocommerce' ),
					/* translators: 1: Opening paragraph tag, 2: Collection label, singular (lowercase), 3: Closing paragraph tag */
					'desc'		=> sprintf( esc_html__( '%1$sSelect an icon that you want to display next to the add to %2$s button/link.%3$s','doket-collections-wishlist-for-woocommerce'), '<p class="description">', woo_cll_get_label_singular(true), '</p>' ),
					'type'		=> 'select',
					'class'		=> '',
				    'std' 		=> 'fa fa-gift',
					'default' 	=> 'fa fa-gift',
					'options' 	=> $icons									
				),
				array(
					'id'		=> 'woo_cll_add_to_collection_btn_preview',
					'name'		=> esc_html__( 'Button Preview', 'doket-collections-wishlist-for-woocommerce' ),
					'type'		=> 'woo_cll_button_preview',
					'class'		=> '',
				),
				array(
					'id'		=> 'woo_cll_display_product_collections_text',
					/* translators: %s: Collection label, singular */
					'name'		=> sprintf( esc_html__( 'Display Text Before %s Button', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ),
					/* translators: 1: Opening paragraph tag, 2: Collection label, plural (lowercase) */
					'desc'		=> sprintf( esc_html__( '%1$sEnter the text which you want to display before add to %2$s button. Available template tag is :', 'doket-collections-wishlist-for-woocommerce' ), '<p class="description">', woo_cll_get_label_plural(true) )
						/* translators: %s: Collection label, singular (lowercase) */
						.'<br /><code>{collections}</code> - '.sprintf( esc_html__( 'displays the %s(s) title with comma separated.', 'doket-collections-wishlist-for-woocommerce' ) ,  woo_cll_get_label_singular(true) ).'</p>',
					'type'		=> 'text',
					'class'		=> '',
					'desc_tip'	=> ''
				),
				array(
					'type' 	=> 'sectionend',
					'id' 	=> 'woo_cll_collection_button_settings'
				),
				
			);

			//Merge all settings
	        $settings = apply_filters( 'woo_cll_display_settings', array_merge( $settings, $settings_2 ) );

		} elseif ( 'woo_cll_misc_settings' == $current_section ) { // If misc settings is selected

			$settings = apply_filters( 'woo_cll_misc_settings', array(

				// Start Misc Settings section
				array( 
					'name'	=>	esc_html__( 'Misc Settings', 'doket-collections-wishlist-for-woocommerce' ),
					'type'	=>	'title',
					'desc'	=>	'',
					'id'	=>	'woo_cll_misc_settings'
				),
				array(
					'id'		=> 'woo_cll_delete_options',
					'name'		=> esc_html__( 'Delete Options', 'doket-collections-wishlist-for-woocommerce' ),
					'desc'		=> '',
					'type'		=> 'checkbox',
					/* translators: %s: Collection label, plural */
					'desc_tip'	=> sprintf( esc_html__( 'If you don\'t want to use the %s Plugin on your site anymore, you can check this setting. This makes sure, that all the settings and tables are being deleted from the database when you delete the plugin.','doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() )
				),
				array(
					'id'		=> 'woo_cll_scroll_options',
					'name'		=> esc_html__( 'Enable Load More Button', 'doket-collections-wishlist-for-woocommerce' ),
					'desc'		=> '',
					'type'		=> 'checkbox',
					/* translators: %s: Number of items per page */
					'desc_tip'	=> sprintf( esc_html__( 'Check this box if you want to display "Load More" button after %s items per page.','doket-collections-wishlist-for-woocommerce' ), $cl_pagination_options )
				),
				array( 
					'type' 		=> 'sectionend',
					'id' 		=> 'woo_cll_misc_settings'
				),
				array( 
					/* translators: %s: Collection label, plural */
					'name'	=>	sprintf( esc_html__( '%s Terminology & Endpoints', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() ),
					'type'	=>	'title',
					'desc'	=>	'',
					'id'	=>	'woo_cll_endpoints_settings'
				),
				array(
					'id'		=> 'woo_cll_view_collection_text',
					/* translators: %s: Collection label, singular */
					'name'		=> sprintf( esc_html__( 'View %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ),
					/* translators: %s: Collection label, singular */
					'desc'		=> '<p class="description">'.sprintf( esc_html__('Endpoint for the %s -> View page, Default is: view-collection.','doket-collections-wishlist-for-woocommerce'), woo_cll_get_label_singular() ).'</p>',
					'type'		=> 'text',
					'class'		=> '',
				    'std' 		=> 'view-collection',
					'default' 	=> 'view-collection',
				),
				array(
					'id'		=> 'woo_cll_edit_collection_text',
					/* translators: %s: Collection label, singular */
					'name'		=> sprintf( esc_html__( 'Edit %s', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ),
					/* translators: %s: Collection label, singular */
					'desc'		=> '<p class="description">'.sprintf( esc_html__('Endpoint for the %s -> Edit page, Default is: edit-collection.','doket-collections-wishlist-for-woocommerce'), woo_cll_get_label_singular() ).'</p>',
					'type'		=> 'text',
					'class'		=> '',
				    'std' 		=> 'edit-collection',
					'default' 	=> 'edit-collection',
				),
				array(
					'id'		=> 'woo_cll_collection_author_text',
					/* translators: %s: Collection label, singular */
					'name'		=> sprintf( esc_html__( '%s Author', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ),
					/* translators: %s: Collection label, singular */
					'desc'		=> '<p class="description">'.sprintf( esc_html__('Endpoint for the %s -> Author page, Default is: collection-author.','doket-collections-wishlist-for-woocommerce'), woo_cll_get_label_singular() ).'</p>',
					'type'		=> 'text',
					'class'		=> '',
				    'std' 		=> 'collection-author',
					'default' 	=> 'collection-author',
				),
				// End Misc Option section
				array( 
					'type' 		=> 'sectionend',
					'id' 		=> 'woo_cll_endpoints_settings'
				),
			));

		} else { // Else go for general settings

			$settings = apply_filters( 'woo_cll_after_collection_settings', array(

				array(
						'title' => esc_html__( 'General Settings', 'doket-collections-wishlist-for-woocommerce' ),
						'type' 	=> 'title',
						'id' 	=> 'woo_cll_general_settings'
					),
				
	            array(
	                /* translators: %s: Collection label, plural */
	                'name' 		=> sprintf( esc_html__('%s Page', 'doket-collections-wishlist-for-woocommerce'), woo_cll_get_label_plural() ),
	                /* translators: 1: Opening paragraph tag, 2: Collection label, plural, 3: HTML code markup, 4: Closing paragraph tag */
	                'desc' 		=> sprintf( esc_html__('%1$sSelect the page where users will view their %2$s. This page should include the %3$s shortcode.%4$s', 'doket-collections-wishlist-for-woocommerce'), '<p class="description">', woo_cll_get_label_plural(), '<code>[woo_cll_collections]</code>', '</p>' ),
	                'id' 		=> 'woo_cll_coll_lists_page',
	                'type' 		=> 'single_select_page',
	                'class' 	=> 'chosen_select_nostd',
	                'desc_tip' 	=> '',
	            ),
				array(
					'id'		=> 'woo_cll_guest_options',
					/* translators: %s: Collection label, singular */
					'name'		=> sprintf( esc_html__( 'Enable %s for Guest Users', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ) ,
					'desc'		=> '',
					'type'		=> 'checkbox',
					/* translators: %s: Collection label, plural */
					'desc_tip'	=> sprintf( esc_html__( 'Check this box if you want to allow Guest users to create their own %s.','doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_plural() )
				),
		       ));

				//build one checkbox per share destination
				$social_networks	= woo_cll_get_social_networks();
				$available_networks	= array_intersect_key( $social_networks, array_flip( woo_cll_get_available_social_networks() ) );
				$network_count		= count( $available_networks );
				$network_index		= 0;
				$social_options		= array();

				foreach( $social_networks as $network_id => $network ) {

					if( ! woo_cll_is_social_network_available( $network_id ) ) {//skip a destination which cannot be turned on
						continue;
					}

					$field = array(
						'desc' 			=> $network['label'],
						'id' 			=> $network['option'],
						'default' 		=> '',
						'std' 			=> '',
						'type' 			=> 'checkbox',
						'checkboxgroup' => '',
					);

					if( $network_index === 0 ) {//first checkbox holds the label of the whole group

						$field['name'] 			= esc_html__( 'Social Options', 'doket-collections-wishlist-for-woocommerce' );
						$field['checkboxgroup']	= 'start';
						//the row class lays the destinations out in columns, see woo-cll-admin.css
						$field['row_class']		= 'woocl-social-options-row';

					} elseif( $network_index === ( $network_count - 1 ) ) {

						$field['checkboxgroup']	= 'end';
					}

					//a few destinations do not work like a plain share url, so they carry a tip
					if( ! empty( $network['tip'] ) ) {
						$field['desc_tip'] = $network['tip'];
					}

					$social_options[] = $field;
					$network_index++;
				}


				$settings_2 = array_merge( array(
					
					array(
						'type' 	=> 'sectionend',
						'id' 	=> 'woo_cll_social_options'
					),
			        array(
							'title' => esc_html__( 'Social Settings', 'doket-collections-wishlist-for-woocommerce' ),
							'type' 	=> 'title',
							'id' 	=> 'woo_cll_social_settings'
						),
				), $social_options, array(
					array(
						'type' 	=> 'sectionend',
						'id' 	=> 'woo_cll_general_settings'
					),
				) );

			//Merge all settings
		    $settings = apply_filters( 'woo_cll_general_settings', array_merge( $settings, $settings_2 ) );
	    }

		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core filter for settings pages.
		return apply_filters( 'woocommerce_get_settings_' . $this->id, $settings, $current_section );
	}
}

endif;

return new Woo_Cll_Settings_Tabs();
