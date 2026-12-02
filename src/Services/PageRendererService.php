<?php

namespace RWDev\SPABlockBuilder\Services;

class PageRendererService
{
    private string $blocksDir  = __DIR__ . '../../../templates/blocks';
    private string $headersDir = __DIR__ . '../../../templates/headers';
    private string $footersDir = __DIR__ . '../../../templates/footers';

    public function header(?string $headerName = ''): void
    {
        include $this->headersDir . '/header' .
            (
                ! empty($headerName)
                ? '-' . strtolower(str_replace([ ' ', '_' ], '-', $headerName))
                : ''
            )
                . '.php';
    }

    public function block(string $blockName, ?array $data = []): void
    {
        extract($data);
        include $this->blocksDir . '/' . strtolower(str_replace([ ' ', '_' ], '-', $blockName)) . '.php';
    }

    public function footer(?string $footerName = ''): void
    {
        include $this->footersDir . '/footer' .
            (
                ! empty($footerName)
                ? '-' . strtolower(str_replace([ ' ', '_' ], '-', $footerName))
                : ''
            )
                . '.php';
    }
}
