<?php
/**
 * Easy Digital Downloads checkout additions: an "Order summary" heading on
 * the cart, a license-type badge per item, and a purchase-total row above
 * the Purchase button. Layout itself is CSS (theme.css, "Checkout").
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function lieusoft_checkout_summary_title() {
	if ( function_exists( 'edd_is_checkout' ) && edd_is_checkout() ) {
		echo '<h2 class="lsco-summary__title">' . esc_html__( 'Order summary', 'lieusoft' ) . '</h2>';
	}
}
add_action( 'edd_cart_items_before', 'lieusoft_checkout_summary_title' );

/**
 * Badge under a cart item: yearly vs lifetime, from the licensing settings
 * of the chosen price option.
 */
function lieusoft_checkout_item_badge( $item ) {
	$download_id = isset( $item['id'] ) ? absint( $item['id'] ) : 0;
	if ( ! $download_id || 'yes' !== get_post_meta( $download_id, '_lsl_license_enabled', true ) ) {
		return;
	}
	$days     = get_post_meta( $download_id, '_lsl_license_duration_days', true );
	$price_id = isset( $item['options']['price_id'] ) ? $item['options']['price_id'] : null;
	if ( null !== $price_id && function_exists( 'edd_get_variable_prices' ) ) {
		$prices = edd_get_variable_prices( $download_id );
		if ( isset( $prices[ $price_id ]['lsl_duration_days'] ) && '' !== $prices[ $price_id ]['lsl_duration_days'] ) {
			$days = $prices[ $price_id ]['lsl_duration_days'];
		}
	}
	$label = ( '' !== $days && 0 === absint( $days ) )
		? __( 'Lifetime license · one-time payment', 'lieusoft' )
		: __( '1-year license · updates & support', 'lieusoft' );
	echo '<span class="lsco-badge">' . esc_html( $label ) . '</span>';
}
add_action( 'edd_checkout_cart_item_title_after', 'lieusoft_checkout_item_badge' );

function lieusoft_checkout_total_row() {
	if ( ! function_exists( 'edd_cart_total' ) ) {
		return;
	}
	echo '<div class="lsco-total"><span>' . esc_html__( 'Purchase total', 'lieusoft' ) . '</span><strong class="edd_cart_amount">' . edd_cart_total( false ) . '</strong></div>'; // phpcs:ignore WordPress.Security.EscapeOutput -- EDD-formatted currency.
}
add_action( 'edd_purchase_form_before_submit', 'lieusoft_checkout_total_row', 999 );

/**
 * Customers (no edit rights) don't need the WordPress toolbar on the site.
 */
function lieusoft_hide_toolbar_for_customers( $show ) {
	return current_user_can( 'edit_posts' ) ? $show : false;
}
add_filter( 'show_admin_bar', 'lieusoft_hide_toolbar_for_customers' );

/**
 * My Account > Downloads: where an expired license renews, and the empty
 * state (lieusoft-licensing's [lsl_my_downloads]).
 */
function lieusoft_license_renew_url( $url, $download_id ) {
	$pages = array( 390 => '/pdf-embed-viewer/#pricing', 388 => '/service-booking-plugin/#pricing', 387 => '/doctor-appointment-plugin/#pricing', 386 => '/tailor-order-management-plugin/#pricing' );
	return isset( $pages[ (int) $download_id ] ) ? home_url( $pages[ (int) $download_id ] ) : $url;
}
add_filter( 'lsl_renew_url', 'lieusoft_license_renew_url', 10, 2 );

function lieusoft_downloads_empty() {
	return '<div class="lsac-empty"><p>' . esc_html__( 'No downloads yet. Your plugin files appear here once you have a license.', 'lieusoft' ) . '</p>'
		. '<a class="btn btn--primary btn--sm" href="' . esc_url( home_url( '/products/' ) ) . '">' . esc_html__( 'Browse our plugins', 'lieusoft' ) . '</a></div>';
}
add_filter( 'lsl_my_downloads_empty', 'lieusoft_downloads_empty' );

/**
 * Keep shoppers in their language: "Buy" on a Bangla or Arabic page adds to
 * the cart and EDD then redirects to its checkout URL, which is the English
 * one. Give EDD the localized checkout and receipt URLs instead (a no-op in
 * English, admin and AJAX requests, where no language prefix is set).
 */
function lieusoft_localize_edd_url( $url ) {
	return is_admin() ? $url : lieusoft_localize_url( $url );
}
add_filter( 'edd_get_checkout_uri', 'lieusoft_localize_edd_url' );
add_filter( 'edd_get_success_page_uri', 'lieusoft_localize_edd_url' );

/**
 * Flipbook PDF Viewer Pro (download 390) comes with a 14-day money-back
 * guarantee; repeat it under the Purchase button when it is in the cart.
 */
function lieusoft_checkout_guarantee() {
	if ( ! function_exists( 'edd_item_in_cart' ) || ! edd_item_in_cart( 390 ) ) {
		return;
	}
	echo '<p class="lsco-guarantee"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3 4.5 6v5.5c0 4.6 3.2 8.4 7.5 9.5 4.3-1.1 7.5-4.9 7.5-9.5V6L12 3Z"/><path d="m8.8 12.2 2.2 2.2 4.2-4.4"/></svg>'
		. esc_html__( '14-day money-back guarantee on Flipbook PDF Viewer Pro.', 'lieusoft' ) . '</p>';
}
add_action( 'edd_purchase_form_after_submit', 'lieusoft_checkout_guarantee' );
