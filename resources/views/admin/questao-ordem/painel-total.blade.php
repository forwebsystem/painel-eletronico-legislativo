@extends('adminlte::clear')

@section('title', 'Resultado da Questão de ordem')

@section('content')
<div class='lockscreen-wrapper' style="max-width:none; padding: 20px; margin:20px">
    <div class="col-md-12">

        <!-- USERS LIST -->
        <div class="box box-danger">

            <div class="box-header with-border">
                <h3 class="box-title text-bold text-info text-uppercase ">
                  {{ \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('titulo_plenario')}} <br />
                    {{ $questaoOrdem->data_inicio->format('d/m/Y H:i:s') }} - {{ $questaoOrdem->titulo }}
                </h3>
            </div>
          <!-- /.box-header -->
          <div class="box-body">
              <div class="row">

                  @foreach($questaoOrdem->pedidos()->orderBy('ordem', 'asc')->get() as $pedido )
                          
                      <div class="col-md-6">
                          <div class="description-block bg-primary text-left text-uppercase" style='padding: 5px 15px'>
                              <h5 style='font-size: {{
                                  \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_resultado_fonte', '15px')
                              }}' class="description-header">
                                 {{ $pedido->ordem}}º - {{ $pedido->usuario->name  }} - {{ $pedido->usuario->sigla  }} 
                              </h5>
                          </div>
                      </div>

                      
                  @endforeach

                  
              </div>
          </div>
          <!-- /.widget-user -->

    </div>
</div>
@stop

<style>
    .lockscreen {
        background: {{ \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_total_cor', '#d2d6de') }}!important
    }
    .box-danger {
        background: {{ \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_total_cor_painel', '#fff')}}!important
    }
</style>

<script>
    var tempoReload = '{{ \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_total_tempo_recarregar','5')}}';
    setTimeout(function(){
         location.reload();
    }, tempoReload * 1000);
</script>
