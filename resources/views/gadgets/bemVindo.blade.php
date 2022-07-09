<span class="info-box-icon" style="height:auto">
    @if (Storage::exists(Auth::user()->perfil))
        <img src="{{ Storage::url(Auth::user()->perfil) }}" alt="Message User Image" />
    @else
        <img src="https://via.placeholder.com/150x150?text=Sem+Imagem" alt="Message User Image" />
    @endif
</span>

<div class="info-box-content">
    <div class="alert alert-info alert-dismissible">
        <h4><i class="icon fa fa-commenting"></i> Seja Bem Vindo!
    </h4>
    {{ Auth::user()->name }}
    </div>
</div>
        <!-- /.info-box-content -->