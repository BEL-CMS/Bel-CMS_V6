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
namespace Belcms\modules\Controller;                  #
use BelCMS\Core\Modules;                              #
use BelCMS\Core\Captcha;                              #
use BelCMS\Core\Debug;                                #
use BelCMS\Core\Notification;                         #
use BelCMS\Core\Secure;                               #
use BelCMS\Core\User as UserInfos;                    #
use BelCMS\system\Common;                             #
use BelCMS\Core\Security;                             #
use BelCMS\Core\Security\TOTP\ProvisioningUri;
use BelCMS\Core\Security\QRCode\QRCode;
use BelCMS\Core\Security\TOTP\TOTP;
use BelCMS\Core\eMail;
#######################################################
class User extends Modules
{
    #######################################################
    var $models = 'User';
    #######################################################
    # Controller principale du module User
    #######################################################
    public function index ()
    {   
        if (UserInfos::isLoggedIn()) {
            $Security   = new Security();
            $getInfosUser['user'] = UserInfos::getInfosUserAll($_SESSION['USER']->user->hash_key);
            $getInfosUser['user']->user->email       = $Security->decrypt($getInfosUser['user']->user->email);
            $getInfosUser['user']->profils->birthday = Common::TransformDate($getInfosUser['user']->profils->birthday, 'FULL', 'NONE');
            $getInfosUser['user']->profils->country  = $getInfosUser['user']->profils->country == 'EUR' ? 'Europe' : $getInfosUser['user']->profils->country;
            $this->set($getInfosUser);
            $this->render('index');
        } else {
            $this->redirect('/user/login&echo', 0);
        }
    }
    #######################################################
    # Page modification profil d'un utilisateur
    #######################################################
    public function profils ()
    {
        if (UserInfos::isLoggedIn()) {
            $Security   = new Security();
            $getInfosUser['user'] = UserInfos::getInfosUserAll($_SESSION['USER']->user->hash_key);
            $getInfosUser['user']->user->email       = $Security->decrypt($getInfosUser['user']->user->email);
            $getInfosUser['user']->profils->country  = $getInfosUser['user']->profils->country == 'EUR' ? 'Europe' : $getInfosUser['user']->profils->country;
            $this->set($getInfosUser);
            $this->render('profils');
        } else {
            $this->redirect('/user/login&echo', 0);
        }
    }
    #######################################################
    # Mise à jour du profil principal
    #######################################################
    public function updateProfil ()
    {
        $_POST['username'] = preg_replace('/\s+/', '_', trim($_POST['username']));
        $username     = Common::VarSecure($_POST['username']);
        $countUser    = $this->models->getUserDualUsername($username);
        $isUrlWebsite = Secure::isUrl($_POST['websites']);
        $birthday     = Secure::validateDate($_POST['birthday']);
        $country      = Secure::isString($_POST['country']);

        if ($_POST['gender'] == 'male') {
            $profil['gender'] = 'male';
        } elseif ($_POST['gender'] == 'female') {
            $profil['gender'] = 'female';
        } else {
            $profil['gender'] = 'nospec';
        }

        if ($isUrlWebsite === false) {
            $isUrlWebsite = 'https://www.bel-cms.dev';
        } else {
            $profil['websites'] = $isUrlWebsite;
        }

        if ($birthday !== false) {
            $profil['birthday'] = $birthday;
        }

        if (empty($_POST['country'])) {
            $profil['country'] = 'EUR';
        } else {
            $profil['country'] = $country;
        }

        if ($_SESSION['USER']->user->username != $username) {
            if ($countUser === true) {
                debug('true');
            }
        }

        $profil['infos_text'] = Common::VarSecure($_POST['infos_text'], true);

        $this->models->sendProfils ($profil);

        Notification::success('Vos informations de profil ont été mises à jour.', 'Succès', true, '/user/profils');
    }
    #######################################################
    # Page modification de la page social d'un utilisateur
    #######################################################
    public function social ()
    {
        if (UserInfos::isLoggedIn()) {
            $this->render('social');
        }
    }
    #######################################################
    # Page de changement du mot de passe d'un utilisateur
    #######################################################
    public function password ()
    {
        if (UserInfos::isLoggedIn()) {
            $this->render('password');
        }
    }
    #######################################################
    # Page Double factor authentication
    #######################################################
    public function otp ()
    {
        $i = 0;
        if (UserInfos::isLoggedIn()) {
            if ($_SESSION['USER']->user->two_factor_enabled == 1) {
                self::serialDoubleFacteur ();
            } else {
                require_once ROOT.'/system/Security/autoload.php';
                if (empty($_SESSION['TOTP_PENDING_SECRET']) || !is_string($_SESSION['TOTP_PENDING_SECRET'])) {
                    $_SESSION['TOTP_PENDING_SECRET'] = TOTP::generateSecret();
                }
                // Création de l'URL Google Authenticator
                $url = ProvisioningUri::create(
                    secret:  $_SESSION['TOTP_PENDING_SECRET'],
                    account: $_SESSION['USER']->user->username,
                    issuer:  $_SESSION['CONFIG']['NAME_WEB']
                );   
                $a['url'] = $url;
                $this->set($a);
                $countSerial = $this->models->serialtotp();
                foreach ($countSerial as $key => $value) {
                    if ($value->used == 0) {
                        $i = $i +1;
                    }
                }
                $serial['countSerial'] = $i;
                $this->set($serial);
                $this->render('2fa');              
            }
        }
    }
    private function serialDoubleFacteur ()
    {
        $i = 0;
        $countSerial = $this->models->serialtotp();
        foreach ($countSerial as $key => $value) {
            if ($value->used == 0) {
                $i = $i +1;
            }
        }
        $serial['countSerial'] = $i;
        $this->set($serial);
        $this->render('serial');
    }
    #######################################################
    # Vérifie le double facteur et le place en BDD
    #######################################################
    public function verifdouble2fa ()
    {
        require_once ROOT.'/system/Security/autoload.php';
        $secret = $_SESSION['TOTP_PENDING_SECRET'] ?? null;
        $code = trim((string) ($_POST['two_factor_serial'] ?? ''));
        if (!is_string($secret) || $secret === '' || !preg_match('/^\d{6}$/D', $code)) {
            Notification::error('Le code saisi est incorrect ou manquant. Une insistance répétée risque d\'entraîner votre bannissement.', 'Erreur', true, '/user/otp');
            return false;
        }
        if (TOTP::verify($secret, $code, window: 1)) {
            $return = $this->models->insertOTP ($secret);
            unset($_SESSION['TOTP_PENDING_SECRET']);
            if ($return === true) {
                Notification::success('Le système de vérification en deux étapes est opérationnel.', 'Succès', true, '/user/verifdouble2fa');
            }
        } else {
            Notification::error('Une erreur est survenue pendant la saisie de la double authentification.', 'Erreur', true, '/user/verifdouble2fa');
        }
    }
    #######################################################
    # Demande de nouveau code de récupèration
    #######################################################
    public function renewstotp ()
    {
        $this->models->delSerial();
        $i = 1;
        while ($i <= 10):
            $serial = strtoupper(Common::randomString(4)).'-'.strtoupper(Common::randomString(4));
            $array[] = $serial;
            $this->models->renewstotp($serial);
            $i++;
        endwhile;
        Notification::success('Le système a généré de 10 nouveaux codes de sécurité pour vous, envoyé par e-mail.', 'Succès', true, '/user/otp');
    }
     public function test ()
    {

        $email = new eMail;
        $email->addAdress($mail);
        $email->subject('Code de secours 2FA');
        $email->body($body);
        $email->submit();


        $i = 1;
        while ($i <= 10):
            $serial = strtoupper(Common::randomString(4)).'-'.strtoupper(Common::randomString(4));
            $array[] = $serial;
            $this->models->renewstotp($serial);
            $i++;
        endwhile;
        $a['serial'] = $array;
        $this->set($a);
        $this->render('test');
    }
    #######################################################
    # Page avatar / upload / background / gravatar
    #######################################################
    public function avatar ()
    {
        if (UserInfos::isLoggedIn()) {
            $this->render('avatar');
        }
    }
    #######################################################
    # Page du materiel utilisé par l'utilisateur
    #######################################################
    public function material ()
    {
        if (UserInfos::isLoggedIn()) {
            $data['hardware'] = $this->models->getHardware ();
            $this->set($data);
            $this->render('material');
        } else {
            $this->redirect('/user/login&echo', 0);
        }
    }
    #######################################################
    # Page de connexion d'un utilisateur existant
    #######################################################
    public function login ()
    {
        if (UserInfos::isLoggedIn() === true) {
            $this->redirect('/user', 2);
            Notification::error('Vous avez déjà un compte actif.', 'Erreur', true, '/user');
        } else {
            $captcha = new Captcha();
            $captchaData = $_SESSION['CAPTCHA'] ?? null;
            $captchaData = $captcha->createCaptcha();
            $set['captcha'] = $captchaData;
            $this->set($set);
            $this->render('login');
        }
    }
    #######################################################
    # Page de déconexion
    #######################################################
    public function logout ()
    {
        if (UserInfos::isLoggedIn() === true) {
            $return = UserInfos::logout();
            if ($return['type'] == 'success') {
                $this->redirect('/index.php', 2);
                Notification::success('Vous avez été déconnecté.', 'Succès', true, '/index.php');
            }
        } else {
            $this->redirect('/user/login?echo', 2);
            Notification::error('Vous avez déjà un compte valide.', 'Erreur', true, '/user/login?echo');
        }
    }
    #######################################################
    # Page d'inscription d'un nouvel utilisateur
    #######################################################
    public function register ()
    {
        if (UserInfos::isLoggedIn() === true) {
            $this->redirect('/user', 2);
            Notification::error('Vous êtes déjà connecté.', 'Erreur', true, '/user');
        }
        $captcha = new Captcha();
        $captchaData = $_SESSION['CAPTCHA'] ?? null;
        $captchaData = $captcha->createCaptcha();
        $set['captcha'] = $captchaData;
        $this->set($set);
        $this->render('register');
    }
    #######################################################
    # Enregistre un nouvel utilisateur dans la base de données
    #######################################################
    public function sendregister ()
    {
        if (UserInfos::isLoggedIn() === true) {
            $this->redirect('/user', 2);
            Notification::error('Vous avez déjà un compte valide.', 'Erreur', true, '/user');
        }

        if (!Captcha::verify()) {
            $captchaError = Captcha::getLastError();
            $captchaMessage = is_array($captchaError) ? (string)($captchaError['message'] ?? '') : '';
            Notification::error($captchaMessage, 'Erreur', true);
        }

        if (!isset($_POST['username'], $_POST['email'], $_POST['password'])) {
            Notification::error('Tous les champs sont obligatoires.', 'Erreur', true);
        }

        if ($_POST['username'] === '') {
            Notification::error('Le nom d’utilisateur est obligatoire.', 'Erreur');
        } elseif (mb_strlen($_POST['username']) < 3) {
            Notification::error('Le nom d’utilisateur doit contenir au moins 3 caractères.', 'Erreur', true);
        } elseif (mb_strlen($_POST['username']) > 30) {
            Notification::error('Le nom d’utilisateur ne peut pas dépasser 30 caractères.', 'Erreur', true);
        } elseif (!preg_match('/^[a-zA-Z0-9._-]+$/', $_POST['username'])) {
            Notification::error('Le nom d’utilisateur contient des caractères non autorisés.', 'Erreur', true);
        }

        if ($this->models->getUserDualUsername($_POST['username']) === false) {
            Notification::error('Le nom d’utilisateur est déjà utilisé.', 'Erreur', true);
        }

        if ($this->models->getUserDualEmail($_POST['email']) === false) {
            Notification::error('L’adresse e-mail est déjà utilisée.', 'Erreur', true);
        }

        if ($_POST['email'] === '') {
            Notification::error('L’adresse e-mail est obligatoire.', 'Erreur', true);
        } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            Notification::error('L’adresse e-mail est invalide.', 'Erreur', true);
        }

        if ($_POST['password'] === '') {
            Notification::error('Le mot de passe est obligatoire.', 'Erreur', true);
        } elseif (strlen($_POST['password']) < 6) {
            Notification::error('Le mot de passe doit contenir au moins 6 caractères.', 'Erreur', true);
        }

        $Security = new Security();
        $email    = $Security->encrypt($_POST['email']);
        $password = $Security->passwordHash($_POST['password']);

        $data['username'] = $_POST['username'];
        $data['hash_key'] = strtoupper(bin2hex(random_bytes(16)));
        $data['valid']    = 1;
        $data['email']    = $email;
        $data['password'] = $password;
        $data['ip']       = Common::GetIp();
        $data['admin']    = $this->models->getTotalUsers() === 0 ? 1 : 0;

        if ($this->models->getTotalUsers() === 0) {
            $data['admin'] = true;
        }

        if ($this->models->createUser($data) === true) {
            $dir = ROOT.DS.'uploads'.DS.'user'.DS.$data['username'].DS;
            if (!is_dir($dir)) {
                mkdir($dir, 0774, true);
            }
            $fopen  = fopen($dir.'/index.html', 'a+');
            fclose($fopen);

            $dir = ROOT.DS.'uploads'.DS.'user'.DS.$data['username'].DS.'avatar'.DS;
            if (!is_dir($dir)) {
                mkdir($dir, 0774, true);
            }
            $fopen  = fopen($dir.'/index.html', 'a+');
            fclose($fopen);

            $this->redirect('/user', 2);
            Notification::success('L\'utilisateur a été créé avec succès.', 'Succès', false, '/user');
        } else {
            Notification::error('Une erreur est survenue lors de la création de l\'utilisateur.', 'Erreur', true, '/user/register?echo');
            $this->redirect('/user/register?echo', 3);
        }
    }
    #######################################################
    # Connecte un utilisateur à son compte
    #######################################################
    public function loginUser ()
    {
        if (UserInfos::isLoggedIn() === false) {
            if (!Captcha::verify()) {
                $captchaError = Captcha::getLastError();
                $captchaMessage = is_array($captchaError) ? (string)($captchaError['message'] ?? '') : '';
                Notification::error($captchaMessage, 'Erreur', true);
            }

            if (!isset($_POST['user'], $_POST['password'])) {
                Notification::error('Tous les champs sont obligatoires.', 'Erreur', true);
            } else {
                $username = trim($_POST['user']);
                // Longueur entre 3 et 30 caractères
                if (strlen($username) < 3 || strlen($username) > 30) {
                    Notification::error('Le nom d\'utilisateur doit contenir entre 3 et 30 caractères.', 'Erreur', true);
                }
                if (!preg_match('/^[a-zA-Z0-9._-]+$/', $username)) {
                    Notification::error('Le nom d\'utilisateur ou l\'email n\'est pas valide.', 'Erreur', true);
                } else {
                    $password = $_POST['password'] ?? '';
                    if (!is_string($password)) {
                        Notification::error('Mot de passe est invalide.', 'Erreur', true);
                    } else {
                        $userType = (filter_var($_POST['user'], FILTER_VALIDATE_EMAIL)) ? 'email' : 'username';
                        $getPassword = $this->models->getPassword ($userType, $username);
                        $getPassword = $getPassword->password;
                        if ($getPassword === false) {
                            $this->redirect('/user/register?echo', 2);
                            Notification::error('Nom d\'utilisateur ou mot de passe incorrect.', 'Erreur', true);
                        }
                        $Security   = new Security();

                        if ($Security->passwordVerify($password, $getPassword)) {
                            $userInfos = $this->models->getUserInfos($userType, $username);
                            if ($userInfos) {
                                $user = new UserInfos();
                                $return = $user->loginCookies();
                                if ($return === true) {
                                    $Security->setCookie(
                                        'BELCMS_HASH_KEY_'.$_SESSION['CONFIG']['CMS_COOKIES'],
                                        $userInfos->hash_key,
                                        86400
                                    );
                                    $Security->setCookie(
                                        'BELCMS_NAME_'.$_SESSION['CONFIG']['CMS_COOKIES'],
                                        $userInfos->username,
                                        86400
                                    );
                                    $Security->setCookie(
                                        'BELCMS_PASS_'.$_SESSION['CONFIG']['CMS_COOKIES'],
                                        $password,
                                        86400
                                    );
                                    $this->redirect('user', 2);
                                    Notification::success('Connexion réussie.', 'Succès', true);
                                } else {
                                    Notification::error('Impossible de connecter l\'utilisateur.', 'Succès', true);
                                }
                                $this->redirect('/user&echo', 2);
                            } else {
                                Notification::error('Impossible de récupérer les informations de l\'utilisateur.', 'Erreur', true);
                            }
                        } else {
                            $this->redirect('/user&echo', 2);
                            Notification::error('Nom d\'utilisateur ou mot de passe incorrect.', 'Erreur', true);
                        }
                    }
                }
            }
        }
    }
	#########################################
    # Supprimer entierement l'utilisateur
    #########################################
    public static function DelUser (string $hash_key)
    {
        $this->models->DelUser($hash_key);
        Notification::success('La suppression de votre compte a bien été effectuée.', 'Succès', false, '/index.php');
    }
	#########################################
    # Mise à jour de la config
    #########################################
    public function sendHardware ()
    {
        $data['internet_connection'] = $_POST['internet_connection'];
        $data['tower']               = $_POST['tower'];
        $data['keyboard']            = $_POST['keyboard'];
        $data['cooling']             = $_POST['cooling'];
        $data['cpu']                 = $_POST['cpu'];
        $data['motherboard']         = $_POST['motherboard'];
        $data['model_ram']           = $_POST['model_ram'];
        $data['graphics_card']       = $_POST['graphics_card'];
        $data['ssd_m2']              = $_POST['ssd_m2'];
        $data['screen']              = $_POST['screen'];
        $data['OS']                  = $_POST['OS'];
        $data['model_motherboard']   = $_POST['model_motherboard'];
        $data['mouse']               = $_POST['mouse'];
        $data['model_cooling']       = $_POST['model_cooling'];
        $data['model_cpu']           = $_POST['model_cpu'];
        $data['model_graphics_card'] = $_POST['model_graphics_card'];
        $data['size_hdd']            = $_POST['size_hdd'];
        $data['watt']                = $_POST['watt'];
        $data['screen_resolution']   = $_POST['screen_resolution'];
        $data['psu']                 = $_POST['psu'];
        $data['model_tower']         = $_POST['model_tower'];

        foreach ($data as $key => $value) {
            $name  = Common::VarSecure($key);
            $value = Common::VarSecure($value);
            if (!empty($value)) {
                $this->models->sendHardware ($name, $value);
            }
        }  
    }
}	
