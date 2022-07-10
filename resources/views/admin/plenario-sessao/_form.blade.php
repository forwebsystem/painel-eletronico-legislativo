<div class="form-group">
    <div class="col-md-8">
        {{ Form::hidden('id') }}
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
        {{ Form::label('status', 'Status') }}
        {{ Form::select('status', \Votacao\Enum\StatusProjeto::lists(), null, ['class' => 'form-control']) }}
    </div>
    
</div>
    