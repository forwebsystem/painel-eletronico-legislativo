
@extends('adminlte::page')

@section('title', 'Criando uma novo usuario')

@section('content_header')
    <h1 class="box-title">
        <i class="fa fa-users"></i> Criando uma novo usuario
    </h1>

    
@stop

@section('content')

    <div class="box box-primary">

        <div class="box-body">

            <div class="box-header with-border">
                <div class="box-title">
                    <i class="black fa fa-edit"></i>
                    Usuario
                </div>
                @include('admin.usuario._action', [])

            </div>
            

            @include('errors._check')

            {{ Form::open(['route' => 'admin.usuario.store', 'class' => 'form-horizontal form-label-left', 'enctype' => 'multipart/form-data']) }}

            @include('admin.usuario._form')

            <div class="form-group pull-right">
                <div class="col-md-1">
                    {{ Form::button('<span class="fa fa-save"></span> Salvar', array('class'=>'btn btn-success', 'type'=>'submit')) }}
                </div>
            </div>
            {{ Form::close() }}

    </div>

@endsection