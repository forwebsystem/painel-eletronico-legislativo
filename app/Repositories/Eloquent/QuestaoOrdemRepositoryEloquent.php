<?php

namespace Votacao\Repositories\Eloquent;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use Votacao\Repositories\QuestaoOrdemRepository;
use Votacao\Model\QuestaoOrdem;
use Votacao\Validators\QuestaoOrdemValidator;
use Votacao\Criteria\ProjetoExcluidoCriteria;

/**
 * Class QuestaoOrdemRepositoryEloquent.
 *
 * @package namespace Votacao\Repositories\Eloquent;
 */
class QuestaoOrdemRepositoryEloquent extends BaseRepository implements QuestaoOrdemRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return QuestaoOrdem::class;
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
