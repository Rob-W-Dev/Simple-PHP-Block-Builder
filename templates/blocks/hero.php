<?php

/**
 * @var string $title
 * @var string $text
 * @var array<array{text: string, url: string, variant: string, target: string}> $buttons
 * @var string $background_image
 */

$title           = $title ?? '';
$text            = $text ?? '';
$buttons         = $buttons ?? array();
$background_image = $background_image ?? '';

if ( ! is_string( $title ) || ! is_string( $text ) || ! is_array( $buttons ) || ! is_string( $background_image ) ) {
	throw new \InvalidArgumentException( 'Hero title, text, buttons, and background_image must have valid types.' );
}

$escape = static fn ( string $value ): string => htmlspecialchars( $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' );
$variants = array(
	'primary',
	'secondary',
	'success',
	'danger',
	'warning',
	'info',
	'light',
	'dark',
	'link',
	'outline-primary',
	'outline-secondary',
	'outline-success',
	'outline-danger',
	'outline-warning',
	'outline-info',
	'outline-light',
	'outline-dark',
);

$validated_buttons = array();
foreach ( $buttons as $button ) {
	if (
		! is_array( $button )
		|| ! isset( $button['text'], $button['url'], $button['variant'] )
		|| ! is_string( $button['text'] )
		|| ! is_string( $button['url'] )
		|| ! is_string( $button['variant'] )
		|| ! in_array( $button['variant'], $variants, true )
	) {
		throw new \InvalidArgumentException( 'Each hero button must have string text, url, and a valid Bootstrap variant.' );
	}

	$target = $button['target'] ?? '_self';
	if ( ! is_string( $target ) ) {
		throw new \InvalidArgumentException( 'Hero button target must be a string.' );
	}

	$validated_buttons[] = array(
		'text'    => $button['text'],
		'url'     => $button['url'],
		'variant' => $button['variant'],
		'target'  => $target,
	);
}
?>
<section class="position-relative overflow-hidden bg-dark text-white">
	<?php if ( '' !== $background_image ) : ?>
		<img class="position-absolute top-0 start-0 z-0 h-100 w-100 object-fit-cover" src="<?php echo $escape( $background_image ); ?>" alt="" aria-hidden="true">
		<div class="position-absolute top-0 start-0 z-0 h-100 w-100 bg-dark opacity-50" aria-hidden="true"></div>
	<?php endif; ?>

	<div class="container position-relative z-1 py-5">
		<div class="col-12 col-lg-8 col-xl-7">
			<h1 class="display-4 fw-bold"><?php echo $escape( $title ); ?></h1>
			<p class="lead mb-4"><?php echo $escape( $text ); ?></p>

			<?php if ( ! empty( $validated_buttons ) ) : ?>
				<div class="d-flex flex-wrap gap-3">
					<?php foreach ( $validated_buttons as $button ) : ?>
						<a class="btn btn-<?php echo $escape( $button['variant'] ); ?> btn-lg" href="<?php echo $escape( $button['url'] ); ?>" target="<?php echo $escape( $button['target'] ); ?>"<?php echo '_blank' === $button['target'] ? ' rel="noopener noreferrer"' : ''; ?>>
							<?php echo $escape( $button['text'] ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
