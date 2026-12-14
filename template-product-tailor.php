<?php
/**
 * Template Name: Product — Tailor Management Plugin
 */

get_header();
?>

<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'lieusoft' ); ?>">
	<div class="container breadcrumb__inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo lieusoft_icon( 'home' ); ?><?php esc_html_e( 'Home', 'lieusoft' ); ?></a>
		<span aria-hidden="true">/</span>
		<a href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'Products', 'lieusoft' ); ?></a>
		<span aria-hidden="true">/</span>
		<span aria-current="page"><?php esc_html_e( 'Tailor Management Plugin', 'lieusoft' ); ?></span>
	</div>
</nav>

<?php
get_template_part( 'template-parts/product', 'hero', array(
	'title'            => __( 'Tailor Order & Measurement Plugin for WordPress', 'lieusoft' ),
	'desc'             => __( 'Manage customer orders, measurements, fabrics and deliveries easily.', 'lieusoft' ),
	'checklist'        => array( __( 'Order Management', 'lieusoft' ), __( 'Customer Management', 'lieusoft' ), __( 'Measurement & Fitting', 'lieusoft' ), __( 'Fabric & Item Management', 'lieusoft' ), __( 'Payment Management', 'lieusoft' ), __( 'Reports & Analytics', 'lieusoft' ) ),
	'screenshot_icon'  => 'shirt',
	'screenshot_label' => __( 'Order Dashboard Screenshot', 'lieusoft' ),
	'demo_url'         => 'https://tailor.lieusoft.com/',
) );

get_template_part( 'template-parts/solution', 'features', array(
	'eyebrow' => __( 'Features', 'lieusoft' ),
	'title'   => __( 'Everything You Need', 'lieusoft' ),
	'columns' => 3,
	'items'   => array(
		array( 'title' => __( 'Order Management', 'lieusoft' ), 'icon' => 'building' ),
		array( 'title' => __( 'Customer Management', 'lieusoft' ), 'icon' => 'users' ),
		array( 'title' => __( 'Measurements', 'lieusoft' ), 'icon' => 'ruler' ),
		array( 'title' => __( 'Items & Fabrics', 'lieusoft' ), 'icon' => 'shirt' ),
		array( 'title' => __( 'Payments', 'lieusoft' ), 'icon' => 'credit-card' ),
		array( 'title' => __( 'Reports & Analytics', 'lieusoft' ), 'icon' => 'bar-chart' ),
	),
) );

get_template_part( 'template-parts/product', 'gallery', array(
	'title' => __( 'See It In Action', 'lieusoft' ),
	'items' => array(
		array( 'label' => __( 'Order Form', 'lieusoft' ), 'icon' => 'clipboard' ),
		array( 'label' => __( 'Customer List', 'lieusoft' ), 'icon' => 'users' ),
		array( 'label' => __( 'Measurement Sheet', 'lieusoft' ), 'icon' => 'ruler' ),
		array( 'label' => __( 'Order Status Board', 'lieusoft' ), 'icon' => 'grid' ),
	),
) );

get_template_part( 'template-parts/plugin', 'plans', array(
	'download'   => 386,
	'demo_url'   => 'https://tailor.lieusoft.com/',
	'demo_items' => array( __( 'Orders & deliveries', 'lieusoft' ), __( 'Customer measurements', 'lieusoft' ), __( 'Items & fabrics', 'lieusoft' ), __( 'No sign-up needed', 'lieusoft' ) ),
	'prices'     => array( 'single' => '59', 'lifetime' => '159', 'pro10' => '199' ),
) );

get_template_part( 'template-parts/solution', 'projects' );

get_template_part( 'template-parts/solution', 'faq', array(
	'faqs' => array(
		array( 'q' => __( 'Can I try before buying?', 'lieusoft' ), 'a' => __( 'Yes, you can test the live demo before purchasing a license.', 'lieusoft' ) ),
		array( 'q' => __( 'How do I get the plugin and my license key?', 'lieusoft' ), 'a' => __( 'Right after payment you get an email with the download link and your license key. Both are also on the confirmation page and in your Lieusoft account.', 'lieusoft' ) ),
		array( 'q' => __( 'What happens when a yearly plan ends?', 'lieusoft' ), 'a' => __( 'The plugin keeps working. Renew to keep getting updates and support.', 'lieusoft' ) ),
		array( 'q' => __( 'Will it work with my theme?', 'lieusoft' ), 'a' => __( 'Yes, it is built to work with any properly coded WordPress theme.', 'lieusoft' ) ),
		array( 'q' => __( 'Can I track deliveries and payments?', 'lieusoft' ), 'a' => __( 'Yes, every order tracks its delivery status and payment/due amount in one place.', 'lieusoft' ) ),
		array( 'q' => __( 'Do you provide support?', 'lieusoft' ), 'a' => __( 'Yes, every license includes dedicated support for the covered period.', 'lieusoft' ) ),
	),
	'sidebar_icon'  => 'headset',
	'sidebar_title' => __( 'Need Help?', 'lieusoft' ),
	'sidebar_desc'  => __( 'Our support team is always ready to help you with any questions.', 'lieusoft' ),
	'sidebar_btn'   => __( 'Contact Support', 'lieusoft' ),
	'sidebar_href'  => 'mailto:info@lieusoft.com',
) );

get_template_part( 'template-parts/solution', 'cta', array(
	'title'    => __( 'Need a Complete Website?', 'lieusoft' ),
	'desc'     => __( 'We also build complete business solutions.', 'lieusoft' ),
	'btn_text' => __( 'Book Consultation', 'lieusoft' ),
	'anchor'   => 'get-started',
) );

get_footer();
