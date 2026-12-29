<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ContrastTest extends TestCase
{
    /** Couples texte / fond réellement utilisés, au niveau AA (4,5:1). */
    public static function pairs(): array
    {
        $pairs = [
            ['white', 'brand'], ['white', 'brand-dark'], ['paper', 'coal'], ['paper', 'coal-soft'],
            ['brand-light', 'coal'], ['steel-light', 'coal'], ['steel-light', 'ink'], ['steel-dark', 'paper'],
            ['steel-dark', 'white'], ['brand-dark', 'paper'], ['brand-dark', 'white'], ['coal', 'line'],
            ['white', 'danger'], ['white', 'success'], ['paper', 'success'],
            ['sand-dark', 'sand'], ['coal', 'sand'], ['coal', 'alu'], ['steel-dark', 'alu'],
        ];

        return array_combine(array_map(fn ($p) => "$p[0] sur $p[1]", $pairs), $pairs);
    }

    #[DataProvider('pairs')]
    public function test_text_colors_are_readable(string $text, string $background): void
    {
        $a = $this->luminance($text);
        $b = $this->luminance($background);

        $this->assertGreaterThanOrEqual(4.5, (max($a, $b) + 0.05) / (min($a, $b) + 0.05));
    }

    private function luminance(string $name): float
    {
        $css = file_get_contents(__DIR__.'/../../resources/css/theme.css').'--color-white: #ffffff;';
        $this->assertSame(1, preg_match("/--color-$name: #([0-9a-f]{6});/", $css, $match));

        [$r, $g, $b] = array_map(function (string $hex) {
            $c = hexdec($hex) / 255;

            return $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
        }, str_split($match[1], 2));

        return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
    }
}
