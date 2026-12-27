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
function rand_passwd( $length = 8, $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_-=+;:,.?') {
    return substr( str_shuffle( $chars ), 0, $length );
}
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
                    <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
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
                    <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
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
            <form>
                <div class="mb-3">
                    <label for="password" class="form-label">Mot de passe actuel</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Mot de passe actuel">
                </div>
                <div class="mb-3">
                    <label for="new_password" class="form-label">Nouveau mot de passe</label>
                    <input type="text" class="form-control" id="new_password" name="new_password" value="<?= rand_passwd(); ?>">
                </div>
                <div class="mb-3">
                    <label for="confirm_password" class="form-label">Confirmer le nouveau mot de passe</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Confirmer le nouveau mot de passe">
                </div>
                <button type="submit" class="btn btn-primary">Modifier le mot de passe</button>
            </form>
        </div>
    </div>
</section>