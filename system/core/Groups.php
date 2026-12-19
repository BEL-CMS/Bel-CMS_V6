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
use BelCMS\Core\BDD;                                  #
#######################################################
if (!defined('CHECK_INDEX')):
	header($_SERVER['SERVER_PROTOCOL'] . ' 403 Direct access forbidden');
	exit('<!doctype html><html><head><meta charset="utf-8"><title>BEL-CMS : Error 403 Forbidden</title><style>h1{margin: 20px auto;text-align:center;color: red;}p{text-align:center;font-weight:bold;</style></head><body><h1>HTTP Error 403 : Forbidden</h1><p>You don\'t permission to access / on this server.</p></body></html>');
endif;
#######################################################
final class Groups
{
    public function loadGroups () : array
    {
        $data = array();

        foreach (self::db() as $value) {
            $data[$value->id_group] = array('name' => $value->name, 'color' => $value->color, 'image' => $value->image, 'description' => $value->description);
        }
        return $data;
    }

    private function db () : array
    {
        $db = new BDD;
        $db->table('TABLE_GROUPS');
		$db->queryAll();
        return $db->data;
    }
}