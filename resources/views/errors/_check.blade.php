@if (\Session::has('message'))
    <div class="alert alert-success">
        <ul>
            <li>{!! \Session::get('message') !!}</li>
        </ul>
    </div>
@endif

@if($errors->any())
    <div class="row form-group">

        <div class="col-md-12">

            @if( $errors->count() > 0 )
                <div class="alert alert-danger alert-dismissible fade in" role="alert">

                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>

                    <ul class="nav">
                        @foreach($errors->all() as $error )
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif

            @if(\Session::has('info'))

                <div class="alert alert-info alert-dismissible fade in" role="alert">

                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>

                    <ul class="nav">
                        @foreach(\Session::get('info') as $error )
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

            @endif

        </div>

    </div>


@endif