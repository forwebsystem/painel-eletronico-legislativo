@extends('adminlte::clear')

@section('title', 'Resultado da votação')

@section('content')
<div class='lockscreen-wrapper' style="max-width:none; padding: 20px; margin:20px">
    <div class="col-md-12">
        <!-- USERS LIST -->
        <div class="box box-danger">

            <div class="box-header with-border">
                <h3 class="box-title text-info text-uppercase" style='font-size: {{
                                \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_resultado_fonte', '15px')
                            }}'>
                    {{ \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('titulo_plenario')}} <br />
                    {{ $projetoLei->numero_lei }} {{ $projetoLei->titulo }}
                </h3>
            </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="row">

                @foreach($projetoLei->getQuorum()->orderBy('name', 'asc')->get() as $usuario )

                    @switch($usuario->opcao)
                        @case('1')
                            @php 
                                $bgColor = 'bg-red';
                            @endphp
                            @break
                        @case('2')
                            @php 
                                $bgColor = 'bg-green'; 
                            @endphp
                            @break
                        @case('3')
                            @php 
                                $bgColor = 'bg-yellow';
                            @endphp
                            @break
                        @default
                            @php 
                                $bgColor = 'bg-gray';
                            @endphp
                            @break
                    @endswitch
                        
                    <div class="col-md-6">
                        <div class="description-block {{ $bgColor }} text-left text-uppercase" style='padding: 5px 15px'>
                            <h5 style='font-size: {{
                                \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_resultado_fonte', '15px')
                            }}' class="description-header">
                                {{ $usuario->name  }} - {{ $usuario->sigla  }} 
                            </h5>
                        </div>
                    </div>

                    
                @endforeach

                
            </div>
        </div>
        <!-- /.box-body -->
        
        <!-- /.box-footer -->
        </div>
        <!--/.box -->
    </div>
@stop

<style>
    .lockscreen {
        background: {{ \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_resultado_cor', '#d2d6de') }}!important
    }
    .box-danger {
        background: {{ \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_resultado_cor_painel', '#fff')}}!important
    }
</style>

<script>
    var tempoReload = '{{ \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_resultado_tempo_recarregar','5')}}';
    setTimeout(function(){
         location.reload();
    }, tempoReload * 1000);
</script>
