<?php

namespace Votacao\Repositories;

use Prettus\Repository\Contracts\RepositoryInterface;

/**
 * Interface PlenarioSessaoRepository.
 *
 * @package namespace Votacao\Repositories;
 */
interface PlenarioSessaoRepository extends RepositoryInterface
{
    public function getPlenarioSessaoEmVotacao();
}
