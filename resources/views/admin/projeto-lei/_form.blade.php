<div class="form-group">
    <div class="col-md-8">
        {{ Form::hidden('id') }}
        {{ Form::label('numero_lei', 'Numero da lei') }}
        {{ Form::text('numero_lei', null, ['class' => 'form-control']) }}
    </div>
</div>
<div class="form-group">

    <div class="col-md-8">
        {{ Form::label('titulo', 'Titulo') }}
        {{ Form::text('titulo', null, ['class' => 'form-control']) }}
    </div>

</div>
<div class="form-group">

    <div class="col-md-8">
        {{ Form::label('descricao', 'Descrição') }}
        {{ Form::textarea('descricao', null, ['class' => 'form-control']) }}
    </div>

</div>
<div class="form-group">

    <div class="col-md-8">
        {{ Form::label('data_votacao', 'Data Votação') }}
        {{ Form::date('data_votacao', null, ['class' => 'form-control']) }}
    </div>

</div>

<div class="form-group">
    
    <div class="col-md-8">
        {{ Form::label('status', 'Status') }}
        {{ Form::select('status', \Votacao\Enum\StatusProjeto::lists(), null, ['class' => 'form-control']) }}
    </div>
    
</div>
    