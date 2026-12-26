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
	public static function renderFull ($type = null, $text = 'BEL-CMS : Alert neutral', $title = 'Alert !', $redirect = null, $color = 'red', $delay = 3)
	{
		$error = htmlspecialchars($type, ENT_QUOTES, 'UTF-8');
		// Durée du compte à rebours
		switch ($type) {
			case 'infos':
				$ico   = '<i class="fa-brands fa-readme"></i>';
				$color = '#418fde';
			break;
			case 'error':
				$ico   = '<i class="fa-solid fa-square-xmark"></i>';
				$color = '#dc3545';
			break;
			case 'success':
				$ico   = '<i class="fa-solid fa-check-double"></i>';
				$color = '#00a776';
			break;
			case 'warning':
				$ico   = '<i class="fa-solid fa-triangle-exclamation"></i>';
				$color = '#ffd43b';
			break;
		}
		$return = '	<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Notification - Bel-CMS</title><style>
.notification-top,body{align-items:center;display:flex}*{margin:0;padding:0;box-sizing:border-box}body{min-height:100vh;justify-content:center;padding:20px;background:#101114;color:#e5e5e7;font-family:Arial,sans-serif}.notification-wrapper{width:100%;max-width:520px}.notification-header{display:flex;justify-content:space-between;align-items:center;padding:0 5px 18px;border-bottom:1px solid #303036;margin-bottom:20px}.brand{font-size:19px;font-weight:700;color:#fff}.brand i{margin-right:8px;color:#aaa}.version{font-size:10px;color:#999;letter-spacing:1px}.notification{background:#19191e;border:1px solid #dc3545;border-left:5px solid;border-radius:9px;padding:25px;box-shadow:0 12px 35px rgba(0,0,0,.35)}.notification.color{border-color:#dc3545}.notification-top{gap:17px;margin-bottom:20px}.notification-icon{width:55px;height:55px;display:flex;align-items:center;justify-content:center;border-radius:10px;background:rgba(255,255,255,.15);color:'.$color.';font-size:25px}.notification-title h1{font-size:21px;color:#fff;margin-bottom:6px}.notification-title span{font-size:11px;color:'.$color.';font-weight:700;letter-spacing:1px}.notification-message{color:#c4c4ca;font-size:14px;line-height:1.7}.notification-info{margin-top:22px;padding-top:17px;border-top:1px solid #34343a;color:#92929c;font-size:12px;line-height:1.6}.notification-system{margin-top:18px;padding:12px;background:#25252b;border-radius:6px;color:#aaaab2;font-size:12px}.notification-system i{margin-right:7px;color:#ff5264}.notification-footer{text-align:center;margin-top:20px;color:#696973;font-size:11px}
				</style>
			</head>
		<body>
		<div class="notification-wrapper">
			<div class="notification-header">
				<div class="brand">
					<i class="fa-solid fa-shield-halved"></i>
					Bel-CMS
				</div>
				<div class="version">SYSTÈME DE SÉCURITÉ</div>
			</div>
			<div class="notification" style="border-color: '.$color.'">
				<div class="notification-top">
					<div class="notification-icon">
						'.$ico.'
					</div>
					<div class="notification-title">
						<h1>'.htmlspecialchars($title, ENT_QUOTES, 'UTF-8').'</h1>
					</div>
				</div>
				<div class="notification-message">
					'.nl2br(htmlspecialchars($text,ENT_QUOTES,'UTF-8')).'
				</div>
				<div class="notification-info">
					Si vous pensez qu\'il s\'agit d\'une erreur, veuillez contacter l\'administrateur du site.
				</div>';
				if ($redirect != null):
				$return .= '
				<div class="notification-system"> <i class="fa-solid fa-circle-info"></i> Vous allez être redirigé dans
					<div class="countdown" id="countdown" style="float: right;color:#FFF">'.$delay.'</div>
				</div>';
				endif;
			$return .= '
			</div>
		</div>
		<script type="text/javascript" src="/assets/plugins/fontawesome/all.min.js"></script>
		<script>
			let seconds = '.(int) $delay.';
			const countdown = document.getElementById("countdown");
			const timer = setInterval(() => {
				seconds--;
				countdown.textContent = seconds;
				if (seconds <= 0) {
					clearInterval(timer);
					window.location.href = '.json_encode($redirect).';
				}
			}, 1000);
		</script>
		</body>
		</html>';
		return $return;
	}
}