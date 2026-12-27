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
#######################################################
class News extends Modules
{
    var $models = 'News';

    public function index ()
    {   
        /** @var object $models */
        $models = $this->models;
        $d['test'] = $models->getTest();
        $this->set($d);
        $this->render ('index');
    }
}