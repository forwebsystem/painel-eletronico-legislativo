@extends('adminlte::clear')

@section('title', 'Resultado da votação')

@section('content')
<div class='lockscreen-wrapper' style="max-width:none; padding: 20px; margin:20px">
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
            <div class="row">

                @if( $projetoLei->status !== \Votacao\Enum\StatusProjeto::EM_VOTACAO)
                    <div class="col-md-12">
                        <div class=" alert alert-danger">
                            Só e possível acessar informações de projeto em votação
                        </div>
                    </div>
                @else 
                    @foreach($usuarios as $usuario )

                        @php 
                            $bgColor = 'bg-gray'; 
                        @endphp

                        @foreach ($projetoLei->presencas as $presenca)
                        
                            @if( $presenca->usuario->id != $usuario->id)
                                @continue
                            @endif
                            
                            @if(is_null($presenca->votacao))
                                @php 
                                    $bgColor = 'bg-yellow';
                                @endphp
                                @continue
                            @endif
                            
                            @switch($presenca->votacao->opcao)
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
                            @endswitch

                        @endforeach
                            
                        <div class="col-md-6">
                            <div class="description-block {{ $bgColor }} text-left" style='padding: 5px 15px'>
                                <h5 class="description-header">{{ $usuario->name  }}</h5>
                            </div>
                        </div>

                    @endforeach
                @endif
                
            </div>
        </div>
        <!-- /.box-body -->
        
        <!-- /.box-footer -->
        </div>
        <!--/.box -->
    </div>
@stop

<script>
    setTimeout(function(){
        location.reload();
    }, 5000);
</script>
