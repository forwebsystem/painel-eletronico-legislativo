<?php
/**
 * Created by PhpStorm.
 * User: joaopaulo
 * Date: 17/04/18
 * Time: 17:53
 */

namespace Ferramentas\Model;

use Illuminate\Database\Eloquent\Model;
use Prettus\Repository\Contracts\Transformable;
use OwenIt\Auditing\Contracts\Auditable as AuditableContract;
use Prettus\Repository\Traits\TransformableTrait;
use OwenIt\Auditing\Auditable;
use Collective\Html\Eloquent\FormAccessible;


abstract class AModel extends Model implements Transformable, AuditableContract
{
    use TransformableTrait, Auditable, FormAccessible;

    public function preSave(): array
    {
        return [];
    }

}