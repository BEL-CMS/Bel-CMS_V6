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
use BelCMS\Core\Errors\ErrorPage;                     #
#######################################################
if (!defined('CHECK_INDEX')):
    header($_SERVER['SERVER_PROTOCOL'] . ' 403 Direct access forbidden');
    exit('<!doctype html><html><head><meta charset="utf-8"><title>BEL-CMS : Error 403 Forbidden</title><style>h1{margin: 20px auto;text-align:center;color: red;}p{text-align:center;font-weight:bold;</style></head><body><h1>HTTP Error 403 : Forbidden</h1><p>You don\'t permission to access / on this server.</p></body></html>');
endif;
#######################################################
class Modules
{
    var $vars = array();

    protected string $pageName;
    protected string $subPageName;
    protected int $id;

    public string $module;

    public function __construct ()
    {
        $this->pageName    = Routing::page();
        $this->subPageName = Routing::view();
        $this->id          = isset($_GET['id']) ? $_GET['id'] : 0 ;
        if (property_exists($this, 'models') && isset($this->models) && !empty($this->models)){
            self::loadModel($this->models);
        }
    }

    public function render (string $fileName)
    {
        extract($this->vars);
        // Démarre la mémoire tampon
        ob_start();
        $dirLoadHTML = ROOT.DS.'modules'.DS.ucfirst($this->pageName).DS.'Views'.DS.$fileName.'.php';
        if (is_file($dirLoadHTML)) {
            require $dirLoadHTML;
        } else {
			$error = new ErrorPage();
			$error->show(404, 'La page spécifiée est introuvable !');
			die();
        }
        // Met en le tampon dans une variable ($this->page);
        $module = ob_get_contents();
        // Verifie si le tampon est rempli, 
        // Détruit les données du tampon de sortie
        // et éteint la temporisation de sortie.
        if (ob_get_length() != 0) {
            ob_end_clean();
        }
        $this->module = $module;
    }
    #########################################
    # Assemble les variable passé par,
    # le controller en $this-set(array());
    #########################################
    public function set (array $d)
    {
        $this->vars = array_merge($this->vars,$d);
    }
    #########################################
    # Récupère les données passées par
    # un formulaire ou un lien.
    #########################################
    public function get ()
    {
        $request = $_SERVER['REQUEST_METHOD'] == 'POST' ? 'POST' : 'GET';
        if ($request == 'POST') {
            $return = $_POST;
        } else if ($request == 'GET') {
            $return = new Routing;
            $return = $return->link;
        }
        return $return;
    }
	#########################################
	# Redirect
	#########################################
	function redirect ($url = null, $time = null)
	{
		if ($url === true) {
			$url = $_SERVER['HTTP_REFERER'];
			header("refresh:$time;url='$url'");
		}

		$scriptName = str_replace('index.php', '', $_SERVER['SCRIPT_NAME']);

		$fullUrl = ($_SERVER['HTTP_HOST'].$scriptName);

		if (!strpos($_SERVER['HTTP_HOST'], $scriptName)) {
			$fullUrl = $_SERVER['HTTP_HOST'].$scriptName.$url;
		}

		if (!strpos($fullUrl, 'http://')) {
			if ($_SERVER['SERVER_PORT'] == 80) {
				$url = 'http://'.$fullUrl;
			} else if ($_SERVER['SERVER_PORT'] == 443) {
				$url = 'https://'.$fullUrl;
			} else {
				$url = 'http://'.$fullUrl;
			}
		}
		header("refresh:$time;url='$url'");
	}
	#########################################
	# Redirection direct
	#########################################
	function linkHeader ($url = null)
	{
		header("Content-disposition: attachment; filename=$url");
		header("Content-Type: application/force-download");
		readfile($url);
	}
    #########################################
    # inclus le models
    #########################################
    public function loadModel (string $name)
    {
        $dir = ROOT.DS.'modules'.DS.ucfirst($this->pageName).DS.'Models.php';

        if (is_file($dir)) {
            require_once $dir;
            $name = "Belcms\Modules\Models\\".$name;
            $this->models = new $name();
        } else {
            echo 'erreur models';
        }
    }
}