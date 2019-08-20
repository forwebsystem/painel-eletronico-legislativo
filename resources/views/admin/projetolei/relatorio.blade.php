@extends('adminlte::clear')

@section('title', 'Resultado da votação')

@section('content')
<div class='lockscreen-wrapper' style="max-width:none; padding: 0px; margin:0px">
    <div class="col-md-12">
        <!-- USERS LIST -->
        <div class="box box-danger">

            <div class="box-header with-border">
                <h3 class="box-title">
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
                                    $voto = 'ABS';
                                @endphp
                                @break
                        @endswitch
                            
                        <tr>
                            <td>{{ $usuario->name  }}</td>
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
                
                <tr>
                    <td>Sim</td>
                    <td>{{ $projetoLei->getOpcao(\Votacao\Enum\VotacaoOpcao::SIM)->count() }}</td>
                </tr>
                <tr>
                    <td>Não</td>
                    <td>{{ $projetoLei->getOpcao(\Votacao\Enum\VotacaoOpcao::NAO)->count() }}</td>
                </tr>
                <tr >
                    <td>Abstençõe</td>
                    <td>{{$projetoLei->getOpcao(\Votacao\Enum\VotacaoOpcao::ABSTENCAO)->count()}}</td>
                </tr>
                <tr>
                    <td>Total</td>
                    <td>{{ $projetoLei->getPresencas()->count() }}</td>
                </tr>

                <tr>
                    <td>Quorum</td>
                    <td>{{ $projetoLei->getQuorum()->count() }}</td>
                </tr>
                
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