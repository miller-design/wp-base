<?php
/**
 * Hero block — render template.
 *
 * Available variables:
 *   $block  — Block settings/attributes (WP_Block_Type).
 *   $fields — ACF field values via get_fields().
 *
 * ACF fields expected:
 *   hero_headline   (text)
 *   hero_subtext    (textarea)
 *   hero_cta_label  (text)
 *   hero_cta_url    (url)
 *   hero_image      (image — returns array)
 */

defined( 'ABSPATH' ) || exit;

$fields   = get_fields() ?: [];
$headline = $fields['hero_headline'] ?? '';
$subtext  = $fields['hero_subtext']  ?? '';
$cta      = [
	'label' => $fields['hero_cta_label'] ?? '',
	'url'   => $fields['hero_cta_url']   ?? '',
];
$image    = $fields['hero_image'] ?? null;

$anchor = ! empty( $block['anchor'] ) ? ' id="' . esc_attr( $block['anchor'] ) . '"' : '';
$classes = implode( ' ', array_filter( [
	'hero',
	$image ? 'hero--has-image' : '',
	$block['className'] ?? '',
] ) );
?>

<section <?php echo $anchor; ?> class="<?php echo esc_attr( $classes ); ?>">

	<?php if ( $image ) : ?>
		<div class="hero__media" aria-hidden="true">
			<img
				src="<?php echo esc_url( $image['url'] ); ?>"
				alt="<?php echo esc_attr( $image['alt'] ); ?>"
				width="<?php echo esc_attr( $image['width'] ); ?>"
				height="<?php echo esc_attr( $image['height'] ); ?>"
				loading="eager"
				decoding="async"
			>
		</div>
	<?php endif; ?>

	<div class="hero__content container">

		<?php if ( $headline ) : ?>
			<h1 class="hero__headline"><?php echo esc_html( $headline ); ?></h1>
		<?php endif; ?>

		<?php if ( $subtext ) : ?>
			<p class="hero__subtext"><?php echo wp_kses_post( nl2br( $subtext ) ); ?></p>
		<?php endif; ?>

		<?php if ( $cta['label'] && $cta['url'] ) : ?>
			<a class="hero__cta btn" href="<?php echo esc_url( $cta['url'] ); ?>">
				<?php echo esc_html( $cta['label'] ); ?>
			</a>
		<?php endif; ?>

	</div>

</section>
