<?php

namespace Tests\Unit;

use App\Support\Images\ImageOptimizer;
use PHPUnit\Framework\TestCase;

class ImageOptimizerTest extends TestCase
{
    public function test_auto_orient_rotates_exif_photo(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'exif').'.jpg';
        copy(__DIR__.'/../Fixtures/exif-orientation-6.jpg', $path);

        $this->assertTrue(ImageOptimizer::autoOrient($path));

        $size = getimagesize($path);
        $this->assertSame(40, $size[0]);
        $this->assertSame(80, $size[1]);

        @unlink($path);
    }

    public function test_exif_orientation_transforms_dimensions(): void
    {
        if (! function_exists('imagecreatetruecolor')) {
            $this->markTestSkipped('Ekstensi GD tidak tersedia.');
        }

        $expected = [
            1 => [4, 2],
            2 => [4, 2],
            3 => [4, 2],
            4 => [4, 2],
            5 => [2, 4],
            6 => [2, 4],
            7 => [2, 4],
            8 => [2, 4],
        ];

        foreach ($expected as $orientation => [$width, $height]) {
            $image = imagecreatetruecolor(4, 2);
            $oriented = ImageOptimizer::applyOrientation($image, $orientation);

            $this->assertSame($width, imagesx($oriented), "Lebar orientation {$orientation}");
            $this->assertSame($height, imagesy($oriented), "Tinggi orientation {$orientation}");

            imagedestroy($oriented);
        }
    }
}
