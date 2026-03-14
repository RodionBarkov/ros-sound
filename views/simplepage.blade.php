@extends('layout.app')

@section('content')

@include ('parts.pagetitle')


    <div class="content-div">
    
        <div class="content">
            

            {!! $documentObject['content'] !!}

        </div>
    </div>
@endsection
