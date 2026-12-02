<?php

namespace RWDev\SPABlockBuilder\Abstracts;

use RWDev\SPABlockBuilder\Interfaces\Component;

abstract class ComponentAbstract implements Component
{
    private string $baseDirectory = __DIR__ . '/../../templates/';

    protected string $directory;
    protected string $name;

    public function __invoke(?array $data = [])
    {
        $this->render($data);
    }

    public function render(array $data = []): void
    {
        extract($data);

        $filename = strtolower(str_replace([ ' ', '_' ], '-', $this->name));
        $path     = $this->baseDirectory . $this->directory . '/' . $filename . '.php';

        include $path;
    }
}
