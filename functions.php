<?php
/**
 * Lieusoft theme setup.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LIEUSOFT_VERSION', '1.0.0' );

/** One-time installation fee in taka, the same for every business solution and plan. */
define( 'LIEUSOFT_SETUP_FEE', 5000 );

require get_template_directory() . '/inc/i18n.php';
require get_template_directory() . '/inc/i18n-posts.php';
require get_template_directory() . '/inc/seo.php';
require get_template_directory() . '/inc/performance.php';
require get_template_directory() . '/inc/checkout.php';
require get_template_directory() . '/inc/security.php';
require get_template_directory() . '/inc/analytics.php';

/**
 * WordPress marks a nav item "current" by comparing the URL path only, so
 * in-page anchors like /#solutions on the front page all match "/" and get
 * flagged current alongside Home. Strip that back off for anything with a
 * "#" in its URL — only a real page match should ever look active.
 */
function lieusoft_anchor_menu_classes( $classes, $item ) {
	if ( false !== strpos( $item->url, '#' ) ) {
		$classes = array_diff( $classes, array(
			'current-menu-item',
			'current_page_item',
			'current-menu-ancestor',
			'current_page_ancestor',
			'current_page_parent',
		) );
	}
	return $classes;
}
add_filter( 'nav_menu_css_class', 'lieusoft_anchor_menu_classes', 10, 2 );

function lieusoft_anchor_menu_link_attributes( $atts, $item ) {
	if ( false !== strpos( $item->url, '#' ) ) {
		unset( $atts['aria-current'] );
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'lieusoft_anchor_menu_link_attributes', 10, 2 );

/**
 * Each solution landing page re-themes the shared components (buttons,
 * links, icon circles, the CTA banner — even the header's own "Book
 * Consultation" button) around that solution's accent color, just by
 * overriding the --color-primary/--color-blue-light/--color-body-bg custom
 * properties for the page. See the "Per-solution accent" block in theme.css.
 */
function lieusoft_solution_accent_body_class( $classes ) {
	$template_classes = array(
		'template-solution-tailor.php'   => array( 'accent-orange' ),
		'template-solution-service.php'  => array( 'accent-green' ),
	);

	foreach ( $template_classes as $template => $extra ) {
		if ( is_page_template( $template ) ) {
			$classes = array_merge( $classes, $extra );
		}
	}

	return $classes;
}
add_filter( 'body_class', 'lieusoft_solution_accent_body_class' );

function lieusoft_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );

	register_nav_menus( array(
		'primary'          => __( 'Main Menu', 'lieusoft' ),
		'footer-product'   => __( 'Footer — Product', 'lieusoft' ),
		'footer-solutions' => __( 'Footer — Solutions', 'lieusoft' ),
		'footer-services'  => __( 'Footer — Services', 'lieusoft' ),
		'footer-company'   => __( 'Footer — Company', 'lieusoft' ),
	) );
}
add_action( 'after_setup_theme', 'lieusoft_setup' );

function lieusoft_scripts() {
	wp_enqueue_style(
		'lieusoft-fonts',
		'https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Roboto+Slab:wght@400;600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'lieusoft-style', get_stylesheet_uri(), array(), LIEUSOFT_VERSION );

	wp_enqueue_style( 'lieusoft-theme', get_theme_file_uri( '/assets/css/theme.css' ), array( 'lieusoft-fonts' ), filemtime( get_theme_file_path( '/assets/css/theme.css' ) ) );

	wp_enqueue_script( 'lieusoft-theme', get_theme_file_uri( '/assets/js/theme.js' ), array(), filemtime( get_theme_file_path( '/assets/js/theme.js' ) ), true );
	wp_localize_script( 'lieusoft-theme', 'lieusoftL10n', array(
		'close'    => __( 'Close', 'lieusoft' ),
		'previous' => __( 'Previous image', 'lieusoft' ),
		'next'     => __( 'Next image', 'lieusoft' ),
	) );

	$container_width = absint( get_theme_mod( 'lieusoft_container_width', 1180 ) );
	wp_add_inline_style( 'lieusoft-theme', ":root{--container-width:{$container_width}px;}" );
}
add_action( 'wp_enqueue_scripts', 'lieusoft_scripts' );

/**
 * Register a widget area for the footer columns.
 */
function lieusoft_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Footer', 'lieusoft' ),
		'id'            => 'footer-1',
		'before_widget' => '<div class="footer-widget">',
		'after_widget'  => '</div>',
		'before_title'  => '<h3 class="footer-widget__title">',
		'after_title'   => '</h3>',
	) );
}
add_action( 'widgets_init', 'lieusoft_widgets_init' );

/**
 * Small helper: render a nav menu, falling back to nothing if unassigned
 * so the front page still renders cleanly before menus are configured.
 */
function lieusoft_nav_menu( array $args = array() ) {
	if ( ! has_nav_menu( $args['theme_location'] ?? 'primary' ) ) {
		return;
	}
	wp_nav_menu( $args );
}

/**
 * Shared data for the 3 business solutions — used by the homepage section
 * and the /solutions/ index page so both stay in sync from one source.
 */
function lieusoft_get_solutions() {
	return array(
		array(
			'title'  => __( 'Doctor Appointment Solution', 'lieusoft' ),
			'desc'   => __( 'Modern website with online appointment booking, doctor profiles, patient management, Live Queue and an easy-to-use admin dashboard.', 'lieusoft' ),
			'tags'   => array( 'Appointment', 'Patient', 'Live Queue' ),
			'accent' => 'purple',
			'bg'     => 'solution-doctor-bg.jpg',
			'badge'  => 'badge-doctor.png',
			'url'    => home_url( '/doctor-appointment-solution/' ),
			'price'  => '12,000',
		),
		array(
			'title'  => __( 'Tailor Management Solution', 'lieusoft' ),
			'desc'   => __( 'Manage customer orders, body measurements, delivery schedules, invoices, and shop operations from one simple dashboard.', 'lieusoft' ),
			'tags'   => array( 'Orders', 'Measurements', 'Customers', 'Invoices' ),
			'accent' => 'orange',
			'bg'     => 'solution-tailor-bg.jpg',
			'badge'  => 'badge-shirt.png',
			'url'    => home_url( '/tailor-shop-management-solution/' ),
			'price'  => '12,000',
		),
		array(
			'title'  => __( 'Service Booking Solution', 'lieusoft' ),
			'desc'   => __( 'Perfect for thai massage, salons, spas, beauty centers, repair services, consultants, and other appointment-based businesses.', 'lieusoft' ),
			'tags'   => array( 'Orders', 'Measurements', 'Customers', 'Invoices' ),
			'accent' => 'green',
			'bg'     => 'solution-spa-bg.jpg',
			'badge'  => 'badge-calendar.png',
			'url'    => home_url( '/service-booking-solution/' ),
			'price'  => '12,000',
		),
	);
}

/**
 * "+ ৳10,000 ৳5,000 one-time installation" line for a price card: the earlier
 * fee struck through, then the current one, then how much is saved.
 *
 * @param int $was Earlier fee in taka.
 * @return string HTML (del and span only).
 */
function lieusoft_setup_fee_html( $was ) {
	$fee = '<del>৳' . number_format( $was ) . '</del> ৳' . number_format( LIEUSOFT_SETUP_FEE );
	/* translators: %s: one-time installation fee, e.g. ৳5,000. */
	$html = sprintf( esc_html__( '+ %s one-time installation', 'lieusoft' ), $fee );
	/* translators: %s: discount, e.g. 8%. */
	$save = sprintf( __( 'Save %s', 'lieusoft' ), round( 100 * ( 1 - LIEUSOFT_SETUP_FEE / $was ) ) . '%' );

	return $html . ' <span class="setup-save">' . esc_html( $save ) . '</span>';
}

/**
 * Doctor Appointment solution plans, priced by the number of doctors — shown
 * on the doctor solution page (the old /pricing/ page, retired 2026-11-20,
 * used it too). Returns template-parts/solution-pricing-tiers.php args without the
 * section title/desc/id/links, which each page sets itself.
 *
 * Basic 1–5 doctors ৳12,000/yr, Clinic 6–10 ৳24,000/yr, Hospital 11–20
 * ৳36,000/yr; 2/3/5 year plans cost 11/12, 10/12 and 9/12 of that per year.
 * One-time installation ৳5,000 for every plan (LIEUSOFT_SETUP_FEE); 'setup_was'
 * is the earlier fee, shown struck through. Over 20 doctors:
 * Hospital + ৳1,500 a year per extra doctor.
 */
function lieusoft_doctor_plan_args() {
	/* translators: %s: discount, e.g. 8%. */
	$save = __( 'Save %s', 'lieusoft' );

	return array(
		'terms'    => array(
			array( 'key' => '1', 'label' => __( '1 Year', 'lieusoft' ), 'period' => __( 'for 1 year', 'lieusoft' ), 'tag' => '' ),
			array( 'key' => '2', 'label' => __( '2 Years', 'lieusoft' ), 'period' => __( 'for 2 years', 'lieusoft' ), 'tag' => sprintf( $save, '8%' ) ),
			array( 'key' => '3', 'label' => __( '3 Years', 'lieusoft' ), 'period' => __( 'for 3 years', 'lieusoft' ), 'tag' => sprintf( $save, '17%' ) ),
			array( 'key' => '5', 'label' => __( '5 Years', 'lieusoft' ), 'period' => __( 'for 5 years', 'lieusoft' ), 'tag' => sprintf( $save, '25%' ) ),
		),
		'tiers'    => array(
			array(
				'name'    => __( 'Basic', 'lieusoft' ),
				'range'   => __( '1–5 doctors', 'lieusoft' ),
				'tagline' => __( 'For private chambers and small clinics', 'lieusoft' ),
				'setup_was' => 10000,
				'extra'   => __( 'Growing past 5 doctors? Move up to the Clinic plan any time.', 'lieusoft' ),
				'extra_icon' => 'trending-up',
				'prices'  => array(
					'1' => array( 'total' => '12,000', 'yearly' => '12,000', 'save' => '' ),
					'2' => array( 'total' => '22,000', 'yearly' => '11,000', 'save' => '2,000' ),
					'3' => array( 'total' => '30,000', 'yearly' => '10,000', 'save' => '6,000' ),
					'5' => array( 'total' => '45,000', 'yearly' => '9,000', 'save' => '15,000' ),
				),
			),
			array(
				'name'     => __( 'Clinic', 'lieusoft' ),
				'range'    => __( '6–10 doctors', 'lieusoft' ),
				'tagline'  => __( 'For clinics and diagnostic centres', 'lieusoft' ),
				'setup_was' => 15000,
				'extra'    => __( 'Growing past 10 doctors? Move up to the Hospital plan any time.', 'lieusoft' ),
				'extra_icon' => 'trending-up',
				'featured' => true,
				'prices'   => array(
					'1' => array( 'total' => '24,000', 'yearly' => '24,000', 'save' => '' ),
					'2' => array( 'total' => '44,000', 'yearly' => '22,000', 'save' => '4,000' ),
					'3' => array( 'total' => '60,000', 'yearly' => '20,000', 'save' => '12,000' ),
					'5' => array( 'total' => '90,000', 'yearly' => '18,000', 'save' => '30,000' ),
				),
			),
			array(
				'name'    => __( 'Hospital', 'lieusoft' ),
				'range'   => __( '11–20 doctors', 'lieusoft' ),
				'tagline' => __( 'For hospitals', 'lieusoft' ),
				'setup_was' => 20000,
				'extra'   => __( 'More than 20 doctors? Add ৳1,500 a year for each extra doctor.', 'lieusoft' ),
				'prices'  => array(
					'1' => array( 'total' => '36,000', 'yearly' => '36,000', 'save' => '' ),
					'2' => array( 'total' => '66,000', 'yearly' => '33,000', 'save' => '6,000' ),
					'3' => array( 'total' => '90,000', 'yearly' => '30,000', 'save' => '18,000' ),
					'5' => array( 'total' => '1,35,000', 'yearly' => '27,000', 'save' => '45,000' ),
				),
			),
		),
		'includes' => array(
			__( 'Clinic website', 'lieusoft' ),
			__( 'Appointment system & live queue', 'lieusoft' ),
			__( 'A login for every doctor and staff member', 'lieusoft' ),
			__( 'Hosting & domain for the full plan', 'lieusoft' ),
			__( 'SSL certificate', 'lieusoft' ),
			__( 'Business email', 'lieusoft' ),
			__( 'Staff training', 'lieusoft' ),
			__( 'Support & updates for the full plan', 'lieusoft' ),
		),
		'details'  => array(
			array( 'icon' => 'credit-card', 'title' => __( 'One-time installation', 'lieusoft' ), 'desc' => __( 'Now ৳5,000 for every plan (was ৳10,000 for Basic, ৳15,000 for Clinic and ৳20,000 for Hospital), paid once. We set up your website, domain, hosting and email, add all your doctors and schedules, create the logins and train your staff.', 'lieusoft' ) ),
			array( 'icon' => 'users', 'title' => __( 'More than 20 doctors', 'lieusoft' ), 'desc' => __( 'Take the Hospital plan and add ৳1,500 a year for each extra doctor.', 'lieusoft' ) ),
			array( 'icon' => 'chat', 'title' => __( 'SMS charges are separate', 'lieusoft' ), 'desc' => __( "Booking SMS are paid at your SMS provider's rate, so you only pay for the messages you send. We connect your SMS account during setup.", 'lieusoft' ) ),
			array( 'icon' => 'headset', 'title' => __( 'What support covers', 'lieusoft' ), 'desc' => __( 'Fixes, updates, adding or changing doctors and small changes are included for the full plan. New features such as billing, lab reports or pharmacy are quoted separately.', 'lieusoft' ) ),
			array( 'icon' => 'trending-up', 'title' => __( 'Adding more doctors later', 'lieusoft' ), 'desc' => __( "When your clinic grows past your plan's doctor limit, we move you up to the next plan.", 'lieusoft' ) ),
			array( 'icon' => 'refresh', 'title' => __( 'Pay when live, renew at the end', 'lieusoft' ), 'desc' => __( 'You pay once your system is live. When your plan ends, renew to keep your website, system, hosting and domain running.', 'lieusoft' ) ),
		),
		'footnote' => __( 'Savings are compared with paying the 1-year price every year. Not sure which plan fits? Book a free consultation.', 'lieusoft' ),
	);
}

/**
 * Shared data for the 4 WordPress plugins — used by the homepage section
 * and the /products/ index page so both stay in sync from one source.
 */
function lieusoft_get_plugins() {
	return array(
		array(
			'title'    => __( 'Service Booking', 'lieusoft' ),
			'desc'     => __( 'Complete booking & appointment solution for any service.', 'lieusoft' ),
			'icon'     => 'badge-calendar.png',
			'accent'   => 'green',
			'url'      => home_url( '/service-booking-plugin/' ),
			'demo_url' => 'https://servicebooking.lieusoft.com/',
		),
		array(
			'title'    => __( 'Doctor Appointment', 'lieusoft' ),
			'desc'     => __( 'Appointment booking system for clinics and hospitals.', 'lieusoft' ),
			'icon'     => 'badge-doctor.png',
			'accent'   => 'purple',
			'url'      => home_url( '/doctor-appointment-plugin/' ),
			'demo_url' => 'https://medbook.lieusoft.com/',
		),
		array(
			'title'    => __( 'Tailor Order Management', 'lieusoft' ),
			'desc'     => __( 'Manage tailor orders, customers, measurements and deliveries.', 'lieusoft' ),
			'icon'     => 'badge-shirt.png',
			'accent'   => 'orange',
			'url'      => home_url( '/tailor-order-management-plugin/' ),
			'demo_url' => 'https://tailor.lieusoft.com/',
		),
		array(
			'title'    => __( 'PDF Embed Viewer', 'lieusoft' ),
			'desc'     => __( '3D flipbook PDF viewer & embedder for WordPress.', 'lieusoft' ),
			'icon'     => 'icon-open-book.png',
			'accent'   => 'blue',
			'url'      => home_url( '/pdf-embed-viewer/' ),
			'demo_url' => 'https://flipbook.lieusoft.com/demo/flipbook/',
		),
	);
}

/**
 * Inline SVG icon set (line-style, currentColor) standing in for the
 * Font Awesome icons the live site loads via Elementor Pro, so the theme
 * has no external icon-font dependency.
 */
function lieusoft_icon( $name, $class = '' ) {
	$icons = array(
		'check-circle'  => '<circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.3 2.3L15.5 10"/>',
		'arrow-right'   => '<path d="M4 12h16"/><path d="m13 5 7 7-7 7"/>',
		'user'          => '<circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-6 8-6s8 2 8 6"/>',
		'clipboard'     => '<rect x="6" y="4" width="12" height="17" rx="2"/><path d="M9 4V3a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1"/><path d="M9 11h6M9 15h6"/>',
		'clock'         => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/>',
		'pin'           => '<path d="M12 21s7-6.1 7-11a7 7 0 1 0-14 0c0 4.9 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/>',
		'envelope'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 6.5 8 6 8-6"/>',
		'whatsapp'      => '<path d="M12 3a9 9 0 0 0-7.8 13.4L3 21l4.7-1.2A9 9 0 1 0 12 3Z"/><path d="M8.5 8.6c.3-.7.6-.7.9-.7h.6c.2 0 .4 0 .6.5l.7 1.7c.1.3 0 .5-.1.7l-.5.6c-.1.2-.2.4 0 .7.5.8 1.5 1.8 2.3 2.2.3.2.5.2.7 0l.6-.6c.2-.2.4-.2.7-.1l1.7.8c.4.2.4.4.4.6-.1.9-1.3 1.7-2.2 1.7-1.8 0-4.3-1.4-5.9-3-1.6-1.6-2.6-3.7-2.5-5.4 0-.6.2-1.2.5-1.7Z" fill="currentColor" stroke="none"/>',
		'facebook'      => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M14 8.5h-1.5c-.6 0-1 .4-1 1V11h2.4l-.3 2.5H11.5V21h-2.5v-7.5H7V11h2V9c0-1.9 1.3-3 3.2-3H14v2.5Z" fill="currentColor" stroke="none"/>',
		'linkedin'      => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M7 10v7M7 7v.01M11 17v-4.5c0-1.4 1-2.5 2.3-2.5s2.2 1 2.2 2.5V17" />',
		'youtube'       => '<rect x="3" y="6" width="18" height="12" rx="3"/><path d="m10.5 9.5 5 2.5-5 2.5v-5Z" fill="currentColor" stroke="none"/>',
		'gravatar'      => '<path d="M12 11V3a9 9 0 1 1-6.36 2.64"/>',
		'globe'         => '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.5 3.5 5.5 3.5 9s-1 6.5-3.5 9c-2.5-2.5-3.5-5.5-3.5-9s1-6.5 3.5-9Z"/>',
		'star'          => '<path d="m12 3 2.6 5.6 6.1.6-4.6 4.1 1.3 6-5.4-3.1L6.6 19.3l1.3-6-4.6-4.1 6.1-.6L12 3Z" fill="currentColor" stroke="none"/>',
		'menu'          => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'calendar'      => '<rect x="4" y="5" width="16" height="15" rx="2"/><path d="M4 10h16M8 3v4M16 3v4"/>',
		'stethoscope'   => '<path d="M6 4v6a4 4 0 0 0 8 0V4"/><path d="M6 4H4.5M14 4h1.5"/><circle cx="18" cy="15" r="2.5"/><path d="M18 12.5V11a4 4 0 0 0-4-4"/>',
		'chat'          => '<path d="M5 5h14a1 1 0 0 1 1 1v9a1 1 0 0 1-1 1H10l-4 4v-4H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z"/>',
		'credit-card'   => '<rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18M6.5 14.5h4"/>',
		'bar-chart'     => '<path d="M5 20V11M12 20V6M19 20v-6"/><path d="M3 20h18"/>',
		'briefcase'     => '<rect x="3" y="8" width="18" height="12" rx="2"/><path d="M8 8V6a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>',
		'sliders'       => '<path d="M5 6h14M5 12h14M5 18h14"/><circle cx="9" cy="6" r="1.6" fill="currentColor" stroke="none"/><circle cx="16" cy="12" r="1.6" fill="currentColor" stroke="none"/><circle cx="10" cy="18" r="1.6" fill="currentColor" stroke="none"/>',
		'users'         => '<circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.4 2.8-5.5 6-5.5s6 2.1 6 5.5"/><circle cx="17.5" cy="9" r="2.6"/><path d="M15.5 14.2c2.6.4 4.5 2.2 4.5 5.3"/>',
		'trending-up'   => '<path d="m4 16 5.5-5.5 4 4L21 7"/><path d="M15 7h6v6"/>',
		'server'        => '<rect x="4" y="4" width="16" height="6" rx="1.5"/><rect x="4" y="14" width="16" height="6" rx="1.5"/><path d="M8 7h.01M8 17h.01"/>',
		'shield-check'  => '<path d="M12 3 5 6v5c0 4.5 3 7.5 7 9 4-1.5 7-4.5 7-9V6l-7-3Z"/><path d="m9 12 2 2 4-4"/>',
		'book-open'     => '<path d="M12 6c-1.6-1.2-4-1.8-6.5-1.5V16c2.5-.3 4.9.3 6.5 1.5 1.6-1.2 4-1.8 6.5-1.5V4.5C16 4.2 13.6 4.8 12 6Z"/><path d="M12 6v11.5"/>',
		'headset'       => '<path d="M4 13v-1a8 8 0 0 1 16 0v1"/><rect x="3" y="13" width="4" height="6" rx="1.5"/><rect x="17" y="13" width="4" height="6" rx="1.5"/><path d="M19 19v1a2 2 0 0 1-2 2h-3"/>',
		'chevron-down'  => '<path d="m6 9 6 6 6-6"/>',
		'home'          => '<path d="m4 11 8-6 8 6v8a1 1 0 0 1-1 1h-4v-6H9v6H5a1 1 0 0 1-1-1Z"/>',
		'ruler'         => '<path d="m4 15 5-5 10 10-5 5-10-10Z"/><path d="m10.5 8.5 2 2M13 6l2 2M15.5 14.5l2 2"/>',
		'file-text'     => '<path d="M7 3h7l4 4v14a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1Z"/><path d="M14 3v4h4M9 12h6M9 16h6"/>',
		'truck'         => '<path d="M3 7h11v9H3z"/><path d="M14 10h4l3 3v3h-7z"/><circle cx="7" cy="18" r="1.8"/><circle cx="17.5" cy="18" r="1.8"/>',
		'scissors'      => '<circle cx="6" cy="6" r="2.4"/><circle cx="6" cy="18" r="2.4"/><path d="M7.8 7.6 20 19M7.8 16.4 20 5"/>',
		'bell'          => '<path d="M6 10a6 6 0 0 1 12 0c0 4 1.5 5.5 1.5 5.5H4.5S6 14 6 10Z"/><path d="M10 19a2 2 0 0 0 4 0"/>',
		'monitor'       => '<rect x="3" y="4" width="18" height="12" rx="1.5"/><path d="M9 20h6M12 16v4"/>',
		'code'          => '<path d="m9 8-4 4 4 4M15 8l4 4-4 4"/>',
		'smartphone'    => '<rect x="7" y="3" width="10" height="18" rx="2"/><path d="M11 18h2"/>',
		'puzzle'        => '<path d="M9 4h4v2.2a1.8 1.8 0 0 0 3 0V4h4v4h-2.2a1.8 1.8 0 0 0 0 3H20v4h-4v-2.2a1.8 1.8 0 0 0-3 0V15H9v-4H6.8a1.8 1.8 0 0 1 0-3H9V4Z"/>',
		'download'      => '<path d="M12 4v11m0 0 4-4m-4 4-4-4"/><path d="M5 17v2a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-2"/>',
		'gauge'         => '<circle cx="12" cy="13" r="7.5"/><path d="M12 13 15.5 9M9 5.5h6"/>',
		'grid'          => '<rect x="4" y="4" width="7" height="7" rx="1"/><rect x="13" y="4" width="7" height="7" rx="1"/><rect x="4" y="13" width="7" height="7" rx="1"/><rect x="13" y="13" width="7" height="7" rx="1"/>',
		'list'          => '<path d="M9 6h11M9 12h11M9 18h11"/><path d="M4 6h.01M4 12h.01M4 18h.01"/>',
		'expand'        => '<path d="M9 4H4v5M15 4h5v5M4 15v5h5M20 15v5h-5"/>',
		'search'        => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m20 20-4.3-4.3"/>',
		'lock'          => '<rect x="5" y="11" width="14" height="9" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/>',
		'form'          => '<rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 8h8M8 12h8M8 16h4"/>',
		'smile'         => '<circle cx="12" cy="12" r="9"/><path d="M8 13.5s1.5 2 4 2 4-2 4-2M9 9.5h.01M15 9.5h.01"/>',
		'building'      => '<rect x="5" y="3" width="14" height="18" rx="1"/><path d="M9 7h.01M12 7h.01M15 7h.01M9 11h.01M12 11h.01M15 11h.01M9 15h.01M15 15h.01"/><path d="M10 21v-4h4v4"/>',
		'shirt'         => '<path d="M8 4 4 7l2 3 2-1v11h8V9l2 1 2-3-4-3-2 2-2-2Z"/>',
		'x-circle'      => '<circle cx="12" cy="12" r="9"/><path d="m9 9 6 6M15 9l-6 6"/>',
		'cloud'         => '<path d="M7 18a4.5 4.5 0 0 1-1-8.9 5.5 5.5 0 0 1 10.7-2A4 4 0 0 1 18 18H7Z"/>',
		'refresh'       => '<path d="M21 12a9 9 0 1 1-3-6.7"/><path d="M21 4v5h-5"/>',
		'infinity'      => '<path d="M18.178 8c5.096 0 5.096 8 0 8-5.095 0-7.133-8-12.739-8-4.546 0-4.546 8 0 8 5.606 0 7.644-8 12.74-8z"/>',
	);

	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}

	return sprintf(
		'<svg class="icon %s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">%s</svg>',
		esc_attr( $class ),
		$icons[ $name ]
	);
}

/**
 * Renders the Lieusoft wordmark: a rounded "L" glyph mark plus "Lieu"+"soft" text.
 */
function lieusoft_logo( $class = '' ) {
	return sprintf(
		'<span class="brand-mark %s"><span class="brand-mark__word">Lieu<span class="brand-mark__accent">soft</span></span></span>',
		esc_attr( $class )
	);
}

/**
 * Logo display mode, set from Customizer > Site Identity: 'image', 'text'
 * or 'both'. Falls back to text automatically if no custom logo is set.
 */
function lieusoft_get_logo_display_mode() {
	$allowed = array( 'image', 'text', 'both' );
	$mode    = get_theme_mod( 'lieusoft_logo_display', 'both' );
	return in_array( $mode, $allowed, true ) ? $mode : 'both';
}

/**
 * Renders the site logo according to the chosen display mode. $wrap_link
 * wraps the whole thing in a single anchor to the homepage (used in the
 * header); pass false to render bare (used in the footer).
 */
function lieusoft_render_logo( $class = '', $wrap_link = true ) {
	$mode       = lieusoft_get_logo_display_mode();
	$logo_id    = get_theme_mod( 'custom_logo' );
	$show_image = ( 'text' !== $mode ) && $logo_id;
	$show_text  = ( 'image' !== $mode ) || ! $logo_id;

	$html = '';
	if ( $show_image ) {
		// Shown at ~32px: let the browser pick a small crop, and don't let it
		// compete with the hero image for bandwidth.
		$html .= wp_get_attachment_image( $logo_id, 'thumbnail', false, array( 'class' => 'site-logo-img', 'sizes' => '48px', 'fetchpriority' => 'low', 'loading' => false ) );
	}
	if ( $show_text ) {
		$html .= lieusoft_logo();
	}

	if ( $wrap_link ) {
		return sprintf(
			'<a class="site-branding__logo %s" href="%s">%s</a>',
			esc_attr( $class ),
			esc_url( home_url( '/' ) ),
			$html
		);
	}

	return sprintf( '<span class="%s">%s</span>', esc_attr( $class ), $html );
}

/**
 * Customizer: add a "Logo Display" radio control to Site Identity, right
 * under the native logo uploader.
 */
function lieusoft_customize_register( $wp_customize ) {
	$wp_customize->add_setting( 'lieusoft_logo_display', array(
		'default'           => 'both',
		'sanitize_callback' => function ( $value ) {
			return in_array( $value, array( 'image', 'text', 'both' ), true ) ? $value : 'both';
		},
	) );

	$wp_customize->add_control( 'lieusoft_logo_display', array(
		'label'    => __( 'Logo Display', 'lieusoft' ),
		'description' => __( 'Choose whether the header/footer logo shows the uploaded image, the "Lieusoft" text mark, or both together.', 'lieusoft' ),
		'section'  => 'title_tagline',
		'type'     => 'radio',
		'choices'  => array(
			'image' => __( 'Image Only', 'lieusoft' ),
			'text'  => __( 'Text Only', 'lieusoft' ),
			'both'  => __( 'Both', 'lieusoft' ),
		),
		'priority' => 9,
	) );

	$wp_customize->add_section( 'lieusoft_layout', array(
		'title'    => __( 'Layout', 'lieusoft' ),
		'priority' => 160,
	) );

	$wp_customize->add_setting( 'lieusoft_container_width', array(
		'default'           => 1180,
		'sanitize_callback' => 'absint',
		'transport'         => 'refresh',
	) );

	$wp_customize->add_control( 'lieusoft_container_width', array(
		'label'       => __( 'Container Width (px)', 'lieusoft' ),
		'description' => __( "Controls the max width of the site's content container.", 'lieusoft' ),
		'section'     => 'lieusoft_layout',
		'type'        => 'range',
		'input_attrs' => array(
			'min'  => 960,
			'max'  => 1600,
			'step' => 10,
		),
	) );
}
add_action( 'customize_register', 'lieusoft_customize_register' );

/**
 * Real client reviews, shared by every page that shows testimonials. Each
 * one is quoted as posted and links back to its source — add Upwork
 * reviews here the same way.
 */
function lieusoft_get_testimonials() {
	return array(
		array(
			'name'   => 'yuseyhan',
			'role'   => __( 'PDF Embed Viewer user', 'lieusoft' ),
			'rating' => 5,
			'quote'  => 'The interface is really easy to use, so embedding and showcasing PDFs in a visually appealing, interactive 3D flipbook format is a breeze! … It loads super quickly and doesn’t have any glitches, which is great!',
			'source' => 'WordPress.org',
			'url'    => 'https://wordpress.org/support/topic/stunning-3d-flipbook-plugin-a-game-changer-for-pdf-display/',
		),
		array(
			'name'   => 'Thobie',
			'role'   => __( 'PDF Embed Viewer user', 'lieusoft' ),
			'rating' => 5,
			'quote'  => 'The plugin works flawlessly and is very stable. There are certainly still a few areas that could be improved. But the developer took one of my suggestions and implemented it in an update to the plugin. That’s what I call customer service.',
			'source' => 'WordPress.org',
			'url'    => 'https://wordpress.org/support/topic/excellent-14254/',
		),
		array(
			'name'   => 'fabriziolaneve',
			'role'   => __( 'PDF Embed Viewer user', 'lieusoft' ),
			'rating' => 5,
			'quote'  => 'very simple to use and fast in scrolling pages. The Support is SUPER',
			'source' => 'WordPress.org',
			'url'    => 'https://wordpress.org/support/topic/awesome-plugin-7399/',
		),
		array(
			'name'   => __( 'Upwork Client', 'lieusoft' ),
			'role'   => 'Web design',
			'rating' => 5,
			'quote'  => 'It was great working with Shahadat, as always...exceptional quality of work, excellent communication, project completed on time and on budget, what more is there to say?? Highly recommended.',
			'source' => 'Upwork',
			'url'    => 'https://www.upwork.com/freelancers/~01a78b3a652ea76ba3',
		),
		array(
			'name'   => __( 'Upwork Client', 'lieusoft' ),
			'role'   => 'Web development',
			'rating' => 5,
			'quote'  => 'Shahadat was an excellent web developer. His communication and responsiveness were top-notch and his skills were exceptional.',
			'source' => 'Upwork',
			'url'    => 'https://www.upwork.com/freelancers/~01a78b3a652ea76ba3',
		),
		array(
			'name'   => __( 'Upwork Client', 'lieusoft' ),
			'role'   => 'Responsive one-page redesign',
			'rating' => 5,
			'quote'  => 'Great freelancer. He went above an beyond for my project. Great communication and simplified my code to make it much better.',
			'source' => 'Upwork',
			'url'    => 'https://www.upwork.com/freelancers/~01a78b3a652ea76ba3',
		),
		array(
			'name'   => __( 'Upwork Client', 'lieusoft' ),
			'role'   => 'Chat room website redesign',
			'rating' => 5,
			'quote'  => 'Shahadat is the best contractor I\'ve ever worked with. He cares about the work more than anyone I\'ve ever hired on Upwork.',
			'source' => 'Upwork',
			'url'    => 'https://www.upwork.com/freelancers/~01a78b3a652ea76ba3',
		),
		array(
			'name'   => __( 'Upwork Client', 'lieusoft' ),
			'role'   => 'WordPress plugin development',
			'rating' => 5,
			'quote'  => 'Shahadat is a great communicator and a very proactive freelancer. I would totally recommend him to anyone. Thank you very much.',
			'source' => 'Upwork',
			'url'    => 'https://www.upwork.com/freelancers/~01a78b3a652ea76ba3',
		),
		array(
			'name'   => __( 'Upwork Client', 'lieusoft' ),
			'role'   => 'Pages added to existing website',
			'rating' => 5,
			'quote'  => 'Shahadat will always be my go to guy. He does the best job possible in a very short period of time. Very nice, knowledgeable and friendly to work with.',
			'source' => 'Upwork',
			'url'    => 'https://www.upwork.com/freelancers/~01a78b3a652ea76ba3',
		),
		array(
			'name'   => __( 'Upwork Client', 'lieusoft' ),
			'role'   => 'WordPress website setup',
			'rating' => 5,
			'quote'  => 'Shahadat did this project very fast. He is extremely knowledgeable. He will be my main go to guy for any of my future websites creations.',
			'source' => 'Upwork',
			'url'    => 'https://www.upwork.com/freelancers/~01a78b3a652ea76ba3',
		),
		array(
			'name'   => __( 'Upwork Client', 'lieusoft' ),
			'role'   => 'Artist website & logo',
			'rating' => 5,
			'quote'  => 'Shahadat is an experienced designer and a developer. He performed all the stages of the project perfectly including Design, Development, Testing and Deployment.',
			'source' => 'Upwork',
			'url'    => 'https://www.upwork.com/freelancers/~01a78b3a652ea76ba3',
		),
		array(
			'name'   => __( 'Upwork Client', 'lieusoft' ),
			'role'   => 'WordPress expert',
			'rating' => 5,
			'quote'  => 'He is very skilled word-press developer. Always available for help and great communication.',
			'source' => 'Upwork',
			'url'    => 'https://www.upwork.com/freelancers/~01a78b3a652ea76ba3',
		),
		array(
			'name'   => __( 'Upwork Client', 'lieusoft' ),
			'role'   => 'HTML & CSS report templates',
			'rating' => 5,
			'quote'  => 'Excellent work, Shahadat took our examples from PDF and turned them into usable, well-structured HTML and CSS that we can now re-use for different reports. He worked very quickly!',
			'source' => 'Upwork',
			'url'    => 'https://www.upwork.com/freelancers/~01a78b3a652ea76ba3',
		),
		array(
			'name'   => __( 'Upwork Client', 'lieusoft' ),
			'role'   => 'WordPress theme customisation',
			'rating' => 5,
			'quote'  => 'He setup complicated theme for me and also did small quick changes. He is really Awesome guy!!',
			'source' => 'Upwork',
			'url'    => 'https://www.upwork.com/freelancers/~01a78b3a652ea76ba3',
		),
		array(
			'name'   => __( 'Upwork Client', 'lieusoft' ),
			'role'   => 'WordPress backup & migration',
			'rating' => 5,
			'quote'  => 'Shahadat did a very good job and delivered fast and professional work on this project. I enjoyed working with him and with his quick response.',
			'source' => 'Upwork',
			'url'    => 'https://www.upwork.com/freelancers/~01a78b3a652ea76ba3',
		),
		array(
			'name'   => __( 'Upwork Client', 'lieusoft' ),
			'role'   => 'Single page WordPress website',
			'rating' => 5,
			'quote'  => 'Great Guy. Five Star Communication, Professionalism, Timeliness and Experience.',
			'source' => 'Upwork',
			'url'    => 'https://www.upwork.com/freelancers/~01a78b3a652ea76ba3',
		),
		array(
			'name'   => __( 'Upwork Client', 'lieusoft' ),
			'role'   => 'Website graphic & display enhancement',
			'rating' => 5,
			'quote'  => 'A very good service provider and completed the work very well and beyond expectations. At no point he was hesitant to make repeated changes or to improve his own work.',
			'source' => 'Upwork',
			'url'    => 'https://www.upwork.com/freelancers/~01a78b3a652ea76ba3',
		),
	);
}

/**
 * Live client projects shown in the "Projects We've Delivered" strip.
 * Screenshots live in assets/images/project-*.jpg. 'country' is a key of
 * lieusoft_project_countries() (left out where the client's country isn't
 * known), used by the world map section.
 */
function lieusoft_get_projects() {
	return array(
		array(
			'name'     => 'CozyThai',
			'category' => __( 'Massage & Wellness · Portugal', 'lieusoft' ),
			'desc'     => __( 'Booking website for a Thai massage studio in Lisbon, with online appointments and a full treatment menu.', 'lieusoft' ),
			'tags'     => array( __( 'Booking System', 'lieusoft' ), 'WooCommerce', __( 'Bilingual', 'lieusoft' ) ),
			'image'    => 'project-cozythai.jpg',
			'url'      => 'https://cozythai.pt/',
			'country'  => 'PT',
		),
		array(
			'name'     => 'Shafiul Amraz',
			'category' => __( 'Healthcare · Bangladesh', 'lieusoft' ),
			'desc'     => __( 'Doctor appointment system with doctor profiles, weekly availability, online booking and a live patient queue.', 'lieusoft' ),
			'tags'     => array( __( 'Appointment System', 'lieusoft' ), __( 'Live Queue', 'lieusoft' ), __( 'SMS', 'lieusoft' ) ),
			'image'    => 'project-shafiulamraz.jpg',
			'url'      => 'https://shafiulamraz.com/',
			'country'  => 'BD',
		),
		array(
			'name'     => 'KnowledgeHut',
			'category' => __( 'Education & Care · UK', 'lieusoft' ),
			'desc'     => __( 'Website redesign for a teaching and research organisation serving families across East London.', 'lieusoft' ),
			'tags'     => array( __( 'Redesign', 'lieusoft' ), 'Elementor', __( 'Courses', 'lieusoft' ) ),
			'image'    => 'project-knowledgehut.jpg',
			'url'      => 'https://knowledgehut.org.uk/',
			'country'  => 'GB',
		),
		array(
			'name'     => 'Bennon Solutions',
			'category' => __( 'Government Contracting · USA', 'lieusoft' ),
			'desc'     => __( 'Corporate website for a veteran-owned contractor delivering construction, IT, healthcare and facility services to government agencies.', 'lieusoft' ),
			'tags'     => array( __( 'Corporate Website', 'lieusoft' ), 'Elementor', __( 'Government', 'lieusoft' ) ),
			'image'    => 'project-bennon.jpg',
			'url'      => 'https://bennonsolutions.com/',
			'country'  => 'US',
		),
		array(
			'name'     => 'Dual Layer IT',
			'category' => __( 'Managed IT · Hong Kong', 'lieusoft' ),
			'desc'     => __( 'Website for a managed IT and cybersecurity provider serving firms in Hong Kong, Singapore, Shanghai, London and the UAE.', 'lieusoft' ),
			'tags'     => array( __( 'Brand Website', 'lieusoft' ), __( 'IT Services', 'lieusoft' ), __( 'Compliance', 'lieusoft' ) ),
			'image'    => 'project-duallayerit.jpg',
			'url'      => 'https://www.duallayerit.com/',
			'country'  => 'HK',
		),
		array(
			'name'     => 'Dual Layer Cyber',
			'category' => __( 'Cybersecurity · Hong Kong', 'lieusoft' ),
			'desc'     => __( 'Website for a cybersecurity firm offering penetration testing, vulnerability assessments and security awareness training.', 'lieusoft' ),
			'tags'     => array( __( 'Corporate Website', 'lieusoft' ), 'Elementor', __( 'Cybersecurity', 'lieusoft' ) ),
			'image'    => 'project-duallayercyber.jpg',
			'url'      => 'https://duallayercyber.com/',
			'country'  => 'HK',
		),
		array(
			'name'     => 'RBA',
			'category' => __( 'Import & Distribution · USA', 'lieusoft' ),
			'desc'     => __( 'Product catalogue website for an importer and distributor of small arms ammunition and components.', 'lieusoft' ),
			'tags'     => array( __( 'Product Catalogue', 'lieusoft' ), 'Elementor', 'B2B' ),
			'image'    => 'project-rba.jpg',
			'url'      => 'https://rbaammo.com/',
			'country'  => 'US',
		),
		array(
			'name'     => 'CMX',
			'category' => __( 'Digital Agency · USA', 'lieusoft' ),
			'desc'     => __( 'Website for a full-service digital agency covering web development, SEO and AI automation.', 'lieusoft' ),
			'tags'     => array( __( 'Custom Theme', 'lieusoft' ), __( 'Dark Mode', 'lieusoft' ), 'SEO' ),
			'image'    => 'project-cmx-dark.jpg',
			'url'      => 'https://www.cmxchat.com/',
			'country'  => 'US',
		),
		array(
			'name'     => 'eFirm Accountants',
			'category' => __( 'Accounting · Australia', 'lieusoft' ),
			'desc'     => __( 'Website for a Melbourne accounting firm offering tax returns, bookkeeping and virtual CFO services Australia-wide.', 'lieusoft' ),
			'tags'     => array( __( 'Service Website', 'lieusoft' ), 'Elementor', __( 'Pricing Pages', 'lieusoft' ) ),
			'image'    => 'project-efirm.jpg',
			'url'      => 'https://efirm.com.au/',
			'country'  => 'AU',
		),
		array(
			'name'     => 'Blue Creek Capital',
			'category' => __( 'Investment Management · Hong Kong', 'lieusoft' ),
			'desc'     => __( 'Website for an SFC-licensed fund manager investing in Chinese equities, with an investor login and regulatory disclaimer.', 'lieusoft' ),
			'tags'     => array( __( 'Corporate Website', 'lieusoft' ), 'Elementor', __( 'Investor Portal', 'lieusoft' ) ),
			'image'    => 'project-bluecreek.jpg',
			'url'      => 'https://www.bluecreekasset.com/',
			'country'  => 'HK',
		),
		array(
			'name'     => 'Yasmeen Baig',
			'category' => __( 'Fashion Design · USA', 'lieusoft' ),
			'desc'     => __( 'Portfolio website for a fashion designer, showing collections, the creative process and commission enquiries, with a custom studio panel for editing.', 'lieusoft' ),
			'tags'     => array( 'Next.js', __( 'Headless WordPress', 'lieusoft' ), __( 'Portfolio', 'lieusoft' ) ),
			'image'    => 'project-yasmeenbaig.jpg',
			'url'      => 'https://yasmeenbaig.com/',
			'country'  => 'US',
		),
		array(
			'name'     => 'UROOD',
			'category' => __( 'Food Brand · USA', 'lieusoft' ),
			'desc'     => __( 'Brand website for a premium dates company, with its product range and wholesale enquiries.', 'lieusoft' ),
			'tags'     => array( __( 'Brand Website', 'lieusoft' ), 'Next.js', __( 'Wholesale', 'lieusoft' ) ),
			'image'    => 'project-urood.jpg',
			'url'      => 'https://urood.com/',
			'country'  => 'US',
		),
		// Last on purpose: the strip loops, so this sits between UROOD and CozyThai.
		array(
			'name'     => 'KH Education',
			'category' => __( 'Student Recruitment · UK', 'lieusoft' ),
			'desc'     => __( 'Website for a UK university admissions consultancy, built around courses, intakes and applications.', 'lieusoft' ),
			'tags'     => array( __( 'Redesign', 'lieusoft' ), 'Elementor', __( 'Lead Generation', 'lieusoft' ) ),
			'image'    => 'project-kheducation.jpg',
			'url'      => 'https://kh-education.org.uk/',
			'country'  => 'GB',
		),
	);
}

/**
 * Countries with delivered projects, for the world map section
 * (template-parts/section-world-reach.php). lat/lon place the pin on a city
 * where clients are (US: New York); 'label' says which side of
 * the pin its name sits on; 'home' marks our own base, where the arcs start.
 */
function lieusoft_project_countries() {
	return array(
		'BD' => array( 'name' => __( 'Bangladesh', 'lieusoft' ), 'region' => __( 'Asia', 'lieusoft' ), 'lat' => 23.81, 'lon' => 90.41, 'label' => 'top', 'home' => true ),
		'US' => array( 'name' => __( 'United States', 'lieusoft' ), 'region' => __( 'North America', 'lieusoft' ), 'lat' => 40.71, 'lon' => -74.01, 'label' => 'top' ),
		'GB' => array( 'name' => __( 'United Kingdom', 'lieusoft' ), 'region' => __( 'Europe', 'lieusoft' ), 'lat' => 51.51, 'lon' => -0.13, 'label' => 'top' ),
		'PT' => array( 'name' => __( 'Portugal', 'lieusoft' ), 'region' => __( 'Europe', 'lieusoft' ), 'lat' => 38.72, 'lon' => -9.14, 'label' => 'left' ),
		'HK' => array( 'name' => __( 'Hong Kong', 'lieusoft' ), 'region' => __( 'Asia', 'lieusoft' ), 'lat' => 22.32, 'lon' => 114.17, 'label' => 'right' ),
		'AU' => array( 'name' => __( 'Australia', 'lieusoft' ), 'region' => __( 'Oceania', 'lieusoft' ), 'lat' => -37.81, 'lon' => 144.96, 'label' => 'left' ),
	);
}

/**
 * Estimated reading time for a post, in whole minutes (200 words/min, min 1).
 */
function lieusoft_reading_time( $post = null ) {
	$words = str_word_count( wp_strip_all_tags( get_post_field( 'post_content', $post ) ) );
	return max( 1, (int) ceil( $words / 200 ) );
}

/**
 * The URL of the blog index (the "Posts page"), or the home URL when none is set.
 */
/**
 * EDD checkout link that adds a download (optionally one price option) to
 * the cart on the way in.
 */
function lieusoft_buy_url( $download_id, $price_id = null ) {
	$args = array( 'edd_action' => 'add_to_cart', 'download_id' => absint( $download_id ) );
	if ( null !== $price_id ) {
		$args['edd_options[price_id]'] = absint( $price_id );
	}
	return add_query_arg( $args, home_url( '/checkout/' ) );
}

function lieusoft_blog_url() {
	$page_id = (int) get_option( 'page_for_posts' );
	return $page_id ? get_permalink( $page_id ) : home_url( '/' );
}

/**
 * Show 9 posts per blog/archive page so the 3-column grid always fills evenly.
 */
function lieusoft_blog_posts_per_page( $query ) {
	if ( ! is_admin() && $query->is_main_query() && ( $query->is_home() || $query->is_category() || $query->is_tag() || $query->is_author() || $query->is_date() || $query->is_search() ) ) {
		$query->set( 'posts_per_page', 9 );
	}
}
add_action( 'pre_get_posts', 'lieusoft_blog_posts_per_page' );

// Archive headings read "Booking Tips", not "Category: Booking Tips" — the
// eyebrow above the title already says what kind of archive it is.
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );
