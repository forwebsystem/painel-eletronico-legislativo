
@extends('adminlte::page')

@section('title', 'Criando uma novo partido')

@section('content_header')
    <h1 class="box-title">
        <i class="fa fa-users"></i> Criando uma novo partido
    </h1>

    
@stop

@section('content')

    <div class="box box-primary">

        <div class="box-body">

            <div class="box-header with-border">
                <div class="box-title">
                    <i class="black fa fa-edit"></i>
                    partido
                </div>
                @include('admin.partido._action', [])

            </div>
            

            @include('errors._check')

            {{ Form::open(['route' => 'admin.partido.store', 'class' => 'form-horizontal form-label-left']) }}

            @include('admin.partido._form')

            <div class="form-group pull-right">
                <div class="col-md-1">
                    {{ Form::button('<span class="fa fa-save"></span> Salvar', array('class'=>'btn btn-success', 'type'=>'submit')) }}
                </div>
            </div>
            {{ Form::close() }}

    </div>

@endsection