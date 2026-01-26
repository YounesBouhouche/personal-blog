<?php

namespace App\Providers;

use Faker\Provider\Base;

class ImageProvider extends Base
{
    /**
     * Generate a fake image URL using dummyimage.com
     *
     * @param int $width
     * @param int $height
     * @param string $category
     * @param string $textColor
     * @param string $backgroundColor
     * @return string
     */
    public function newImageUrl(
        int $width = 640,
        int $height = 480,
        string $category = '',
        string $textColor = '000000',
        string $backgroundColor = 'cccccc'
    ): string {
        $url = "https://dummyimage.com/{$width}x{$height}/{$backgroundColor}/{$textColor}";

        if ($category) {
            $url .= "?text=" . urlencode($category);
        }

        return $url;
    }

    /**
     * Generate a fake image URL for a specific category
     *
     * @param int $width
     * @param int $height
     * @param string $category
     * @return string
     */
    public function categoryImage(int $width = 640, int $height = 480, string $category = 'posts'): string
    {
        // Generate random colors based on category
        $colors = $this->getCategoryColors($category);

        return $this->newImageUrl(
            $width,
            $height,
            ucfirst($category),
            $colors['text'],
            $colors['background']
        );
    }

    /**
     * Get color scheme based on category
     *
     * @param string $category
     * @return array
     */
    private function getCategoryColors(string $category): array
    {
        $colorSchemes = [
            'posts' => ['background' => '3498db', 'text' => 'ffffff'],
            'technology' => ['background' => '2c3e50', 'text' => 'ecf0f1'],
            'lifestyle' => ['background' => 'e74c3c', 'text' => 'ffffff'],
            'business' => ['background' => '27ae60', 'text' => 'ffffff'],
            'travel' => ['background' => 'f39c12', 'text' => 'ffffff'],
            'food' => ['background' => 'c0392b', 'text' => 'ffffff'],
            'design' => ['background' => '9b59b6', 'text' => 'ffffff'],
            'health' => ['background' => '16a085', 'text' => 'ffffff'],
        ];

        if (isset($colorSchemes[$category])) {
            return $colorSchemes[$category];
        }

        // Return random color scheme if category doesn't match
        return $colorSchemes[array_rand($colorSchemes)];
    }
}

