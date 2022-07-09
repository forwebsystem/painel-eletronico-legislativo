
@extends('adminlte::page')

@section('title', 'Criando uma novo Projeto de Lei')

@section('content_header')
    <h1 class="box-title">
        <i class="fa fa-balance-scale"></i> Criando uma novo Projeto de Lei
    </h1>

    
@stop

@section('content')

    <div class="box box-primary">

        <div class="box-body">

            <div class="box-header with-border">
                <div class="box-title">
                    Projeto de Lei
                </div>
                @include('admin.projeto-lei._action', [])

            </div>
            

            @include('errors._check')

            {{ Form::open(['route' => 'admin.projeto-lei.store', 'class' => 'form-horizontal form-label-left']) }}

            @include('admin.projeto-lei._form')

            <div class="form-group pull-right">
                <div class="col-md-1">
                    {{ Form::button('<span class="fa fa-save"></span> Salvar', array('class'=>'btn btn-success', 'type'=>'submit')) }}
                </div>
            </div>
            {{ Form::close() }}

    </div>

@endsection