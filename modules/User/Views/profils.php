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
require 'country.php';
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
                                <li><a href="/user/logout"><i class="fa-solid fa-table-cells-row-unlock"></i>&ensp;Déconnexion</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-9 bg-cpolor-one p-4">
            <h5>À propos de votre profil</h5>
            <form class="row" id="belcms_section_user_form" method="post" action="/user/updateProfil">
                <div class="col-6">
                    <div class="form-floating mb-3">
                        <input type="text" name="username" class="form-control" id="floatingInputUsername" value="<?= htmlspecialchars((string) $user->user->username,ENT_QUOTES,'UTF-8'); ?>" required>
                        <label for="floatingInputUsername">Il s'agit de votre nom utilisateur</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="date" name="birthday" class="form-control" id="floatingInputBrithday" value="<?= $user->profils->birthday; ?>">
                        <label for="floatingInputBrithday">La date à laquelle vous êtes né</label>
                    </div>
                    <div class="form-floating mb-3">
                        <input type="url" name="websites" pattern="https://.*" class="form-control" id="floatingInputhttps" value=<?= htmlspecialchars((string) $user->profils->websites,ENT_QUOTES,'UTF-8') ?? 'https://www.bel-cms.dev'; ?>>
                        <label for="floatingInputhttps">Lien vers votre site web</label>
                    </div>
                </div>
                 <div class="col-6">
                    <div class="form-floating mb-3">
                        <input type="email" class="form-control" id="floatingInputEmail" value="<?= htmlspecialchars((string) $user->user->email,ENT_QUOTES,'UTF-8'); ?>" required>
                        <label for="floatingInputEmail">Il s'agit de votre e-mail de connexion <i style="color: red;">* jamais divulgué</i></label>
                    </div>
                    <div class="input-group">
                        <div class="form-floating mb-3">
                            <select class="form-select" name="country">
                                <option selected value="<?= htmlspecialchars($user->profils->country); ?>"><?= $user->profils->country; ?></option>
                            <?php
                            foreach (contryList() as $key => $country):
                                echo '<option value="'.htmlspecialchars($country).'">'.$country.'</option>';
                            endforeach;
                            ?>
                            </select>
                            <label>Où est-ce que vous résidez? <i style="color: red;">Pays</i></label>
                        </div>
                    </div>
                    <div class="input-group">
                        <div class="form-floating mb-3">
                            <select name="gender" class="form-select" id="input_inputgenre">
                                <option value="<?= htmlspecialchars($user->profils->gender); ?>"><?= htmlspecialchars($user->profils->gender); ?></option>
                                <option value="male">Homme</option>
                                <option value="female">Femme</option>
                                <option value="nospec">Non spécifié</option>
                            </select>
                            <label for="input_inputgenre">Quel est votre genre masculin ou féminin?</label>
                        </div>
                    </div>
                 </div>
                 <div class="col-12">
                    <h5>Signature : </h5>
                    <textarea name="infos_text" rows="6"><?= $user->profils->infos_text; ?></textarea>
                 </div>
                <div class="col-12">
                    <button class="btn btn-primary mt-2" type="submit">Sauvegarder</button>
                </div>
            </form>
        </div>
    </div>
</section>