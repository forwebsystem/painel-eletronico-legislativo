<?php

namespace Votacao\Repositories\Eloquent;

use Ferramentas\Repositories\Eloquent\ABaseRepository;
use Prettus\Repository\Criteria\RequestCriteria;
use Votacao\Criteria\ProjetoExcluidoCriteria;
use Votacao\Enum\StatusProjeto;
use Votacao\Repositories\PlenarioSessaoRepository;
use Votacao\Model\PlenarioSessao;
use Votacao\Validators\PlenarioSessaoValidator;

/**
 * Class PlenarioSessaoRepositoryEloquent.
 *
 * @package namespace Votacao\Repositories\Eloquent;
 */
class PlenarioSessaoRepositoryEloquent extends ABaseRepository implements PlenarioSessaoRepository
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

    public function getPlenarioSessaoEmVotacao()
    {
        return $this
            ->makeModel()
            ->where("status", StatusProjeto::EM_VOTACAO)
            ->orderBy("data_inicio", "DESC")
            ->first();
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
