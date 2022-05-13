<?php

namespace Votacao\Repositories\Eloquent;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use Votacao\Repositories\ProjetoLeiRepository;
use Votacao\Model\ProjetoLei;
use Votacao\Validators\ProjetoLeiValidator;
use Votacao\Criteria\ProjetoExcluidoCriteria;

/**
 * Class ProjetoLeiRepositoryEloquent.
 *
 * @package namespace Votacao\Repositories\Eloquent;
 */
class ProjetoLeiRepositoryEloquent extends BaseRepository implements ProjetoLeiRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return ProjetoLei::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
        $this->pushCriteria(app(ProjetoExcluidoCriteria::class));
    }
    
}
