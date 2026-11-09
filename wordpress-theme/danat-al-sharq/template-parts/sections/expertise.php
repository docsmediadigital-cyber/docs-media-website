<?php
/**
 * Shared layout for the Landscaping and Contracting homepage sections.
 *
 * Expects $args: key (landscaping|contracting), page (slug of the matching
 * service page), art (placeholder variant), reverse (bool), sand (bool).
 *
 * @package Sagefield
 */

$args   = wp_parse_args( $args ?? array(), array( 'key' => 'landscaping', 'page' => '', 'art' => 'garden', 'reverse' => false, 'sand' => false, 'force' => false ) );
$prefix = 'sagefield_' . $args['key'];

if ( ! sagefield_section_enabled( $prefix . '_show', $args ) ) {
	return;
}

$items = array_filter( array_map( 'trim', explode( "\n", (string) sagefield_mod( $prefix . '_list' ) ) ) );
$btn   = sagefield_mod( $prefix . '_btn_text' );
$url   = sagefield_mod( $prefix . '_btn_url' );
$href  = $url ? sagefield_esc_link( $url ) : esc_url( sagefield_page_url( $args['page'] ) ? sagefield_page_url( $args['page'] ) : home_url( '/#contact' ) );
$title = sagefield_area_text( sagefield_mod( $prefix . '_title' ) );
$id    = 'sf-' . $args['key'] . '-title';
?>
<section class="sf-section sf-expertise<?php echo $args['sand'] ? ' sf-section--sand' : ''; ?><?php echo $args['reverse'] ? ' sf-expertise--reverse' : ''; ?>" id="<?php echo esc_attr( $args['key'] ); ?>" data-sf-section="<?php echo esc_attr( $args['key'] ); ?>" aria-labelledby="<?php echo esc_attr( $id ); ?>">
	<div class="sf-container sf-split">
		<div class="sf-split__media sf-reveal">
			<div class="sf-split__img sf-expertise__img">
				<?php sagefield_image( sagefield_mod( $prefix . '_image' ), $args['art'], 'sagefield-tall' ); ?>
			</div>
		</div>
		<div class="sf-split__content sf-reveal" data-delay="1">
			<?php if ( sagefield_mod( $prefix . '_eyebrow' ) ) : ?>
				<span class="sf-eyebrow"><?php echo esc_html( sagefield_mod( $prefix . '_eyebrow' ) ); ?></span>
			<?php endif; ?>
			<h2 id="<?php echo esc_attr( $id ); ?>"><?php echo sagefield_sanitize_inline_html( $title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<p class="sf-expertise__text"><?php echo esc_html( sagefield_mod( $prefix . '_text' ) ); ?></p>
			<?php if ( $items ) : ?>
				<ul class="sf-checklist">
					<?php foreach ( $items as $item ) : ?>
						<li><?php sagefield_the_icon( 'check' ); ?><span><?php echo esc_html( $item ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( $btn ) : ?>
				<div class="sf-btn-row">
					<a class="sf-btn" href="<?php echo $href; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"><?php echo esc_html( $btn ); ?> <?php sagefield_the_icon( 'arrow-right' ); ?></a>
					<a class="sf-btn sf-btn--ghost" href="<?php echo sagefield_esc_link( '#contact' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>"><?php esc_html_e( 'Get a Quotation', 'sagefield' ); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
