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
                    {{ $plenarioSessao->data_inicio->format('d/m/Y H:i:s') }} - {{ $plenarioSessao->titulo }}

                </h3>
            </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="row">

                @foreach($plenarioSessao->presencas()->orderBy('created_at', 'asc')->get() as $presenca )
                        
                    <div class="col-md-6">
                        <div class="description-block bg-primary text-left text-uppercase" style='padding: 5px 15px'>
                            <h5 style='font-size: {{
                                \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_resultado_fonte', '15px')
                            }}' class="description-header">
                              {{ $presenca->created_at->format("H:i:s") }} - {{ $presenca->usuario->name  }} - {{ $presenca->usuario->partido->sigla  }} 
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
