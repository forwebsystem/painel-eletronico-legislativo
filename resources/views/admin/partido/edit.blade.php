@extends('adminlte::page')

@section('title', 'Editando uma partido')

@section('content_header')
    <h1 class="box-title">
        <i class="fa fa-users"></i> Editando uma partido
    </h1>

    
@stop

@section('content')

    <div class="box box-primary">

        <div class="box-body">

            <div class="box-header with-border">
                <div class="box-title">
                    <i class="black fa fa-edit"></i>
                    Partido - <b>{{ $entity->name }}</b>
                </div>
                @include('admin.partido._action', ['id' => $entity->id])

            </div>
        
            
            @include('errors._check')

            {{ Form::model($entity, ['route' => ['admin.partido.update', $entity->id ], 'class' => 'form-horizontal form-label-left', 'method' => 'put']) }}

            @include('admin.partido._form')

            <div class="form-group pull-right">
                <div class="col-md-1">
                    {{ Form::button('<span class="fa fa-save"></span> Editar', array('class'=>'btn btn-success', 'type'=>'submit')) }}
                </div>
            </div>

            {{ Form::close() }}

        </div>
    </div>

@stop