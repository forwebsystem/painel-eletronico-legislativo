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

                <div class="col-sm-4 border-right">
                  <div class="description-block bg-green">
                    <h5 class="description-header">{{ $projetoLei->getOpcao(\Votacao\Enum\VotacaoOpcao::SIM)->count() }}</h5>
                    <span class="description-text">SIM</span>
                  </div>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-4 border-right">
                  <div class="description-block bg-red">
                    <h5 class="description-header">{{ $projetoLei->getOpcao(\Votacao\Enum\VotacaoOpcao::NAO)->count() }}</h5>
                    <span class="description-text">NÃO</span>
                  </div>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
                <div class="col-sm-4">
                  <div class="description-block bg-blue">
                    <h5 class="description-header">{{ $projetoLei->getPresencas()->count() }}</h5>
                    <span class="description-text">TOTAL</span>
                  </div>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
              </div>
              <div class="row">
                <div class="col-sm-6 border-right">
                  <div class="description-block bg-yellow">
                    <h5 class="description-header">{{ $projetoLei->getOpcao(\Votacao\Enum\VotacaoOpcao::ABSTENCAO)->count() }}</h5>
                    <span class="description-text">ABS</span>
                  </div>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
                
                <!-- /.col -->
                <div class="col-sm-4">
                  <div class="description-block">
                    <h5 class="description-header">{{ $projetoLei->getQuorum()->count() }}</h5>
                    <span class="description-text">Quórum</span>
                  </div>
                  <!-- /.description-block -->
                </div>
                <!-- /.col -->
              </div>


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
