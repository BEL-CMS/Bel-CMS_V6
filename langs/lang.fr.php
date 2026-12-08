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
$array = array(
	#####################################
	# Langue - DEFAUT
	#####################################
	'LG_DEFAULT_AVATAR'                      => 'assets/img/avatar/dummy-avatar.jpg',
	'LG_DEFAULT_COLOR_USERNAME'              => '#000',
	'LG_BOT'                                 => 'Robot',
	'LG_NO_NAME'                             => 'Pas de Nom',
    'LG_SAVE'                                => 'Enregistrer',
    'LG_CANCEL'                              => 'Annuler',
    'LG_DELETE'                              => 'Supprimer',
    'LG_EDIT'                                => 'Modifier',
    'LG_BACK'                                => 'Retour',
    'LG_ENTER'                               => 'Entrer',
  	#####################################
	# Langue - Erreur
	#####################################
    'LG_ERROR_404_TITLE'                     => 'Page introuvable',
    'LG_ERROR_404_MESSAGE'                   => 'La page demandée n’existe pas ou n’est plus disponible.',
);
foreach ($array as $constant => $value) {
	if (!defined($constant)) {
		define($constant, $value);
	}
}
unset($array);