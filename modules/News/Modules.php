<?php
#######################################################
/**                                                   #
 * Bel-CMS [Content management system]                #
 * @version 6.0.0 [PHP8.5]                            #
 * @link https://bel-cms.dev                          #
 * @license MIT license                               #
 * @author as Stive - stive@determe.be                #
*/                                                    #
#######################################################
declare(strict_types=1);                              #
#######################################################
$data = [
    'name'    => 'News',
    'version' => '1.0.0',
    'author'  => 'Bel-CMS',
    'assets' => [
        'css' => true,
        'js'  => true,
    ],
    'plugins' => [
        'captcha'     => true,
        'fontawesome' => true,
        'datatables'  => false,
        'tinymce'     => false
    ]
];