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
                        <div class="description-block {{ $bgColor }} text-left" style='padding: 5px 15px'>
                            <h5 style='font-size: 25px' class="description-header">
                            {{ $usuario->name  }}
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

<script>
    setTimeout(function(){
        location.reload();
    }, 5000);
</script>
