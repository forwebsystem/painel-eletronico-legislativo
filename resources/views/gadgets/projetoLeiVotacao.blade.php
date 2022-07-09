@if( is_null( $projetosEmVotacao ))
<div class="info-box bg-yellow">

    <span class="info-box-icon" >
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
            @if( is_null($presencaRegistrada) )
                {{ \Votacao\Enum\StatusProjeto::getValue( $projetosEmVotacao->status ) }}
            @else
                Projeto já registrado a presenja
            @endif
        </h5>
    </div>

    @if( is_null($presencaRegistrada) )
        {{ Form::model($projetosEmVotacao, ['route' => ['admin.projeto-lei.votar', $projetosEmVotacao->id ], 'class' => 'form-horizontal form-label-left', 'method' => 'post']) }}
            <div class="box-footer">
                <div class="row">
                    <div class="col-md-4 col-xs-4 border-right text-center">
                        <button type='submit' data-tipo='votar' value='1' class='btn btn-lg btn-danger'>
                                Não
                        </button>
                        <!-- /.description-block -->
                    </div>
                    <!-- /.col -->
                    <div class="col-md-4 col-xs-4 border-right text-center">
                        
                        <button type='submit' data-tipo='votar' value='3' class='btn btn-lg btn-warning'>
                            ABS
                        </button>
                    </div>
                    <div class="col-md-4 col-xs-4 text-center">
                        <button type='submit' data-tipo='votar' value='2' class='btn btn-lg btn-success'>
                            Sim
                        </button>
                        <!-- /.description-block -->
                    </div>
                    <!-- /.col -->
                
                <!-- /.col -->
                </div>
                <!-- /.row -->
            </div>
        {{ Form::close() }}

    @endif

</div>

@endif

<script>
    $('[data-tipo=votar]').on('click', function(event){
        event.preventDefault();

        var botao = $(this),
        gadget = botao.parents("gadget"),
        url = botao.parents('form').attr('action'),
        dados = {
            'tipo' : botao.attr('value')
        } 
        objAjax.sendJson ( url, dados, 
        function(resultado){

            alertify.success(resultado.mensagem)
            carregarConteudoGadget(gadget);
            
        }, 
        function(falha){

            alertify.error(falha.mensagem);
            carregarConteudoGadget(gadget);

        }, false, 'POST')
    });

</script>