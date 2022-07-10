<?php

namespace Votacao\Repositories\Eloquent;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use Votacao\Enum\StatusProjeto;
use Votacao\Repositories\OrdemPedidoRepository;
use Votacao\Model\OrdemPedido;
use Votacao\Validators\OrdemPedidoValidator;

/**
 * Class OrdemPedidoRepositoryEloquent.
 *
 * @package namespace Votacao\Repositories\Eloquent;
 */
class OrdemPedidoRepositoryEloquent extends BaseRepository implements OrdemPedidoRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return OrdemPedido::class;
    }

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
