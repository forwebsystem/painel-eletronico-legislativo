@extends('adminlte::page')

@section('title', 'Configurações do sistema')

@section('content_header')
    <h1 class="box-title">
        <i class="black {{ $aba->icone }}"></i> {{ $aba->titulo }}
    </h1>

    
@stop

@section('content')

    <div class="box box-primary">

        <div class="box-header with-border">
            <h3 class="box-title">
            {{ $aba->descricao }}
            </h3>
            <div class="pull-right">
                {!! Html::decode( link_to_route('admin.configuracao.abas', 'Configure <i class="fa fa-sliders"></i>', [], ['class' => 'btn btn-default btn-sm']) ) !!}
            </div>
        
        </div>
                
        <div class="box-body">
            @include('errors._check')

            {{ Form::open(['route' => 'admin.configuracao.salvar', 'class' => 'form-horizontal form-label-left']) }}

            @foreach($aba->configuracoes as $configuracao)

                <div class="form-group">
                    <div class="col-md-12">
                        {{ \Ferramentas\Componente\AComponente::getComponente($configuracao, ['data-tipo' => 'dd']) }}
                    </div>
                </div>
            @endforeach


            <div class="form-group pull-right">
                <div class="col-md-1">
                    {{ Form::button('<span class="fa fa-save"></span> Salvar', array('class'=>'btn btn-success', 'type'=>'submit')) }}
                </div>
            </div>
            {{ Form::close() }}

        </div>
    </div>
@stop