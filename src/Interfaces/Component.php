<?php

namespace RWDev\SPABlockBuilder\Interfaces;

interface Component
{
    public function render(array $data = []): void;
}
