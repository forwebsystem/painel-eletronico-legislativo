<?php

namespace Votacao\Repositories;

use Prettus\Repository\Contracts\RepositoryInterface;

/**
 * Interface QuestaoOrdemRepository.
 *
 * @package namespace Votacao\Repositories;
 */
interface QuestaoOrdemRepository extends RepositoryInterface
{
    public function getOrdemPedidoEmVotacao();
}
