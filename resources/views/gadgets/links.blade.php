<div class="box-body box-profile">

    <ul class="list-group list-group-unbordered">

        @foreach( $links as $link )
            <li class="list-group-item">
                <b>{{ $link['nome'] }}: </b>
                <a target="_blank" href="{{$link['link']}}">
                    {{$link['link']}}
                </a>
            </li>
        @endforeach

    </ul>

</div>