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
                    {{ $projetoLei->numero_lei }} {{ $projetoLei->titulo }}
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
                
                    @foreach($projetoLei->getQuorum()->orderBy('name', 'asc')->get() as $usuario )

                        @switch($usuario->opcao)
                            @case('1')
                                @php 
                                    $bgColor = 'bg-red';
                                    $voto = 'Não';
                                @endphp
                                @break
                            @case('2')
                                @php 
                                    $bgColor = 'bg-green'; 
                                    $voto = 'Sim';
                                @endphp
                                @break
                            @case('3')
                                @php 
                                    $bgColor = 'bg-yellow';
                                    $voto = 'ABS';
                                @endphp
                                @break
                            @default
                                @php 
                                    $bgColor = 'bg-gray';
                                    $voto = 'Vereador ausente';
                                    // Presidente da Câmara (GILSÃO MEU POVO, users.id 18): não vota quando preside
                                    if (stripos($usuario->name, 'gils') !== false) { $voto = 'Presidindo a sessão'; }
                                @endphp
                                @break
                        @endswitch
                            
                        <tr>
                            <td class="text-uppercase">{{ $usuario->name  }}</td>
                            <td>
                                <span class="badge {{ $bgColor }}"> {{ $voto }}</span>
                            </td>
                        </tr>
                        
                    @endforeach

                 </tbody>
              </table>
              <hr />
             
              <table class="table table-bordered">
                <tbody>
                <tr>
                  <th>Opção</th>
                  <th class='col-md-2'>Quantidade</th>
                </tr>
                
                @foreach ($totais as $total)
                    <tr>
                        <td>{{ $total['texto']}}</td>
                        <td>{{ $total['total'] }}</td>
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
