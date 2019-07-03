<?php

namespace Votacao\Repositories\Eloquent;

use Prettus\Repository\Eloquent\BaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use Votacao\Repositories\projeto_lei_votacaoRepository;
use Votacao\Model\ProjetoLeiVotacao;
use Votacao\Validators\ProjetoLeiVotacaoValidator;

/**
 * Class ProjetoLeiVotacaoRepositoryEloquent.
 *
 * @package namespace Votacao\Repositories\Eloquent;
 */
class ProjetoLeiVotacaoRepositoryEloquent extends BaseRepository implements ProjetoLeiVotacaoRepository
{
    /**
     * Specify Model class name
     *
     * @return string
     */
    public function model()
    {
        return ProjetoLeiVotacao::class;
    }

    

    /**
     * Boot up the repository, pushing criteria
     */
    public function boot()
    {
        $this->pushCriteria(app(RequestCriteria::class));
    }
    
}
