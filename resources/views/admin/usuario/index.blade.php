@extends('adminlte::page')

@section('title', 'Listando de usuários')

@section('content_header')
    <h1 class="box-title">
        <i class="fa fa-users"></i> Listando de usuários
    </h1>

    
@stop

@section('content')

    <div class="box box-primary">
        <div class="box-body">

            <div class="box-header with-border">
                <h3 class="box-title">
                    Listando de usuários
                </h3>
                @include('admin.usuario._action', [])
                
            
            </div>

            <div class="table-responsive">

                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <td class="col-md-3">Nome</td>
                        <td class="col-md-3">E-mail</td>
                        <td class="col-md-3">Tipo</td>
                        <td class="col-md-2">Ação</td>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($entities as $entity)
                        <tr>
                            <td>
                                @if ($entity->perfil)
                                    <img src="{{ Storage::url($entity->perfil) }}" title="{{$entity->name}}">
                                @endif

                                {{ $entity->name }}
                            </td>
                            <td>{{ $entity->email }}</td>
                            <td>{{ \Votacao\Enum\TipoUsuario::getValue($entity->tipo_usuario) }}</td>
                            <td>
                                <a href="{{ route('admin.usuario.edit', $entity->id ) }}" class="btn btn-default">
                                    <span class="fa fa-edit"></span>
                                </a>
                                <a href="{{ route('admin.usuario.alterarSenha', $entity->id ) }}" class="btn btn-primary">
                                        <span class="fa fa-key"></span>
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