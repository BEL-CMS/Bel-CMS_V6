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
use BelCMS\ThemeManager\Core\ThemeCache;              #
use BelCMS\ThemeManager\Core\ThemeCompiler;           #
use BelCMS\ThemeManager\Core\ThemeManager;            #
use BelCMS\ThemeManager\Core\ThemeRepository;         #
#######################################################
if (!defined('CHECK_INDEX')):
	header($_SERVER['SERVER_PROTOCOL'] . ' 403 Direct access forbidden');
	exit('<!doctype html><html><head><meta charset="utf-8"><title>BEL-CMS : Error 403 Forbidden</title><style>h1{margin: 20px auto;text-align:center;color: red;}p{text-align:center;font-weight:bold;</style></head><body><h1>HTTP Error 403 : Forbidden</h1><p>You don\'t permission to access / on this server.</p></body></html>');
endif;
#######################################################
final class Templates
{
    #######################################################
    public  string $template;
    private string $module;
    #######################################################
    public function __construct(string $template)
    {
        $this->template = $template;
    }
    #######################################################
    public function setFile (string $name)
    {
        $this->template = $name;
    }
    #######################################################
    public function setModule (string $module)
    {
        $this->module = $module;
    }
    private function getFullWide () : bool
    {
        $page = strtolower(Routing::page());
        $subPage = strtolower(Routing::view());

        $explode = explode('|', $_SESSION['CONFIG']['TPL_FULL_WIDE']);

        if (in_array($subPage, $explode)) {
            return true;
        }

        if (in_array($page, $explode)) {
            return true;
        } else {
            return false;
        }

    }
    #######################################################
    private function getAssetsJs ()
    {
        $arrayPermissive = array();
        $return   = null;
        $chemin   = ROOT.DS.'modules';
		$elements = scandir($chemin);
        $page     = ucfirst(Routing::page());

        $files[] = '/assets/plugins/jquery-4.0.0.min.js';
        $files[] = '/assets/plugins/bootstrap/bootstrap.bundle.min.js';
        $files[] = '/assets/belcms.js';

 		foreach ($elements as $element) {
			if ($element !== '.' && $element !== '..' && is_dir($chemin . DIRECTORY_SEPARATOR . $element)) {
				$arrayPermissive[] = strtolower($element);
			}
		}

		if (!in_array($page, $arrayPermissive)) {
            if (is_file(ROOT.DS.'modules'.DS.$page.DS.'Modules.php')) {
                include ROOT.DS.'modules'.DS.$page.DS.'Modules.php';
                if ($data['assets']['js'] === true) {
                    if (is_file(ROOT.DS.'modules'.DS.$page.DS.'assets'.DS.'javascript.js')) {
                        $files[] = '/modules/'.$page.'/assets/javascript.js';
                    }
                }
            }
            if (isset($data['plugins']['captcha'])) {
                if ($data['plugins']['captcha'] === true) {
                    $files[] = '/assets/plugins/captcha.js';
                }
            }
            if (isset($data['plugins']['fontawesome'])) {
                if ($data['plugins']['fontawesome'] === true) {
                    $files[] = '/assets/plugins/fontawesome/all.min.js';
                }
            }
            if (isset($data['plugins']['datatables'])) {
                if ($data['plugins']['datatables'] === true) {
                    $files[] = '/assets/plugins/datatables/datatables.min.js';
                    $files[] = '/assets/plugins/datatables/dataTables.bootstrap5.min.js';
                }
            }
            if (isset($data['plugins']['tinymce'])) {
                if ($data['plugins']['tinymce'] === true) {
                    $files[] = '/assets/plugins/tinymce/tinymce.min.js';
                    $files[] = '/assets/plugins/tinymce/langs/fr_FR.js';
                    $files[] = '/assets/plugins/tinymce/run.js';
                }
            }
        }

        foreach ($files as $v) {
            $return .= '    <script type="text/javascript" src="'.$v.'"></script>'.PHP_EOL;
        }
        return $return;
    }
    #######################################################
    private function getAssetsCss ()
    {
        $arrayPermissive = array();
        $return   = null;
        $chemin   = ROOT.DS.'modules';
		$elements = scandir($chemin);
        $page     = ucfirst(Routing::page());

        $files[] = '/assets/belcms.css';
        $files[] = '/assets/plugins/bootstrap/bootstrap.min.css';

 		foreach ($elements as $element) {
			if ($element !== '.' && $element !== '..' && is_dir($chemin . DIRECTORY_SEPARATOR . $element)) {
				$arrayPermissive[] = strtolower($element);
			}
		}

		if (!in_array($page, $arrayPermissive)) {
			if (is_file(ROOT.DS.'modules'.DS.$page.DS.'Modules.php')) {
                include ROOT.DS.'modules'.DS.$page.DS.'Modules.php';
                if ($data['assets']['css'] === true) {
                    if (is_file(ROOT.DS.'modules'.DS.$page.DS.'assets'.DS.'styles.css')) {
                        $files[] = '/modules/'.$page.'/assets/styles.css';
                    }
                }
            }
            if (isset($data['plugins']['fontawesome'])) {
                if ($data['plugins']['fontawesome'] === true) {
                    $files[] = '/assets/plugins/fontawesome/all.min.css';
                }
            }
            if (isset($data['plugins']['datatables'])) {
                if ($data['plugins']['datatables'] === true) {
                    $files[] = '/assets/plugins/datatables/datatables.min.css';
                }
            }
            if (isset($data['plugins']['tinymce'])) {
                if ($data['plugins']['tinymce'] === true) {
                    $files[] = '/assets/plugins/tinymce/skins/lightgray/content.min.css';
                    $files[] = '/assets/plugins/tinymce/skins/lightgray/skin.min.css';
                }
            }
		}

        foreach ($files as $v) {
            $return .= '<link href="'.$v.'" rel="stylesheet" type="text/css" media="all">'.PHP_EOL;
        }
        return $return;
    }
    #######################################################
    public function run () : void
    {
        ob_start();
        $css      = self::getAssetsCss();
        $js       = self::getAssetsJs();
        $module   = $this->module;
        $fullWide = self::getFullWide();

        // ThemeManager : le cache disque et son URL publique sont configurables.
        // À définir dans la configuration du site si les chemins diffèrent.
        $themeCssUrl = null;
        if (class_exists(ThemeManager::class)) {
            try {
                $themeCacheDirectory = defined('THEME_CACHE_DIR')
                    ? THEME_CACHE_DIR
                    : ROOT . DS . 'cache' . DS . 'themes';

                $themeCacheUrl = defined('THEME_CACHE_URL')
                    ? THEME_CACHE_URL
                    : '/cache/themes';

                $themeManager = new ThemeManager(
                    new ThemeRepository(),
                    new ThemeCompiler(),
                    new ThemeCache($themeCacheDirectory)
                );

                $themeCssFile = $themeManager->compileActiveTheme();
                if ($themeCssFile !== null) {
                    $themeCssUrl = rtrim($themeCacheUrl, '/') . '/' . rawurlencode($themeCssFile);
                }
            } catch (\Throwable $exception) {
                // Le site reste affichable avec ses CSS habituelles si le thème
                // n'est pas encore installé ou si le cache n'est pas disponible.
                error_log('[Bel-CMS ThemeManager] ' . $exception->getMessage());
            }
        }

        require $this->template;
        $content = ob_get_contents();
        if (ob_get_length() != 0) {
            ob_end_clean();
        }
        echo $content;
    }
    #######################################################
}