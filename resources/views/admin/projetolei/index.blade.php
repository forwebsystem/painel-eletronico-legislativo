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

                @include('admin.projetolei._action', [])
            
            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <td class="col-md-2">Numero da Lei</td>
                        <td class="col-md-4">Titulo</td>
                        <td class="col-md-3">Status</td>
                        <td class="col-md-2">Ação</td>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($entities as $entity)
                        <tr>
                            <td>{{ $entity->numero_lei }}</td>
                            <td>{{ $entity->titulo }}</td>
                            <td>{{ \Votacao\Enum\StatusProjeto::getValue($entity->status) }}</td>
                            <td>
                                <a href="{{ route('admin.projetolei.edit', $entity->id ) }}" class="btn btn-default">
                                    <span class="fa fa-edit"></span>
                                </a>

                                <a href="{{ route('admin.projetolei.painelVotacao', $entity->id ) }}" title='Painel de votação' target='painelVotacao' class="btn btn-default">
                                    <span class="fa fa-television"></span>
                                </a>

                                <a href="{{ route('admin.projetolei.painelTotal', $entity->id ) }}" title='Painel de total' target='painelTotal' class="btn btn-default">
                                    <span class="fa fa-object-group"></span>
                                </a>
                                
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