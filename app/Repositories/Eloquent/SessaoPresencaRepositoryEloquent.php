<?php

namespace Votacao\Repositories\Eloquent;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use Votacao\Repositories\SessaoPresencaRepository;
use Votacao\Model\SessaoPresenca;
use Votacao\Validators\SessaoPresencaValidator;

/**
 * Class SessaoPresencaRepositoryEloquent.
 *
 * @package namespace Votacao\Repositories\Eloquent;
 */
class SessaoPresencaRepositoryEloquent extends BaseRepository implements SessaoPresencaRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return SessaoPresenca::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
