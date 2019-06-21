<div class="form-group">
    <div class="col-md-4">
        {{ Form::label('email', 'E-mail') }}
        {{ Form::text('email', null, ['class' => 'form-control']) }}
    </div>
</div>
<div class="form-group">
    <div class="col-md-8">
        {{ Form::hidden('id') }}
        {{ Form::label('name', 'Nome') }}
        {{ Form::text('name', null, ['class' => 'form-control']) }}
    </div>

</div>
