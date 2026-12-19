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
namespace BelCMS\Core;                                #
#######################################################
use BelCMS\Core\Errors\ErrorPage;                     #
use BelCMS\Core\Templates;                            #
use BelCMS\Core\User;                                 #
use RuntimeException;                                 #
#######################################################
if (!defined('CHECK_INDEX')):
	header($_SERVER['SERVER_PROTOCOL'] . ' 403 Direct access forbidden');
	exit('<!doctype html><html><head><meta charset="utf-8"><title>BEL-CMS : Error 403 Forbidden</title><style>h1{margin: 20px auto;text-align:center;color: red;}p{text-align:center;font-weight:bold;</style></head><body><h1>HTTP Error 403 : Forbidden</h1><p>You don\'t permission to access / on this server.</p></body></html>');
endif;
#######################################################
final class BelCMS
{
	public string $template;
	public string $module = '';
	private string $page = '';

	public function __construct()
	{
		self::getConfig ();
		self::getLangs ();
	}

	private function getConfig ()
	{
		$config = new ConfigCMS();
		$_SESSION['CONFIG'] = $config->loadConfig();
		new User();
		$groups = new Groups;
		$_SESSION['GROUPS'] = $groups->loadGroups();
	}

	public function run ()
	{
		echo self::templates();
	}

	public function runEcho ()
	{
		echo self::GettModule();
	}

	private function templates () : string
	{
		ob_start();

		$ConfigTpl  = $_SESSION['CONFIG']['TEMPLATE'];
		$file       = ROOT.DS.'themes'.DS.'default'.DS.'template.php';
		$fileCustom = ROOT.DS.'themes'.DS.$ConfigTpl.DS.'template.php';

		if (is_file($fileCustom)) {
			new Templates($fileCustom);
		} else if ($ConfigTpl === null and !is_file($file)){
			$error = new ErrorPage();
			$error->show(503, 'Template');
		} else {
			$theme = new Templates($file);
			$theme->setFile($file);
			$theme->setModule(self::GettModule());
			$theme->run();
		}

		$template = ob_get_contents();

        if (ob_get_length() != 0) {
            ob_end_clean();
        }
		return $template;
	}

	private function GettModule ()
	{
		ob_start();
		$arrayPermissive = array();
		$link     = Routing::link();
		$page     = ucfirst(Routing::page());
		$view     = Routing::view();
		$chemin   = ROOT.DS.'modules';
		$elements = scandir($chemin);

		foreach ($elements as $element) {
			if ($element !== '.' && $element !== '..' && is_dir($chemin . DIRECTORY_SEPARATOR . $element)) {
				$arrayPermissive[] = strtolower($element);
			}
		}

		if (!in_array(strtolower($page), $arrayPermissive)) {
			$error = new ErrorPage();
			$error->show(404, 'Le module spécifié est introuvable !');
			die();
		}

		$dir = ROOT.DS.'modules'.DS.ucfirst($page). DS. 'Controller.php';

		if (file_exists($dir)) {
			require $dir;
		} else {
			$error = new ErrorPage();
			$error->show(404, 'Fichier manquant');
			die();
		}

		$controller = "BelCMS\\modules\\Controller\\$page";

		if (!class_exists($controller)) {
			$error = new ErrorPage();
			$error->show(404, 'Class no exists');
			die();
		}

		$newPage = new $controller;

		if (!method_exists($newPage, $view)) {
			$error = new ErrorPage();
			$error->show(404, 'Impossible de localiser la page recherchée.');
			die();
		}

		call_user_func_array([$newPage, $view], Routing::link());

		if (empty($newPage->module)) {
			$page = ob_get_contents();
			if (ob_get_length() != 0) {
				ob_end_clean();
			}
			return $page;
		} else {
			return $newPage->module ?? '';
		}
	}

	private function getLangs ()
	{
		$arrayPermissive = array();
		$page     = ucfirst(Routing::page());
		$chemin   = ROOT.DS.'modules';
		$elements = scandir($chemin);

		$defaultLangs = ROOT.DS.'langs'.DS.'lang.fr.php';
		include $defaultLangs;

		foreach ($elements as $element) {
			if ($element !== '.' && $element !== '..' && is_dir($chemin . DIRECTORY_SEPARATOR . $element)) {
				$arrayPermissive[] = $element;
			}
		}

		if (in_array($page, $arrayPermissive)) {
			$langsModule = ROOT.DS.'langs'.DS.'lang.'.strtolower($page).'.php';
			if (is_file($langsModule)) {
				include $langsModule;
			}
		}
	}
}