@extends('adminlte::clear')

@section('title', 'Resultado Pedido de questão de ordem')

@section('content')
<div class='lockscreen-wrapper' style="max-width:none; padding: 0px; margin:0px">
    <div class="col-md-12">
        <!-- USERS LIST -->
        <div class="box box-danger">

            <div class="box-header with-border">
                <h3 class="box-title text-uppercase">
                    {{ \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('titulo_plenario')}} <br />
                    {{ $questaoOrdem->data_inicio->format('d/m/Y H:i:s') }} - {{ $questaoOrdem->titulo }}

                </h3>
            </div>
        <!-- /.box-header -->
  
            <div class="box-body">
              <table class="table table-bordered">
                <tbody>
                <tr>
                  <th>Parlamentar</th>
                  <th class='col-md-2'>Opção escolhida</th>
                </tr>
                
                    @foreach($questaoOrdem->pedidos()->orderBy('ordem', 'asc')->get() as $pedido )

                        <tr>
                            <td class="text-uppercase">{{ $pedido->ordem }}º) {{ $pedido->usuario->name  }}</td>
                            <td>
                                <span>{{ $pedido->created_at->format('d/m/Y H:i:s') }}</span>
                            </td>
                        </tr>
                        
                    @endforeach

                 </tbody>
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