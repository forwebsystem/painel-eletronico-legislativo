
@extends('adminlte::page')

@section('title', 'Criando uma nova Sessões de plenário')

@section('content_header')
    <h1 class="box-title">
        <i class="fa fa-balance-scale"></i> Criando uma novo Sessões de plenário
    </h1>

    
@stop

@section('content')

    <div class="box box-primary">

        <div class="box-body">

            <div class="box-header with-border">
                <div class="box-title">
                    Sessões de plenário
                </div>
                @include('admin.plenario-sessao._action', [])

            </div>
            

            @include('errors._check')

            {{ Form::open(['route' => 'admin.plenario-sessao.store', 'class' => 'form-horizontal form-label-left']) }}

            @include('admin.plenario-sessao._form')

            <div class="form-group pull-right">
                <div class="col-md-1">
                    {{ Form::button('<span class="fa fa-save"></span> Salvar', array('class'=>'btn btn-success', 'type'=>'submit')) }}
                </div>
            </div>
            {{ Form::close() }}

    </div>

@endsection