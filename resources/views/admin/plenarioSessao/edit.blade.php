@extends('adminlte::page')

@section('title', 'Editando uma Sessões de plenário')

@section('content_header')
    <h1 class="box-title">
        <i class="fa fa-balance-scale"></i> Editando uma Sessões de plenário
    </h1>

    
@stop

@section('content')

    <div class="box box-primary">

        <div class="box-body">

            <div class="box-header with-border">
                <div class="box-title">
                    Sessões de plenário - <b>{{ $entity->titulo }}</b>
                </div>
                @include('admin.plenarioSessao._action', ['id' => $entity->id])

            </div>
        
            
            @include('errors._check')

            {{ Form::model($entity, ['route' => ['admin.plenarioSessao.update', $entity->id ], 'class' => 'form-horizontal form-label-left', 'method' => 'put']) }}

            @include('admin.plenarioSessao._form')

            <div class="form-group pull-right">
                <div class="col-md-1">
                    {{ Form::button('<span class="fa fa-save"></span> Editar', array('class'=>'btn btn-success', 'type'=>'submit')) }}
                </div>
            </div>

            {{ Form::close() }}

        </div>
    </div>

@stop