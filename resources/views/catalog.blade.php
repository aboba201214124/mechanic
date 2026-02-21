@extends('theme')
@section('title')
    <title>Каталог</title>
@endsection
@section('content')
    <div class="container">
        <div class="row">
                @foreach($parts as $part)
                    <div class="col col-3">
                        <a href="/catalog/{{$part->id}}">{{$part->name}}</a>
                    </div>
                @endforeach
        </div>
    </div>
@endsection
