<?php

namespace Votacao\Repositories\Eloquent;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use Votacao\Repositories\ConfiguracaoAbaRepository;
use Votacao\Model\ConfiguracaoAba;
use Votacao\Validators\ConfiguracaoAbaValidator;

/**
 * Class ConfiguracaoAbaRepositoryEloquent.
 *
 * @package namespace Votacao\Repositories\Eloquent;
 */
class ConfiguracaoAbaRepositoryEloquent extends BaseRepository implements ConfiguracaoAbaRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return ConfiguracaoAba::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
