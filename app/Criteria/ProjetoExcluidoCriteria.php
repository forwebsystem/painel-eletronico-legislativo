<?php

namespace Votacao\Criteria;

use Prettus\Repository\Contracts\CriteriaInterface;
use Prettus\Repository\Contracts\RepositoryInterface;

/**
 * Class TipoInteracaoInvisivelCriteria.
 *
 * @package namespace Modules\Crm\Criteria;
 */
class ProjetoExcluidoCriteria implements CriteriaInterface
{
    /**
     * Apply criteria in query repository
     *
     * @param string              $model
     * @param RepositoryInterface $repository
     *
     * @return mixed
     */
    public function apply($model, RepositoryInterface $repository)
    {
        $table = $repository->makeModel()->getTable();
        return $model->where("{$table}.status", '!=', \Votacao\Enum\StatusProjeto::EXCLUIDO);
    }
}
