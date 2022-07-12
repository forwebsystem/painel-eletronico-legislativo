@extends('adminlte::page')

@section('title', 'Pagina principal')

@section('content_header')
    <h1 class="box-title">
        <i class="fa fa-home"></i> Pagina principal
    </h1>

@stop

@section('content')
    {{ Html::script('/scripts/admin/gadget/index.js?_id=12') }}
    <!-- Small boxes (Stat box) -->
    <gadgets class="col-md-12 col-xs-12" style="padding-left:0"></gadgets>
@stop