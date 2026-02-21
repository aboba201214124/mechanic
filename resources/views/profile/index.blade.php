@extends('theme')
@section('content')
    <div class="container">
        <h2>{{Auth::user()->login}}</h2>
        <nav class="nav">
            <a class="nav-link active" aria-current="page" href="#">Профиль</a>
            <a class="nav-link" href="#">Заказы</a>
        </nav>
    </div>
@endsection
