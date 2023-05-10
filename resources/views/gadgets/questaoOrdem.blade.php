@if( is_null( $questaoOrdem ))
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
            @if ($questaoOrdem->data_inicio != null)
                {{ $questaoOrdem->data_inicio->format('d/m/Y') . ' - '  }}
            @endif
            {{ $questaoOrdem->titulo  }}
        </h3>
        <nav class="nav">
            @foreach ($questaoOrdem->pedidoUsuario(auth()->user()) as $pedido)
                <h3 class="nav-link disabled">{{ $pedido->ordem }}º</h3>
            @endforeach
        </nav>
    </div>

    @if($questaoOrdem->pedidoUsuario(auth()->user())->count() == 0)
    {{ Form::model($questaoOrdem, ['route' => ['admin.questao-ordem.registrarPresenaca', $questaoOrdem->id ], 'class' => 'form-horizontal form-label-left', 'method' => 'post']) }}
        <div class="box-footer">
            <div class="row">
                
                <div class="col-md-12 text-center">
                    <button type='submit' data-tipo='questaoOrdem' value='2' class='btn btn-lg btn-primary'>
                        PEDIR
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
    $('[data-tipo=questaoOrdem]').off('click');
    $('[data-tipo=questaoOrdem]').on('click', function(event){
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