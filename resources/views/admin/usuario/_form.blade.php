<div class="form-group">
    <div class="col-md-4">
        {{ Form::label('email', 'E-mail') }}
        {{ Form::text('email', null, ['class' => 'form-control']) }}
    </div>
</div>
<div class="form-group">

    <div class="col-md-4">
        {{ Form::hidden('id') }}
        {{ Form::label('name', 'Nome') }}
        {{ Form::text('name', null, ['class' => 'form-control']) }}
    </div>

</div>


<div class="form-group">
    
        <div class="col-md-4">
            {{ Form::label('partido_id', 'Tipo de usuario') }}
            {{ Form::select('partido_id', $partidos, null, ['class' => 'form-control']) }}
        </div>
        
    </div>

<div class="form-group">
    
    <div class="col-md-4">
        {{ Form::label('tipo_usuario', 'Tipo de usuario') }}
        {{ Form::select('tipo_usuario', \Votacao\Enum\TipoUsuario::lists(), null, ['class' => 'form-control']) }}
    </div>
    
</div>
<div class="form-group">

    <div class="col-md-4">
        {{ Form::hidden('id') }}
        {{ Form::label('foto', 'Perfil') }}
        {{ Form::input('file','foto', null, ['class' => 'form-control', 'accept' => 'image/*'
        ]) }}
    </div>

</div>