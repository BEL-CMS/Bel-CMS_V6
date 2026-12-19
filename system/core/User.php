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
use BelCMS\system\Common;                             # 
use BelCMS\Core\Security;                             #
#######################################################
if (!defined('CHECK_INDEX')):
	header($_SERVER['SERVER_PROTOCOL'] . ' 403 Direct access forbidden');
	exit('<!doctype html><html><head><meta charset="utf-8"><title>BEL-CMS : Error 403 Forbidden</title><style>h1{margin: 20px auto;text-align:center;color: red;}p{text-align:center;font-weight:bold;</style></head><body><h1>HTTP Error 403 : Forbidden</h1><p>You don\'t permission to access / on this server.</p></body></html>');
endif;
#######################################################
final class User
{
    #######################################################
    # Auto login par Coockies
    #######################################################
    public function __construct ()
    {
		self::loginCookies();
	}
    #######################################################
    # Vérifie si l'utilisateur est connecté
    #######################################################
	public static function isLoggedIn () : bool
	{
		if (isset($_SESSION['USER']) && !empty($_SESSION['USER'])) {
			return true;
		} else {
			return false;
		}
	}
    #######################################################
    # Connexion par cookies
    #######################################################
	public function loginCookies ()
	{
		if (isset($_COOKIE['BELCMS_HASH_KEY_'.$_SESSION['CONFIG']['CMS_COOKIES']]) AND isset($_COOKIE['BELCMS_PASS_'.$_SESSION['CONFIG']['CMS_COOKIES']])) {
			$hash_key = $hash_key = strlen($_COOKIE['BELCMS_HASH_KEY_'.$_SESSION['CONFIG']['CMS_COOKIES']]) == 32 ? $_COOKIE['BELCMS_HASH_KEY_'.$_SESSION['CONFIG']['CMS_COOKIES']] : false;
			$name     = $_COOKIE['BELCMS_NAME_'.$_SESSION['CONFIG']['CMS_COOKIES']];
			$pass     = $_COOKIE['BELCMS_PASS_'.$_SESSION['CONFIG']['CMS_COOKIES']];

			$hash_key = Common::VarSecure($hash_key);
			$pass     = Common::VarSecure($pass);

			$where[] = array('name' => 'hash_key',' value' => $hash_key);
			$where[] = array('name' => 'username',' value' => $name);

			$sql = new BDD();
			$sql->table('TABLE_USERS');
			$sql->where($where);
			$sql->queryOne();
			$password = $sql->data->password;

			$Security = new Security();

			/*
			if ($Security->passwordVerify($pass, $password)) {
				self::autoUpdateSession();
				$_SESSION['USER'] = self::getInfosUserAll($hash_key);
				return true;
			} else {
				self::logout();
				return false;
			}
				*/
		}
	}
    #######################################################
    # Mise à jour de l'utilisateur
    #######################################################
	public function autoUpdateSession ()
	{
		if (User::isLoggedIn() === true and Routing::view() != 'logout') {
			$sql = New BDD();
			$sql->table('TABLE_USERS');
			$sql->where(array('name' => 'hash_key', 'value' => $_SESSION['USER']->hash_key));
			$sql->update(array('ip' => Common::GetIp(),'last_connect' => date('Y-m-d H:i:s')));
			unset($sql);
		}
	}
	#########################################
	# Logout
	#########################################
	public static function logout()
	{
		$return = array();

		if (isset($_SESSION['LOGIN_MANAGEMENT'])) {
			unset($_SESSION['LOGIN_MANAGEMENT']);
		}
        $updateUser = array('login_2fa' => 0);
        $sql = new BDD();
        $sql->table('TABLE_USERS');
        $sql->where(array('name'=>'hash_key','value'=>$_SESSION['USER']->hash_key));
        $sql->update($updateUser);
		
		$domain = ($_SERVER['HTTP_HOST']);
		setcookie('BELCMS_HASH_KEY_'.$_SESSION['CONFIG']['CMS_COOKIES'], 'data', time()-60*60*24*365, '/', $domain, false);
		setcookie('BELCMS_NAME_'.$_SESSION['CONFIG']['CMS_COOKIES'], 'data', time()-60*60*24*365, '/', $domain, false);
		setcookie('BELCMS_PASS_'.$_SESSION['CONFIG']['CMS_COOKIES'], 'data', time()-60*60*24*365, '/', $domain, false);

		unset($_SESSION['USER'], $_COOKIE["BELCMS_HASH_KEY"],$_COOKIE["BELCMS_NAME"], $_COOKIE["BELCMS_PASS"]);

		if (isset($_SESSION)) {
			session_destroy();
		}

		$return['msg']  = 'Vous avez bien été déconnecté du site.';
		$return['type'] = 'success';

		return $return;
	}
	public static function getInfosUserAll ($hash_key = false)
	{
		$return = (object) array ();
		if ($hash_key !== false) {
			/* Return info de la table user */
			$user = new BDD();
			$user->table('TABLE_USERS');
			$user->where(array(
				'name'  => 'hash_key',
				'value' => $hash_key
			));
			$user->fields(array('username','hash_key','password','email','ip','valid','two_factor_enabled','two_factor_secret','serial_secure','login_2fa','admin','is_admin','ban','why_ban','last_connect'));
			$user->isObject(false);
			$user->queryOne();
			if (!empty($user->data)) {
				$a = array('user' => (object) $user->data);
				/* Return info des groupes de l'user */
				$group = new BDD();
				$group->table('TABLE_USERS_GROUPS');
				$group->where(array(
					'name'  => 'hash_key',
					'value' => $hash_key
				));
				$group->fields(array('main_group','second_groups'));
				$group->isObject(false);
				$group->queryOne();
				$b = array('groups' => (object) $group->data);
				/* Return le profils de l'user */
				$profils = new BDD();
				$profils->table('TABLE_USERS_PROFILS');
				$profils->where(array(
					'name'  => 'hash_key',
					'value' => $hash_key
				));
				$profils->fields(array('last_name','username','gender','public_mail','websites','avatar','cover_avatar','infos_text','phone','birthday','country','date_registration','visits','gravatar'));
				$profils->isObject(false);
				$profils->queryOne();
				if ($profils->data['gravatar'] == '1') {
					$gravatar = hash('sha256', strtolower(trim($a['user']->mail)));
					$profils->data['avatar'] = 'https://gravatar.com/avatar/'.$gravatar;
				}
				$c = array('profils' => (object) $profils->data);
				/* Return le profils de l'user */
				$social = new BDD();
				$social->table('TABLE_USERS_SOCIAL');
				$social->where(array(
					'name'  => 'hash_key',
					'value' => $hash_key
				));
				$social->fields(array('facebook','youtube','whatsapp','instagram','messenger','tiktok','snapchat','telegram','pinterest','x_twitter','reddit','linkedIn','skype','viber','teams_ms','discord','twitch'));
				$social->isObject(false);
				$social->queryOne();
				$d = array('social' => (object) $social->data);
				/* Return info du social */
				/* Return info de la table user */
				$user = new BDD();
				$user->table('TABLE_USERS_PAGES');
				$user->where(array(
					'name'  => 'hash_key',
					'value' => $hash_key
				));
				$user->fields(array('namepage', 'last_visit'));
				$user->isObject(false);
				$user->queryOne();
				$e = array('page' => (object) $user->data);
				/* Return info de la table hardware */
				$hardware = new BDD();
				$hardware->table('TABLE_USERS_HARDWARE');
				$hardware->where(array(
					'name'  => 'hash_key',
					'value' => $hash_key
				));
				$hardware->fields(array('internet_connection', 'OS', 'tower', 'model_tower', 'cooling', 'model_cooling', 'cpu', 'model_cpu', 'motherboard', 'model_motherboard', 'ram', 'model_ram', 'qty_ram', 'graphics_card', 'model_graphics_card', 'ssd_m2', 'size_hdd', 'psu', 'watt', 'screen', 'screen_resolution', 'keyboard', 'mouse'));
				$hardware->isObject(false);
				$hardware->queryOne();
				$g = array('hardware' => (object) $hardware->data);
				/* Return info de la game */
				$games = new BDD();
				$games->table('TABLE_USERS_GAMES');
				$games->where(array(
					'name'  => 'hash_key',
					'value' => $hash_key
				));
				$games->isObject(false);
				$games->queryAll();
				$h = array('games' => (object) $games->data);
				/* return */
				$return = (object) array_merge($a, $b, $c, $d, $e, $g, $h);
				$return->user->color = User::colorUsername($hash_key);
			} else {
				$return = false;
			}
			return $return;
		}
	}
	public static function colorUsername ($hash_key = null, $username = null)
	{
		$color = "#000000";
		if ($hash_key == null and $username)
		{
			$username = preg_match('/^[a-zA-Z0-9._-]+$/', $username);
			$sql = New BDD();
			$sql->table('TABLE_USERS_GROUPS');
			$sql->where(array(
				'name'  => 'hash_key',
				'value' => $username
			));
			$sql->fields(array('second_groups'));
			$sql->queryOne();
			if (!empty($sql->data)) {
				foreach ($_SESSION['GROUPS'] as $k => $v) {
					if ($sql->data->user_group == $k) {
						$color = $v['color'];
						break;
					}
				}
			} else {
				$color = "#000000";
			}
		} elseif ($hash_key) {
			$hash_key = strlen($hash_key) == 32 ? $hash_key : false;
			$sql = New BDD();
			$sql->table('TABLE_USERS_GROUPS');
			$sql->where(array(
				'name'  => 'hash_key',
				'value' => $hash_key
			));
			$sql->fields(array('second_groups'));
			$sql->queryOne();

			if (!empty($sql->data)) {
				foreach ($_SESSION['GROUPS'] as $k => $v) {
					if ($sql->data->second_groups == $k) {
						$color = $v->color;
						break;
					}
				}
			} else {
				$color = "#000000";
			}
		}
		return $color;
	}
}