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

final class ThemeValidator
{
    public function isValid(string $value, string $type): bool
    {
        return match ($type) {
            'color' => (bool) preg_match('/^(#[a-fA-F0-9]{3,8}|rgba?\([0-9., %]+\))$/', $value),
            'length' => (bool) preg_match('/^-?(?:0|[0-9]+(?:\.[0-9]+)?)(?:px|rem|em|%|vh|vw)?$/', $value),
            'font' => (bool) preg_match('/^[a-zA-Z0-9 ,\'"-]{1,100}$/', $value),
            default => false,
        };
    }

    public function assertName(string $name): void
    {
        if (!preg_match('/^[a-z][a-z0-9-]{0,99}$/', $name)) {
            throw new \InvalidArgumentException('Nom de variable ou composant invalide.');
        }
    }
}
