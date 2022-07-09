@extends('adminlte::page')

@section('title', 'Editando uma Projeto de lei')

@section('content_header')
    <h1 class="box-title">
        <i class="fa fa-balance-scale"></i> Editando uma Projeto de lei
    </h1>

    
@stop

@section('content')

    <div class="box box-primary">

        <div class="box-body">

            <div class="box-header with-border">
                <div class="box-title">
                    Projeto de lei - <b>{{ $entity->titulo }}</b>
                </div>
                @include('admin.projeto-lei._action', ['id' => $entity->id])

            </div>
        
            
            @include('errors._check')

            {{ Form::model($entity, ['route' => ['admin.projeto-lei.update', $entity->id ], 'class' => 'form-horizontal form-label-left', 'method' => 'put']) }}

            @include('admin.projeto-lei._form')

            <div class="form-group pull-right">
                <div class="col-md-1">
                    {{ Form::button('<span class="fa fa-save"></span> Editar', array('class'=>'btn btn-success', 'type'=>'submit')) }}
                </div>
            </div>

            {{ Form::close() }}

        </div>
    </div>

@stop