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
    var $models;

    protected string $pageName;
    protected string $subPageName;
    protected int $id;

    public string $module;

    public function __construct ()
    {
        $this->pageName    = Routing::page();
        $this->subPageName = Routing::view();
        $this->id          = isset($_GET['id']) ? $_GET['id'] : 0 ;
        if (property_exists($this, 'models') && isset($this->models) && !empty($this->models)) {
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
        // Met en le tampon dans une variable ($this->module);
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
            $error_name   = constant('FILE_NO_FOUND_MODELS');
            $error_text   = constant('FILE').' : <br>'.$dir.' '.constant('NOT_FOUND');
            echo $error_text;
            return false;
        }
    }
    #########################################
    # Nombre total d'éléments
    #########################################
    public static function paginationCount(string $table, array|false $where = false): int
    {
        $sql = new BDD();
        $sql->table($table);

        if ($where !== false) {
            $sql->where($where);
        }

        $sql->count();

        return (int) $sql->data;
    }
    #########################################
    # Pagination Bootstrap 5
    #########################################
    public static function pagination(int $nbpp = 5, ?string $page = null, ?string $table = null, array|false $where = false, string|bool $custom = false): string 
    {
        /* Vérifications */
        if ($table === null || $table === '') {
            return '';
        }
        $nbpp = $nbpp > 0 ? $nbpp : 5;
        /* Nombre total d'éléments */
        $total = self::paginationCount($table, $where);
        if ($total <= 0) {
            return '';
        }
        /* Calcul des pages */
        $lastPage   = (int) ceil($total / $nbpp);
        $currentPage = max(1, (int) Routing::RequestPages());

        /* Empêche d'aller au-delà de la dernière page */
        if ($currentPage > $lastPage) {
            $currentPage = $lastPage;
        }

        /* Une seule page : aucune pagination nécessaire */
        if ($lastPage <= 1) {
            return '';
        }

        /* URL de base */
        $baseUrl = $page ?? '';
        /*
        * Conservation des paramètres GET existants,
        * sauf le paramètre page qui sera remplacé.
        */
        $queryParams = $_GET;
        unset($queryParams['page']);

        /* Création d'une URL de pagination */
        $createUrl = static function (int $pageNumber) use ($baseUrl, $queryParams): string 
        {
            $params = array_merge(
                $queryParams,
                ['page' => $pageNumber]
            );

            $separator = str_contains($baseUrl, '?') ? '&' : '?';

            return htmlspecialchars(
                $baseUrl . $separator . http_build_query($params),
                ENT_QUOTES,
                'UTF-8'
            );
        };

        /* Création d'un bouton normal */
        $createPageItem = static function (int $pageNumber, string $content, bool $active = false, bool $disabled = false, ?string $label = null) use ($createUrl): string 
        {
            $classes = ['page-item'];

            if ($active) {
                $classes[] = 'active';
            }
            if ($disabled) {
                $classes[] = 'disabled';
            }
            $ariaCurrent = $active
                ? ' aria-current="page"'
                : '';
            $ariaLabel = $label !== null
                ? ' aria-label="' . htmlspecialchars(
                    $label,
                    ENT_QUOTES,
                    'UTF-8'
                ) . '"'
                : '';
            if ($active || $disabled) {
                return sprintf(
                    '<li class="%s"%s>
                        <span class="page-link"%s>%s</span>
                    </li>',
                    implode(' ', $classes),
                    $ariaCurrent,
                    $ariaLabel,
                    $content
                );
            }
            return sprintf(
                '<li class="%s">
                    <a class="page-link" href="%s"%s>%s</a>
                </li>',
                implode(' ', $classes),
                $createUrl($pageNumber),
                $ariaLabel,
                $content
            );
        };

        /* Création des numéros à afficher */
        $visiblePages = [];

        for ($number = 1; $number <= $lastPage; $number++) {
            $isFirstPages = $number <= 2;
            $isLastPages  = $number >= $lastPage - 1;
            $isNearCurrent = abs($number - $currentPage) <= 1;

            if ($isFirstPages || $isLastPages || $isNearCurrent) {
                $visiblePages[] = $number;
            }
        }
        /* Construction HTML*/
        if ($custom === false) {
            $html = '<div class=""container><div class="row"><nav id="belcms_pagination" aria-label="Navigation des pages">';
            $html .= '<ul class="pagination justify-content-center flex-wrap">';
            /* Première page */
            $html .= $createPageItem(
                1,
                '<i class="fa-solid fa-angles-left"></i>',
                false,
                $currentPage === 1,
                'Première page'
            );
            /* Page précédente */
            $html .= $createPageItem(
                max(1, $currentPage - 1),
                '<i class="fa-solid fa-angle-left"></i>',
                false,
                $currentPage === 1,
                'Page précédente'
            );
            /* Pages numérotées et séparateurs */
            $previousPage = null;

            foreach ($visiblePages as $pageNumber) {
                /*
                * Ajout des points de suspension
                */
                if (
                    $previousPage !== null
                    && $pageNumber > $previousPage + 1
                ) {
                    $html .= '
                        <li class="page-item disabled">
                            <span class="page-link">…</span>
                        </li>
                    ';
                }

                $html .= $createPageItem(
                    $pageNumber,
                    (string) $pageNumber,
                    $pageNumber === $currentPage
                );

                $previousPage = $pageNumber;
            }

            /* Page suivante */
            $html .= $createPageItem(
                min($lastPage, $currentPage + 1),
                '<i class="fa-solid fa-angle-right"></i>',
                false,
                $currentPage === $lastPage,
                'Page suivante'
            );

            /* Dernière page */
            $html .= $createPageItem(
                $lastPage,
                '<i class="fa-solid fa-angles-right"></i>',
                false,
                $currentPage === $lastPage,
                'Dernière page'
            );

            $html .= '</ul>';
            $html .= '</nav></div></div>';
        } else {
            $html = $custom;
        }

        return $html;
    }
}