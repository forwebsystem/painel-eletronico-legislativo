<span class="info-box-icon" style="height:auto">
    <img src="{{ Storage::url(Auth::user()->perfil) }}" alt="Message User Image" />
</span>

<div class="info-box-content">
    <div class="alert alert-info alert-dismissible">
        <h4><i class="icon fa fa-commenting"></i> Seja Bem Vindo!
    </h4>
    {{ Auth::user()->name }}
    </div>
</div>
        <!-- /.info-box-content -->