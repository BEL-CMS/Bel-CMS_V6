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
#######################################################
if (!defined('CHECK_INDEX')):
	header($_SERVER['SERVER_PROTOCOL'] . ' 403 Direct access forbidden');
	exit('<!doctype html><html><head><meta charset="utf-8"><title>BEL-CMS : Error 403 Forbidden</title><style>h1{margin: 20px auto;text-align:center;color: red;}p{text-align:center;font-weight:bold;</style></head><body><h1>HTTP Error 403 : Forbidden</h1><p>You don\'t permission to access / on this server.</p></body></html>');
endif;
#########################################
# Notification Alert (red, blue, green, orange, grey)
# alert error infos success warning
#########################################
final class Notification
{
	public static function alert ($text = null, $title = null, $full = false, $redirect = null)
	{
		$text  = $text  != null ? $text  : defined('NO_TEXT_DEFINED');
		if ($full === true) {
			echo self::renderFull('error', $text, $title, $redirect);
			die();
		} else {
			echo self::render ('error', $text, $title);
		}
	}
	public static function error ($text = null, $title = null, $full = false, $redirect = null)
	{
		$text  = $text  != null ? $text  : defined('NO_TEXT_DEFINED');
		if ($full === true) {
			echo self::renderFull('error', $text, $title, $redirect);
			die();
		} else {
			echo self::render ('error', $text, $title);
		}
	}
	public static function warning ($text = null, $title = null, $full = false, $redirect = null)
	{
		$text  = $text  != null ? $text  : defined('NO_TEXT_DEFINED');
		if ($full === true) {
			echo self::renderFull('warning', $text, $title, $redirect);
			die();
		} else {
			echo self::render ('warning', $text, $title);
		}
	}
	public static function success ($text = null, $title = null, $full = false, $redirect = null)
	{
		$text  = $text  != null ? $text  : defined('NO_TEXT_DEFINED');
		if ($full === true) {
			echo self::renderFull('success', $text, $title, $redirect);
			die();
		} else {
			echo self::render ('success', $text, $title);
		}
	}
	public static function infos ($text = null, $title = null, $full = false, $redirect = null)
	{
		$text  = $text  != null ? $text  : defined('NO_TEXT_DEFINED');
		if ($full === true) {
			echo self::renderFull('infos', $text, $title);
			die();
		} else {
			echo self::render ('infos', $text, $title);
		}
	}
	private static function render ($type = null, $text = 'BEL-CMS : Alert neutral', $title = null)
	{
		switch ($type) {
			case 'alert':
				$bg = 'background-color: rgba(223, 83, 73, .8) !important;';
			break;

			case 'error':
				$bg = 'background-color: rgba(223, 83, 73, .8) !important;';
			break;

			case 'success':
				$bg = 'background-color: rgba(106, 189, 110, .8) !important;';
			break;

			case 'warning':
				$bg = 'background-color: rgba(255, 170, 43, .8) !important;';
			break;

			case 'infos':
				$bg = 'background-color: rgba(42, 167, 246, .8) !important;';
			break;

			default:
				$bg = 'background-color: rgba(102, 97, 90, 1) !important;';
			break;
		}
		$render  = '<section style="border: 1px solid rgba(209, 207, 207, 1);background:rgba(248, 248, 248, 1);margin: 15px  auto;width:100%;overflow:hidden;padding:0 !important;">'.PHP_EOL;
		if (!empty($title)):
		$render .= '<header style="display: block;width:100%;padding:15px;overflow:hidden;color:rgba(255, 255, 255, 0.95);min-height:auto !important;max-width: 100%;'.$bg.'">'.PHP_EOL;
		$render .= '<span style="display:block;float:left;margin-left:15px;line-height:24px;font-size:16px;font-weight: bold;">'.$title.'</span>'.PHP_EOL;
		endif;
		$render .= '</header>'.PHP_EOL;
		$render .= '<div style="margin:15px;padding: 15px;text-align: justify;border: 1px solid rgba(209, 207, 207, 1);background-color:rgba(244, 242, 242, 1);font-weight:13px;color:gray;width:calc(100% - 30px);">'.PHP_EOL;
		$render .= $text;
		$render .= '</div>'.PHP_EOL;
		$render .= '</section>'.PHP_EOL;
		return $render;
	}
	################################################
	# Notification Full page| error - warning - success
	################################################
	public static function renderFull ($type = null, $text = 'BEL-CMS : Alert neutral', $title = 'Alert !', $redirect = null)
	{
		$return = '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Notification système</title>
		<style>
		*{margin:0;padding:0;box-sizing:border-box}body{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px;font-family:Arial,sans-serif;background:#f2f5f9;color:#29364a}.message-container{width:100%;max-width:550px;background:#fff;border-radius:12px;padding:40px;box-shadow:0 10px 40px rgba(0,0,0,.07);text-align:center;border-top:4px solid #e74c3c}.message-icon{width:75px;height:75px;margin:0 auto 25px;display:flex;align-items:center;justify-content:center;border-radius:50%;background:#fff0ef;color:#e74c3c;font-size:38px;font-weight:700}.message-container h1{font-size:23px;margin-bottom:15px;color:#26364a}.message-container p{color:#7a8798;font-size:15px;line-height:1.8}.message-info{margin-top:25px;padding:15px;border-radius:7px;background:#f7f9fc;color:#68778a;font-size:13px;line-height:1.7}.message-button{display:inline-block;margin-top:25px;padding:13px 28px;background:#147fe8;color:#fff;text-decoration:none;border-radius:6px;font-size:14px;font-weight:700;transition:.3s}.message-button:hover{background:#0866c4;transform:translateY(-2px)}.message-footer{margin-top:30px;font-size:12px;color:#a4afbd}.message-footer span{color:#147fe8;font-weight:700}@media(max-width:480px){.message-container{padding:30px 20px}}
		</style></head><body>
		<div class="message-container"><div class="message-icon">!</div><h1>'.htmlspecialchars($title, ENT_QUOTES, 'UTF-8').'</h1>
		<p>'.nl2br(htmlspecialchars($text,ENT_QUOTES,'UTF-8')).'</p>
		<div class="message-info"><a href="javascript:history.back()" class="message-button">Retour au formulaire</a><div class="message-footer">Système de notification <span><a href="https://www.bel-cms.dev" target="_blank">Bel-CMS V6</a></span></div>
		</div>
		</body>
		</html>';
		return $return;
	}
}