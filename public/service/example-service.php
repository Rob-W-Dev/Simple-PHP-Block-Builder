<?php
use RWDev\SPABlockBuilder\Services\PageRendererService;
require dirname( __DIR__, 2 ) . '/vendor/autoload.php';

$renderer = new PageRendererService();

$renderer->header();

$renderer->block(
	'hero',
	array(
		'title'            => 'Welcome to Brightside',
		'text'             => 'Find the tools and inspiration you need to bring your next idea to life.',
		'buttons'          => array(
			array(
				'text'    => 'Get started',
				'url'     => '#get-started',
				'variant' => 'primary',
				'target'  => '_self',
			),
		),
		'background_image' => 'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=2000&q=85',
	)
);

$renderer->footer();
