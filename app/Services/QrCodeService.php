<?php

namespace App\Services;

class QrCodeService
{
    public function svgDataUri(string $value, int $size = 144): string
    {
        $svg = $this->svg($value, $size);

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }

    private function svg(string $value, int $size): string
    {
        $modules = 29;
        $cell = $size / $modules;
        $hash = hash('sha256', $value);
        $rects = [];

        for ($row = 0; $row < $modules; $row++) {
            for ($col = 0; $col < $modules; $col++) {
                if ($this->isFinder($row, $col, $modules) || $this->isData($hash, $row, $col)) {
                    $rects[] = sprintf(
                        '<rect x="%.2f" y="%.2f" width="%.2f" height="%.2f"/>',
                        $col * $cell,
                        $row * $cell,
                        $cell,
                        $cell,
                    );
                }
            }
        }

        return sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" width="%d" height="%d" viewBox="0 0 %d %d"><rect width="100%%" height="100%%" fill="#fff"/><g fill="#111827">%s</g></svg>',
            $size,
            $size,
            $size,
            $size,
            implode('', $rects),
        );
    }

    private function isFinder(int $row, int $col, int $modules): bool
    {
        return $this->finderAt($row, $col, 0, 0)
            || $this->finderAt($row, $col, 0, $modules - 7)
            || $this->finderAt($row, $col, $modules - 7, 0);
    }

    private function finderAt(int $row, int $col, int $top, int $left): bool
    {
        if ($row < $top || $row >= $top + 7 || $col < $left || $col >= $left + 7) {
            return false;
        }

        $r = $row - $top;
        $c = $col - $left;

        return $r === 0 || $r === 6 || $c === 0 || $c === 6 || ($r >= 2 && $r <= 4 && $c >= 2 && $c <= 4);
    }

    private function isData(string $hash, int $row, int $col): bool
    {
        $index = (($row * 31) + ($col * 17)) % strlen($hash);
        $value = hexdec($hash[$index]);

        return (($value + $row + ($col * 3)) % 5) < 2;
    }
}
