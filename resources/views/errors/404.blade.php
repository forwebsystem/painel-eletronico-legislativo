@extends('adminlte::clear')
@section('title', 'Pagina não localizada.')

@section('content')
<div class='lockscreen-wrapper' style="max-width:none;">
    
    <div class="error-page">

        <div class="error-content">
            <h3><i class="fa fa-search text-blue"></i> Pagina não localizada.</h3>

            <p>
                A pagina solicitada não foi localizada 
            </p>

            <button type="button" name="voltar" class="btn btn-info btn-flat">
                <i class="fa fa-close"></i>
            </button>
            Enquanto isso, você pode <a href="{{ route('home') }}">retornar ao painel</a>
        </div>
    </div>
</div>
@stop