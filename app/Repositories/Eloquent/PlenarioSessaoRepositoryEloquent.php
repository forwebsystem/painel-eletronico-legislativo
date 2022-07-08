<?php

namespace Votacao\Repositories\Eloquent;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use Votacao\Repositories\PlenarioSessaoRepository;
use Votacao\Model\PlenarioSessao;
use Votacao\Validators\PlenarioSessaoValidator;

/**
 * Class PlenarioSessaoRepositoryEloquent.
 *
 * @package namespace Votacao\Repositories\Eloquent;
 */
class PlenarioSessaoRepositoryEloquent extends BaseRepository implements PlenarioSessaoRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return PlenarioSessao::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
