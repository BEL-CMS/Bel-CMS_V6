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
if (!defined('CHECK_INDEX')):
	header($_SERVER['SERVER_PROTOCOL'] . ' 403 Direct access forbidden');
	exit('<!doctype html><html><head><meta charset="utf-8"><title>BEL-CMS : Error 403 Forbidden</title><style>h1{margin: 20px auto;text-align:center;color: red;}p{text-align:center;font-weight:bold;</style></head><body><h1>HTTP Error 403 : Forbidden</h1><p>You don\'t permission to access / on this server.</p></body></html>');
endif;

$config = require __DIR__ . '/database.php';

$DB_PREFIX = $config['prefix'] ?? '';

$tables = [
    'TABLE_CAPTCHA'           => $DB_PREFIX . 'captcha',
    'TABLE_BELCMS_SHIELD'     => $DB_PREFIX . 'captcha_shield',
    'TABLE_CONFIG'            => $DB_PREFIX . 'config',
    'TABLE_GROUPS'            => $DB_PREFIX . 'groups',
    'TABLE_CAPTCHA_LOGS'      => $DB_PREFIX . 'captcha_log',
    'TABLE_CAPTCHA_BLACKLIST' => $DB_PREFIX . 'captcha_blacklist',
    'TABLE_COLORS'            => $DB_PREFIX . 'colors',
    'TABLE_USERS_GAMES'       => $DB_PREFIX . 'users_games',
    'TABLE_USERS_GROUPS'      => $DB_PREFIX . 'users_groups',
    'TABLE_USERS_HARDWARE'    => $DB_PREFIX . 'users_hardware',
    'TABLE_USERS_PAGES'       => $DB_PREFIX . 'users_page',
    'TABLE_USERS'             => $DB_PREFIX . 'users',
    'TABLE_USERS_PROFILS'     => $DB_PREFIX . 'users_profils',
    'TABLE_USERS_SOCIAL'      => $DB_PREFIX . 'users_social',
    'TABLE_USERS_TMP'         => $DB_PREFIX . 'user_temp',
];

foreach ($tables as $name => $value) {
    if (!defined($name)) {
        define($name, $value);
    }
}

return $tables;