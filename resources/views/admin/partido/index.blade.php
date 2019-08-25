@extends('adminlte::page')

@section('title', 'Listando de partidos')

@section('content_header')
    <h1 class="box-title">
        <i class="fa fa-users"></i> Listando de partidos
    </h1>

    
@stop

@section('content')

    <div class="box box-primary">
        <div class="box-body">

            <div class="box-header with-border">
                <h3 class="box-title">
                    Listando de partidos
                </h3>
                @include('admin.partido._action', [])
                
            
            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <td class="col-md-3">Sigla</td>
                        <td class="col-md-8">Descição</td>
                        <td class="col-md-2">Ação</td>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($entities as $entity)
                        <tr>
                            <td>{{ $entity->sigla }}</td>
                            <td>{{ $entity->descricao }}</td>
                            <td>
                                <a href="{{ route('admin.partido.edit', $entity->id ) }}" class="btn btn-default">
                                    <span class="fa fa-edit"></span>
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