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

final class ThemeManager
{
    public function __construct(
        private ThemeRepository $repository,
        private ThemeCompiler $compiler,
        private ThemeCache $cache
    ) {
    }

    public function createTheme(
        string $name,
        string $slug,
        ?string $description = null
    ): int {
        return $this->repository->createTheme($name, $slug, $description);
    }

    public function duplicateTheme(
        int $sourceId,
        string $newName,
        string $newSlug,
        ?string $newDescription = null
    ): int {
        return $this->repository->duplicateTheme(
            $sourceId,
            $newName,
            $newSlug,
            $newDescription
        );
    }

    public function deleteTheme(int $themeId): void
    {
        $this->repository->deleteTheme($themeId);
    }

    public function compileTheme(int $themeId): string
    {
        $theme = $this->repository->getTheme($themeId);
        if ($theme === null) throw new \RuntimeException('Thème introuvable.');
        $css = $this->compiler->compile(
            $this->repository->getVariables($themeId),
            $this->repository->getRules($themeId)
        );
        return $this->cache->generate($themeId, $css);
    }

    /**
     * Compile the requested theme, then activate it transactionally.
     * The generated CSS filename can be used by the public layout.
     */
    public function activateTheme(int $themeId): string
    {
        $filename = $this->compileTheme($themeId);
        $this->repository->activateTheme($themeId);

        return $filename;
    }

    /**
     * Return all data needed by the public layout for the active theme.
     *
     * Shape:
     * [
     *     'theme' => [...],
     *     'variables' => ['primary' => '#...', ...],
     *     'components' => ['card' => ['padding' => '20px', ...], ...],
     * ]
     */
    public function getActiveThemeData(): ?array
    {
        $theme = $this->repository->getActiveTheme();

        if ($theme === null) {
            return null;
        }

        $themeId = (int) $theme['id'];

        // ThemeRepository already returns associative maps:
        // ['primary' => '#...', ...] and ['card' => ['padding' => '20px']].
        $variables = $this->repository->getVariables($themeId);
        $components = $this->repository->getRules($themeId);

        return [
            'theme' => $theme,
            'variables' => $variables,
            'components' => $components,
        ];
    }

    public function compileActiveTheme(): ?string
    {
        $theme = $this->repository->getActiveTheme();
        return $theme === null ? null : $this->compileTheme((int) $theme['id']);
    }
}
