@extends('adminlte::page')

@section('title', 'Pagina principal')

@section('content_header')
    <h1>Pagina principal</h1>
@stop

@section('content')
    {{ Html::script('/scripts/admin/gadget/index.js') }}
    <section class="content">
        <!-- Small boxes (Stat box) -->
        <div class="row">
            <gadgets class="col-md-12 col-xs-12"></gadgets>
        </div>
    </section>
@stop