@extends('adminlte::page')

@section('title', 'Listando de Projeto de Lei')

@section('content_header')
    <h1 class="box-title">
        <i class="fa fa-balance-scale"></i> Listando de Projeto de Lei
    </h1>

    
@stop

@section('content')

    <div class="box box-primary">
        <div class="box-body">

            <div class="box-header with-border">
                <h3 class="box-title">
                    Listando de Projeto de Lei
                </h3>

                @include('admin.projeto-lei._action', [])
            
            </div>

            @include('errors._check')

            <div class="table-responsive">

                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <td class="col-md-2">Numero da sessão</td>
                        <td class="col-md-4">Titulo</td>
                        <td class="col-md-2">Status</td>
                        <td class="col-md-1">Ir para</td>
                        <td class="col-md-2">Ação</td>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($entities as $entity)
                        <tr>
                            <td>{{ $entity->numero_lei }}</td>
                            <td>{{ $entity->titulo }}</td>
                            <td>
                            {{ \Votacao\Enum\StatusProjeto::getValue($entity->status) }}
                                
                            </td>
                            
                            <td>
                                @if( $entity->status == \Votacao\Enum\StatusProjeto::AGUARDANDO)

                                    {!! Html::decode( link_to_route('admin.projeto-lei.avancaProjeto', '<i class="fa fa-legal"></i> <span class="hidden-xs">Iniciar votação</span>', [$entity->id, \Votacao\Enum\StatusProjeto::EM_VOTACAO], ['class' => 'btn btn-default btn-sm']) ) !!}


                                @elseif( $entity->status == \Votacao\Enum\StatusProjeto::EM_VOTACAO  )


                                    {!! Html::decode( link_to_route('admin.projeto-lei.avancaProjeto', '<i class="fa fa-times"></i> <span class="hidden-xs">Finalizar votação</span>', [$entity->id, \Votacao\Enum\StatusProjeto::FINALIZADO], ['class' => 'btn btn-default btn-sm']) ) !!}

                                    @endif
                            </td>

                            <td>

                                {!! Html::decode( link_to_route('admin.projeto-lei.edit', '<i class="fa fa-edit"></i> <span class="hidden-xs">Editar</span>', [$entity->id], ['class' => 'btn btn-default btn-sm']) ) !!}
                                
                                @switch( $entity->status )

                                @case( \Votacao\Enum\StatusProjeto::EM_VOTACAO  )
                                    {!! Html::decode( link_to_route('admin.projeto-lei.painelVotacao', '<i class="fa fa-television"></i> <span class="hidden-xs">Painel de votação</span>', [$entity->id], ['class' => 'btn btn-default btn-sm', 'target'=> 'painelVotacao']) ) !!}

                                    {!! Html::decode( link_to_route('admin.projeto-lei.painelTotalQuorum', '<i class="fa fa-object-group"></i> <span class="hidden-xs">Painel de total Quorum</span>', [$entity->id], ['class' => 'btn btn-default btn-sm', 'target'=> 'painelTotalQuorum']) ) !!}
                                    {!! Html::decode( link_to_route('admin.projeto-lei.painelTotal', '<i class="fa fa-object-group"></i> <span class="hidden-xs">Painel de total</span>', [$entity->id], ['class' => 'btn btn-default btn-sm', 'target'=> 'painelTotal']) ) !!}
                                
                                @break
                                
                                @case( \Votacao\Enum\StatusProjeto::FINALIZADO  )


                                    {!! Html::decode( link_to_route('admin.projeto-lei.relatorio', '<i class="fa fa-download"></i> <span class="hidden-xs">Relatório de votação</span>', [$entity->id], ['class' => 'btn btn-default btn-sm']) ) !!}
                                
                                @break

                                @endswitch
                                {!! Html::decode( link_to_route('admin.projeto-lei.destroy', '<i class="fa fa-trash-o"></i> <span class="hidden-xs">Excluir</span>', [$entity->id], ['class' => 'btn btn-default btn-sm']) ) !!}
                                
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
