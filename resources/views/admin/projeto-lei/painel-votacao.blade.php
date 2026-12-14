@extends('adminlte::clear')

@section('title', 'Resultado da votação')

@section('content')
<div class='lockscreen-wrapper' style="max-width:none; padding: 20px; margin:20px">
    <div class="col-md-12">
        <!-- USERS LIST -->
        <div class="box box-danger">

            <div class="box-header with-border">
                <h3 class="box-title text-info text-uppercase" style='font-size: {{
                                \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_resultado_fonte', '15px')
                            }}'>
                    {{ \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('titulo_plenario')}} <br />
                    {{ $projetoLei->numero_lei }} {{ $projetoLei->titulo }}
                </h3>
            </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="row">

                @foreach($projetoLei->getQuorum()->select('users.id as usuario_id', 'users.name', 'partidos.sigla', 'projeto_lei_votacoes.opcao')->orderBy('name', 'asc')->get() as $usuario )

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
                        <div data-usuario-id="{{ $usuario->usuario_id }}" class="description-block {{ $bgColor }} text-left text-uppercase" style='padding: 5px 15px'>
                            <h5 style='font-size: {{
                                \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_resultado_fonte', '15px')
                            }}' class="description-header">
                                {{ $usuario->name  }} - {{ $usuario->sigla  }} 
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

<style>
    .lockscreen {
        background: {{ \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_resultado_cor', '#d2d6de') }}!important
    }
    .box-danger {
        background: {{ \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_resultado_cor_painel', '#fff')}}!important
    }
</style>

<script>
    // Polling JSON (sem reload da pagina). Sai da tela (reload) se o status deixar de ser EV, 401/erro repetido, ou a cada 5 min.
    (function () {
        var intervalo = {{ (float) \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_resultado_tempo_recarregar','5') }} * 1000;
        var url = '{{ route('admin.projeto-lei.painelDados', [$projetoLei->id], false) }}';
        var cores = {'1': 'bg-red', '2': 'bg-green', '3': 'bg-yellow'};
        var falhas = 0;
        setTimeout(function () { location.reload(); }, 300000);
        function tick() {
            fetch(url, {credentials: 'same-origin', headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}})
                .then(function (r) { if (!r.ok) throw r.status; return r.json(); })
                .then(function (d) {
                    if (d.status !== 'EV') return location.reload();
                    falhas = 0;
                    document.querySelectorAll('[data-usuario-id]').forEach(function (el) {
                        var cor = cores[d.votos[el.getAttribute('data-usuario-id')]] || 'bg-gray';
                        if (!el.classList.contains(cor)) {
                            el.classList.remove('bg-red', 'bg-green', 'bg-yellow', 'bg-gray');
                            el.classList.add(cor);
                        }
                    });
                })
                .catch(function (e) { if (e === 401 || e === 404 || ++falhas >= 3) location.reload(); })
                .then(function () { setTimeout(tick, intervalo); });
        }
        setTimeout(tick, intervalo);
    })();
</script>
