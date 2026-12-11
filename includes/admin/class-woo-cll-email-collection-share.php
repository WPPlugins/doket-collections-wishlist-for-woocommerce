<?php

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Email Class for Collection Share
 * 
 * Handles to the email notification template.
 * 
 * @package WPWeb WooCommerce Collections
 * @since 1.0.0
 */
class Woo_Cll_Email_Collection_Share extends WC_Email {

	public $model;

	public $share_data = array();

	/**
	 * Constructor
	 *
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function __construct() {
		
		global $woo_cll_model;
		
		$this->model	= $woo_cll_model;
		
		$this->id          = 'woo_cll_collection_share_notification';
		/* translators: %s: Collection label, singular */
		$this->title       = sprintf( esc_html__( '%s Share', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() );
		/* translators: %s: Collection label, singular */
		$this->description = sprintf( esc_html__( '%s Share Notification Email Template.', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() );
		
		/* translators: %s: Collection label, singular */
		$this->heading     = sprintf( esc_html__( '%s Share Notification', 'doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() );
		/* translators: 1: The {sender_name} template tag, 2: Collection label, singular, 3: The {site_name} template tag */
		$this->subject     = sprintf( esc_html__( '%1$s has suggested you look at this %2$s from %3$s', 'doket-collections-wishlist-for-woocommerce' ), '{sender_name}', woo_cll_get_label_singular(), '{site_name}' );
		
		$this->template_html  = 'emails/collection-share.php';
		$this->template_plain = 'emails/plain/collection-share.php';
		
		$this->template_base  = WOO_CLL_DIR . '/includes/templates/';
		
		$this->share_data  	= array();
		
		// Triggers for this email via our do_action
		add_action( 'woo_cll_share_collection_email_notification', array( $this, 'trigger' ), 20, 1 );
		
		parent::__construct();
	}

	/**
	 * Insert Collection Item Notification
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function trigger( $share_data ) {

		if ( empty( $share_data['friend_emails'] ) ) {
			return;
		}

		$this->object = wp_parse_args( $share_data, array(
			'sender_name'   => '',
			'sender_email'  => '',
			'message'       => '',
			'sharelink'     => '',
			'site_url'      => '',
			'site_name'     => '',
			'friend_emails' => array(),
		) );

		// replace variables in the subject/headings
	    $this->find[] 		= '{sender_name}';
	    $this->replace[] 	= $this->object['sender_name'];
	    $this->find[] 		= '{site_name}';
	    $this->replace[] 	= $this->object['site_name'];

		//the email is sent from the store address (WooCommerce email settings),
		//the visitor's address is only used as Reply-To, see get_headers()
		$this->send( $this->object['friend_emails'], $this->get_subject(), $this->get_content(), $this->get_headers(), $this->get_attachments() );
	}

	/**
	 * Gets the email headers, with Reply-To set to the person who shared
	 *
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function get_headers() {

		$headers = parent::get_headers();

		$reply_email = sanitize_email( $this->object['sender_email'] ?? '' );

		if ( is_email( $reply_email ) ) {
			//strip characters that could break or inject into the header
			$reply_name = trim( str_replace( array( "\r", "\n", '"', '<', '>', ',' ), '', sanitize_text_field( $this->object['sender_name'] ?? '' ) ) );
			$reply_to   = '' !== $reply_name ? '"' . $reply_name . '" <' . $reply_email . '>' : $reply_email;

			//replace the store Reply-To WooCommerce adds, so replies go to the person who shared
			$headers  = preg_replace( '/^Reply-To:.*(\r\n|\n)?/im', '', $headers );
			$headers .= 'Reply-To: ' . $reply_to . "\r\n";
		}

		return $headers;
	}

	/**
	 * Gets the email subject
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function get_subject() {
		
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core filter for emails.
		return apply_filters( 'woocommerce_email_subject_' . $this->id, $this->format_string( $this->subject ), $this->object );
	}
	
	/**
	 * Gets the email heading
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function get_heading() {
		
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- WooCommerce core filter for emails.
		return apply_filters( 'woocommerce_email_heading_' . $this->id, $this->format_string( $this->heading ), $this->object );
	}
	
	/**
	 * Gets the email HTML content
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function get_content_html() {
		ob_start();
		wc_get_template(
			$this->template_html,
			array(
				'email_heading' => $this->get_heading(),
				'sender_name'	=> $this->object['sender_name'] ?? '',
				'sender_email'	=> $this->object['sender_email'] ?? '',
				'message'		=> $this->object['message'] ?? '',
				'sharelink'		=> $this->object['sharelink'] ?? '',
				'site_url'		=> $this->object['site_url'] ?? '',
				'site_name'		=> $this->object['site_name'] ?? '',
			),
			'',
			$this->template_base
		);
		return ob_get_clean();
	}
	
	/**
	 * Gets the email plain content
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function get_content_plain() {
		ob_start();
		wc_get_template(
			$this->template_plain,
			array(
				'email_heading' => $this->get_heading(),
				'sender_name'	=> $this->object['sender_name'] ?? '',
				'sender_email'	=> $this->object['sender_email'] ?? '',
				'message'		=> $this->object['message'] ?? '',
				'sharelink'		=> $this->object['sharelink'] ?? '',
				'site_url'		=> $this->object['site_url'] ?? '',
				'site_name'		=> $this->object['site_name'] ?? '',
			),
			'',
			$this->template_base
		);
		return ob_get_clean();
	}
	
	/**
	 * Initialize Settings Form Fields
	 * 
	 * @package WPWeb WooCommerce Collections
	 * @since 1.0.0
	 */
	public function init_form_fields() {
		
		$this->form_fields = array(
			'enabled' => array(
				'title'   => esc_html__( 'Enable/Disable', 'doket-collections-wishlist-for-woocommerce' ),
				'type'    => 'checkbox',
				'label'   => esc_html__( 'Enable this email notification', 'doket-collections-wishlist-for-woocommerce' ),
				'default' => 'yes',
			),
			'subject' => array(
				'title'       => esc_html__( 'Subject', 'doket-collections-wishlist-for-woocommerce' ),
				'type'        => 'text',
				'description' => '<p class="description">'.
									/* translators: %1$s: Collection label, singular */
									sprintf( esc_html__( 'This is the subject of the email that will be sent to the shared recipient of the selected %1$s when %1$s share vie email. Available template tags for subject fields are :','doket-collections-wishlist-for-woocommerce' ), woo_cll_get_label_singular() ).
									'<br /><code>{sender_name}</code> - '.esc_html__( 'displays the name of the sender', 'doket-collections-wishlist-for-woocommerce' ).
									'<br /><code>{site_name}</code> - '.esc_html__( 'displays the name of your site', 'doket-collections-wishlist-for-woocommerce' ).'</p>',
				'placeholder' => '',
				'default'     => '',
			),
			'heading' => array(
				'title'       => esc_html__( 'Email Heading', 'doket-collections-wishlist-for-woocommerce' ),
				'type'        => 'text',
				'description' => esc_html__( 'This controls the main heading contained within the email notification. Leave blank to use the default heading:', 'doket-collections-wishlist-for-woocommerce' ) . '<code> '. $this->heading . '</code>.',
				'placeholder' => '',
				'default'     => '',
			),
			'email_type' => array(
				'title'       => esc_html__( 'Email type', 'doket-collections-wishlist-for-woocommerce' ),
				'type'        => 'select',
				'description' => esc_html__( 'Choose which format of email to send.', 'doket-collections-wishlist-for-woocommerce' ),
				'default'     => 'html',
				'class'       => 'email_type',
				'options' => array(
					'plain'     => esc_html__( 'Plain text', 'doket-collections-wishlist-for-woocommerce' ),
					'html'      => esc_html__( 'HTML', 'doket-collections-wishlist-for-woocommerce' ),
				),
			),
		);
	}
}