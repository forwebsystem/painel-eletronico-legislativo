@extends('adminlte::page')

@section('title', 'Listando de Ponto eletrônico')

@section('content_header')
    <h1 class="box-title">
        <i class="fa fa-balance-scale"></i> Listando de Ponto eletrônico
    </h1>

    
@stop

@section('content')

    <div class="box box-primary">
        <div class="box-body">

            <div class="box-header with-border">
                <h3 class="box-title">
                    Listando de Ponto eletrônico
                </h3>

                @include('admin.plenario-sessao._action', [])
            
            </div>

            @include('errors._check')

            <div class="table-responsive">

                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <td class="col-md-4">Titulo</td>
                        <td class="col-md-2">Vigência</td>
                        <td class="col-md-2">Status</td>
                        <td class="col-md-1">Ir para</td>
                        <td class="col-md-2">Ação</td>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($entities as $entity)
                        <tr>
                            <td>{{ $entity->titulo }}</td>
                            <td>
                                @if ($entity->data_inicio)
                                    {{ $entity->data_inicio->format('d/m/Y')}} 
                                @endif
                                @if ($entity->data_fim)
                                    à {{ $entity->data_fim->format('d/m/Y') }}
                                @endif
                            </td>
                            <td>
                            {{ \Votacao\Enum\StatusProjeto::getValue($entity->status) }}
                                
                            </td>
                            <td>
                                @if( $entity->status == \Votacao\Enum\StatusProjeto::AGUARDANDO)
                                    {!! Html::decode( link_to_route('admin.plenario-sessao.avancaProjeto', '<i class="fa fa-legal"></i> <span class="hidden-xs">Iniciar votação</span>', [$entity->id, \Votacao\Enum\StatusProjeto::EM_VOTACAO], ['class' => 'btn btn-default btn-sm']) ) !!}
                                @elseif( $entity->status == \Votacao\Enum\StatusProjeto::EM_VOTACAO  )
                                    {!! Html::decode( link_to_route('admin.plenario-sessao.avancaProjeto', '<i class="fa fa-times"></i> <span class="hidden-xs">Finalizar votação</span>', [$entity->id, \Votacao\Enum\StatusProjeto::FINALIZADO], ['class' => 'btn btn-default btn-sm']) ) !!}
                                @endif
                            </td>

                            <td>

                                {!! Html::decode( link_to_route('admin.plenario-sessao.edit', '<i class="fa fa-edit"></i> <span class="hidden-xs">Editar</span>', [$entity->id], ['class' => 'btn btn-default btn-sm']) ) !!}
                                
                                @if( $entity->status == \Votacao\Enum\StatusProjeto::FINALIZADO  )
                                    {!! Html::decode( link_to_route('admin.plenario-sessao.relatorio', '<i class="fa fa-download"></i> <span class="hidden-xs">Relatório de votação</span>', [$entity->id], ['class' => 'btn btn-default btn-sm']) ) !!}
                                @elseif( $entity->data_inicio !== null  )
                                    {!! Html::decode( link_to_route('admin.plenario-sessao.painel-total', '<i class="fa fa-check"></i> <span class="hidden-xs">Total de presença</span>', [$entity->id], ['class' => 'btn btn-default btn-sm']) ) !!}
                                    {!! Html::decode( link_to_route('admin.plenario-sessao.painel', '<i class="fa fa-television"></i> <span class="hidden-xs">Painel de presença</span>', [$entity->id], ['class' => 'btn btn-default btn-sm']) ) !!}
                                @endif

                                {!! Html::decode( link_to_route('admin.plenario-sessao.destroy', '<i class="fa fa-trash-o"></i> <span class="hidden-xs">Excluir</span>', [$entity->id], ['class' => 'btn btn-default btn-sm']) ) !!}
                                
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>

            {!! $entities->render() !!}

            </div>
    </div>

@stop