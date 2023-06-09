@extends('adminlte::clear')

@section('title', 'Resultado da votação')

@section('content')
<div class='lockscreen-wrapper' style="max-width:none; padding: 0px; margin:0px">
    <div class="col-md-12">
        <!-- USERS LIST -->
        <div class="box box-danger">

            <div class="box-header with-border">
                <h3 class="box-title text-uppercase">
                    {{ \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('titulo_plenario')}} <br />
                    {{ $plenarioSessao->numero_lei }} {{ $plenarioSessao->titulo }}
                </h3>
            </div>
        <!-- /.box-header -->
  
            <div class="box-body">
              <table class="table">
                <tbody class="table-bordered">
                <tr>
                  <th>Parlamentar</th>
                  <th class='col-md-2'>Hora registrada</th>
                </tr>
                
                    @foreach($plenarioSessao->sessaoPresencas()->get() as $presenca )
                           
                        <tr>
                            <td class="text-uppercase">{{ $presenca->usuario->name  }}</td>
                            <td>
                                <span>
                                    @if ($presenca->created_at)
                                        {{ $presenca->created_at->format('d/m/Y H:i:s') }}
                                    @else
                                        Sem presença                                    
                                    @endif
                                </span>
                            </td>
                        </tr>
                        
                    @endforeach

                 </tbody>
                
                <tr>
                    <td colspan="2" class="text-uppercase" style="border-bottom: solid #000;">
                        OBSERVAÇÃO: {{ $plenarioSessao->descricao }}
                    </td>
                </tr>
                <tr>
                    <td colspan="2" style="border-bottom: solid #000; padding-top: 50px;"></td>
                </tr>
                <tr>
                    <td colspan="2" style="border-bottom: solid #000; padding-top: 50px;"></td>
                </tr>
                 
              </table>
              
            </div>
        
        <!-- /.box-footer -->
        </div>
        <!--/.box -->
    </div>
@stop
<style>
    .lockscreen {
        background: #fff!important
    }
</style>