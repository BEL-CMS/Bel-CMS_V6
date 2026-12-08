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
error_reporting(E_ALL);                               #
ini_set('display_errors', '1');                       #
ini_set('display_startup_errors', '1');               #
#######################################################
# Demarre une $_SESSION                               #
#######################################################
if (session_status() === PHP_SESSION_NONE) {          #
	session_start([                                   #
		'cookie_httponly' => true,                    #
		'cookie_secure'   => true,                    #
		'cookie_samesite' => 'Strict'                 #
	]);                                               #
}                                                     #
#######################################################
define('CHECK_INDEX', true);                          #
define('VERSION_CMS', '6.0.0');                       #
define('DS', DIRECTORY_SEPARATOR);                    #
define('ROOT', __DIR__);  
#######################################################
# TimeZone et charset                                 #
#######################################################
ini_set('default_charset', 'utf-8');                  #
date_default_timezone_set('Europe/Brussels');         #
#######################################################
# Install                                             #
#######################################################
if (is_file(__DIR__.'/INSTALL/index.php')) {          #
	header('Location: /INSTALL/index.php');           #
	die();                                            #
}                                                     #
#######################################################
#                Autoloader                           #
#######################################################
require_once __DIR__ . '/system/debug.php';           #
require_once __DIR__ . '/system/helpers.php';         #
require_once __DIR__ . '/system/common.php';          #
require_once __DIR__ . '/system/Autoloader.php';      #
#######################################################
#                Autoloader                           #
#######################################################
BelCMS\Autoloader::register();                        #
#######################################################
$BelCMS = new BelCMS\Core\BelCMS();                   #
if (isset($_GET['echo'])) {                           #
	$BelCMS->runEcho();                               #
} else {                                              #
	$BelCMS->run();                                   #
}                                                     #
#######################################################