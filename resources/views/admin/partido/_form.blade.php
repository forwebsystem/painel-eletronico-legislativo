<div class="form-group">

        <div class="col-md-4">
            {{ Form::hidden('id') }}
            {{ Form::label('sigla', 'Sigla') }}
            {{ Form::text('sigla', null, ['class' => 'form-control']) }}
        </div>
    
</div>
<div class="form-group">
    <div class="col-md-4">
        {{ Form::label('descricao', 'Descrição') }}
        {{ Form::text('descricao', null, ['class' => 'form-control']) }}
    </div>
</div>