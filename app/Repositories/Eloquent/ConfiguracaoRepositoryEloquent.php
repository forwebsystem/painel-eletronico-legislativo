<?php

namespace Votacao\Repositories\Eloquent;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use Votacao\Repositories\ConfiguracaoRepository;
use Votacao\Model\Configuracao;
use Votacao\Validators\ConfiguracaoValidator;

/**
 * Class ConfiguracaoRepositoryEloquent.
 *
 * @package namespace Votacao\Repositories\Eloquent;
 */
class ConfiguracaoRepositoryEloquent extends BaseRepository implements ConfiguracaoRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return Configuracao::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
