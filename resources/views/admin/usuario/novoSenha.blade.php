
@extends('adminlte::page')

@section('title', 'Alterando a senha do usuario')

@section('content_header')
    <h1 class="box-title">
        <i class="fa fa-key"></i> Alterando a senha do usuario
    </h1>

    
@stop

@section('content')

    <div class="box box-primary">

        <div class="box-body">

            <div class="box-header with-border">
                <div class="box-title">
                    <i class="black fa fa-keys"></i>
                    Alterando a senha de - {{$usuario->name}}
                </div>
                @include('admin.usuario._action', ['id' =>  $usuario->id])

            </div>
            

            @include('errors._check')

            {{ Form::open(['route' => ['admin.usuario.atualizarSenha',$usuario->id], 'class' => 'form-horizontal form-label-left']) }}

            <div class="form-group">
                <div class="col-md-4">
                    {{ Form::label('password', 'Senha') }}
                    {{ Form::password('password', ['class' => 'form-control']) }}
                </div>
            </div>
            <div class="form-group">
                <div class="col-md-4">
                    {{ Form::hidden('id') }}
                    {{ Form::label('password_confirmation', 'Confirma senha') }}
                    {{ Form::password('password_confirmation', ['class' => 'form-control']) }}
                </div>
            
            </div>
                

            <div class="form-group pull-right">
                <div class="col-md-1">
                    {{ Form::button('<span class="fa fa-save"></span> Salvar', array('class'=>'btn btn-success', 'type'=>'submit')) }}
                </div>
            </div>
            {{ Form::close() }}

    </div>

@endsection