<?php

use RWDev\SPABlockBuilder\Components\Blocks\Hero;
use RWDev\SPABlockBuilder\Components\Footer;
use RWDev\SPABlockBuilder\Components\Header;
use RWDev\SPABlockBuilder\Services\PageRendererService;

require dirname(__DIR__) . '/vendor/autoload.php';

$renderer = new PageRendererService();

// ==================================================================//

$renderer->header();

$renderer->block(
    'hero',
    [
        'title'   => 'Make room for your next big idea',
        'text'    => 'Thoughtful tools and practical inspiration to help you turn good ideas into great work.',
        'buttons' => [
            [
                'text'    => 'Explore features',
                'url'     => '#features',
                'variant' => 'warning',
                'target'  => '_self',
            ],
            [
                'text'    => 'Learn more',
                'url'     => '#about',
                'variant' => 'outline-light',
                'target'  => '_self',
            ],
        ],
        'background_image' => 'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=2000&q=85',
    ]
);

$renderer->footer();

(new Header())->render();
(new Hero())->render([
    'title'   => 'Make room for your next big idea',
    'text'    => 'Thoughtful tools and practical inspiration to help you turn good ideas into great work.',
    'buttons' => [
        [
            'text'    => 'Explore features',
            'url'     => '#features',
            'variant' => 'warning',
            'target'  => '_self',
        ],
        [
            'text'    => 'Learn more',
            'url'     => '#about',
            'variant' => 'outline-light',
            'target'  => '_self',
        ],
    ],
    'background_image' => 'https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=2000&q=85',
]);
(new Footer())->render();
