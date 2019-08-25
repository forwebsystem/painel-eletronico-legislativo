<?php

namespace Votacao\Repositories\Eloquent;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use Votacao\Repositories\PartidoRepository;
use Votacao\Model\Partido;
use Votacao\Validators\PartidoValidator;

/**
 * Class PartidoRepositoryEloquent.
 *
 * @package namespace Votacao\Repositories\Eloquent;
 */
class PartidoRepositoryEloquent extends BaseRepository implements PartidoRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return Partido::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
