<?php

namespace App\Providers;

use Faker\Provider\Base;

class MarkdownProvider extends Base
{
    /**
     * Generate a fake markdown blog text.
     */
    public function markdown(): string
    {
        $sections = [];

        // Add introduction with multiple paragraphs
        $sections[] = $this->generator->paragraph(4);
        $sections[] = '';
        $sections[] = $this->generator->paragraph(3);
        $sections[] = '';

        // Add 4-6 main sections with multiple paragraphs each
        $numSections = $this->generator->numberBetween(4, 6);
        for ($i = 0; $i < $numSections; $i++) {
            $sections[] = '## ' . $this->generator->sentence();
            $sections[] = '';

            // Add 2-3 paragraphs per section
            $numParagraphs = $this->generator->numberBetween(2, 3);
            for ($p = 0; $p < $numParagraphs; $p++) {
                $sections[] = $this->generator->paragraph(4);
                $sections[] = '';
            }

            // Randomly add bullet points or numbered list
            if ($this->generator->boolean(50)) {
                $sections[] = '### Key Points:';
                $sections[] = '';
                $numPoints = $this->generator->numberBetween(3, 5);
                for ($j = 0; $j < $numPoints; $j++) {
                    $sections[] = '- ' . $this->generator->sentence();
                }
                $sections[] = '';
            }
        }

        // Add code/technical example section
        if ($this->generator->boolean(70)) {
            $sections[] = '## Code Example';
            $sections[] = '';
            $sections[] = $this->generator->paragraph(2);
            $sections[] = '';
            $sections[] = '```php';
            $sections[] = '// Example implementation';
            $numLines = $this->generator->numberBetween(5, 10);
            for ($i = 0; $i < $numLines; $i++) {
                $sections[] = '$' . $this->generator->word . ' = ' . $this->generator->word . '();';
            }
            $sections[] = '```';
            $sections[] = '';
            $sections[] = $this->generator->paragraph(2);
            $sections[] = '';
        }

        // Add tips or best practices section
        if ($this->generator->boolean(60)) {
            $sections[] = '## Best Practices';
            $sections[] = '';
            $numTips = $this->generator->numberBetween(3, 5);
            for ($i = 0; $i < $numTips; $i++) {
                $sections[] = '### ' . $this->generator->words(3, true);
                $sections[] = '';
                $sections[] = $this->generator->paragraph(2);
                $sections[] = '';
            }
        }

        // Add comparison or analysis table
        if ($this->generator->boolean(50)) {
            $sections[] = '## Comparison';
            $sections[] = '';
            $sections[] = '| Feature | Description | Benefits |';
            $sections[] = '|---------|-------------|----------|';
            $numRows = $this->generator->numberBetween(3, 5);
            for ($i = 0; $i < $numRows; $i++) {
                $sections[] = '| ' . $this->generator->word . ' | ' . $this->generator->sentence(6) . ' | ' . $this->generator->sentence(6) . ' |';
            }
            $sections[] = '';
        }

        // Add conclusion with multiple paragraphs
        $sections[] = '## Conclusion';
        $sections[] = '';
        $sections[] = $this->generator->paragraph(3);
        $sections[] = '';
        $sections[] = $this->generator->paragraph(3);
        $sections[] = '';

        // Add final thoughts or call-to-action
        $sections[] = '## Final Thoughts';
        $sections[] = '';
        $sections[] = $this->generator->paragraph(2);
        $sections[] = '';

        // Add related topics or references
        if ($this->generator->boolean(70)) {
            $sections[] = '## Related Topics';
            $sections[] = '';
            $numRelated = $this->generator->numberBetween(3, 5);
            for ($i = 0; $i < $numRelated; $i++) {
                $sections[] = '- ' . $this->generator->sentence();
            }
        }

        return implode("\n", $sections);
    }
}

