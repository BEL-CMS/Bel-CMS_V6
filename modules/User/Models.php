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
namespace Belcms\Modules\Models;
use BelCMS\Core\BDD;
use BelCMS\Core\User as CoreUser;
use BelCMS\system\Common;
#######################################################
if (!defined('CHECK_INDEX')):
    header($_SERVER['SERVER_PROTOCOL'] . ' 403 Direct access forbidden');
    exit('<!doctype html><html><head><meta charset="utf-8"><title>BEL-CMS : Error 403 Forbidden</title><style>h1{margin: 20px auto;text-align:center;color: red;}p{text-align:center;font-weight:bold;</style></head><body><h1>HTTP Error 403 : Forbidden</h1><p>You don\'t permission to access / on this server.</p></body></html>');
endif;
#######################################################
#  TABLE_NEWS
#######################################################
final class User
{
    #######################################################
    #  Rergarde si l'utilisateur existe déjà dans la base de données
    #######################################################
    public function getUserDualUsername  (string $username) : bool
    {
        $sql = new BDD();
        $sql->table('TABLE_USERS');
        $sql->where(array('name' => 'username', 'value' => $username));
        $sql->count();
        if ($sql->count() > 0) {
            return false;
        } else {
            return true;
        }
    }
    #######################################################
    #  Rergarde si l'email de l'utilisateur existe déjà dans la base de données
    #######################################################
    public function getUserDualEmail  (string $email) : bool
    {
        $sql = new BDD();
        $sql->table('TABLE_USERS');
        $sql->where(array('name' => 'email', 'value' => $email));
        $sql->count();
        if ($sql->count() > 0) {
            return false;
        } else {
            return true;
        }
    }
    #######################################################
    #  Compte le nombre d'utilisateurs dans la base de données
    #######################################################
    public function getTotalUsers () : int
    {
        $sql = new BDD();
        $sql->table('TABLE_USERS');
        $sql->count();
        return $sql->count();
    }
    #######################################################
    # Insère un nouvel utilisateur dans la base de données
    #######################################################
    public function insertUser (array $data) : bool
    {
        $sql = new BDD();
        $sql->table('TABLE_USERS');
        $sql->insert($data);
        if ($sql->data) {
            return true;
        } else {
            return false;
        }
    }
    #######################################################
    # Insère un nouvel utilisateur dans la base de données profils
    # hash_key definit dans le controller,
    # pour lier les 3 tables entre elles
    #######################################################
    public function insertProfile (array $data) : bool
    {
        $sql = new BDD();
        $sql->table('TABLE_USERS_PROFILS');
        $sql->insert($data);
        if ($sql->data) {
            return true;
        } else {
            return false;
        }
    }
    #######################################################
    # Mise à jour du profil
    #######################################################
    public function sendProfils (array $data) : bool
    {
        $sql = new BDD;
        $sql->table('TABLE_USERS_PROFILS');
        $sql->update($data);
        if ($sql->data >= 0) {
            return true;
        } else {
            return false;
        }
    }
    #######################################################
    # Insère un nouvel utilisateur dans la base de données social
    # hash_key definit dans le controller,
    # pour lier les 3 tables entre elles
    #######################################################
    public function insertSocial (array $data) : bool
    {
        $sql = new BDD();
        $sql->table('TABLE_USERS_SOCIAL');
        $sql->insert($data);
        if ($sql->data) {
            return true;
        } else {
            return false;
        }
    }
    #######################################################
    # Connecte un utilisateur à son compte
    #######################################################
    public function loginUser (string $user, string $password)
    {
        if ($user === null AND $password === null) {

        }
    }
    #######################################################
    # Récupère le mot de passe d'un utilisateur à partir
    # de son nom d'utilisateur ou de son email
    #######################################################
    public function getPassword (string $type, string $user)
    {
        $sql = new BDD();
        $sql->table('TABLE_USERS');
        if ($type == 'email'){
            $sql->where(array('name' => 'email', 'value' => $user));
        } else if ($type == 'username') {
            $sql->where(array('name' => 'username', 'value' => $user));
        }
        $sql->queryOne();
        $password = $sql->data ?? '';
        return $password;
    }
    public function insertOTP (string $secret)
    {
        $sql = new BDD;
        $sql->table('TABLE_USERS');
        $sql->where(array('name' => 'hash_key', 'value' => $_SESSION['USER']->user->hash_key)); 
        return $sql->update([
            'two_factor_enabled' => 1,
            'two_factor_secret'  => $secret,
        ]);
    }

    public function serialtotp () : object|array
    {
        $sql = new BDD;
        $sql->table('TABLE_USERS_TOTP');
        $sql->where(array('name' => 'hash_key', 'value' => $_SESSION['USER']->user->hash_key));
        $sql->queryAll();
        return $sql->data;
    }
    public function delSerial ()
    {
        $sql = new BDD;
        $sql->table('TABLE_USERS_TOTP');
        $sql->where(array('name' => 'hash_key', 'value' => $_SESSION['USER']->user->hash_key));
        $sql->delete();
    }
    #######################################################
    # Efface les anciens code de secours
    # et les renouvelle (10)
    #######################################################
    public function renewstotp (mixed $serial)
    {
        $array['serial'] = $serial;
        $array['used']   = 0;
        $array['hash_key'] = $_SESSION['USER']->user->hash_key;

        $sql = new BDD;
        $sql->table('TABLE_USERS_TOTP');
        $sql->insert($array);
    }
    #######################################################
    # Récupère les informations d'un utilisateur à partir
    # de son nom d'utilisateur ou de son email
    #######################################################
    public function getUserInfos (string $type, string $user)
    {
        $sql = new BDD();
        $sql->table('TABLE_USERS');
        if ($type == 'email'){
            $sql->where(array('name' => 'email', 'value' => $user));
        } else if ($type == 'username') {
            $sql->where(array('name' => 'username', 'value' => $user));
        }
        $sql->queryOne();
        return $sql->data;
    }
	#########################################
    # Supprimer entierement l'utilisateur
    #########################################
    public static function DelUser (string $hash_key)
    {
        if ($hash_key !== false and strlen($hash_key) == 32) {
            $delUsers = new BDD;
            $delUsers->table('TABLE_USERS');
            $delUsers->where(array('name' => 'hash_key', 'value' => $hash_key));
            $delUsers->delete();

            $delprofils = new BDD;
            $delprofils->table('TABLE_USERS_PROFILS');
            $delprofils->where(array('name' => 'hash_key', 'value' => $hash_key));
            $delprofils->delete();

            $delSocial = new BDD;
            $delSocial->table('TABLE_USERS_SOCIAL');
            $delSocial->where(array('name' => 'hash_key', 'value' => $hash_key));
            $delSocial->delete();

            $delGroups = new BDD;
            $delGroups->table('TABLE_USERS_GROUPS');
            $delGroups->where(array('name' => 'hash_key', 'value' => $hash_key));
            $delGroups->delete();

            $delPages = new BDD;
            $delPages->table('TABLE_USERS_PAGES');
            $delPages->where(array('name' => 'hash_key', 'value' => $hash_key));
            $delPages->delete();

            $delPages = new BDD;
            $delPages->table('TABLE_USERS_HARDWARE');
            $delPages->where(array('name' => 'hash_key', 'value' => $hash_key));
            $delPages->delete();
        }
    }
	#########################################
    # Récupère les données de l'utilisateur
    #########################################
    public function getInfosUser (string $hash_key)
    {
        $sql = new BDD();
        $sql->table('TABLE_USERS');
        $sql->where(array('name' => 'hash_key', 'value' => $hash_key));
        $sql->queryOne();
        $return = $sql->data ?? '';
        return $return;
    }
	#########################################
    # Enregistre la configuration materiel
    #########################################
    public function sendHardware (string $name, string $value)
    {
        $sql = new BDD();
        $sql->table('TABLE_USERS_HARDWARE');
        $sql->where(array('name' => 'hash_key', 'value' => $_SESSION['USER']->user->hash_key));
        $sql->update(array($name => $value));
    }
    public function getHardware () : array|object
    {
        $sql = new BDD();
        $sql->table('TABLE_USERS_HARDWARE');
        $sql->where(array('name' => 'hash_key', 'value' => $_SESSION['USER']->user->hash_key));
        $sql->queryOne();
        return $sql->data ?? array();
    }
	#########################################
    # Supprimer entierement l'utilisateur
    #########################################
    public static function createUser (array $data) : bool
    {
        $return = false;

        $user = new BDD();
        $user->table('TABLE_USERS');
        $user->insert($data);

        $profils = new BDD;
        $profils->table('TABLE_USERS_PROFILS');
        $profils->insert(array(
            'hash_key' => $data['hash_key'],
            'date_registration' => date('Y-m-d H:i:s'),
            'websites' => 'https://www.bel-cms.dev',
            'country'  => 'EUR',
            'birthday' => date('Y-m-d'),
            'username' => $data['username']
        ));

        $social = new BDD;
        $social->table('TABLE_USERS_SOCIAL');
        $social->insert(array(
            'hash_key' => $data['hash_key']
        ));

        $groups = new BDD;
        $groups->table('TABLE_USERS_GROUPS');
        $groups->insert(array(
            'hash_key' => $data['hash_key'],
            'main_group' => 2,
            'second_groups' => 2
        ));

        $page = new BDD;
        $page->table('TABLE_USERS_PAGES');
        $page->insert(array(
            'hash_key'=> $data['hash_key']
        ));

        $hardware = new BDD;
        $hardware->table('TABLE_USERS_HARDWARE');
        $hardware->insert(array(
            'hash_key' => $data['hash_key']
        ));

        $game = new BDD;
        $game->table('TABLE_USERS_GAMES');
        $game->insert(array(
            'hash_key' => $data['hash_key']
        ));

        $return = true;
        return $return;
    }
}