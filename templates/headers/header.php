<?php

/**
 * Site header.
 *
 * Styling lives in assets/scss/components/_site-header.scss and _brand.scss.
 */
?>
<link href="/dist/css/main.css" rel="stylesheet">

<header class="site-header">
	<nav class="container d-flex flex-wrap align-items-center justify-content-between gap-3 py-3" aria-label="Main navigation">
		<a class="brand" href="#home">
			<span class="brand__mark" aria-hidden="true">B</span>
			<span>Brightside</span>
		</a>

		<ul class="site-header__nav nav align-items-center gap-1 gap-md-3">
			<li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
			<li class="nav-item"><a class="nav-link" href="#about">About</a></li>
			<li class="nav-item"><a class="nav-link" href="#resources">Resources</a></li>
			<li class="nav-item ms-md-2"><a class="btn btn-primary" href="#get-started">Get started</a></li>
		</ul>
	</nav>
</header>
