@extends('adminlte::page')

@section('title', 'Configuração Geral')

@section('content_header')
    <h1 class="box-title">
        <i class="black fa fa-sliders"></i> Configuração Geral
    </h1>
@stop

@section('content')


    <div class="row">

        @foreach($abas as $aba)

            <div class="col-lg-3 col-xs-6">
                <!-- small box -->
                <div class="small-box bg-light-blue-gradient">
                    <div class="inner">
                        <h2>{{ $aba->titulo }}</h2>

                        <small>{{ $aba->descricao }}</small>
                    </div>
                    <div class="icon">
                        <i class="{{ $aba->icone }}"></i>
                    </div>

                    {!! Html::decode( link_to_route('admin.configuracao.configurar', 'Configure <i class="fa fa-arrow-circle-right"></i>', [$aba->id], ['class' => 'small-box-footer']) ) !!}

                </div>
            </div>

            @endforeach
    </div>


@stop