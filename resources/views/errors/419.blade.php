@extends('adminlte::clear')
@section('title', 'Sessão encerrada.')

@section('content')
<div class='lockscreen-wrapper' style="max-width:none;">
    
    <div class="error-page">

        <div class="error-content">
            <h3><i class="fa fa-close text-red"></i> Sessão encerrada.</h3>

            <p>
                Sua sessão foi foinalizada, para continuar realize um novo login
            </p>

            <button type="button" name="login" class="btn btn-danger btn-flat">
                <i class="fa fa-sign-in"></i>
            </button>
            Realize um novo login, <a href="{{ route('login') }}">retornar ao login</a>
        </div>
    </div>
</div>
@stop