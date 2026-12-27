<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <title>Utilisateur</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta content="Bel-CMS" name="author" />
    <script type="module" src="/modules/User/assets/layout-setup.js"></script>
    <link rel="stylesheet" href="/modules/User/assets/simplebar.min.css">
    <link href="/modules/User/assets/swiper-bundle.min.css" rel="stylesheet">
    <link href="/modules/User/assets/nouislider.min.css" rel="stylesheet">
    <link href="/assets/plugins/bootstrap/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css">
    <link href="/modules/User/assets/app.min.css" id="app-style" rel="stylesheet" type="text/css">
    <link href="/assets/belcms.css" id="belcms-style" rel="stylesheet" type="text/css">
</head>
<body>
    <div class="min-vh-100 d-flex align-items-center justify-content-center py-10 px-5 auth-bg">
        <div class="main-wrapper border bg-white rounded-4 d-flex flex-column flex-lg-row gap-xl-5 position-relative overflow-hidden w-100 shadow">
            <div class="decoration-section m-5 bg-dark-subtle rounded-3 me-0 mb-0 mb-lg-5 mb-0 mb-lg-5"></div>
            <div class="login-section bg-white rounded-4 p-6 px-xl-12">
                <div class="mb-6">
                    <h5 class="mb-2 align-items-center">Bienvenue à l'inscription</h5>
                </div>
                <form id="registeredForm" method="post" action="/user/sendregister">
                    <div class="mb-4">
                        <input type="text" name="username" class="form-control" id="name" placeholder="Nom d'utilisateur" required>
                    </div>
                    <div class="mb-4">
                        <input type="email" name="email" class="form-control" id="email" placeholder="Adresse e-mail" required>
                    </div>
                    <div class="mb-4">
                        <div class="position-relative">
                            <input type="password" name="password" class="form-control" id="password" placeholder="Mot de passe" required>
                            <button type="button" class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted toggle-password" id="toggle-password" data-target="password">
                                <i class="ri-eye-off-line align-middle"></i>
                            </button>
                        </div>
                    </div>
                    <div id="belcms_global_captcha">
                        <div id="belcms_global_captcha_style">
                            <span>Il faut passer par une étape de vérification de sécurité.</span>
                            <div class="input-group input-group-sm mb-3">
                                <span class="input-group-text">Résolvez le calcul : <?= $_SESSION['CAPTCHA']['question'] ?? 'Chargement...' ?></span>
                                <input type="number" name="captcha" class="form-control" placeholder="Votre réponse" required>
                            </div>
                            <div class="input-group mb-3">
                                <div class="belcms_captcha_container">
                                    <label>Captcha</label>
                                    <input type="range" id="belcms_captcha_slider" min="0" max="100" value="15">
                                    <div id="belcms_captcha_percent">15%</div>
                                    <input type="hidden" name="belcms_captcha_value" id="belcms_captcha_value">
                                    <input type="hidden" name="captcha_value" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary w-100">S'inscrire</button>
                    </div>
                </form>
                <div class="mb-10">
                    <div class="form-text ms-auto">
                        <a href="auth-forgot-password.html" class="link link-primary">Mot de passe oublié?</a>
                        <a href="/user/login?echo" class="link link-secondary" style="float: right;">Login</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="/assets/plugins/jquery-4.0.0.min.js"></script>
    <script src="/modules/User/assets/swiper-bundle.min.js"></script>
    <script src="/assets/plugins/bootstrap/bootstrap.bundle.min.js"></script>
    <script src="/modules/User/assets/simplebar.min.js"></script>
    <script src="/modules/User/assets/scroll-top.init.js"></script>
    <script src="/modules/User/assets/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r121/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/robin-dela/hover-effect@latest/dist/hover-effect.umd.js"></script>
    <script src="/modules/User/assets/common.init.js"></script>
    <script src="/modules/User/assets/auth.init.js"></script>
</body>
</html>