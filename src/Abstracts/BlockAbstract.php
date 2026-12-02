<?php

namespace RWDev\SPABlockBuilder\Abstracts;

abstract class BlockAbstract extends ComponentAbstract
{
    protected string $directory = 'blocks';
    protected string $sectionOpen;
    protected string $sectionClose;

    public function blockOpen(): void
    {
        echo "<section class=\"{$this->name}\" >";
    }

    public function blockClose(): void
    {
        echo "</section>";
    }

    public function render(array $data = []): void
    {
        $this->blockOpen();
        parent::render($data);
        $this->blockClose();
    }
}
