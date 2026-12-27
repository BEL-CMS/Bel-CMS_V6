 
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
            <h5>Édition des liens social</h5>
            <form action="/user/submitsocial" method="post">
                <div class="card-body">
                    <div class="input-group mb-2">
                        <div class="form-floating">
                            <input name="facebook" type="text" placeholder="Entrer votre Facebook" value="" pattern="^[a-z\d\.]{5,}$" class="form-control">
                            <label><i class="fa-brands fa-facebook"></i> Facebook</label>
                        </div>
                    </div>
                    <div class="input-group mb-2">
                        <div class="form-floating">
                            <input name="x_twitter" type="text" placeholder="Entrer votre (X) Twitter" value="" pattern="^[A-Za-z0-9_]{1,15}$" class="form-control">
                            <label><i class="fa-brands fa-x-twitter"></i> Twitter</label>
                        </div>
                    </div>
                    <div class="input-group mb-2">
                        <div class="form-floating">
                            <input name="discord" type="text" placeholder="Entrer votre Discord" value="" class="form-control">
                            <label><i class="fa-brands fa-discord"></i> Discord</label>
                        </div>
                    </div>
                    <div class="input-group mb-2">
                        <div class="form-floating">
                            <input name="pinterest" type="text" placeholder="Entrer votre Pinterest" value="" class="form-control">
                            <label><i class="fa-brands fa-pinterest"></i> Pinterest</label>
                        </div>
                    </div>
                    <div class="input-group mb-2">
                        <div class="form-floating">
                            <input name="linkedIn" type="text" placeholder="Entrer votre LinkedIn" value="" class="form-control">
                            <label><i class="fa-brands fa-linkedin-in"></i> LinkedIn</label>
                        </div>
                    </div>
                    <div class="input-group mb-2">
                        <div class="form-floating">
                            <input name="youtube" type="text" placeholder="Entrer votre YouTube" value="" class="form-control">
                            <label><i class="fa-brands fa-youtube"></i> YouTube</label>
                        </div>
                    </div>
                    <div class="input-group mb-2">
                        <div class="form-floating">
                            <input name="whatsapp" type="text" placeholder="Entrer votre Whatsapp" value="" class="form-control">
                            <label><i class="fa-brands fa-whatsapp"></i> Whatsapp</label>
                        </div>
                    </div>
                    <div class="input-group mb-2">
                        <div class="form-floating">
                            <input name="instagram" type="text" placeholder="Entrer votre Instagram" value="" class="form-control">
                            <label><i class="fa-brands fa-instagram"></i> Instagram</label>
                        </div>
                    </div>
                    <div class="input-group mb-2">
                        <div class="form-floating">
                            <input name="messenger" type="text" placeholder="Entrer votre Messenger (Meta)" value="" class="form-control">
                            <label><i class="fa-brands fa-facebook-messenger"></i> Messenger (Meta)</label>
                        </div>
                    </div>
                    <div class="input-group mb-2">
                        <div class="form-floating">
                            <input name="tiktok" type="text" placeholder="Entrer votre TikTok" value="" class="form-control">
                            <label><i class="fa-brands fa-tiktok"></i> TikTok</label>
                        </div>
                    </div>
                    <div class="input-group mb-2">
                        <div class="form-floating">
                            <input name="snapchat" type="text" placeholder="Entrer votre SnapChat" value="" class="form-control">
                            <label><i class="fa-brands fa-snapchat"></i> SnapChat</label>
                        </div>
                    </div>
                    <div class="input-group mb-2">
                        <div class="form-floating">
                            <input name="telegram" type="text" placeholder="Entrer votre Telegram" value="" class="form-control">
                            <label><i class="fa-brands fa-telegram"></i> Telegram</label>
                        </div>
                    </div>
                    <div class="input-group mb-2">
                        <div class="form-floating">
                            <input name="reddit" type="text" placeholder="Entrer votre Reddit" value="" class="form-control">
                            <label><i class="fa-brands fa-reddit"></i> Reddit</label>
                        </div>
                    </div>
                    <div class="input-group mb-2">
                        <div class="form-floating">
                            <input name="skype" type="text" placeholder="Entrer votre Skype" value="" class="form-control">
                            <label><i class="fa-brands fa-skype"></i> Skype</label>
                        </div>
                    </div>
                    <div class="input-group mb-2">
                        <div class="form-floating">
                            <input name="viber" type="text" placeholder="Entrer votre Viber" value="" class="form-control">
                            <label><i class="fa-brands fa-viber"></i> Viber</label>
                        </div>
                    </div>
                    <div class="input-group mb-2">
                        <div class="form-floating">
                            <input name="teams_ms" type="text" placeholder="Entrer votre Teams ms" value="" class="form-control">
                            <label><i class="fa-brands fa-windows"></i> Teams ms</label>
                        </div>
                    </div>
                    <div class="input-group mb-2">
                        <div class="form-floating">
                            <input name="twitch" type="text" placeholder="Entrer votre Twitch" value="" class="form-control">
                            <label><i class="fa-brands fa-twitch"></i> Twitch</label>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button class="btn btn-primary" type="submit">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</section>