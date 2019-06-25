<?php

namespace Votacao\Repositories\Eloquent;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use Votacao\Repositories\ProjetoLeiPresencaRepository;
use Votacao\Model\ProjetoLeiPresenca;
use Votacao\Validators\ProjetoLeiPresencaValidator;

/**
 * Class ProjetoLeiPresencaRepositoryEloquent.
 *
 * @package namespace Votacao\Repositories\Eloquent;
 */
class ProjetoLeiPresencaRepositoryEloquent extends BaseRepository implements ProjetoLeiPresencaRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return ProjetoLeiPresenca::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
