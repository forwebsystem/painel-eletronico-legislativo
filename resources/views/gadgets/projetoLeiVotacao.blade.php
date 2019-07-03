@if( is_null( $projetosEmVotacao ))
<div class="info-box bg-yellow">

    <span class="info-box-icon" style="padding-top: 20px;">
        <i class="fa fa-clock-o"></i>
    </span>

    <div class="info-box-content">

        <span class="info-box-text">
            Sem projeto para Votação
        </span>

    </div>

</div>

@else 

<div class="box box-widget widget-user">
    <!-- Add the bg color to the header using any of the bg-* classes -->
    
    <div class="widget-user-header bg-aqua-active">
        <h3 class="widget-user-username">
         {{ $projetosEmVotacao->numero_lei . ' '. $projetosEmVotacao->titulo  }}
         </h3>
        <h5 class="widget-user-desc">
        {{ \Votacao\Enum\StatusProjeto::getValue( $projetosEmVotacao->status ) }}
        </h5>
    </div>

    <div class="box-footer">
        <div class="row">
            <div class="col-md-4 border-right text-center">
                <button class='btn btn-circulo btn-lg btn-danger'>
                    Não
                </button>
                <!-- /.description-block -->
            </div>
            <!-- /.col -->
            <div class="col-md-4 text-center">
                <button class='btn btn-lg btn-warning'>
                    ABS
                </button>
            </div>
            <div class="col-md-4 border-right text-center">
                <button class='btn img-circle btn-lg btn-success'>
                    Sim
                </button>
                <!-- /.description-block -->
            </div>
            <!-- /.col -->
         
        <!-- /.col -->
        </div>
        <!-- /.row -->
    </div>

</div>

@endif