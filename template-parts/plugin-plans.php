<?php
/**
 * Pricing section for a plugin sold through EDD with the standard Lieusoft
 * plans (Pro Single / Lifetime / Pro 10, same shape as the Service Booking
 * and Flipbook pages): a free live-demo card plus the three paid plans,
 * each Buy button going straight to checkout.
 *
 * Expects $args: download (EDD download ID), demo_url, demo_items[],
 * prices (array: single, lifetime, pro10 — whole USD), note.
 * Price IDs follow the EDD setup: 1 = Pro Single, 3 = Lifetime, 2 = Pro 10.
 */
$a = wp_parse_args( $args ?? array(), array(
	'download'   => 0,
	'demo_url'   => '',
	'demo_items' => array(),
	'prices'     => array(),
	'note'       => __( 'Secure card checkout with Stripe · License key emailed instantly', 'lieusoft' ),
) );
$prices = wp_parse_args( $a['prices'], array( 'single' => '', 'lifetime' => '', 'pro10' => '' ) );

$plans = array();
if ( $a['demo_url'] ) {
	$plans[] = array( 'name' => __( 'Free demo', 'lieusoft' ), 'desc' => __( 'Try every feature on our live demo site before you buy.', 'lieusoft' ), 'price' => '0', 'period' => __( '/ try it', 'lieusoft' ), 'items' => $a['demo_items'], 'cta' => __( 'Open the live demo', 'lieusoft' ), 'url' => $a['demo_url'] );
}
$plans[] = array( 'name' => __( 'Pro Single', 'lieusoft' ), 'desc' => __( 'For one business website.', 'lieusoft' ), 'price' => $prices['single'], 'period' => __( '/ year', 'lieusoft' ), 'items' => array( __( '1 domain', 'lieusoft' ), __( 'All features', 'lieusoft' ), __( '1 year of updates & support', 'lieusoft' ) ), 'cta' => __( 'Buy Pro Single', 'lieusoft' ), 'price_id' => 1 );
$plans[] = array( 'name' => __( 'Lifetime', 'lieusoft' ), 'desc' => __( 'Pay once for one site and keep it for life.', 'lieusoft' ), 'price' => $prices['lifetime'], 'period' => __( 'one time', 'lieusoft' ), 'items' => array( __( '1 domain', 'lieusoft' ), __( 'All features', 'lieusoft' ), __( 'Lifetime updates & support', 'lieusoft' ) ), 'cta' => __( 'Buy Lifetime', 'lieusoft' ), 'price_id' => 3 );
$plans[] = array( 'name' => __( 'Pro 10', 'lieusoft' ), 'desc' => __( 'For agencies and businesses with several sites.', 'lieusoft' ), 'price' => $prices['pro10'], 'period' => __( '/ year', 'lieusoft' ), 'items' => array( __( '10 domains', 'lieusoft' ), __( 'All features', 'lieusoft' ), __( '1 year of updates & support', 'lieusoft' ) ), 'cta' => __( 'Buy Pro 10', 'lieusoft' ), 'price_id' => 2, 'featured' => true );

$check = '<svg class="fbp-check" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 5 5 9-10"/></svg>';
?>
<section class="fbp-section fbp-section--tint" id="pricing">
	<div class="container">
		<div class="fbp-head">
			<span class="eyebrow"><?php esc_html_e( 'Pricing', 'lieusoft' ); ?></span>
			<h2><?php esc_html_e( 'Try it free. Pick the plan that fits your sites.', 'lieusoft' ); ?></h2>
			<p><?php esc_html_e( 'Every plan includes all features. Yearly plans renew each year, Lifetime is a single payment. Prices in USD.', 'lieusoft' ); ?></p>
		</div>
		<div class="fbp-plans">
			<?php foreach ( $plans as $plan ) : ?>
				<div class="fbp-plan<?php echo ! empty( $plan['featured'] ) ? ' fbp-plan--featured' : ''; ?>">
					<?php if ( ! empty( $plan['featured'] ) ) : ?><span class="fbp-plan__badge"><?php esc_html_e( 'Best value', 'lieusoft' ); ?></span><?php endif; ?>
					<div>
						<h3><?php echo esc_html( $plan['name'] ); ?></h3>
						<p class="fbp-plan__desc"><?php echo esc_html( $plan['desc'] ); ?></p>
					</div>
					<p class="fbp-plan__price"><strong>$<?php echo esc_html( $plan['price'] ); ?></strong><span><?php echo esc_html( $plan['period'] ); ?></span></p>
					<ul class="fbp-plan__list">
						<?php foreach ( $plan['items'] as $item ) : ?><li><?php echo $check; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?><?php echo esc_html( $item ); ?></li><?php endforeach; ?>
					</ul>
					<?php if ( isset( $plan['url'] ) ) : ?>
						<a class="btn btn--block btn--outline" href="<?php echo esc_url( $plan['url'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $plan['cta'] ); ?></a>
					<?php else : ?>
						<a class="btn btn--block <?php echo ! empty( $plan['featured'] ) ? 'btn--primary' : 'btn--outline'; ?>" href="<?php echo esc_url( lieusoft_buy_url( $a['download'], $plan['price_id'] ) ); ?>" rel="nofollow"><?php echo esc_html( $plan['cta'] ); ?></a>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
		<?php if ( $a['note'] ) : ?><p class="fbp-plans__note"><?php echo esc_html( $a['note'] ); ?></p><?php endif; ?>
	</div>
</section>
