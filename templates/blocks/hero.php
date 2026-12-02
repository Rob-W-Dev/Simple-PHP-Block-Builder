<?php

/**
 * @var string $title
 * @var string $text
 * @var array $buttons  Each: text, url, variant (e.g. primary), target (optional)
 * @var string $background_image
 */

$buttons = $buttons ?? array();
?>
<section class="hero">
	<?php if ( ! empty( $background_image ) ) : ?>
		<img class="hero__media" src="<?php echo htmlspecialchars( $background_image ); ?>" alt="" aria-hidden="true">
		<div class="hero__overlay" aria-hidden="true"></div>
	<?php endif; ?>

	<div class="container py-5">
		<div class="hero__content col-12 col-lg-8 col-xl-7">
			<h1 class="hero__title display-4"><?php echo htmlspecialchars( $title ); ?></h1>
			<p class="hero__text lead mb-4"><?php echo htmlspecialchars( $text ); ?></p>

			<?php if ( $buttons ) : ?>
				<div class="hero__actions d-flex flex-wrap gap-3">
					<?php foreach ( $buttons as $button ) : ?>
						<a class="btn btn-<?php echo htmlspecialchars( $button['variant'] ); ?> btn-lg" href="<?php echo htmlspecialchars( $button['url'] ); ?>" target="<?php echo htmlspecialchars( $button['target'] ?? '_self' ); ?>">
							<?php echo htmlspecialchars( $button['text'] ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
