@extends('adminlte::clear')
@section('title', 'Opa! Algo deu errado.')

@section('content')
<div class='lockscreen-wrapper' style="max-width:none;">
    
    <div class="error-page">

        <div class="error-content">
            <h3><i class="fa fa-warning text-red"></i> Opa! Algo deu errado.</h3>

            <p>
                Vamos trabalhar para consertar isso imediatamente.
                
            </p>

            <button type="button" name="voltar" class="btn btn-danger btn-flat">
                <i class="fa fa-home"></i>
            </button>
            Enquanto isso, você pode <a href="{{ route('home') }}">retornar ao painel</a>
        </div>
    </div>
</div>
@stop