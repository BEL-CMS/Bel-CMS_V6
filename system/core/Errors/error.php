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
if (!defined('CHECK_INDEX')):
    header($_SERVER['SERVER_PROTOCOL'] . ' 403 Direct access forbidden');
    exit('<!doctype html><html><head><meta charset="utf-8"><title>BEL-CMS : Error 403 Forbidden</title><style>h1{margin: 20px auto;text-align:center;color: red;}p{text-align:center;font-weight:bold;</style></head><body><h1>HTTP Error 403 : Forbidden</h1><p>You don\'t permission to access / on this server.</p></body></html>');
endif;
#######################################################
$errorCode    = (int) ($code ?? 500);
$errorTitle   = (string) ($title ?? 'Erreur');
$errorMessage = (string) ($message ?? 'Une erreur est survenue.');
$codeTitle    = (string) ($codeTitle ?? 'Une erreur est survenue');
$backUrl      = (string) ($backUrl ?? '/');
$backLabel    = (string) ($backLabel ?? 'Retour');
switch ($errorCode) {
    case '100':
        $message = 'Défaillance du CMS';
    break;

    case '400':
        $message = 'Requête invalide';
    break;

    case '403':
        $message = 'Accès refusé';
    break;

    case '404':
        $message = 'Page introuvable';
    break;

    case '405':
        $message = 'Méthode non autorisée';
    break;

    case '419':
        $message = 'Session expirée';
    break;

    case '429':
        $message = 'Trop de requêtes';
    break;

    case '500':
        $message = 'Erreur serveur';
    break;
    
    case '503':
        $message = 'Service indisponible';
    break;

    default:
        $message = 'Page introuvable';
    break;
}
#######################################################
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($errorCode . ' - ' . $errorTitle, ENT_QUOTES, 'UTF-8') ?> - Bel-CMS</title>
    <style>
        *{margin:0;padding:0;box-sizing:border-box}body{min-height:100vh;display:flex;align-items:center;justify-content:center;font-family:Arial,sans-serif;background:linear-gradient(135deg,#1c100b,#382116,#57351f);color:#f5e6d3;overflow:hidden}.error-container{text-align:center;padding:40px 20px;max-width:650px;width:100%}.error-code{font-size:clamp(120px, 25vw, 220px);font-weight:900;line-height:1;letter-spacing:-10px;background:linear-gradient(180deg,#e8c29c,#a66a3f,#63391f);-webkit-background-clip:text;-webkit-text-fill-color:transparent;filter:drop-shadow(0 10px 15px #0008)}.error-title{font-size:30px;margin:25px 0 15px;color:#f3dcc4}.error-description{font-size:16px;line-height:1.7;color:#c6a58a;margin-bottom:35px}.error-button{display:inline-block;padding:14px 32px;background:linear-gradient(135deg,#a66a3f,#70452d);color:#fff;text-decoration:none;border-radius:8px;font-weight:700;transition:.3s;box-shadow:0 5px 20px #0004}.error-button:hover{background:#c58a5b;transform:translateY(-4px);box-shadow:0 8px 25px #0006}.error-footer{margin-top:55px;font-size:12px;letter-spacing:3px;color:#94745b}.decoration{position:absolute;width:300px;height:300px;border:1px solid #b17b5030;border-radius:50%;z-index:-1}.decoration.one{top:-150px;left:-100px}.decoration.two{bottom:-180px;right:-100px;width:450px;height:450px}@media (max-width:480px){.error-title{font-size:23px}.error-description{font-size:14px}}
    </style>
</head>
<body>
    <div class="decoration one"></div>
    <div class="decoration two"></div>
    <main class="error-container">
        <div class="error-code"> <?= htmlspecialchars((string) $errorCode, ENT_QUOTES, 'UTF-8') ?></div>
        <h1 class="error-title">
            <?= htmlspecialchars($errorTitle, ENT_QUOTES, 'UTF-8') ?>
        </h1>
        <p class="error-description">
            <?= nl2br(htmlspecialchars($message,ENT_QUOTES,'UTF-8')); ?>
        </p>
        <a href="<?= htmlspecialchars($backUrl, ENT_QUOTES, 'UTF-8') ?>" class="error-button"> <i class="fa-solid fa-arrow-left"></i> <?= htmlspecialchars($backLabel, ENT_QUOTES, 'UTF-8') ?></a>
        <div class="error-footer">
            ERROR  <?= htmlspecialchars((string) $errorCode, ENT_QUOTES, 'UTF-8') ?> &bull; PAGE NOT FOUND
        </div>
    </main>
</body>
</html>