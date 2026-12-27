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
</head>
<body>
<div class="min-vh-100 d-flex align-items-center justify-content-center py-10 px-5 auth-bg">
  <div class="main-wrapper border bg-white rounded-4 d-flex flex-column flex-lg-row gap-xl-5 position-relative overflow-hidden w-100 shadow">
    <div class="decoration-section m-5 bg-dark-subtle rounded-3 me-0 mb-0 mb-lg-5 mb-0 mb-lg-5"></div>
    <div class="login-section bg-white rounded-4 p-6 px-xl-12">
      <a href="index.html" class="d-flex justify-content-end align-items-center gap-2 logo-main mt-lg-2 mb-10">
        <h3 class="mb-0 lh-base fw-semibold">Bel-CMS</h3>
      </a>
      <div class="mb-12">
        <h5 class="mb-2">Bienvenue</h5>
        <p class="text-muted mb-0">Une connexion est nécessaire pour consulter la page.</p>
      </div>
      <form id="signinForm" method="POST" action="/user/signinsend">
        <div class="mb-4">
          <input type="text" class="form-control" id="name" placeholder="Nom ou adresse e-mail" required>
        </div>
        <div class="mb-4">
          <div class="position-relative">
            <input type="password" class="form-control" id="password" placeholder="Password" required>
            <button type="button" class="btn btn-link position-absolute end-0 top-0 text-decoration-none text-muted toggle-password" id="toggle-password" data-target="password">
              <i class="ri-eye-off-line align-middle"></i>
            </button>
          </div>
        </div>
        <div class="mb-10">
            <div class="form-text ms-auto">
              <a href="auth-forgot-password.html" class="link link-primary">Mot de passe oublié?</a>
            </div>
        </div>
        <div class="text-center">
          <button type="submit" class="btn btn-primary w-100">Se connecter</button>
        </div>
      </form>
      <p class="text-center text-muted fs-14 my-6">Pas encore membre ? <a href="auth-signup.html" class="link link-primary">S'inscrire</a></p>
      <div class="d-flex flex-wrap flex-md-nowrap align-items-center justify-content-center gap-2">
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