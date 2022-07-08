<div class="box-tools pull-right">

    {!! Html::decode( link_to_route('admin.plenarioSessao.index', '<i class="fa fa-table"></i> <span class="hidden-xs">Listagem</span>', [], ['class' => 'btn btn-default btn-sm']) ) !!}
    {!! Html::decode( link_to_route('admin.plenarioSessao.create', '<i class="fa fa-plus"></i> <span class="hidden-xs">Novo</span>', [], ['class' => 'btn btn-default btn-sm']) ) !!}

    @if( !empty( $id ) )
        {!! Html::decode( link_to_route('admin.plenarioSessao.edit', '<i class="fa fa-edit"></i> <span class="hidden-xs">Editar</span>', [ $id ], ['class' => 'btn btn-default btn-sm'] ) ) !!}
    @endif


</div>