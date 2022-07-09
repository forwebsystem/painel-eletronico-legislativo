
@extends('adminlte::page')

@section('title', 'Criando uma nova Questão de Ordem')

@section('content_header')
    <h1 class="box-title">
        <i class="fa fa-balance-scale"></i> Criando uma novo Questão de Ordem
    </h1>

    
@stop

@section('content')

    <div class="box box-primary">

        <div class="box-body">

            <div class="box-header with-border">
                <div class="box-title">
                    Sessões de plenário
                </div>
                @include('admin.questao-ordem._action', [])

            </div>
            

            @include('errors._check')

            {{ Form::open(['route' => 'admin.questao-ordem.store', 'class' => 'form-horizontal form-label-left']) }}

            @include('admin.questao-ordem._form')

            <div class="form-group pull-right">
                <div class="col-md-1">
                    {{ Form::button('<span class="fa fa-save"></span> Salvar', array('class'=>'btn btn-success', 'type'=>'submit')) }}
                </div>
            </div>
            {{ Form::close() }}

    </div>

@endsection