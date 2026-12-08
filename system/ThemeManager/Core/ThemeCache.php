<?php
/**
 * Bel-CMS [Content management system]
 * @version 6.0.0 [PHP8.5]
 * @link https://bel-cms.dev
 * @license MIT license
 * @author as Stive - stive@determe.be
*/
#######################################################
declare(strict_types=1);                              #
#######################################################

namespace BelCMS\ThemeManager\Core;

use RuntimeException;

final class ThemeCache
{
    public function __construct(private string $cacheDirectory)
    {
    }

    /** Returns the generated CSS filename, not an absolute path. */
    public function generate(int $themeId, string $css): string
    {
        if ($themeId < 1) {
            throw new \InvalidArgumentException('Identifiant de thème invalide.');
        }
        if (!is_dir($this->cacheDirectory) && !mkdir($this->cacheDirectory, 0750, true) && !is_dir($this->cacheDirectory)) {
            throw new RuntimeException('Impossible de créer le répertoire de cache CSS.');
        }
        $filename = sprintf('theme-%d-%s.css', $themeId, hash('sha256', $css));
        $path = rtrim($this->cacheDirectory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $filename;
        if (!is_file($path) && file_put_contents($path, $css, LOCK_EX) === false) {
            throw new RuntimeException('Impossible d’écrire le fichier CSS généré.');
        }
        return $filename;
    }

    public function deleteThemeCache(int $themeId): void
    {
        foreach (glob(rtrim($this->cacheDirectory, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'theme-' . $themeId . '-*.css') ?: [] as $file) {
            if (is_file($file)) {
                @unlink($file);
            }
        }
    }
}
