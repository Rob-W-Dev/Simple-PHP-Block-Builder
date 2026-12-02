<?php

/**
 * Site footer.
 *
 * Styling lives in assets/scss/components/_site-footer.scss.
 */
?>
<footer class="site-footer">
	<div class="container">
		<div class="row g-4">
			<div class="col-12 col-md-5">
				<a class="brand" href="#home">
					<span class="brand__mark" aria-hidden="true">B</span>
					<span>Brightside</span>
				</a>
				<p class="mt-3 mb-0">Simple ideas, thoughtfully made. Discover tools and inspiration to help you do your best work.</p>
			</div>

			<div class="col-6 col-md-2">
				<h2 class="site-footer__heading">Explore</h2>
				<ul class="list-unstyled d-grid gap-2 mb-0">
					<li><a class="site-footer__link" href="#features">Features</a></li>
					<li><a class="site-footer__link" href="#about">About us</a></li>
					<li><a class="site-footer__link" href="#pricing">Pricing</a></li>
				</ul>
			</div>

			<div class="col-6 col-md-2">
				<h2 class="site-footer__heading">Resources</h2>
				<ul class="list-unstyled d-grid gap-2 mb-0">
					<li><a class="site-footer__link" href="#guides">Guides</a></li>
					<li><a class="site-footer__link" href="#help">Help center</a></li>
					<li><a class="site-footer__link" href="#contact">Contact</a></li>
				</ul>
			</div>

			<div class="col-12 col-md-3">
				<h2 class="site-footer__heading">Stay in the loop</h2>
				<p>Get occasional updates and useful tips.</p>
				<a class="btn btn-outline-light" href="#newsletter">Join our newsletter</a>
			</div>
		</div>

		<div class="site-footer__legal d-flex flex-column flex-sm-row justify-content-between gap-2">
			<span>&copy; <?php echo date( 'Y' ); ?> Brightside. All rights reserved.</span>
			<div class="d-flex gap-3">
				<a class="site-footer__link" href="#privacy">Privacy</a>
				<a class="site-footer__link" href="#terms">Terms</a>
			</div>
		</div>
	</div>
</footer>
