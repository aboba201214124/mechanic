@extends('theme')
@section('title')
    <title>Каталог</title>
@endsection
@section('content')
    <div class="container">
        <div class="row">
                @foreach($parts as $part)
                    <div class="col col-3 g-3">
                        <a href="/catalog/{{$part->id}}"><button class="btn btn-primary">{{$part->name}}</button></a>
                    </div>
                @endforeach
        </div>
    </div>
@endsection
