@if( is_null( $plenariaSessao ))
<div class="info-box bg-yellow">

    <span class="info-box-icon" >
        <i class="fa fa-clock-o"></i>
    </span>

    <div class="info-box-content">

        <span class="info-box-text">
            Sem sessão do plenário
        </span>

    </div>

</div>

@else 

<div class="box box-widget widget-user">
    <!-- Add the bg color to the header using any of the bg-* classes -->
    
    <div class="widget-user-header bg-aqua-active">
        <h3 class="widget-user-username">
            {{ $plenariaSessao->data_inicio->format('d/m/Y') . ' - ' .$plenariaSessao->titulo  }}
        </h3>
        <h5 class="widget-user-desc">
            @if( is_null($presencaRegistrada) )
                {{ \Votacao\Enum\StatusProjeto::getValue( $plenariaSessao->status ) }}
            @else
                Projeto já registrado a presença
            @endif
        </h5>
    </div>

    @if( is_null($presencaRegistrada) )
        {{ Form::model($plenariaSessao, ['route' => ['admin.plenario-sessao.registrarPresenaca', $plenariaSessao->id ], 'class' => 'form-horizontal form-label-left', 'method' => 'post']) }}
            <div class="box-footer">
                <div class="row">
                    
                    <div class="col-md-12 text-center">
                        <button type='submit' data-tipo='sim' value='2' class='btn btn-lg btn-success'>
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
    $('[data-tipo=sim]').on('click', function(event){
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