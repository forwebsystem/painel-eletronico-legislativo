<div class="info-box @if(is_null($projetosEmVotacao)) bg-yellow @else bg-green @endif">

    <span class="info-box-icon" style="padding-top: 20px;">
        <i class="fa @if(is_null($projetosEmVotacao)) fa-clock-o @else fa-thumbs-o-up @endif"></i>
    </span>

    <div class="info-box-content">

        @if(!is_null($projetosEmVotacao))
            <span class="info-box-text">
                {{ $projetosEmVotacao->numero_lei . ' '. $projetosEmVotacao->titulo  }}
            </span>
            <span class="info-box-number">
                {{ \Votacao\Enum\StatusProjeto::getValue( $projetosEmVotacao->status ) }}
            </span>

            <span class="progress-description">
                {{ $projetosEmVotacao->data_presenca->format('d/m/Y H:i:s') }}
            </span>
        @else 
            <span class="info-box-text">
                Sem projeto para Votação
            </span>
        @endif
    </div>

</div>