@extends('adminlte::master')

@section('adminlte_css')
    <link rel="stylesheet"
          href="{{ asset('vendor/adminlte/dist/css/skins/skin-' . config('adminlte.skin', 'blue') . '.min.css')}} ">
    @stack('css')
    @yield('css')

    <!-- Bootstrap 3.3.6 -->
    {{ Html::style('/vendor/plugins/bootstrap/css/bootstrap.min.css') }}
    <!-- Font Awesome -->
    {{ Html::style('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css') }}
    <!-- Ionicons -->
    {{ Html::style('https://cdnjs.cloudflare.com/ajax/libs/ionicons/2.0.1/css/ionicons.min.css') }}

@stop

@section('body_class', 'lockscreen')

@section('adminlte_js')
    @stack('js')
    @yield('js')
    {{--Alertify--}}
    {{ Html::style('/js/alertify/css/alertify.core.css') }}
    {{ Html::style('/js/alertify/css/alertify.bootstrap.css') }}
    {{ Html::script('/js/alertify/js/alertify.js') }}

    <!-- jQuery 2.2.3 -->
    {{ Html::script('/vendor/plugins/jQuery/jquery-2.2.3.min.js') }}
    <!-- Bootstrap 3.3.6 -->
    {{ Html::script('/vendor/plugins/bootstrap/js/bootstrap.min.js') }}

    {{ Html::script('/js/app.js') }}
    {{ Html::script('/js/php.js') }}
    {{ Html::script('/js/ajax.js') }}

    {{ Html::script('/js/jquery.price_format.min.js') }}

    <script src="{{ asset('vendor/adminlte/dist/js/adminlte.min.js') }}"></script>

    <script type="text/javascript">
        var base_url = '{{ url('/') }}';
    </script>

@stop

@section("body")
    @yield('content')
@stop