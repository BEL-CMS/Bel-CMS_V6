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
namespace BelCMS\Core\Errors;                         #
#######################################################
final class ErrorPage
{
    public function show(
        int $code,
        string $title,
        string $backUrl = '/',
        string $backLabel = 'Retour'
    ): never {
        http_response_code($code);

        $codeTitles = [
            100 => 'Défaillance du CMS',
            400 => 'Requête invalide',
            403 => 'Accès refusé',
            404 => 'Page introuvable',
            405 => 'Méthode non autorisée',
            419 => 'Session expirée',
            429 => 'Trop de requêtes',
            500 => 'Erreur serveur',
            503 => 'Service indisponible',
        ];

        $codeTitle = $codeTitles[$code] ?? 'Une erreur est survenue';

        $view = __DIR__ . DIRECTORY_SEPARATOR . 'error.php';

        if (!is_file($view)) {
            exit('ERROR File');
        }

        require $view;

        exit;
    }
}