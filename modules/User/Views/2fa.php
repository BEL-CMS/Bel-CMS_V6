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
use BelCMS\Core\Security\QRCode\QRCode;
use BelCMS\Core\Security\QRCode\ErrorCorrectionLevel;
use BelCMS\Core\Security\TOTP\ProvisioningUri;
use BelCMS\Core\Security\TOTP\TOTP;
if (
    empty($_SESSION['TOTP_PENDING_SECRET'])
    || !is_string($_SESSION['TOTP_PENDING_SECRET'])
) {
    $_SESSION['TOTP_PENDING_SECRET'] = TOTP::generateSecret();
}
/*
$uri = ProvisioningUri::create(
    secret: $_SESSION['TOTP_PENDING_SECRET'],
    account: $_SESSION['USER']->user->username,
    issuer: $_SESSION['CONFIG']['CMS_NAME']
);
*/
?>
<section id="belcms_section_user">
    <div class="row">
        <div class="col-3">
            <div class="accordion accordion-flush" id="accordionFlushExample">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                        <i class="fa-solid fa-user-gear"></i> Mon profil
                    </button>
                    </h2>
                    <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#flush-collapseOne">
                        <div class="accordion-body">
                            <ul>
                                <li><a href="/user"><i class="fa-solid fa-house-laptop"></i> Accueil</a></li>
                                <li><a href="/user/profils"><i class="fa-regular fa-chart-bar"></i> Profile Info</a></li>
                                <li><a href="/user/social"><i class="fa-brands fa-kakao-talk"></i> Réseaux sociaux</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                        <i class="fa-solid fa-user-pen"></i> Compte
                    </button>
                    </h2>
                    <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#flush-collapseTwo">
                        <div class="accordion-body">
                            <ul>
                                <li><a href="/user/avatar"><i class="fa-solid fa-image-portrait"></i> Avatar</a></li>
                                <li><a href="/user/material"><i class="fa-solid fa-computer"></i> Matériel</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                       <i class="fa-solid fa-user-gear"></i> Options & sécurité
                    </button>
                    </h2>
                    <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#collapseThree">
                        <div class="accordion-body">
                            <ul>
                                <li><a href="/user/password"><i class="fa-solid fa-key"></i>&ensp;Mot de passe</a></li>
                                <li><a href="/user/otp"><i class="fa-solid fa-user-secret"></i>&ensp;2FA</a></li>
                                <li><a href="/user/avatar"><i class="fa-solid fa-list"></i>&ensp;Session</a></li>
                                <li><a href="/user/logout"><i class="fa-solid fa-table-cells-row-unlock"></i>&ensp;Déconnexion</a>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-9 bg-cpolor-one p-4">

            <table id="belcms_section_user_table">
                <tr>
                    <td style="width: 100%;">Votre double authentification est déjà en place.</td>
                </tr>
                <tr>
                    <td>Supprimer le double authentification </td>
                    <td><a href="/User/unlockTOTP/">Désactiver</a></td>
                </tr>
                <tr>
                    <td>Il vous reste <?= $countSerial; ?> codes de récupération.</td>
                    <td><a href="/User/renewstotp/">Actualisé (nouveau)</a></td>
                </tr>
            </table>
            <?php
            if ($_SESSION['USER']->user->serial_secure == 1):
            echo \BelCMS\Core\Security\QRCode\QRCode::make($url)->svg();
            ?>
            <form action="/user/verifdouble2fa" method="post">
                <div class="form-group">
                    <div class="input-group">
                        <input type="text" name="two_factor_serial" class="form-control" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" minlength="6" required placeholder="Code à 6 chiffres">
                    </div>
                    <div class="input-group">
                        <input type="submit" class="btn btn-success mt-3" value="Valider">
                    </div>
                </div>
            </form>
            <?php
            endif;
            ?>
        </div>
    </div>
    </div>
</section>