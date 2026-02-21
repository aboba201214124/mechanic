@extends('theme')
@section('title')
    <title>{{$product->name}}</title>
@endsection
@section('content')
    <div class="container">
                    <a class="nav-link" href="{{request()->headers->get('referer')}}">Назад</a>
        <h5 class="card-title">{{$product->name}} {{$product->productbrand->name}}</h5>
        <h6 class="card-text">Артикул: {{$product->article}}</h6>
        <h6 class="card-text">В наличии: {{$product->count}}шт.</h6>
        <p class="card-text">Цена: {{$product->price}}р.</p>
    </div>
@endsection
