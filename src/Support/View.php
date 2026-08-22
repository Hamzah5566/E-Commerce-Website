<?php

declare(strict_types=1);

namespace SellitZA\Support;

/**
 * Minimal template renderer.
 *
 * Wraps a page template in the shared layout so that the header and footer
 * markup exists in one place rather than being pasted into every page.
 */
final class View
{
    /**
     * @param string               $template page template name, without extension
     * @param array<string, mixed> $data     variables made available to the template
     */
    public static function render(string $template, array $data = []): void
    {
        $templateDir = dirname(__DIR__, 2) . '/templates';
        $pageFile    = $templateDir . '/pages/' . $template . '.php';

        if (!is_file($pageFile)) {
            throw new \RuntimeException("Unknown template: {$template}");
        }

        extract($data, EXTR_SKIP);

        $title = $data['title'] ?? 'SellitZA';

        require $templateDir . '/layout/header.php';
        require $pageFile;
        require $templateDir . '/layout/footer.php';
    }
}
