@extends('adminlte::clear')

@section('title', 'Resultado da votação')

@section('content')
<div class='lockscreen-wrapper' style="max-width:none; padding: 20px; margin:20px">
    <div class="col-md-12">

        <!-- USERS LIST -->
        <div class="box box-danger">

            <div class="box-header with-border">
                <h3 class="box-title text-bold text-info text-uppercase ">
                  {{ \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('titulo_plenario')}} <br />
                    {{ $projetoLei->numero_lei }} {{ $projetoLei->titulo }}
                </h3>
            </div>
        <!-- /.box-header -->
        <div class="box-body">
            <div class="row">

              @foreach ($totais as $total)
                  
                <div class="col-sm-{{$total['columas']}} " >
                  <div data-contador="{{ $total['chave'] }}" class="description-block {{$total['classe']}}" >
                    <h5 style='font-size: {{
                      \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_total_fonte', '15px')
                  }}' class="description-header">{{ $total['total'] }}</h5>
                    <span style='font-size: {{
                      \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_total_fonte', '15px')
                  }}' class="description-text">{{ $total['texto']}}</span>
                  </div>
                  <!-- /.description-block -->
                </div>

              @endforeach
                <!-- /.col -->
              </div>


              <!-- /.row -->
            </div>
          </div>
          <!-- /.widget-user -->

    </div>
</div>
@stop

<style>
    .lockscreen {
        background: {{ \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_total_cor', '#d2d6de') }}!important
    }
    .box-danger {
        background: {{ \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_total_cor_painel', '#fff')}}!important
    }
</style>

<script>
    // Polling JSON (sem reload da pagina). Sai da tela (reload) se o status deixar de ser EV, 401/erro repetido, ou a cada 5 min.
    (function () {
        var intervalo = {{ (float) \Ferramentas\Configuracao\CamposConfiguracao::getConfiguracao('painel_total_tempo_recarregar','5') }} * 1000;
        var url = '{{ route('admin.projeto-lei.painelDados', [$projetoLei->id], false) }}';
        var modo = '{{ $modoQuorum ? 'quorum' : 'total' }}';
        var falhas = 0;
        setTimeout(function () { location.reload(); }, 300000);
        function tick() {
            fetch(url, {credentials: 'same-origin', headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}})
                .then(function (r) { if (!r.ok) throw r.status; return r.json(); })
                .then(function (d) {
                    if (d.status !== 'EV') return location.reload();
                    falhas = 0;
                    document.querySelectorAll('[data-contador]').forEach(function (el) {
                        var h = el.querySelector('.description-header');
                        var v = String(d[modo][el.getAttribute('data-contador')]);
                        if (h.textContent !== v) h.textContent = v;
                    });
                })
                .catch(function (e) { if (e === 401 || e === 404 || ++falhas >= 3) location.reload(); })
                .then(function () { setTimeout(tick, intervalo); });
        }
        setTimeout(tick, intervalo);
    })();
</script>
