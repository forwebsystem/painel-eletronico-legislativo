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

                <div class="col-sm-4 border-right">
                  <div class="description-block bg-green">
                    <h5 class="description-header">{{ $totalSim }}</h5>
                    <span class="description-text">SIM</span>
                  </div>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-4 border-right">
                  <div class="description-block bg-red">
                    <h5 class="description-header">{{ $totalNao }}</h5>
                    <span class="description-text">NÃO</span>
                  </div>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-4">
                  <div class="description-block bg-blue">
                    <h5 class="description-header">{{ $total }}</h5>
                    <span class="description-text">TOTAL</span>
                  </div>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
              </div>
              <div class="row">
                <div class="col-sm-6 border-right">
                  <div class="description-block bg-yellow">
                    <h5 class="description-header">{{ $totalAbs }}</h5>
                    <span class="description-text">ABS</span>
                  </div>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
                
                <!-- /.col -->
                <div class="col-sm-4">
                  <div class="description-block">
                    <h5 class="description-header">{{ $quorum }}</h5>
                    <span class="description-text">Quórum</span>
                  </div>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
              </div>

              @endif

              <!-- /.row -->
            </div>
          </div>
          <!-- /.widget-user -->

    </div>
</div>
@stop

<script>
    setTimeout(function(){
        location.reload();
    }, 5000);
</script>
