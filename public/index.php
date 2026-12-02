<?php

use RWDev\SPABlockBuilder\Components\Blocks\Hero;
use RWDev\SPABlockBuilder\Components\Footer;
use RWDev\SPABlockBuilder\Components\Header;
use RWDev\SPABlockBuilder\Services\PageRendererService;

require dirname(__DIR__) . '/vendor/autoload.php';

$renderer = new PageRendererService();

// ==================================================================//
echo 'Using a simple central rendered. Doesnt scale well.';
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

echo '<hr>';

echo 'Using composition & inheritance and the render method directly:';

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


echo '<hr>';

echo 'Using the __invoke magic method with composition & inheritance:';

$header = new Header();
$hero   = new Hero();
$footer = new Footer();

$header();
$hero(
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
$footer();

echo '<hr>';

echo 'Using the composition & inheritance with Fully Qualified Class Names (FQCN\'s) in a loop';


$components = [
    Header::class => [],
    Hero::class   => [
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
    ],
    Footer::class => []
];

foreach ($components as $component => $data) {
    (new $component())->render($data);
}
