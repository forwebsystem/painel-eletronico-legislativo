@extends('adminlte::clear')

@section('title', 'Resultado da votação')

@section('content')
<div class='lockscreen-wrapper' style="max-width:none; padding: 20px; margin:20px">
    <div class="col-md-12">

        <!-- USERS LIST -->
        <div class="box box-danger">

            <div class="box-header with-border">
                <h3 class="box-title text-bold text-info text-uppercase ">
                  {{ \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('titulo_plenario')}} <br />
                    {{ $projetoLei->numero_lei }} {{ $projetoLei->titulo }}
                </h3>
            </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="row">

              @foreach ($totais as $total)
                  
                <div class="col-sm-{{$total['columas']}} " >
                  <div class="description-block {{$total['classe']}}" >
                    <h5 style='font-size: {{
                      \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_total_fonte', '15px')
                  }}' class="description-header">{{ $total['total'] }}</h5>
                    <span style='font-size: {{
                      \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_total_fonte', '15px')
                  }}' class="description-text">{{ $total['texto']}}</span>
                  </div>
                  <!-- /.description-block -->
                </div>

              @endforeach
                <!-- /.col -->
              </div>


              <!-- /.row -->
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
