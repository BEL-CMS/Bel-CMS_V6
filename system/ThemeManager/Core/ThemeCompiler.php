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

final class ThemeCompiler
{
    private const VARIABLES = [
        'primary'          => 'color',
        'secondary'        => 'color',
        'accent'           => 'color',
        'body-bg'          => 'color',
        'text-color'       => 'color',
        'border-color'     => 'color',
        'border-radius'    => 'length',
        'container-width'  => 'length',
        'font-family'      => 'font',
        'font-size'        => 'length',
        'text-card-header' => 'color',
        'color-one'        => 'color',
        'color-two'        => 'color',
        'color-three'      => 'color'
    ];

    private const COMPONENTS = [
        'body' => ['background-color' => 'color', 'color' => 'color', 'font-family' => 'font', 'font-size' => 'length'],
        'header' => ['background-color' => 'color', 'color' => 'color', 'height' => 'length'],
        'menu' => ['background-color' => 'color', 'color' => 'color', 'border-radius' => 'length'],
        'button-primary' => ['background-color' => 'color', 'color' => 'color', 'border-radius' => 'length', 'padding' => 'length'],
        'card' => ['background-color' => 'color', 'color' => 'color', 'border-color' => 'color', 'border-radius' => 'length', 'padding' => 'length'],
        'footer' => ['background-color' => 'color', 'color' => 'color', 'padding' => 'length'],
    ];

    private const SELECTORS = [
        'body' => 'body',
        'header' => '.site-header',
        'menu' => '.site-menu, .navbar',
        'button-primary' => '.btn-primary, .btn-choco',
        'card' => '.card, .content-card, .widget',
        'footer' => '.site-footer',
    ];

    public function __construct(private ?ThemeValidator $validator = null)
    {
        $this->validator ??= new ThemeValidator();
    }

    /** @param array<string,string> $variables @param array<string,array<string,string>> $rules */
    public function compile(array $variables, array $rules): string
    {
        $css = ":root {\n";
        foreach ($variables as $name => $value) {
            if (!isset(self::VARIABLES[$name]) || !is_string($value)) {
                continue;
            }
            if ($this->validator->isValid($value, self::VARIABLES[$name])) {
                $css .= '    --' . $name . ': ' . $value . ";\n";
            }
        }
        $css .= "}\n\n";

        foreach ($rules as $component => $properties) {
            if (!isset(self::COMPONENTS[$component]) || !is_array($properties)) {
                continue;
            }
            $declarations = [];
            foreach ($properties as $property => $value) {
                $type = self::COMPONENTS[$component][$property] ?? null;
                if ($type !== null && is_string($value) && $this->validator->isValid($value, $type)) {
                    $declarations[] = '    ' . $property . ': ' . $value . ';';
                }
            }
            if ($declarations !== []) {
                $css .= self::SELECTORS[$component] . " {\n" . implode("\n", $declarations) . "\n}\n\n";
            }
        }
        return $css;
    }
}
