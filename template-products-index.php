<?php
/**
 * Template Name: Products Index
 *
 * /products/ — hero, one large card per plugin (who it is for, key
 * features, starting price, demo + details), the two ways to get started
 * (install it yourself / we set it up), delivered projects, FAQ and CTA.
 */

get_header();

// Per-plugin card details, in the same order as lieusoft_get_plugins().
$lieusoft_cards = array(
	array(
		'icon'     => 'calendar',
		'tone'     => 'green',
		'tag'      => __( 'For any service business', 'lieusoft' ),
		'features' => array( __( 'Branches, services & durations', 'lieusoft' ), __( 'Calendar & time slots', 'lieusoft' ), __( 'Full online booking flow', 'lieusoft' ), __( 'Built on WooCommerce', 'lieusoft' ) ),
		'from'     => true,
		'price'    => '$29',
		'note'     => __( '/ year · Lifetime $79', 'lieusoft' ),
	),
	array(
		'icon'     => 'stethoscope',
		'tone'     => 'purple',
		'tag'      => __( 'For clinics & hospitals', 'lieusoft' ),
		'features' => array( __( 'Online booking', 'lieusoft' ), __( 'Doctors & schedules', 'lieusoft' ), __( 'Patient management', 'lieusoft' ), __( 'Notifications', 'lieusoft' ) ),
		'from'     => true,
		'price'    => '৳4,999',
		'note'     => __( 'one-time payment', 'lieusoft' ),
	),
	array(
		'icon'     => 'scissors',
		'tone'     => 'orange',
		'tag'      => __( 'For tailor shops', 'lieusoft' ),
		'features' => array( __( 'Orders & deliveries', 'lieusoft' ), __( 'Customer measurements', 'lieusoft' ), __( 'Items & fabrics', 'lieusoft' ), __( 'Payments & reports', 'lieusoft' ) ),
		'from'     => true,
		'price'    => '৳4,999',
		'note'     => __( 'one-time payment', 'lieusoft' ),
	),
	array(
		'icon'     => 'book-open',
		'tone'     => 'blue',
		'tag'      => __( 'For anyone publishing PDFs', 'lieusoft' ),
		'badge'    => __( 'Free version', 'lieusoft' ),
		'features' => array( __( '3D flipbook reader', 'lieusoft' ), __( 'Unlimited PDFs', 'lieusoft' ), __( 'Elementor widgets', 'lieusoft' ), __( 'Read & download counters', 'lieusoft' ) ),
		'from'     => false,
		'price'    => __( 'Free', 'lieusoft' ),
		'note'     => __( 'Pro from $29 / year', 'lieusoft' ),
	),
);
$lieusoft_tick = '<svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5"/></svg>';
?>

<nav class="breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'lieusoft' ); ?>">
	<div class="container breadcrumb__inner">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo lieusoft_icon( 'home' ); ?><?php esc_html_e( 'Home', 'lieusoft' ); ?></a>
		<span aria-hidden="true">/</span>
		<span aria-current="page"><?php esc_html_e( 'Products', 'lieusoft' ); ?></span>
	</div>
</nav>

<section class="prods-hero">
	<div class="container">
		<span class="eyebrow"><?php esc_html_e( 'WordPress Plugins', 'lieusoft' ); ?></span>
		<h1><?php esc_html_e( 'Plugins that run real businesses on WordPress', 'lieusoft' ); ?></h1>
		<p class="prods-hero__lead"><?php esc_html_e( 'Booking, clinic appointments, tailor orders and 3D flipbooks — built and supported by the Lieusoft team. Install them yourself, or let us set them up for you.', 'lieusoft' ); ?></p>
		<div class="prods-hero__actions">
			<a class="btn btn--primary btn--lg" href="#plugins"><?php esc_html_e( 'Browse the plugins', 'lieusoft' ); ?><?php echo lieusoft_icon( 'chevron-down' ); ?></a>
			<a class="btn btn--outline btn--lg" href="#setup"><?php esc_html_e( 'Get it set up for you', 'lieusoft' ); ?></a>
		</div>
		<ul class="prods-hero__trust">
			<li><?php echo lieusoft_icon( 'check-circle' ); ?><?php esc_html_e( 'Live demo for every plugin', 'lieusoft' ); ?></li>
			<li><?php echo lieusoft_icon( 'check-circle' ); ?><?php esc_html_e( 'Updates & support included', 'lieusoft' ); ?></li>
			<li><?php echo lieusoft_icon( 'check-circle' ); ?><?php esc_html_e( 'Works with any well-coded theme', 'lieusoft' ); ?></li>
		</ul>
	</div>
</section>

<section class="prods-list" id="plugins">
	<div class="container prods-grid">
		<?php foreach ( lieusoft_get_plugins() as $i => $plugin ) : ?>
			<?php $card = $lieusoft_cards[ $i ] ?? array(); ?>
			<article class="prods-card prods-card--<?php echo esc_attr( $card['tone'] ?? 'blue' ); ?>">
				<div class="prods-card__top">
					<span class="prods-card__icon"><?php echo lieusoft_icon( $card['icon'] ?? 'code' ); ?></span>
					<?php if ( ! empty( $card['tag'] ) ) : ?><span class="prods-card__tag"><?php echo esc_html( $card['tag'] ); ?></span><?php endif; ?>
					<?php if ( ! empty( $card['badge'] ) ) : ?><span class="prods-card__badge"><?php echo esc_html( $card['badge'] ); ?></span><?php endif; ?>
				</div>
				<div>
					<h2 class="prods-card__title"><a href="<?php echo esc_url( $plugin['url'] ); ?>"><?php echo esc_html( $plugin['title'] ); ?></a></h2>
					<p class="prods-card__desc"><?php echo esc_html( $plugin['desc'] ); ?></p>
				</div>
				<?php if ( ! empty( $card['features'] ) ) : ?>
					<ul class="prods-card__features">
						<?php foreach ( $card['features'] as $feature ) : ?>
							<li><?php echo $lieusoft_tick; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php echo esc_html( $feature ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<div class="prods-card__foot">
					<p class="prods-card__price">
						<?php
						$lieusoft_price = '<strong>' . esc_html( $card['price'] ?? '' ) . '</strong>';
						/* translators: %s: starting price, e.g. $29 */
						echo ! empty( $card['from'] ) ? sprintf( esc_html__( 'From %s', 'lieusoft' ), $lieusoft_price ) : $lieusoft_price; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- both parts escaped above.
						?>
						<?php if ( ! empty( $card['note'] ) ) : ?><span><?php echo esc_html( $card['note'] ); ?></span><?php endif; ?>
					</p>
					<div class="prods-card__actions">
						<a class="btn btn--primary" href="<?php echo esc_url( $plugin['demo_url'] ?? $plugin['url'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Live Demo', 'lieusoft' ); ?></a>
						<a class="btn btn--ghost" href="<?php echo esc_url( $plugin['url'] ); ?>" aria-label="<?php echo esc_attr( sprintf( '%1$s: %2$s', __( 'Details', 'lieusoft' ), $plugin['title'] ) ); ?>"><?php esc_html_e( 'Details', 'lieusoft' ); ?></a>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>

<section class="prods-setup" id="setup">
	<div class="container">
		<div class="section-head">
			<h2><?php esc_html_e( 'Two ways to get started', 'lieusoft' ); ?></h2>
			<p><?php esc_html_e( 'Every plugin works the same way. Pick the path that suits you.', 'lieusoft' ); ?></p>
		</div>
		<div class="prods-setup__grid">
			<div class="prods-path">
				<span class="prods-path__label"><?php esc_html_e( 'Do it yourself', 'lieusoft' ); ?></span>
				<h3><?php esc_html_e( 'Install it on your own site', 'lieusoft' ); ?></h3>
				<ol class="prods-steps">
					<li><span aria-hidden="true">1</span><div><strong><?php esc_html_e( 'Try the live demo', 'lieusoft' ); ?></strong><?php esc_html_e( 'Test every feature before you pay.', 'lieusoft' ); ?></div></li>
					<li><span aria-hidden="true">2</span><div><strong><?php esc_html_e( 'Buy a license', 'lieusoft' ); ?></strong><?php esc_html_e( 'Pick the license that fits your sites.', 'lieusoft' ); ?></div></li>
					<li><span aria-hidden="true">3</span><div><strong><?php esc_html_e( 'Install and activate', 'lieusoft' ); ?></strong><?php esc_html_e( 'Upload the plugin to WordPress and activate your license.', 'lieusoft' ); ?></div></li>
				</ol>
			</div>
			<div class="prods-path prods-path--dark">
				<span class="prods-path__label"><?php esc_html_e( 'Done for you', 'lieusoft' ); ?></span>
				<h3><?php esc_html_e( 'We set it up for you', 'lieusoft' ); ?></h3>
				<ul class="prods-path__list">
					<li><?php echo $lieusoft_tick; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Install and configure on your site', 'lieusoft' ); ?></li>
					<li><?php echo $lieusoft_tick; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Style it to match your brand', 'lieusoft' ); ?></li>
					<li><?php echo $lieusoft_tick; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php esc_html_e( 'Custom features built on request', 'lieusoft' ); ?></li>
				</ul>
				<a class="btn btn--light" href="https://wa.me/8801521255463" target="_blank" rel="noopener"><?php echo lieusoft_icon( 'whatsapp' ); ?><?php esc_html_e( 'Ask for setup', 'lieusoft' ); ?></a>
			</div>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/solution', 'projects' );

get_template_part( 'template-parts/solution', 'faq', array(
	'faqs'         => array(
		array( 'q' => __( 'Can I try a plugin before buying?', 'lieusoft' ), 'a' => __( 'Yes, each plugin has a live demo you can test before you purchase a license.', 'lieusoft' ) ),
		array( 'q' => __( 'Will the plugins work with my theme?', 'lieusoft' ), 'a' => __( 'Yes, they are built to work with any properly coded WordPress theme.', 'lieusoft' ) ),
		array( 'q' => __( 'Do licenses include updates and support?', 'lieusoft' ), 'a' => __( 'Yes, every license includes updates and support for the covered period.', 'lieusoft' ) ),
		array( 'q' => __( 'Can you install and set it up for me?', 'lieusoft' ), 'a' => __( 'Yes, we can install, configure and style the plugin on your site for you.', 'lieusoft' ) ),
		array( 'q' => __( 'Can you customize a plugin for my business?', 'lieusoft' ), 'a' => __( 'Yes, tell us what you need and we will build it on top of the plugin or create a custom one.', 'lieusoft' ) ),
	),
	'sidebar_href' => '#talk-to-us',
) );

get_template_part( 'template-parts/solution', 'cta', array(
	'title'    => __( 'Need a Custom Plugin?', 'lieusoft' ),
	'desc'     => __( "If none of these fit your workflow, we'll build one that does.", 'lieusoft' ),
	'icon'     => 'chat',
	'btn_text' => __( 'Talk to Us', 'lieusoft' ),
	'btn_href' => 'mailto:info@lieusoft.com',
	'anchor'   => 'talk-to-us',
) );

get_footer();
