<?php
/**
 * Created by PhpStorm.
 * User: joaopaulo
 * Date: 17/05/18
 * Time: 22:29
 */

namespace Ferramentas\Observes;


use \Cache;
use Ferramentas\Model\AModel;

/**
 * @package Ferramentas\Observes
 * @method void saving(AModel $model) Antes de salvar
 * @method void created(AModel $model) Depois de salvar
 * @method void deleting(AModel $model) Antes de deletar
 * @method void deleted(AModel $model) Depois de deletar
 */
abstract class AObserver
{

    protected function clearCacheTags($tags)
    {
        Cache::tags($tags)->flush();
    }

    protected function clearCacheSections($section)
    {
        Cache::section($section)->flush();
    }

}